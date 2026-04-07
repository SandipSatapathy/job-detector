<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Analysis Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Main Result Card -->
            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-3xl border border-white/20">
                <div class="p-10">
                    
                    <!-- Header with Title & Company -->
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-slate-100 pb-8 mb-10">
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 mb-2">
                                Job Posting Analysis
                            </span>
                            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $job->title }}</h1>
                            <div class="flex items-center mt-2 text-slate-500">
                                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-7h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span class="text-lg font-medium">{{ $job->company_name ?? 'Confidential Company' }}</span>
                            </div>
                        </div>
                        <div class="mt-4 md:mt-0 text-right">
                            <p class="text-sm text-slate-400 font-mono tracking-tighter">REF-{{ str_pad($job->id, 6, '0', STR_PAD_LEFT) }}</p>
                            <p class="text-xs text-slate-400">{{ $job->created_at->format('M d, Y • H:i') }}</p>
                        </div>
                    </div>

                    <!-- Risk Gauge Section -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center mb-12">
                        <div class="lg:col-span-5 flex flex-col items-center justify-center p-8 rounded-3xl bg-slate-50 border border-slate-100 shadow-inner">
                            <div class="relative">
                                <!-- Progress Circle (Simple SVG Version) -->
                                <div class="text-7xl font-black tracking-tighter 
                                    @if($job->risk_level === 'Critical' || $job->risk_level === 'High') text-rose-600 @elseif($job->risk_level === 'Moderate') text-amber-500 @else text-emerald-500 @endif">
                                    {{ $job->risk_score }}<span class="text-3xl text-slate-300 font-light italic">/100</span>
                                </div>
                            </div>
                            <div class="mt-4 text-center">
                                <span class="px-4 py-1 rounded-full text-sm font-bold uppercase tracking-widest
                                    @if($job->risk_level === 'Critical') bg-rose-600 text-white shadow-lg shadow-rose-200 @elseif($job->risk_level === 'High') bg-rose-100 text-rose-700 border border-rose-200 @elseif($job->risk_level === 'Moderate') bg-amber-100 text-amber-700 border border-amber-200 @else bg-emerald-100 text-emerald-700 border border-emerald-200 @endif">
                                    {{ $job->risk_level }} RISK
                                </span>
                            </div>
                        </div>

                        <div class="lg:col-span-7">
                            <h3 class="text-xl font-bold text-slate-800 mb-2">System Verdict</h3>
                            <p class="text-slate-600 leading-relaxed mb-6">
                                @if($job->risk_level === 'Critical')
                                    <span class="font-bold text-rose-600">Extreme caution advised.</span> This posting exhibits multiple high-confidence indicators of fraudulent activity. Do not share personal documents or financial information.
                                @elseif($job->risk_level === 'High')
                                    Our scanner flagged several suspicious patterns typical of employment scams. Verify the recruiter's identity via official channels before proceeding.
                                @elseif($job->risk_level === 'Moderate')
                                    Some anomalies were detected in the posting's formatting or communication channels. Proceed with normal caution.
                                @else
                                    This posting appears to be standard. No significant red flags were identified by our automated detection engine.
                                @endif
                            </p>
                            
                            <!-- Visual Progress Bar -->
                            <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden shadow-inner">
                                <div class="h-full transition-all duration-1000 ease-out 
                                    @if($job->risk_level === 'Critical' || $job->risk_level === 'High') bg-gradient-to-r from-rose-400 to-rose-600 @elseif($job->risk_level === 'Moderate') bg-gradient-to-r from-amber-400 to-amber-600 @else bg-gradient-to-r from-emerald-400 to-emerald-600 @endif" 
                                     style="width: {{ $job->risk_score }}%"></div>
                            </div>
                            <div class="flex justify-between mt-2 text-[10px] font-bold text-slate-400 uppercase tracking-tighter">
                                <span>safe</span>
                                <span>moderate risk</span>
                                <span>highly suspicious</span>
                            </div>
                        </div>
                    </div>

                    @if($job->is_confirmed_scam)
                        <div class="mb-10 p-6 rounded-2xl bg-rose-600 shadow-xl shadow-rose-200 text-white flex items-center">
                            <div class="bg-white/20 p-3 rounded-xl mr-5">
                                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-black uppercase tracking-tight">Verified Community Warning</h4>
                                <p class="text-rose-100 text-sm">This specific job pattern has been reported and confirmed as a scam by our user community.</p>
                            </div>
                        </div>
                    @endif

                    <!-- Red Flags List -->
                    <div class="space-y-6">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <h3 class="text-xl font-extrabold text-slate-800">Red Flags Detected</h3>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ count($job->reasons ?? []) }} indicators</span>
                        </div>
                        
                        @if(!empty($job->reasons) && count($job->reasons) > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($job->reasons as $reason)
                                    <div class="flex items-start bg-rose-50/50 p-4 rounded-2xl border border-rose-100 transition-hover duration-300 hover:shadow-md">
                                        <div class="bg-rose-100 p-2 rounded-lg mr-3 mt-0.5">
                                            <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                        </div>
                                        <span class="text-sm font-medium text-rose-900 leading-snug">{{ $reason }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="flex items-center bg-emerald-50 p-6 rounded-2xl border border-emerald-100 text-emerald-800">
                                <div class="bg-emerald-100 p-3 rounded-xl mr-4">
                                    <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <span class="font-bold">No common scam indicators detected. However, please continue to verify through official corporate websites.</span>
                            </div>
                        @endif
                    </div>

                    @if(session('status'))
                        <div class="mt-10 bg-emerald-50 border border-emerald-200 text-emerald-700 px-6 py-4 rounded-2xl flex items-center" role="alert">
                            <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="font-medium">{{ session('status') }}</span>
                        </div>
                    @endif

                    <!-- Community Report CTA -->
                    @if(!$job->is_confirmed_scam && ($job->risk_level === 'Critical' || $job->risk_level === 'High'))
                        <div class="mt-12 p-8 rounded-3xl bg-slate-900 text-white relative overflow-hidden shadow-2xl">
                            <div class="absolute -top-10 -right-10 bg-white/5 w-40 h-40 rounded-full"></div>
                            <div class="relative z-10">
                                <h4 class="text-xl font-bold mb-2">Help the Community</h4>
                                <p class="text-slate-400 text-sm mb-6 max-w-lg leading-relaxed">If you've had a bad experience with this posting or know for sure it's a scam, reporting it helps us protect other job seekers instantly.</p>
                                <form action="{{ route('scanner.confirm-scam', $job) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-rose-600 hover:bg-rose-500 text-white px-8 py-3 rounded-xl font-bold text-sm transition shadow-lg shadow-rose-900/40">
                                        Confirm Scam Report
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                    <!-- Bottom Actions -->
                    <div class="mt-12 pt-10 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-6">
                        <a href="{{ route('dashboard') }}" class="group flex items-center text-slate-500 hover:text-indigo-600 transition font-bold text-sm">
                            <svg class="h-5 w-5 mr-2 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Back to My Scans
                        </a>
                        <div class="flex items-center gap-4">
                            <a href="{{ route('admin.dashboard') }}" class="text-slate-400 hover:text-slate-600 text-xs font-bold uppercase tracking-widest border-b border-transparent hover:border-slate-300 pb-1 transition">
                                Admin View
                            </a>
                            <a href="{{ route('scanner.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-bold text-sm transition shadow-lg shadow-indigo-200">
                                Scan New Posting
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
