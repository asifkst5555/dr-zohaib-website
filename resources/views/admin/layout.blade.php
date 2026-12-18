<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') · Website admin</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @fonts
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream font-sans text-[15px] text-gray-800" x-data="{ nav: false }">
<a href="#admin-main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-ink focus:px-4 focus:py-2 focus:text-white">Skip to content</a>
@php
    $links = [
        ['admin.dashboard', 'Dashboard', 'admin.dashboard'],
        ['admin.enquiries.index', 'Inquiries', 'admin.enquiries.*'],
        ['admin.pages.index', 'Pages & homepage', 'admin.pages.*'],
        ['admin.categories.index', 'Service categories', 'admin.categories.*'],
        ['admin.procedures.index', 'Procedures', 'admin.procedures.*'],
        ['admin.posts.index', 'Blog articles', 'admin.posts.*'],
        ['admin.faqs.index', 'FAQs', 'admin.faqs.*'],
        ['admin.testimonials.index', 'Testimonials', 'admin.testimonials.*'],
        ['admin.locations.index', 'Locations & OPD', 'admin.locations.*'],
        ['admin.settings.edit', 'Settings & video', 'admin.settings.*'],
        ['admin.redirects.index', 'Redirects', 'admin.redirects.*'],
    ];
    $newCount = \App\Models\Enquiry::where('status', 'new')->count();
@endphp
<div class="flex min-h-screen">
    <aside class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full bg-ink text-white transition-transform lg:translate-x-0" :class="{ 'translate-x-0': nav }" aria-label="Admin navigation">
        <div class="flex items-center gap-3 px-6 py-6">
            <span class="grid h-10 w-12 place-items-center rounded-xl bg-white text-sm font-black italic tracking-tight text-ink">ZN<span class="text-copper">S</span></span>
            <div><p class="font-serif text-base leading-tight">Website admin</p><p class="text-xs text-white/60">ZNS Orthopedics · Dr. Zohaib Nadeem Sial</p></div>
        </div>
        <nav class="space-y-1 px-3">
            @foreach($links as [$route, $label, $pattern])
                <a href="{{ route($route) }}" @class(['flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium', 'bg-white/10 text-white' => request()->routeIs($pattern), 'text-white/75 hover:bg-white/5 hover:text-white' => ! request()->routeIs($pattern)]) @if(request()->routeIs($pattern)) aria-current="page" @endif>
                    {{ $label }}
                    @if($route === 'admin.enquiries.index' && $newCount)<span class="a-badge bg-copper text-white">{{ $newCount }}</span>@endif
                </a>
            @endforeach
        </nav>
        <div class="absolute inset-x-0 bottom-0 space-y-2 border-t border-white/10 p-4 text-sm">
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="block text-white/75 hover:text-white">View website ↗</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-white/75 hover:text-white">Log out</button></form>
        </div>
    </aside>

    <div class="flex-1 lg:ml-64">
        <header class="sticky top-0 z-30 flex items-center gap-3 border-b border-line bg-white/90 px-6 py-3 backdrop-blur lg:hidden">
            <button type="button" class="a-btn-light" @click="nav = !nav" :aria-expanded="nav.toString()">Menu</button>
            <span class="font-serif">Website admin</span>
        </header>
        <main id="admin-main" class="mx-auto max-w-6xl px-6 py-8">
            @if(session('status'))
                <div class="mb-6 rounded-xl bg-green-50 px-4 py-3 text-green-900" role="status">{{ session('status') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-6 rounded-xl bg-red-50 px-4 py-3 text-red-800" role="alert">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 px-4 py-3 text-red-800" role="alert">
                    <p class="font-semibold">Please fix the following:</p>
                    <ul class="mt-1 list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
