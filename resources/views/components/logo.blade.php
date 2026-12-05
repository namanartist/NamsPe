@props(['dark' => false])
<span {{ $attributes->merge(['class'=>'np-logo inline-flex items-center gap-2.5']) }}>
<img src="{{ asset('images/namspe.svg') }}" alt="" width="36" height="36">
<span class="font-bold tracking-tight text-lg {{ $dark ? 'text-white' : 'text-slate-900' }}">{{ config('app.name') }}</span>
</span>