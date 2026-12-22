<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="VeroShow helps businesses create beautiful, shareable digital menus and catalogues.">
    <title>VeroShow · Show what you sell</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        @keyframes float { 0%,100% { transform: translateY(0) rotate(-1deg); } 50% { transform: translateY(-10px) rotate(1deg); } }
        @keyframes rise { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }
        .landing-rise { animation: rise .75s ease-out both; }
        .landing-rise-delay { animation: rise .75s .15s ease-out both; }
        .landing-float { animation: float 6s ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce) { .landing-rise, .landing-rise-delay, .landing-float { animation: none; } }
    </style>
</head>
<body class="min-h-screen overflow-x-hidden bg-slate-950 text-white antialiased">
    <div class="relative isolate overflow-hidden">
        <div class="absolute -left-32 -top-32 -z-10 h-80 w-80 rounded-full bg-indigo-500/30 blur-3xl"></div>
        <div class="absolute right-0 top-24 -z-10 h-96 w-96 rounded-full bg-fuchsia-500/20 blur-3xl"></div>

        <header class="fixed inset-x-0 top-0 z-50 border-b border-white/10 bg-slate-950/85 shadow-lg shadow-slate-950/20 backdrop-blur-xl">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:px-8 sm:py-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="VeroShow home">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-slate-950 shadow-lg shadow-indigo-500/20 sm:h-9 sm:w-9">
                    <x-application-logo class="h-7 w-7 fill-current" />
                </span>
                <span class="text-base font-bold tracking-tight sm:text-lg">VeroShow</span>
            </a>
            <nav class="flex shrink-0 items-center gap-1.5 text-xs font-semibold sm:gap-3 sm:text-sm">
                <a href="{{ route('login') }}" class="rounded-full px-2.5 py-2 text-slate-300 transition hover:bg-white/10 hover:text-white sm:px-4">Log in</a>
                <a href="{{ route('register') }}" class="rounded-full bg-white px-3 py-2 text-slate-950 transition hover:bg-indigo-100 sm:px-4">Get started</a>
            </nav>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-5 pb-20 pt-28 sm:px-8 sm:pt-36 lg:pb-28">
            <section class="grid items-center gap-14 lg:grid-cols-[1.05fr_.95fr]">
                <div class="landing-rise max-w-2xl">
                    <p class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold uppercase tracking-[.18em] text-indigo-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Your digital showcase
                    </p>
                    <h1 class="text-4xl font-black leading-[.98] tracking-tight sm:text-7xl">Show your best.<br><span class="bg-gradient-to-r from-indigo-300 via-fuchsia-300 to-amber-200 bg-clip-text text-transparent">Share it everywhere.</span></h1>
                    <p class="mt-6 max-w-xl text-base leading-7 text-slate-300 sm:mt-7 sm:text-lg sm:leading-8">Create a polished digital menu or catalogue for your business and share it with one simple link.</p>
                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('register') }}" class="rounded-xl bg-indigo-500 px-6 py-3.5 text-center font-bold shadow-xl shadow-indigo-500/25 transition hover:-translate-y-0.5 hover:bg-indigo-400">Create your showcase</a>
                        <a href="{{ route('login') }}" class="rounded-xl border border-white/20 px-6 py-3.5 text-center font-bold text-white transition hover:bg-white/10">I already have an account</a>
                    </div>
                </div>

                <div class="landing-rise-delay landing-float relative mx-auto w-full max-w-lg">
                    <div class="absolute -inset-5 rounded-[2rem] bg-gradient-to-br from-indigo-500/30 via-fuchsia-500/20 to-amber-300/20 blur-2xl"></div>
                    <div class="relative overflow-hidden rounded-[2rem] border border-white/15 bg-white/[.08] p-4 shadow-2xl backdrop-blur-xl sm:p-6">
                        <div class="mb-4 flex items-center justify-between text-xs text-slate-300"><span>vero.show / your-brand</span><span class="rounded-full bg-emerald-400/15 px-3 py-1 text-emerald-300">Live</span></div>
                        <div class="rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-900 p-6 sm:p-8">
                            <p class="text-sm font-medium text-indigo-100">A beautiful way to be found</p>
                            <h2 class="mt-2 text-3xl font-bold">Your menu,<br>made memorable.</h2>
                            <div class="mt-8 grid grid-cols-2 gap-3">
                                <div class="rounded-xl bg-white/15 p-4"><div class="mb-8 h-2 w-16 rounded-full bg-white/40"></div><p class="text-sm font-semibold">Featured items</p><p class="mt-1 text-xs text-indigo-100">Easy to browse</p></div>
                                <div class="rounded-xl bg-amber-200 p-4 text-slate-900"><div class="mb-8 h-2 w-16 rounded-full bg-slate-900/20"></div><p class="text-sm font-semibold">Share instantly</p><p class="mt-1 text-xs text-slate-700">Link, QR or WhatsApp</p></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-3 p-2 pt-5 text-center text-xs text-slate-300"><div><p class="text-lg font-bold text-white">1 link</p><p>to your showcase</p></div><div><p class="text-lg font-bold text-white">Any device</p><p>mobile-first</p></div><div><p class="text-lg font-bold text-white">GHS</p><p>local pricing</p></div></div>
                    </div>
                </div>
            </section>

            <section class="mt-24 grid gap-4 sm:grid-cols-3">
                <div class="group rounded-2xl border border-white/10 bg-white/[.05] p-6 transition duration-300 hover:-translate-y-1 hover:border-indigo-300/30 hover:bg-white/[.08]"><p class="text-2xl text-indigo-300">✦</p><h3 class="mt-5 font-bold">Look professional</h3><p class="mt-2 text-sm leading-6 text-slate-400">Give customers a clean, premium place to discover what you offer.</p></div>
                <div class="group rounded-2xl border border-white/10 bg-white/[.05] p-6 transition duration-300 hover:-translate-y-1 hover:border-fuchsia-300/30 hover:bg-white/[.08]"><p class="text-2xl text-fuchsia-300">↗</p><h3 class="mt-5 font-bold">Share with ease</h3><p class="mt-2 text-sm leading-6 text-slate-400">Send one link, a QR code, or guide customers straight to WhatsApp.</p></div>
                <div class="group rounded-2xl border border-white/10 bg-white/[.05] p-6 transition duration-300 hover:-translate-y-1 hover:border-amber-200/30 hover:bg-white/[.08]"><p class="text-2xl text-amber-200">◌</p><h3 class="mt-5 font-bold">Built for Ghana</h3><p class="mt-2 text-sm leading-6 text-slate-400">Present your products clearly with Ghana cedi pricing and local contact options.</p></div>
            </section>
        </main>
        <footer class="border-t border-white/10 bg-white/[.03] px-5 py-10 sm:px-8">
            <div class="mx-auto flex max-w-7xl flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div><p class="font-semibold text-white">VeroShow</p><p class="mt-1 text-sm text-slate-400">A simpler way to showcase what you sell.</p></div>
                <div class="flex flex-wrap items-center gap-x-5 gap-y-3 text-sm text-slate-400"><span class="flex gap-5"><a href="{{ route('login') }}" class="transition hover:text-white">Log in</a><a href="{{ route('register') }}" class="transition hover:text-white">Get started</a></span><span class="hidden h-4 w-px bg-white/15 sm:block"></span><span>Powered by <a href="https://veroseven.netlify.app" target="_blank" rel="noreferrer" class="font-semibold text-white transition hover:text-indigo-300">VeroSeven</a></span></div>
            </div>
        </footer>
    </div>
</body>
</html>
