<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Routing\Controller;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::all();
        return view('portfolio', compact('projects'));
    }
}