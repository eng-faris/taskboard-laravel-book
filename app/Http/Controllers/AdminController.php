<?php

namespace App\Http\Controllers;

use App\Models\Project;

class AdminController extends Controller
{
    public function report()
    {
        return view('projects.report', [
            'projects' => Project::with('owner')->withCount('tasks')->get(),
        ]);
    }
}
