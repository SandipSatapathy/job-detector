<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('New Analysis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md shadow-2xl rounded-3xl border border-white/20 overflow-hidden">
                <div class="p-8 md:p-12">
                    
                    <div class="mb-10">
                        <h3 class="text-2xl font-black text-slate-900 mb-2">Scan Job Posting</h3>
                        <p class="text-slate-500 leading-relaxed">Paste the job details below. Our AI-driven engine will cross-reference patterns with known scams to calculate a safety score.</p>
                    </div>

                    <form method="POST" action="{{ route('scanner.store') }}" class="space-y-8">
                        @csrf 

                        <div class="space-y-6">
                            <!-- Job Title -->
                            <div>
                                <label for="title" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Job Title <span class="text-rose-500">*</span></label>
                                <input type="text" name="title" id="title" value="{{ old('title') }}" required
                                    class="block w-full px-5 py-4 rounded-2xl bg-slate-50 border-slate-200 text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200"
                                    placeholder="e.g., Remote Data Entry Specialist">
                                @error('title')
                                    <p class="text-rose-500 text-xs mt-2 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- URL -->
                            <div>
                                <label for="url" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Source URL (Optional)</label>
                                <input type="url" name="url" id="url" value="{{ old('url') }}"
                                    class="block w-full px-5 py-4 rounded-2xl bg-slate-50 border-slate-200 text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200"
                                    placeholder="https://linkedin.com/jobs/view/...">
                                @error('url')
                                    <p class="text-rose-500 text-xs mt-2 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Company -->
                                <div>
                                    <label for="company_name" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Company Name</label>
                                    <input type="text" name="company_name" id="company_name" value="{{ old('company_name') }}"
                                        class="block w-full px-5 py-4 rounded-2xl bg-slate-50 border-slate-200 text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200"
                                        placeholder="e.g., Tech Corp">
                                    @error('company_name')
                                        <p class="text-rose-500 text-xs mt-2 font-bold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div>
                                    <label for="contact_email" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Recruiter Email</label>
                                    <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email') }}"
                                        class="block w-full px-5 py-4 rounded-2xl bg-slate-50 border-slate-200 text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200"
                                        placeholder="hr@company.com">
                                    @error('contact_email')
                                        <p class="text-rose-500 text-xs mt-2 font-bold">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Description -->
                            <div>
                                <label for="description" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Full Job Description <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <textarea name="description" id="description" rows="10" required
                                        class="block w-full px-5 py-4 rounded-3xl bg-slate-50 border-slate-200 text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition duration-200"
                                        placeholder="Paste the full job posting text here for best results...">{{ old('description') }}</textarea>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-3 uppercase font-bold tracking-tighter">Minimum 20 characters required for accurate analysis</p>
                                @error('description')
                                    <p class="text-rose-500 text-xs mt-2 font-bold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="pt-6">
                            <button type="submit" 
                                class="w-full flex justify-center items-center px-8 py-5 bg-indigo-600 border border-transparent rounded-2xl font-black text-sm text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500/50 transition duration-300 shadow-xl shadow-indigo-200">
                                <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                Run Fraud Analysis
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
