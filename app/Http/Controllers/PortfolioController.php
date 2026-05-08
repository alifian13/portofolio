<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Mountain;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = Profile::first(); 
        $experiences = Experience::latest()->get(); 
        $projects = Project::latest()->get(); 
        $certificates = \App\Models\Certificate::latest()->get();
        $publications = \App\Models\Publication::latest()->get();

        return view('welcome', compact('profile', 'experiences', 'projects', 'certificates', 'publications'));
    }

    public function showExperience($id)
    {
        $experience = Experience::findOrFail($id);
        return view('experience-detail', compact('experience'));
    }

    public function showProject($id)
    {
        $project = \App\Models\Project::findOrFail($id);
        $mountains = \App\Models\Mountain::all();
        return view('project-detail', compact('project', 'mountains'));
    }

    public function showMountain($id)
    {
        $mountain = Mountain::findOrFail($id);
        return view('mountain-detail', compact('mountain'));
    }
}
