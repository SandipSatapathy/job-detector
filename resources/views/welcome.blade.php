<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Fake Detector') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900 selection:bg-indigo-500 selection:text-white">
        <div class="min-h-screen bg-gradient-to-br from-slate-50 to-indigo-50/50">
            
            <!-- Minimal Navigation -->
            <nav class="flex items-center justify-between px-8 py-6 max-w-7xl mx-auto">
                <div class="flex items-center space-x-2">
                    <div class="bg-indigo-600 p-2 rounded-xl shadow-lg shadow-indigo-200">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <span class="font-black text-xl tracking-tighter text-slate-900">Fake Detector</span>
                </div>

                <div class="flex items-center space-x-6">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-slate-700 hover:text-indigo-600 transition">Go to My Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-slate-700 hover:text-indigo-600 transition">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-slate-900 text-white rounded-xl text-sm font-bold hover:bg-black transition shadow-xl shadow-slate-200">Sign Up Free</a>
                        @endif
                    @endauth
                </div>
            </nav>

            <!-- Hero Section -->
            <main class="max-w-7xl mx-auto px-8 py-16 lg:py-24 grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                
                <!-- Left Content -->
                <div class="space-y-10">
                    <div>
                        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-[0.2em] bg-indigo-100 text-indigo-700 mb-6">
                            Verified Protection Engine 2.0
                        </span>
                        <h1 class="text-6xl lg:text-7xl font-black text-slate-900 leading-[1.1] tracking-tighter">
                            Don't fall for <br/>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-rose-600 to-indigo-600">Fake Job Offers.</span>
                        </h1>
                        <p class="mt-8 text-xl text-slate-700 leading-relaxed max-w-lg">
                            Instant AI analysis of job postings. We detect scams, phishing attempts, and predatory hiring patterns before you click 'Apply'.
                        </p>
                    </div>

                    <div class="flex items-center space-x-8">
                        <div class="flex -space-x-3">
                            <img class="w-10 h-10 rounded-full border-4 border-white shadow-sm" src="https://i.pravatar.cc/100?u=1" alt="">
                            <img class="w-10 h-10 rounded-full border-4 border-white shadow-sm" src="https://i.pravatar.cc/100?u=2" alt="">
                            <img class="w-10 h-10 rounded-full border-4 border-white shadow-sm" src="https://i.pravatar.cc/100?u=3" alt="">
                        </div>
                        <div class="text-sm text-slate-600 font-semibold">
                            Trusted by <span class="font-bold text-slate-900 underline decoration-indigo-300">10,000+</span> job seekers globally.
                        </div>
                    </div>
                </div>

                <!-- Right Form (Scanner) -->
                <div class="relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-rose-500 to-indigo-600 rounded-[3rem] blur opacity-25 group-hover:opacity-100 transition duration-1000 group-hover:duration-200"></div>
                    
                    <div class="relative bg-white/95 backdrop-blur-xl shadow-2xl rounded-[2.5rem] border border-white p-10 lg:p-12">
                        <div class="mb-8">
                            <h3 class="text-2xl font-black text-slate-900 tracking-tight">Instant Scan</h3>
                            <p class="text-slate-600 text-sm mt-1 font-medium">Paste the job details to start analysis.</p>
                        </div>

                        <form method="POST" action="{{ route('scanner.store') }}" class="space-y-4">
                            @csrf 
                            <div>
                                <input type="text" name="title" required
                                    class="block w-full px-6 py-4 rounded-2xl bg-slate-50 border-slate-200 text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500 transition shadow-sm font-medium"
                                    placeholder="Job Title (e.g. Data Entry)">
                            </div>
                            
                            <div>
                                <input type="url" name="url"
                                    class="block w-full px-6 py-4 rounded-2xl bg-slate-50 border-slate-200 text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500 transition shadow-sm font-medium"
                                    placeholder="Source URL (Optional)">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <input type="text" name="company_name"
                                    class="block w-full px-6 py-4 rounded-2xl bg-slate-50 border-slate-200 text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500 transition shadow-sm font-medium"
                                    placeholder="Company">
                                <input type="email" name="contact_email"
                                    class="block w-full px-6 py-4 rounded-2xl bg-slate-50 border-slate-200 text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500 transition shadow-sm font-medium"
                                    placeholder="Contact Email">
                            </div>

                            <textarea name="description" rows="5" required
                                class="block w-full px-6 py-4 rounded-2xl bg-slate-50 border-slate-200 text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500 transition shadow-sm font-medium"
                                placeholder="Paste the full job description here..."></textarea>

                            <button type="submit" 
                                class="w-full py-5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-sm uppercase tracking-widest transition shadow-xl shadow-indigo-200 mt-2">
                                Start Analysis Report
                            </button>
                        </form>
                    </div>
                </div>

            </main>

            <!-- Social Proof / Features -->
            <section class="max-w-7xl mx-auto px-8 py-20 border-t border-slate-200">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center md:text-left">
                    <div class="space-y-4">
                        <div class="text-indigo-600 font-black text-4xl italic tracking-tighter">01.</div>
                        <h4 class="text-xl font-bold text-slate-900">Domain Intel</h4>
                        <p class="text-slate-700 leading-relaxed font-medium">We verify thousands of email providers and disposable domains to ensure you're talking to a real human.</p>
                    </div>
                    <div class="space-y-4">
                        <div class="text-indigo-600 font-black text-4xl italic tracking-tighter">02.</div>
                        <h4 class="text-xl font-bold text-slate-900">Linguistic Scoring</h4>
                        <p class="text-slate-700 leading-relaxed font-medium">Our AI detects urgency, unprofessional formatting, and "too-good-to-be-true" phrases instantly.</p>
                    </div>
                    <div class="space-y-4">
                        <div class="text-indigo-600 font-black text-4xl italic tracking-tighter">03.</div>
                        <h4 class="text-xl font-bold text-slate-900">Financial Guards</h4>
                        <p class="text-slate-700 leading-relaxed font-medium">Automatically flags any mention of upfront fees, security deposits, or equipment payments.</p>
                    </div>
                </div>
            </section>

        </div>
    </body>
</html>
