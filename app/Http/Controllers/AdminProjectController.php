<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $projects = Project::orderBy('id')->get();

        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->projectRules());

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('projects', 'project-images');
        }

        Project::create($validated);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project): View
    {
        return view('admin.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate($this->projectRules());

        if ($request->hasFile('image')) {
            $previousImage = $project->image;
            $validated['image'] = $request->file('image')->store('projects', 'project-images');
            $project->update($validated);

            $this->deleteUploadedImage($previousImage);
        } else {
            $project->update($validated);
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);

        $this->deleteUploadedImage($project->image);
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project berhasil dihapus.');
    }

    public function exportPdf()
    {
        $projects = Project::all();

        $pdf = Pdf::loadView('admin.projects.pdf', compact('projects'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-projects.pdf');
    }

    public function exportPdfById($id)
    {
        $project = Project::findOrFail($id);

        $pdf = Pdf::loadView('admin.projects.pdf_single', compact('project'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('project_' . $project->id . '.pdf');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function projectRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'teknologi' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'string', 'max:255'],
        ];
    }

    private function deleteUploadedImage(?string $imagePath): void
    {
        if ($imagePath !== null && str_starts_with($imagePath, 'projects/')) {
            Storage::disk('project-images')->delete($imagePath);
        }
    }
}
