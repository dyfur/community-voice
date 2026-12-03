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
        $issues = Issue::latest()->get();

        return view('issues.index', compact('issues'));
    }
}