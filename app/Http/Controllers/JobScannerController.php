<?php
namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Services\FakeJobScanner;
use Illuminate\Http\Request;

class JobScannerController extends Controller
{
    // 1. Show the form to the user
    public function create()
    {
        return view('scanner.create');
    }

    // 2. Process the form submission
    public function store(Request $request, FakeJobScanner $scanner)
    {
        // 1. Update the validation rules
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'url'           => 'nullable|url|max:255', // Added URL validation
            'company_name'  => 'nullable|string|max:255',
            'contact_email' => 'nullable|email',
            'description'   => 'required|string|min:20',
        ]);
        // Run our custom scanner engine
        $analysisResult = $scanner->analyzePost(
            $validated['title'],
            $validated['description'],
            $validated['contact_email'],
            $validated['url'] ?? null
        );

        // Save everything to the database
        $job = JobPosting::create([
            'user_id'       => auth()->id(), // null if not logged in
            'title'         => $validated['title'],
            'company_name'  => $validated['company_name'],
            'contact_email' => $validated['contact_email'],
            'url'           => $validated['url'] ?? null,
            'description'   => $validated['description'],
            'risk_score'    => $analysisResult['risk_score'],
            'risk_level'    => $analysisResult['risk_level'],
            'is_fake'       => $analysisResult['is_fake'],
            'reasons'       => $analysisResult['reasons'],
            'last_scanned_at' => now(),
        ]);

        // Redirect to a results page
        return redirect()->route('scanner.result', $job->id);
    }

    // 3. Show the result
    public function show(JobPosting $job)
    {
        return view('scanner.result', compact('job'));
    }

    // 4. User confirms this is a scam
    public function confirmScam(JobPosting $job)
    {
        $job->update([
            'is_confirmed_scam' => true,
            'is_fake' => true,
            'risk_score' => 100, // Force to 100 if community confirmed
        ]);

        return back()->with('status', 'Thank you for reporting this scam. You have helped protected others!');
    }
}
