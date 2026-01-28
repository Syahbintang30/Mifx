<?php

namespace App\Http\Controllers;

use App\Models\Research;
use Illuminate\Http\Request;

class ResearchController extends Controller
{
    // Public: Display research PDFs
    public function index()
    {
        $researches = Research::orderBy('sort_order')->get();
        return view('research.index', compact('researches'));
    }

    // Admin: Show list of researches
    public function admin_index()
    {
        $researches = Research::orderBy('sort_order')->paginate(10);
        return view('admin.research.index', compact('researches'));
    }

    // Admin: Show create form
    public function create()
    {
        return view('admin.research.create');
    }

    // Admin: Store new research
    public function store(Request $request)
    {
        \Log::info('=== Upload attempt started ===');
        
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'file' => 'required|file|mimes:pdf|max:2048', // 2MB max (PHP limit is 2MB)
                'badge' => 'nullable|string|max:50',
                'sort_order' => 'nullable|integer',
            ]);

            \Log::info('Validation passed');

            if (!$request->hasFile('file')) {
                \Log::error('No file in request');
                return back()->withErrors(['file' => 'No file provided'])->withInput();
            }

            $file = $request->file('file');
            
            \Log::info('File details', [
                'name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
                'is_valid' => $file->isValid(),
            ]);

            // Try simple store first
            $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            \Log::info('Attempting to store file', ['filename' => $filename]);
            
            $path = \Storage::disk('public')->putFileAs('research-pdfs', $file, $filename);
            
            \Log::info('File stored successfully', ['path' => $path]);

            $research = Research::create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'file_path' => $path,
                'badge' => $validated['badge'] ?? 'PDF',
                'sort_order' => $validated['sort_order'] ?? 0,
            ]);

            \Log::info('Research record created', ['id' => $research->id]);

            return redirect()->route('admin.research.index')->with('success', 'Research uploaded successfully!');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Exception in upload', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->withErrors(['file' => 'Error: ' . $e->getMessage()])->withInput();
        }
    }

    // Admin: Show edit form
    public function edit(Research $research)
    {
        return view('admin.research.edit', compact('research'));
    }

    // Admin: Update research
    public function update(Request $request, Research $research)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:2048', // 2MB max
            'badge' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer',
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'badge' => $validated['badge'] ?? $research->badge,
            'sort_order' => $validated['sort_order'] ?? $research->sort_order,
        ];

        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($research->file_path && \Storage::disk('public')->exists($research->file_path)) {
                \Storage::disk('public')->delete($research->file_path);
            }
            $file = $request->file('file');
            $data['file_path'] = $file->store('research-pdfs', 'public');
        }

        $research->update($data);

        return redirect()->route('admin.research.index')->with('success', 'Research updated successfully');
    }

    // Admin: Delete research
    public function destroy(Research $research)
    {
        if ($research->file_path && \Storage::disk('public')->exists($research->file_path)) {
            \Storage::disk('public')->delete($research->file_path);
        }
        $research->delete();

        return redirect()->route('admin.research.index')->with('success', 'Research deleted successfully');
    }
}
