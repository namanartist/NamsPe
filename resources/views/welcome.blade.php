@extends('layouts.base')
@section('title', 'Accept UPI payments directly in your bank account')

@section('body')
<div class="bg-white">
    @include('layouts.public-nav')

    <section class="np-hero">
      <div class="np-hero-inner">
        <div><span class="np-eyebrow">NAMS LAB / PAYMENT TOOLS</span>
          <h1>Get paid.<br><em>On your terms.</em></h1>
          <p>Payment links, dynamic UPI QR codes and order tracking in one workspace. Customers pay your configured UPI account directly.</p>
          <div class="np-actions">
          @auth
          <a class="btn btn-primary btn-lg" href="{{ route('dashboard') }}">Open workspace</a>
          @else
          @if(config('auth.allow_registration',false))
          <a class="btn btn-primary btn-lg" href="{{ route('register') }}">Get started</a>
          @else
          <a class="btn btn-primary btn-lg" href="{{ route('login') }}">Sign in</a>
          @endif
          @endauth
          <a class="btn btn-secondary btn-lg" href="{{ route('docs') }}">Explore API</a>
          </div>
        </div>
        <div class="np-glass-demo"><x-logo dark /><span class="np-demo-label">ILLUSTRATIVE CHECKOUT</span><strong>₹2,499.00</strong><div class="np-demo-tile"><x-icon name="qr" class="w-7 h-7"/> Dynamic UPI QR</div><div class="np-demo-tile"><x-icon name="receipt" class="w-7 h-7"/> Order tracking</div><div class="np-demo-tile"><x-icon name="code" class="w-7 h-7"/> Signed webhooks</div><small>Example only · no payment initiated</small></div>
      </div>
    </section>
    {{-- Integrations strip --}}
    <section class="bg-white py-10 border-b border-slate-200/70">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 text-center">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-6">Works with all major UPI apps</p>
            <div class="flex flex-wrap justify-center items-center gap-6">
                @foreach ([
                    ['GPay', '#1a73e8', 'G'],
                    ['PhonePe', '#5f259f', 'P'],
                    ['Paytm', '#00baf2', 'P'],
                    ['BHIM', '#f47920', 'B'],
                    ['Amazon Pay', '#ff9900', 'A'],
                    ['CRED', '#1c1c1c', 'C'],
                ] as [$name, $color, $letter])
                    <div class="flex items-center gap-2 rounded-full bg-slate-50 ring-1 ring-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:ring-slate-300 transition-all">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-white text-[10px] font-bold" style="background:{{ $color }}">{{ $letter }}</span>
                        {{ $name }}
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section id="features" class="bg-slate-50 border-y border-slate-200/70 py-20 lg:py-28">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="max-w-2xl">
                <div class="text-sm font-semibold text-brand-600">Everything you need</div>
                <h2 class="mt-2 text-3xl sm:text-4xl font-bold tracking-tight text-slate-900">A complete UPI checkout, without a payment aggregator</h2>
                <p class="mt-4 text-lg text-slate-600">Keep your own UPI account and get the automation of a payment gateway.</p>
            </div>
            <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ([
                    ['qr', 'Dynamic QR per order', 'Every order gets a QR with the exact amount and a unique reference, so payments are matched automatically.', 'bg-violet-600'],
                    ['bolt', 'Automatic verification', 'Connect Paytm for Business and payments are confirmed within seconds, no screenshots needed.', 'bg-amber-500'],
                    ['banknotes', 'Direct settlement', 'Money goes straight from your customer to your bank account. We never touch your funds.', 'bg-emerald-600'],
                    ['link', 'Signed webhooks', 'Get notified on your server the moment an order is paid, with HMAC signatures and automatic retries.', 'bg-sky-600'],
                    ['code', 'Developer-friendly API', 'Create orders and check status with a simple REST API. Integrate in under an hour.', 'bg-brand-600'],
                    ['users', 'Multi-merchant ready', 'Multiple UPI accounts per business, a clean dashboard, and payment links you can share anywhere.', 'bg-rose-500'],
                ] as [$icon, $title, $text, $bg])
                    <div class="card p-6 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 group">
                        <div class="grid place-items-center w-11 h-11 rounded-xl {{ $bg }} text-white shadow-sm">
                            <x-icon :name="$icon" class="w-5 h-5" />
                        </div>
                        <h3 class="mt-5 font-semibold text-slate-900 group-hover:text-brand-700 transition-colors">{{ $title }}</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Comparison --}}
    <section class="py-20 lg:py-24 bg-white border-b border-slate-200/70">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <div class="text-center mb-12">
                <div class="text-sm font-semibold text-brand-600">Why choose us</div>
                <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">vs traditional payment gateways</h2>
            </div>
            <div class="card overflow-hidden">
                <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="th text-left w-1/2">Feature</th>
                            <th class="th text-center text-brand-700">{{ config('app.name') }}</th>
                            <th class="th text-center text-slate-500">Traditional PG</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ([
                            ['Fees', 'Plan and provider dependent', 'Provider dependent'],
                            ['Settlement time', 'Instant', '1–3 business days'],
                            ['Holds your funds', 'Never', 'Yes'],
                            ['RBI registration needed', 'No', 'Yes'],
                            ['Setup time', '< 1 hour', 'Days to weeks'],
                            ['Dynamic QR per order', true, false],
                            ['Webhook with HMAC', true, true],
                        ] as [$feature, $ours, $theirs])
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="td font-medium text-slate-700">{{ $feature }}</td>
                                <td class="td text-center">
                                    @if ($ours === true) <x-icon name="check" class="w-5 h-5 text-emerald-500 mx-auto" />
                                    @elseif ($ours === false) <x-icon name="x-mark" class="w-5 h-5 text-slate-300 mx-auto" />
                                    @else <span class="font-semibold text-emerald-600">{{ $ours }}</span>
                                    @endif
                                </td>
                                <td class="td text-center">
                                    @if ($theirs === true) <x-icon name="check" class="w-5 h-5 text-slate-400 mx-auto" />
                                    @elseif ($theirs === false) <x-icon name="x-mark" class="w-5 h-5 text-slate-300 mx-auto" />
                                    @else <span class="text-slate-500">{{ $theirs }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </section>
    {{-- How it works --}}
    <section id="how" class="py-20 lg:py-28">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <div class="text-sm font-semibold text-brand-600">How it works</div>
                <h2 class="mt-2 text-3xl sm:text-4xl font-bold tracking-tight text-slate-900">Live in four simple steps</h2>
                <ol class="mt-10 space-y-8">
                    @foreach ([
                        ['Connect your UPI', 'Add your Paytm for Business or any UPI ID in the dashboard.'],
                        ['Create an order', 'Call our API from your website, or create a payment link from the dashboard.'],
                        ['Customer pays', 'They scan the dynamic QR or tap their favourite UPI app on mobile.'],
                        ['You get notified', 'We verify the payment and send a signed webhook to your server.'],
                    ] as [$title, $text])
                        <li class="flex gap-5">
                            <span class="grid place-items-center w-10 h-10 rounded-full bg-brand-50 text-brand-700 font-bold ring-1 ring-brand-200 shrink-0">{{ $loop->iteration }}</span>
                            <div><h3 class="font-semibold text-slate-900">{{ $title }}</h3><p class="mt-1 text-slate-600">{{ $text }}</p></div>
                        </li>
                    @endforeach
                </ol>
            </div>
            <div class="rounded-2xl bg-slate-950 shadow-pop ring-1 ring-slate-800 overflow-hidden">
                <div class="flex items-center gap-2 px-4 py-3 border-b border-slate-800">
                    <span class="w-3 h-3 rounded-full bg-slate-700"></span><span class="w-3 h-3 rounded-full bg-slate-700"></span><span class="w-3 h-3 rounded-full bg-slate-700"></span>
                    <span class="ml-3 text-xs text-slate-400 font-mono">create-order.sh</span>
                </div>
<pre class="p-5 text-[13px] leading-relaxed font-mono text-slate-300 overflow-x-auto"><span class="text-slate-500"># Create a UPI order</span>
<span class="text-sky-400">curl</span> -X POST {{ url('/api/v1/orders') }} \
  -H <span class="text-emerald-400">"X-Api-Key: key_live_..."</span> \
  -H <span class="text-emerald-400">"X-Api-Secret: sec_live_..."</span> \
  -d <span class="text-amber-300">'{"amount": 499, "client_order_id": "INV1001"}'</span>

<span class="text-slate-500"># Response</span>
{
  <span class="text-sky-300">"order_id"</span>: <span class="text-emerald-400">"ORD7K2M9XQ4B8N1LZ"</span>,
  <span class="text-sky-300">"status"</span>: <span class="text-emerald-400">"pending"</span>,
  <span class="text-sky-300">"payment_url"</span>: <span class="text-emerald-400">"{{ url('/pay') }}/ORD7K2..."</span>
}</pre>
            </div>
        </div>
    </section>

    {{-- Access plan --}}
    <section id="pricing" class="bg-slate-50 border-y border-slate-200/70 py-20 lg:py-28">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 text-center">
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900">Subscription plans</h2>
            @if ($trialPlan)
                <p class="mt-4 text-lg text-slate-600">Approved merchants start with a {{ config('saas.trial_days') }}-day trial of {{ $trialPlan->name }}.</p>
            @endif
            @forelse ($plans as $plan)
                <article class="card mt-6 p-6 text-left">
                    <h3 class="font-semibold text-slate-900 text-xl">{{ $plan->name }}</h3>
                    @if ($plan->description)<p class="mt-2 text-slate-600">{{ $plan->description }}</p>@endif
                    <div class="mt-4 flex flex-wrap gap-4">
                        @forelse ($plan->prices->where('amount_minor', '>', 0) as $price)
                            <span><strong>₹{{ \App\Services\Billing\BillingMoney::display($price->amount_minor) }}</strong> {{ $price->interval }}</span>
                        @empty
                            <span>Contact billing for pricing.</span>
                        @endforelse
                    </div>
                </article>
            @empty
                <p class="mt-4">Subscription pricing is currently unavailable.</p>
            @endforelse
            @if (config('auth.allow_registration', false))
                <a href="{{ route('register') }}" class="btn btn-primary mt-6">Request an account</a>
            @endif
        </div>
    </section>

    {{-- FAQ --}}
    <section class="py-20 lg:py-28 bg-slate-50 border-t border-slate-200/70">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <div class="text-center mb-12">
                <div class="text-sm font-semibold text-brand-600">FAQ</div>
                <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Frequently asked questions</h2>
            </div>
            <div class="space-y-3">
                @foreach ([
                    ['Do you hold my money?', 'No. Customers pay directly into your own UPI account. We only generate the QR code and verify whether the payment was made. We are not a payment aggregator.'],
                    ['Which UPI apps are supported?', 'All of them — Google Pay, PhonePe, Paytm, BHIM, Amazon Pay, CRED, and any bank app that supports UPI.'],
                    ['How is a payment confirmed?', 'With a Paytm for Business account, we check the payment status automatically within seconds. For other UPI IDs, you or your customer can confirm with the UTR number from the dashboard.'],
                    ['How long does integration take?', 'Most developers integrate in under an hour using our REST API and webhooks. You can also create payment links from the dashboard without writing any code.'],
                    ['Is this legal without RBI registration?', 'Yes. Since payments go directly to your own UPI account and we never hold or settle funds, we are a software tool — not a payment aggregator. Always consult a legal advisor for your specific use case.'],
                    ['Can I use multiple UPI accounts?', 'Your subscription plan sets the number of active UPI accounts. Supported accounts can use rotation and daily limits.'],
                ] as [$q, $a])
                    <details class="group card px-6 py-5 open:shadow-md transition-shadow">
                        <summary class="flex cursor-pointer list-none items-center justify-between font-semibold text-slate-900 gap-4">
                            <span>{{ $q }}</span>
                            <span class="grid place-items-center w-6 h-6 rounded-full bg-slate-100 group-open:bg-brand-100 shrink-0 transition-colors">
                                <x-icon name="chevron-down" class="w-4 h-4 text-slate-500 group-open:text-brand-600 transition group-open:rotate-180" />
                            </span>
                        </summary>
                        <p class="mt-3 text-slate-600 leading-relaxed">{{ $a }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="px-4 sm:px-6 py-20">
        <div class="relative mx-auto max-w-6xl overflow-hidden rounded-3xl bg-slate-950 px-6 py-16 sm:px-16 text-center">
            <div class="absolute inset-0" style="background: radial-gradient(700px circle at 50% -20%, rgb(79 70 229 / .7), transparent 55%), radial-gradient(400px circle at 80% 120%, rgb(14 165 233 / .4), transparent 55%);"></div>
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.03\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-40"></div>
            <div class="relative">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white/80 ring-1 ring-white/20 mb-6">
                    <span class="flex h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span> {{ $trialPlan ? config('saas.trial_days').'-day trial · No card required' : 'Merchant signup' }}
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">Start accepting UPI payments today</h2>
                <p class="mt-4 text-lg text-slate-300 max-w-xl mx-auto">Configure your receiving account and verification provider. Applicable onboarding requirements and fees depend on your plan and provider.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    @if (config('auth.allow_registration', false))
                    <a href="{{ route('register') }}" class="btn btn-lg bg-white text-slate-900 hover:bg-slate-100 shadow-xl">{{ $trialPlan ? 'Request trial' : 'Request an account' }} <x-icon name="arrow-right" class="w-5 h-5" /></a>
                    @endif
                    <a href="{{ route('docs') }}" class="btn btn-lg bg-white/10 text-white hover:bg-white/20 ring-1 ring-white/20"><x-icon name="code" class="w-5 h-5" /> View API docs</a>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA bottom strip --}}
    <div class="bg-brand-600 py-3.5">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="flex items-center gap-2 text-white text-sm font-medium"><x-icon name="bolt" class="w-4 h-4" /> Create your merchant account on {{ config('app.name') }}</p>
            @if (config('auth.allow_registration', false))
            <a href="{{ route('register') }}" class="btn bg-white text-brand-700 hover:bg-brand-50 shrink-0 text-sm">{{ $trialPlan ? 'Request trial' : 'Request an account' }} <x-icon name="arrow-right" class="w-4 h-4" /></a>
            @endif
        </div>
    </div>

    <footer class="bg-slate-950 text-slate-400">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 py-14 grid sm:grid-cols-2 lg:grid-cols-5 gap-10">
            <div class="lg:col-span-2">
                <x-logo dark />
                <p class="mt-4 text-sm leading-relaxed max-w-sm">{{ config('app.name') }} is a dynamic QR and payment verification service. Not a payment aggregator — payments go directly to your own UPI account.</p>
                <div class="mt-6 flex gap-3">
                    @if (config('auth.allow_registration', false))
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Get started</a>
                    @endif
                    <a href="{{ route('docs') }}" class="btn bg-white/10 text-white hover:bg-white/20 btn-sm">API Docs</a>
                </div>
            </div>
            <div>
                <div class="text-xs font-semibold uppercase tracking-widest text-slate-500 mb-4">Product</div>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('home') }}#features" class="hover:text-white transition-colors">Features</a></li>
                    <li><a href="{{ route('home') }}#pricing" class="hover:text-white transition-colors">Pricing</a></li>
                    <li><a href="{{ route('home') }}#how" class="hover:text-white transition-colors">How it works</a></li>
                    <li><a href="{{ route('docs') }}" class="hover:text-white transition-colors">API Docs</a></li>
                </ul>
            </div>
            <div>
                <div class="text-xs font-semibold uppercase tracking-widest text-slate-500 mb-4">Account</div>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Log in</a></li>
                    @if (config('auth.allow_registration', false))
                    <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">{{ $trialPlan ? 'Request trial' : 'Request an account' }}</a></li>
                    @endif
                    <li><a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Dashboard</a></li>
                </ul>
            </div>
            <div>
                <div class="text-xs font-semibold uppercase tracking-widest text-slate-500 mb-4">Legal &amp; Support</div>
                @include('layouts.info-links', ['linkLayout' => 'flex flex-col items-start gap-3 text-sm'])
            </div>
        </div>
        <div class="border-t border-slate-800 py-5">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                <span>© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
                <span>Built with <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="inline w-4 h-4 text-red-500 align-text-bottom" aria-hidden="true"><path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z"/></svg> for Indian merchants by <a href="https://github.com/mynkdev-21/" target="_blank" rel="noopener" class="text-slate-400 hover:text-white transition-colors font-medium">Mayank Singh</a></span>
            </div>
        </div>
    </footer>
</div>
@endsection
