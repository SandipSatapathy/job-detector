<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalJobs = JobPosting::count();
        $fakeJobs = JobPosting::where('is_fake', true)->count();
        $confirmedScams = JobPosting::where('is_confirmed_scam', true)->count();
        $realJobs = $totalJobs - $fakeJobs;
        
        // Get the latest 10 scans for the activity feed
        $recentScans = JobPosting::latest()->take(10)->get();

        return view('admin.dashboard', compact('totalJobs', 'fakeJobs', 'realJobs', 'recentScans', 'confirmedScams'));
    }
}