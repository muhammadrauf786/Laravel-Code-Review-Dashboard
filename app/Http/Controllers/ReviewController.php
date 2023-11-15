<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\ReviewEngine;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function dashboard()
    {
        return view('dashboard');
    }

    public function analyzePr(Request $request, ReviewEngine $engine)
    {
        $request->validate([
            'repo' => 'required|string', // e.g., "octocat/Hello-World"
            'pr_number' => 'required|integer'
        ]);

        $user = Auth::user();
        if (!$user || !$user->github_token) {
            return back()->withError('Please connect your GitHub account first.');
        }

        $url = "https://api.github.com/repos/{$request->repo}/pulls/{$request->pr_number}";
        
        try {
            // Fetch PR Diff
            $response = Http::withToken($user->github_token)
                ->withHeaders(['Accept' => 'application/vnd.github.v3.diff'])
                ->get($url);

            if (!$response->successful()) {
                return back()->withError('Failed to fetch PR from GitHub.');
            }

            $diffText = $response->body();
            
            $analysis = $engine->analyzeDiff($diffText);

            return view('review.result', [
                'repo' => $request->repo,
                'pr' => $request->pr_number,
                'analysis' => $analysis
            ]);
            
        } catch (\Exception $e) {
            return back()->withError('Error analyzing PR: ' . $e->getMessage());
        }
    }
}
