<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $projects = Project::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('teknologi', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString();

        return view('page.project', compact('projects', 'search'));
    }

    public function show(int $id): View
    {
        $project = Project::findOrFail($id);

        return view('page.project-detail', compact('project'));
    }
}
