<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Ensure upload directories exist
     */
    private function ensureDirectoriesExist()
    {
        $directories = [
            public_path('projects/images'),
            public_path('projects/brochures'),
        ];

        foreach ($directories as $directory) {
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::latest()->paginate(10);
        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->ensureDirectoriesExist();
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'brochure' => 'nullable|mimes:pdf|max:10240',
            'location' => 'nullable|string|max:255',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'sqft' => 'nullable|numeric|min:0',
            'year_built' => 'nullable|integer|min:1800|max:' . (date('Y') + 1),
            'property_type' => 'nullable|string|max:100',
            'features_amenities' => 'nullable|array',
            'features_amenities.*' => 'string',
        ]);

        // Handle multiple image uploads
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $fileName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('projects/images'), $fileName);
                $imagePaths[] = 'projects/images/' . $fileName;
            }
        }

        // Handle brochure upload
        $brochurePath = null;
        if ($request->hasFile('brochure')) {
            $fileName = time() . '_' . uniqid() . '.' . $request->file('brochure')->getClientOriginalExtension();
            $request->file('brochure')->move(public_path('projects/brochures'), $fileName);
            $brochurePath = 'projects/brochures/' . $fileName;
        }

        try {
            Project::create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'images' => $imagePaths,
                'brochure' => $brochurePath,
                'is_featured' => $request->has('is_featured'),
                'is_completed' => $request->has('is_completed'),
                'is_ongoing' => $request->has('is_ongoing'),
                'location' => $validated['location'] ?? null,
                'features_amenities' => $request->input('features_amenities', []),
                'bedrooms' => $validated['bedrooms'] ?? null,
                'bathrooms' => $validated['bathrooms'] ?? null,
                'sqft' => $validated['sqft'] ?? null,
                'year_built' => $validated['year_built'] ?? null,
                'property_type' => $validated['property_type'] ?? null,
            ]);

            return redirect()->route('admin.projects.index')
                ->with('success', 'Project created successfully!');
        } catch (\Throwable $e) {
            \Log::error('Failed to create project', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Failed to create project: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        return view('admin.projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $this->ensureDirectoriesExist();
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'brochure' => 'nullable|mimes:pdf|max:10240',
            'location' => 'nullable|string|max:255',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'sqft' => 'nullable|numeric|min:0',
            'year_built' => 'nullable|integer|min:1800|max:' . (date('Y') + 1),
            'property_type' => 'nullable|string|max:100',
            'features_amenities' => 'nullable|array',
            'features_amenities.*' => 'string',
        ]);

        // Handle multiple image uploads
        $imagePaths = $project->images ?? [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $fileName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('projects/images'), $fileName);
                $imagePaths[] = 'projects/images/' . $fileName;
            }
        }

        // Handle brochure upload
        $brochurePath = $project->brochure;
        if ($request->hasFile('brochure')) {
            // Delete old brochure
            if ($project->brochure && file_exists(public_path($project->brochure))) {
                unlink(public_path($project->brochure));
            }
            $fileName = time() . '_' . uniqid() . '.' . $request->file('brochure')->getClientOriginalExtension();
            $request->file('brochure')->move(public_path('projects/brochures'), $fileName);
            $brochurePath = 'projects/brochures/' . $fileName;
        }

        try {
            $project->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'images' => $imagePaths,
                'brochure' => $brochurePath,
                'is_featured' => $request->has('is_featured'),
                'is_completed' => $request->has('is_completed'),
                'is_ongoing' => $request->has('is_ongoing'),
                'location' => $validated['location'] ?? null,
                'features_amenities' => $request->input('features_amenities', []),
                'bedrooms' => $validated['bedrooms'] ?? null,
                'bathrooms' => $validated['bathrooms'] ?? null,
                'sqft' => $validated['sqft'] ?? null,
                'year_built' => $validated['year_built'] ?? null,
                'property_type' => $validated['property_type'] ?? null,
            ]);

            return redirect()->route('admin.projects.index')
                ->with('success', 'Project updated successfully!');
        } catch (\Throwable $e) {
            \Log::error('Failed to update project', [
                'project_id' => $project->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Failed to update project: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        // Delete images
        if ($project->images) {
            foreach ($project->images as $image) {
                if (file_exists(public_path($image))) {
                    unlink(public_path($image));
                }
            }
        }

        // Delete brochure
        if ($project->brochure && file_exists(public_path($project->brochure))) {
            unlink(public_path($project->brochure));
        }

        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project deleted successfully!');
    }

    /**
     * Delete a specific image from a project
     */
    public function deleteImage(Request $request, Project $project)
    {
        $imageIndex = $request->input('image_index');
        $images = $project->images ?? [];

        if (isset($images[$imageIndex])) {
            // Delete file from public folder
            if (file_exists(public_path($images[$imageIndex]))) {
                unlink(public_path($images[$imageIndex]));
            }
            
            // Remove from array
            unset($images[$imageIndex]);
            $images = array_values($images); // Re-index array
            
            // Update project
            $project->update(['images' => $images]);
        }

        return back()->with('success', 'Image deleted successfully!');
    }
}
