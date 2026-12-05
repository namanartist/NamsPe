<?php
namespace App\Http\Controllers;
use App\Models\AutoPayMandate;
use App\Services\AutoPayTestProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;
class AutoPayController extends Controller {
    public function __construct(private AutoPayTestProvider $provider) {}
    public function index(Request $request) {
        $owner = (int)$request->user()->id;
        return view('autopay.index', ['enabled'=>$this->provider->enabled($owner),
            'mandates'=>AutoPayMandate::where('user_id',$owner)->latest()->paginate(20), 'requestId'=>(string)Str::uuid()]);
    }
    public function store(Request $request) {
        $owner = (int)$request->user()->id;
        abort_unless($this->provider->enabled($owner),403);
        $data=$request->validate(['plan_id'=>['required','regex:/^plan_[A-Za-z0-9]{1,64}$/'],'total_count'=>['required','integer','min:1','max:12'],'request_id'=>['required','uuid']]);
        if (AutoPayMandate::where('request_id',$data['request_id'])->exists()) return back()->withErrors(['autopay'=>'This request was already submitted. Check your mandates.']);
        // Fetch the immutable provider plan before creating a subscription.
        try { $plan=$this->provider->request($owner,'GET','/plans/'.$data['plan_id']); }
        catch(Throwable) { return back()->withErrors(['autopay'=>'Could not retrieve the test plan. Check the provider dashboard.']); }
        $amount=filter_var(data_get($plan,'item.amount'),FILTER_VALIDATE_INT);
        $interval=filter_var($plan['interval']??null,FILTER_VALIDATE_INT);
        $period=$plan['period']??'';
        if (($plan['id']??'')!==$data['plan_id'] || data_get($plan,'item.currency')!=='INR' || !$amount || $amount<100 || $amount>1500000 || $interval<1 || $interval>12 || !in_array($period,['weekly','monthly','quarterly','yearly'],true))
            return back()->withErrors(['autopay'=>'Use an eligible INR test plan: ₹1–₹15,000, weekly/monthly/quarterly/yearly.']);
        try {
            $mandate=AutoPayMandate::create(['user_id'=>$owner,'request_id'=>$data['request_id'],'plan_id'=>$data['plan_id'],'amount_paise'=>$amount,'period'=>$period,'interval'=>$interval,'total_count'=>$data['total_count'],'status'=>'creating']);
        } catch(Throwable) { return back()->withErrors(['autopay'=>'Could not reserve a unique request. Check the existing list before retrying.']); }
        try {
            $result=$this->provider->request($owner,'POST','/subscriptions',['plan_id'=>$mandate->plan_id,'total_count'=>(int)$mandate->total_count,'quantity'=>1,'customer_notify'=>false,'notes'=>['namspe_request_id'=>$mandate->request_id]]);
            $id=$result['id']??'';
            if (!is_string($id)||!preg_match('/^sub_[A-Za-z0-9]{1,64}$/',$id)) throw new \RuntimeException('Unconfirmed provider ID');
            $mandate->update(['provider_id'=>$id,'authorization_url'=>$this->provider->validLink($result['short_url']??null)]);
            $this->sync($mandate,$result);
        } catch(Throwable) {
            $mandate->update(['status'=>'reconcile_required']);
            return back()->withErrors(['autopay'=>'Provider outcome is uncertain. Reconcile using the request ID in your provider dashboard before creating another mandate.']);
        }
        return back()->with('status','Test subscription created. Share the provider approval link; it is not an approved mandate yet.');
    }
    private function owned(Request $request, AutoPayMandate $mandate): int {
        $owner=(int)$request->user()->id;
        abort_unless((int)$mandate->user_id===$owner,404);
        abort_unless($this->provider->enabled($owner),403);
        abort_unless(is_string($mandate->provider_id)&&preg_match('/^sub_[A-Za-z0-9]{1,64}$/',$mandate->provider_id),409);
        return $owner;
    }
    private function sync(AutoPayMandate $mandate,array $response): void {
        if (($response['id']??null)!==$mandate->provider_id || ($response['plan_id']??null)!==$mandate->plan_id) throw new \RuntimeException('Mismatched provider subscription');
        $status=$response['status']??'unknown';
        if (!in_array($status,['created','authenticated','active','pending','halted','cancelled','completed','expired','paused'],true)) $status='unknown';
        $mandate->update(['status'=>$status,'paid_count'=>max(0,min((int)$mandate->total_count,(int)($response['paid_count']??0))),'provider_checked_at'=>now()]);
    }
    public function refresh(Request $request,AutoPayMandate $mandate) {
        $owner=$this->owned($request,$mandate);
        try { $this->sync($mandate,$this->provider->request($owner,'GET','/subscriptions/'.$mandate->provider_id)); }
        catch(Throwable) { return back()->withErrors(['autopay'=>'Status could not be confirmed. Last verified status retained.']); }
        return back()->with('status','Test subscription status refreshed.');
    }
    public function cancel(Request $request,AutoPayMandate $mandate) {
        $owner=$this->owned($request,$mandate);
        try { $this->sync($mandate,$this->provider->request($owner,'POST','/subscriptions/'.$mandate->provider_id.'/cancel',['cancel_at_cycle_end'=>false])); }
        catch(Throwable) { return back()->withErrors(['autopay'=>'Cancellation not confirmed. Refresh status or check the provider dashboard.']); }
        return back()->with('status','Provider response recorded. Check the current cancellation status.');
    }
}