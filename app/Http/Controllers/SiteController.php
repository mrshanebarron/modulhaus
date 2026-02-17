<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Project;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        $featured = Project::where('is_featured', true)->orderBy('sort_order')->take(3)->get();
        $stats = [
            'projects' => Project::count(),
            'modules' => Project::sum('modules_used'),
            'area' => Project::sum('area_sqm'),
        ];

        return view('home', compact('featured', 'stats'));
    }

    public function about()
    {
        return view('about');
    }

    public function projects()
    {
        $projects = Project::orderBy('sort_order')->get();
        $categories = $projects->groupBy('category');

        return view('projects', compact('projects', 'categories'));
    }

    public function project(Project $project)
    {
        $related = Project::where('category', $project->category)
            ->where('id', '!=', $project->id)
            ->take(2)
            ->get();

        return view('project', compact('project', 'related'));
    }

    public function whyModules()
    {
        return view('why-modules');
    }

    public function contact()
    {
        return view('contact');
    }

    public function storeInquiry(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'interest' => 'required|string|in:social,residential,commercial,other',
            'message' => 'required|string|max:5000',
        ]);

        Inquiry::create($validated);

        return back()->with('success', 'Thank you for your inquiry. We will contact you within 24 hours.');
    }
}
