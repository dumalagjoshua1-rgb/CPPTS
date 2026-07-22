<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class DocumentController extends Controller
{
    public function index(Project $project)
    {
        $this->authorize('view', $project);
        return response()->json([
            'documents' => $project->documents()->get(),
            'folderSettings' => $project->folderSettings()->get()
        ]);
    }

    public function store(Request $request, Project $project)
    {
        $this->authorize('view', $project); // Members can upload
        if ($project->status === 'archived') {
            return response()->json(['message' => 'Workspace is archived. Modifications are disabled.'], 403);
        }

        $request->validate([
            'file' => 'required|file|max:10240', // 10MB max
            'folder' => 'nullable|string|max:255',
        ]);

        if ($request->folder) {
            $isLocked = $project->folderSettings()
                ->where('folder_name', $request->folder)
                ->where('is_locked', true)
                ->exists();
            
            if ($isLocked) {
                return response()->json(['message' => 'This folder is locked. Uploads are disabled.'], 403);
            }
        }

        $file = $request->file('file');
        $path = $file->store('documents/' . $project->id);

        $doc = $project->documents()->create([
            'uploaded_by' => Auth::id(),
            'name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'file_type' => $file->getClientMimeType(), // Changed from getClientOriginalExtension()
            'folder' => $request->folder,
        ]);

        return response()->json($doc, 201);
    }

    public function download(Document $document)
    {
        $this->authorize('view', $document->project);

        if ($document->folder) {
            $isLocked = $document->project->folderSettings()
                ->where('folder_name', $document->folder)
                ->where('is_locked', true)
                ->exists();
            
            if ($isLocked) {
                abort(403, 'This folder is locked. Downloads are disabled.');
            }
        }

        return Storage::download($document->file_path, $document->name);
    }

    public function downloadAll(Project $project)
    {
        $this->authorize('view', $project);
        
        $documents = $project->documents;
        if ($documents->isEmpty()) {
            return back()->with('error', 'No documents to download.');
        }

        $zipFileName = 'project_' . $project->id . '_documents.zip';
        $zipPath = storage_path('app/temp/' . $zipFileName);

        // Ensure temp directory exists
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($documents as $doc) {
                if ($doc->folder) {
                    $isLocked = $project->folderSettings()
                        ->where('folder_name', $doc->folder)
                        ->where('is_locked', true)
                        ->exists();
                    if ($isLocked) continue;
                }

                if (Storage::exists($doc->file_path)) {
                    $zip->addFromString($doc->name, Storage::get($doc->file_path));
                }
            }
            $zip->close();
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    public function destroy(Document $document)
    {
        $this->authorize('view', $document->project); // Members can delete for now
        if ($document->project->status === 'archived') {
            abort(403, 'Workspace is archived. Modifications are disabled.');
        }

        if ($document->folder) {
            $isLocked = $document->project->folderSettings()
                ->where('folder_name', $document->folder)
                ->where('is_locked', true)
                ->exists();
            if ($isLocked) {
                abort(403, 'This folder is locked. Deletion is disabled.');
            }
        }

        Storage::delete($document->file_path);
        $document->delete();
        return response()->json(['message' => 'Deleted']); // Changed message
    }

    public function toggleFolderLock(Request $request, Project $project)
    {
        $this->authorize('view', $project); // You might want to restrict this to admins
        
        $request->validate([
            'folder' => 'required|string',
            'lock' => 'required|boolean'
        ]);

        $project->folderSettings()->updateOrCreate(
            ['folder_name' => $request->folder],
            ['is_locked' => $request->lock]
        );

        return response()->json(['message' => $request->lock ? 'Folder locked' : 'Folder unlocked']);
    }
}
