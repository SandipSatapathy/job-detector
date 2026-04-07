<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="font-black text-3xl text-slate-800 tracking-tight">
                {{ __('My Job Scans') }}
            </h2>
            <a href="{{ route('scanner.create') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-sm transition shadow-lg shadow-indigo-200">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New Analysis
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if($myScans->isEmpty())
                <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-2xl rounded-3xl p-20 text-center border border-white/20">
                    <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-indigo-50 text-indigo-200 mb-8">
                        <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black text-slate-900 mb-2">Safe Journey Starts Here</h3>
                    <p class="text-slate-500 max-w-sm mx-auto mb-10 leading-relaxed">You haven't scanned any jobs yet. Protect yourself by analyzing suspicious postings before you apply.</p>
                    <a href="{{ route('scanner.create') }}" class="inline-flex items-center px-10 py-4 bg-slate-900 hover:bg-black text-white rounded-2xl font-black text-sm transition shadow-2xl">
                        Analyze Your First Posting
                    </a>
                </div>
            @else
                <div class="bg-white/80 backdrop-blur-md shadow-2xl rounded-3xl border border-white/20 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50/50">
                                <tr>
                                    <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Job Details</th>
                                    <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Risk Status</th>
                                    <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Score</th>
                                    <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Timestamp</th>
                                    <th class="px-8 py-5 text-right text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($myScans as $scan)
                                    <tr class="hover:bg-slate-50/30 transition duration-150">
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <div class="text-sm font-bold text-slate-900">{{ Str::limit($scan->title, 40) }}</div>
                                            <div class="text-xs text-slate-400 mt-1 font-medium">{{ $scan->company_name ?? 'Confidential' }}</div>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border
                                                @if($scan->risk_level === 'Critical') bg-rose-50 text-rose-700 border-rose-100 @elseif($scan->risk_level === 'High') bg-rose-50/50 text-rose-600 border-rose-100 @elseif($scan->risk_level === 'Moderate') bg-amber-50 text-amber-700 border-amber-100 @else bg-emerald-50 text-emerald-700 border-emerald-100 @endif">
                                                <span class="w-1.5 h-1.5 rounded-full mr-2 
                                                    @if($scan->risk_level === 'Critical' || $scan->risk_level === 'High') bg-rose-500 @elseif($scan->risk_level === 'Moderate') bg-amber-500 @else bg-emerald-500 @endif"></span>
                                                {{ $scan->risk_level }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <span class="text-sm font-black text-slate-700 mr-3">{{ $scan->risk_score }}%</span>
                                                <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                                    <div class="h-full 
                                                        @if($scan->risk_level === 'Critical' || $scan->risk_level === 'High') bg-rose-500 @elseif($scan->risk_level === 'Moderate') bg-amber-500 @else bg-emerald-500 @endif" 
                                                        style="width: {{ $scan->risk_score }}%"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <div class="text-xs text-slate-500 font-medium">{{ $scan->created_at->diffForHumans() }}</div>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('scanner.result', $scan) }}" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-indigo-600 hover:text-white text-slate-600 rounded-lg transition duration-200 font-bold text-xs">
                                                View Report
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
