<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Banner;

class PageController extends Controller
{
    public function home()
    {
        $banners = Banner::where('is_active', true)->orderBy('position')->orderByDesc('id')->take(8)->get();
        if ($banners->isEmpty()) {
            $banners = Project::where('is_featured', true)->latest()->take(4)->get();
        }
        return view('home', compact('banners'));
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        return view('services');
    }

    public function projects()
    {
        $projects = Project::latest()->paginate(12);
        return view('projects', compact('projects'));
    }

    public function projectDetail($id)
    {
        $project = Project::findOrFail($id);
        $similar = Project::where('id', '!=', $project->id)->latest()->take(4)->get();
        return view('project-detail', compact('project', 'similar'));
    }

    public function blog()
    {
        return view('blog');
    }

    public function contact()
    {
        return view('contact');
    }
}

