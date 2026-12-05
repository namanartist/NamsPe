@extends('layouts.app')
@section('title','AutoPay')
@section('subtitle','Recurring payment mandates · sandbox pilot only')
@section('content')
<div class="mb-6 rounded-xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200"><strong>TEST ONLY.</strong> No real debit, settlement or revenue is recorded here. Customers authorize through the provider. Available payment methods depend on the provider configuration; choose UPI where available.</div>
@if($enabled)
<div class="card p-6 mb-6">
<h2 class="font-bold text-lg">Create a test subscription</h2>
<p class="help mb-4">Create a fixed INR plan in your Razorpay test dashboard first. The provider determines the amount and frequency. Share its approval link only with the intended test customer.</p>
<form method="POST" action="{{ route('autopay.store') }}" class="grid gap-4 sm:grid-cols-2">
@csrf
<input type="hidden" name="request_id" value="{{ $requestId }}">
<div><label for="plan" class="label">Provider test plan ID</label><input id="plan" name="plan_id" class="input" required maxlength="69" placeholder="plan_..." value="{{ old('plan_id') }}"></div>
<div><label for="cycles" class="label">Number of billing cycles (1–12)</label><input id="cycles" name="total_count" type="number" class="input" min="1" max="12" required value="{{ old('total_count', 6) }}"></div>
<button type="submit" class="btn btn-primary" data-confirm="Create a sandbox subscription for the provider plan?">Create test approval link</button>
</form></div>
@else
<div class="card p-6 mb-6"><h2 class="font-bold text-lg">Provider not connected</h2><p class="mt-2 text-sm text-slate-600">An administrator must configure an authorized test merchant and server-side test credentials. Ordinary UPI IDs cannot authorize recurring debits.</p></div>
@endif
<div class="card p-6"><h2 class="font-bold text-lg mb-4">Mandate register</h2>
@forelse($mandates as $mandate)
<div class="border-b border-slate-200 py-4 grid gap-2">
<div class="flex flex-wrap justify-between gap-2"><strong>₹{{ number_format($mandate->amount_paise/100,2) }} / {{ $mandate->interval }} {{ $mandate->period }}</strong><span>{{ str_replace('_',' ',$mandate->status) }} · TEST</span></div>
<p class="text-xs text-slate-500">Request {{ $mandate->request_id }} · {{ $mandate->paid_count }}/{{ $mandate->total_count }} sample cycles · Last checked {{ $mandate->provider_checked_at?->diffForHumans() ?? 'Never' }}</p>
@if($enabled && $mandate->provider_id)
<div class="flex flex-wrap gap-2">
@if($mandate->authorization_url && $mandate->status==='created')
<button type="button" class="btn btn-secondary" data-np-share="{{ $mandate->authorization_url }}">Share approval link</button>
<a class="btn btn-secondary" href="{{ $mandate->authorization_url }}" target="_blank" rel="noopener noreferrer">Open provider</a>
@endif
<form method="POST" action="{{ route('autopay.refresh',$mandate) }}">@csrf<button class="btn btn-secondary">Refresh status</button></form>
@if(!in_array($mandate->status,['cancelled','completed','expired']))
<form method="POST" action="{{ route('autopay.cancel',$mandate) }}">@csrf<button class="btn btn-danger" data-confirm="Cancel this test subscription immediately?">Cancel mandate</button></form>
@endif
</div>
@endif
</div>
@empty
<p class="text-sm text-slate-500">No test mandates yet.</p>
@endforelse
{{ $mandates->links() }}
</div>
@endsection