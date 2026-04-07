<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl text-slate-800 tracking-tight">
            {{ __('Global Intelligence') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Hero Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-3xl p-8 border border-white/20">
                    <div class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-2">Total Scans</div>
                    <div class="text-4xl font-black text-slate-900">{{ number_format($totalJobs) }}</div>
                    <div class="mt-4 flex items-center text-emerald-500 text-xs font-bold">
                        <svg class="h-3 w-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd" />
                        </svg>
                        System Growth
                    </div>
                </div>
                <div class="bg-rose-600 overflow-hidden shadow-xl shadow-rose-200 rounded-3xl p-8 text-white">
                    <div class="text-rose-100 text-[10px] font-black uppercase tracking-widest mb-2">Flagged Threats</div>
                    <div class="text-4xl font-black">{{ number_format($fakeJobs) }}</div>
                    <div class="mt-4 text-rose-200 text-xs font-bold italic tracking-tight">Detection Active</div>
                </div>
                <div class="bg-slate-900 overflow-hidden shadow-2xl rounded-3xl p-8 text-white relative">
                    <div class="absolute -right-4 -bottom-4 opacity-10">
                        <svg class="h-24 w-24 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L1 21h22L12 2zm0 3.45L19.15 19H4.85L12 5.45zM11 16h2v2h-2v-2zm0-7h2v5h-2V9z"/></svg>
                    </div>
                    <div class="text-slate-500 text-[10px] font-black uppercase tracking-widest mb-2">Confirmed Scams</div>
                    <div class="text-4xl font-black text-emerald-400">{{ number_format($confirmedScams) }}</div>
                    <div class="mt-4 text-slate-400 text-xs font-bold">Community Verified</div>
                </div>
                <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-3xl p-8 border border-white/20">
                    <div class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-2">Verified Safe</div>
                    <div class="text-4xl font-black text-emerald-600">{{ number_format($realJobs) }}</div>
                    <div class="mt-4 text-emerald-500/50 text-xs font-bold">Standard Operations</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Chart Area -->
                <div class="lg:col-span-1 bg-white/80 backdrop-blur-md overflow-hidden shadow-xl rounded-3xl p-8 border border-white/20">
                    <h3 class="text-lg font-black text-slate-800 mb-8 uppercase tracking-tighter">Threat Distribution</h3>
                    <div class="relative flex items-center justify-center" style="height: 250px;">
                        <canvas id="detectionChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-2xl font-black text-slate-800">{{ round(($fakeJobs / max(1, $totalJobs)) * 100) }}%</span>
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Fraud Rate</span>
                        </div>
                    </div>
                </div>

                <!-- Global Activity Table -->
                <div class="lg:col-span-2 bg-white/80 backdrop-blur-md shadow-xl rounded-3xl border border-white/20 overflow-hidden">
                    <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <h3 class="text-lg font-black text-slate-800 uppercase tracking-tighter">Global Live Stream</h3>
                        <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-black rounded-full uppercase tracking-widest animate-pulse">Live Feed</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50/20">
                                <tr>
                                    <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Post Info</th>
                                    <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Risk Factor</th>
                                    <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Score</th>
                                    <th class="px-6 py-4 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white/50 divide-y divide-slate-50">
                                @foreach($recentScans as $job)
                                    <tr class="hover:bg-indigo-50/30 transition duration-150">
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-bold text-slate-800">{{ Str::limit($job->title, 30) }}</div>
                                            <div class="text-[10px] text-slate-400 font-medium uppercase mt-1">{{ $job->created_at->diffForHumans() }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-tighter
                                                {{ $job->risk_level === 'Critical' ? 'bg-rose-600 text-white' : (
                                                   $job->risk_level === 'High' ? 'bg-rose-100 text-rose-700' : (
                                                   $job->risk_level === 'Moderate' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800'
                                                ) ) }}">
                                                {{ $job->risk_level }}
                                            </span>
                                            @if($job->is_confirmed_scam)
                                                <span class="ml-1 text-[9px] text-rose-600 font-black tracking-tighter uppercase underline decoration-2 decoration-rose-200">Reported</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 font-mono text-xs font-black text-slate-600">
                                            {{ $job->risk_score }}%
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('scanner.result', $job) }}" class="text-indigo-600 hover:text-indigo-800 font-black text-[10px] uppercase tracking-widest">Detail →</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('detectionChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Fraudulent', 'Safe'],
                    datasets: [{
                        data: [{{ $fakeJobs }}, {{ $realJobs }}],
                        backgroundColor: ['#e11d48', '#10b981'],
                        hoverBackgroundColor: ['#be123c', '#059669'],
                        borderWidth: 8,
                        borderColor: '#ffffff',
                        hoverOffset: 15
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    cutout: '85%',
                    animation: {
                        animateScale: true,
                        animateRotate: true
                    }
                }
            });
        });
    </script>
</x-app-layout>
