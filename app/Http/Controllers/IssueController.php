<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Issue;

class IssueController extends Controller
{
    public function create()
    {
        return view('issues.create');
    }

    public function store(Request $request)
    {
        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')
                ->store('photos', 'public');
        }

        Issue::create([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'location' => $request->location,
            'photo' => $photoPath,
        ]);

        return redirect('/issues');
    }
    public function index()
    {
        $issues = Issue::orderByDesc('votes')->get();
        $reportedIssues = Issue::count();
        $resolvedIssues = Issue::where('status', 'Completed')
            ->count();
         
        $supporters = Issue::sum('votes');
        
        return view(
            'issues.index',
            compact(
                'issues',
                'reportedIssues',
                'resolvedIssues',
                'supporters'
            )
        );
    }
    public function support(Issue $issue)
    {
        $issue->increment('votes');
        return back();
    }
    public function edit(Issue $issue)
    
    {
        return view('issues.edit', compact('issue'));
    }
    public function update(Request $request, Issue $issue)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'category' => 'required',
            'location' => 'required'
        ]);
        
        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'location' => $request->location
        ];
            
        if ($request->hasFile('photo')) {
            $data['photo'] = $request
                ->file('photo')
                ->store('photos', 'public');
        }
        $issue->update($data);
        return redirect('/issues');
    }
    public function destroy(Issue $issue)
    {
        $issue->delete();

        return redirect('/issues');
    }
}

