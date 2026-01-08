<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\UpdateDocumentRequest;
use Illuminate\Http\Request;  // Ini yang penting!
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DocumentsExport;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DocumentController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Document::class, 'document');
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $filters = $request->only(['start_date', 'end_date', 'category', 'agreement_type', 'sort_by', 'sort_order']);
        
        // SEMUA user (baik super admin maupun user biasa) bisa melihat SEMUA dokumen
        $query = Document::with('user');
        
        // Apply Filters
        if ($search) {
             $query->search($search);
        }
        
        if (!empty($filters['start_date'])) {
            $query->whereDate('tanggal_dokumen', '>=', $filters['start_date']);
        }
        
        if (!empty($filters['end_date'])) {
            $query->whereDate('tanggal_dokumen', '<=', $filters['end_date']);
        }
        
        if (!empty($filters['category'])) {
            $category = $filters['category'] === 'Perjanjian' ? 'agreement' : 'other';
            $query->whereHas('files', function ($q) use ($category) {
                $q->where('category', $category);
            });
        }
        
        if (!empty($filters['agreement_type'])) {
            $query->whereHas('files', function ($q) use ($filters) {
                $q->where('agreement_type', $filters['agreement_type']);
            });
        }

        // Sort
        if (!empty($filters['sort_by']) && !empty($filters['sort_order'])) {
            if ($filters['sort_by'] === 'tanggal_dokumen') {
                $query->orderBy('tanggal_dokumen', $filters['sort_order']);
            } elseif ($filters['sort_by'] === 'created_at') {
                $query->orderBy('created_at', $filters['sort_order']);
            } else {
                $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->latest();
        }
        
        $documents = $query->paginate(10);
        
        return view('documents.index', compact('documents', 'search', 'filters'));
    }

    public function create()
    {
        // Authorization sudah dihandle oleh policy
        return view('documents.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Document::class);
        
        $validated = $request->validate([
            'nama_dokumen' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal_dokumen' => 'required|date',
            'category' => 'required|string',
            'agreement_type' => 'nullable|required_if:category,Perjanjian|string',
            'no_arsip' => 'nullable|string|max:100',
            'nip' => 'nullable|string|max:50',
            'no_dokumen' => 'nullable|string|max:100',
            'files_agreement' => 'nullable|array',
            'files_agreement.*' => 'nullable|array',
            'files_agreement.*.*' => 'file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB max
            'files_other' => 'nullable|array',
            'files_other.*' => 'file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);
        
        try {
            DB::beginTransaction();
            
            // Create Document Header
            // Using a placeholder or first file for mandatory 'file_path' column
            // We will update it after processing files if needed, or put a placeholder.
            // Since it is NOT NULL, we put a placeholder initially.
            $document = Document::create([
                'nama_dokumen' => $validated['nama_dokumen'],
                'no_arsip' => $validated['no_arsip'] ?? null,
                'nip' => $validated['nip'] ?? null,
                'no_dokumen' => $validated['no_dokumen'] ?? null,
                'deskripsi' => $validated['deskripsi'],
                'tanggal_dokumen' => $validated['tanggal_dokumen'],
                'file_path' => 'placeholder', // Will be updated
                'file_type' => 'multi',       // Marker type
                'original_name' => 'Multi-files',
                'user_id' => Auth::id()
            ]);
            
            $filesProcessed = 0;
            $mainFilePath = null;
            $mainFileType = null;
            
            // 1. Process Agreement Files
            if ($request->has('files_agreement') && $validated['category'] === 'Perjanjian') {
                $agreementType = $validated['agreement_type']; // new_hire or rehire
                $subFolders = ['p1', 'p2', 'p3', 'p4', 'p5'];
                
                foreach ($subFolders as $subFolder) {
                    if (isset($request->files_agreement[$subFolder])) {
                        foreach ($request->files_agreement[$subFolder] as $index => $file) {
                            $extension = $file->getClientOriginalExtension();
                            $cleanName = Str::slug($validated['nama_dokumen']);
                            $cleanArsip = Str::slug($validated['no_arsip'] ?? 'na');
                            
                            // Naming format: nama_dokumen_rehire_p2_noarsip_index.ext
                            $newFileName = "{$cleanName}_{$agreementType}_{$subFolder}_{$cleanArsip}_{$index}." . $extension;
                            
                            // Storage path: documents/{id}/agreement/{type}/{subfolder}/
                            $storagePath = "documents/{$document->id}/agreement/{$agreementType}/{$subFolder}";
                            $path = $file->storeAs($storagePath, $newFileName, 'public');
                            
                            // Save to document_files
                            $document->files()->create([
                                'file_path' => $path,
                                'file_type' => $extension,
                                'original_name' => $file->getClientOriginalName(),
                                'category' => 'agreement',
                                'agreement_type' => $agreementType,
                                'sub_folder' => $subFolder,
                                'file_size' => $file->getSize()
                            ]);
                            
                            if (!$mainFilePath) {
                                $mainFilePath = $path;
                                $mainFileType = $extension;
                            }
                            $filesProcessed++;
                        }
                    }
                }
            }
            
            // 2. Process Other Files
            if ($request->hasFile('files_other')) {
                foreach ($request->file('files_other') as $index => $file) {
                    $extension = $file->getClientOriginalExtension();
                    $fileName = time() . '_' . $index . '_' . Str::slug($file->getClientOriginalName()) . '.' . $extension;
                    $storagePath = "documents/{$document->id}/other";
                    $path = $file->storeAs($storagePath, $fileName, 'public');
                    
                    $document->files()->create([
                        'file_path' => $path,
                        'file_type' => $extension,
                        'original_name' => $file->getClientOriginalName(),
                        'category' => 'other',
                        'file_size' => $file->getSize()
                    ]);
                    
                    if (!$mainFilePath) {
                        $mainFilePath = $path;
                        $mainFileType = $extension;
                    }
                    $filesProcessed++;
                }
            }
            
            // Check if any file was uploaded
            if ($filesProcessed === 0) {
                 // If no files, we might want to fail or allow metadata only ? 
                 // The prompt implies upload is the main feature. 
                 // However, validation says 'nullable' arrays.
                 // Let's create a dummy file if needed or throw error.
                 // For now, if no file, we keep placeholder.
            } else {
                // Update parent document with the first file's info so existing generic views still work partially
                $document->update([
                    'file_path' => $mainFilePath,
                    'file_type' => $mainFileType
                ]);
            }

            DB::commit();
            
            return redirect()->route('documents.index')
                ->with('success', 'Dokumen berhasil disimpan dengan ' . $filesProcessed . ' file.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            // Cleanup folders if created? (Complex to do here, usually skip)
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan dokumen: ' . $e->getMessage());
        }
    }

    public function show(Document $document)
    {
        // Authorization sudah dihandle oleh policy via authorizeResource
        return view('documents.show', compact('document'));
    }

    public function edit(Document $document)
    {
        // Authorization sudah dihandle oleh policy via authorizeResource
        return view('documents.edit', compact('document'));
    }

    public function update(UpdateDocumentRequest $request, Document $document)
    {
        // Authorization sudah dihandle oleh policy via authorizeResource
        
        $validated = $request->validated();
        
        try {
            DB::beginTransaction();
            
            // Update data dokumen
            $document->update([
                'nama_dokumen' => $validated['nama_dokumen'],
                'no_arsip' => $validated['no_arsip'] ?? null,
                'nip' => $validated['nip'] ?? null,
                'no_dokumen' => $validated['no_dokumen'] ?? null,
                'deskripsi' => $validated['deskripsi'],
                'tanggal_dokumen' => $validated['tanggal_dokumen'],
                // Don't update file_path header here, we keep it as is or update if we really want to track "latest"
            ]);
            
            $filesProcessed = 0;
            
            // 1. Process Agreement Files (New Uploads)
            if ($request->has('files_agreement') && $validated['category'] === 'Perjanjian') {
                $agreementType = $validated['agreement_type']; // new_hire or rehire
                $subFolders = ['p1', 'p2', 'p3', 'p4', 'p5'];
                
                foreach ($subFolders as $subFolder) {
                    if (isset($request->files_agreement[$subFolder])) {
                        foreach ($request->files_agreement[$subFolder] as $index => $file) {
                            $extension = $file->getClientOriginalExtension();
                            $cleanName = Str::slug($validated['nama_dokumen']);
                            $cleanArsip = Str::slug($validated['no_arsip'] ?? 'na');
                            
                            $newFileName = "{$cleanName}_{$agreementType}_{$subFolder}_{$cleanArsip}_{$index}_" . time() . "." . $extension;
                            
                            $storagePath = "documents/{$document->id}/agreement/{$agreementType}/{$subFolder}";
                            $path = $file->storeAs($storagePath, $newFileName, 'public');
                            
                            $document->files()->create([
                                'file_path' => $path,
                                'file_type' => $extension,
                                'original_name' => $file->getClientOriginalName(),
                                'category' => 'agreement',
                                'agreement_type' => $agreementType,
                                'sub_folder' => $subFolder,
                                'file_size' => $file->getSize()
                            ]);
                            
                            // If parent file_path is placeholder, update it?
                            if ($document->file_path === 'placeholder' || empty($document->file_path)) {
                                $document->update([
                                    'file_path' => $path,
                                    'file_type' => $extension,
                                    'original_name' => $file->getClientOriginalName()
                                ]);
                            }
                            $filesProcessed++;
                        }
                    }
                }
            }
            
            // 2. Process Other Files (New Uploads)
            if ($request->hasFile('files_other')) {
                foreach ($request->file('files_other') as $index => $file) {
                    $extension = $file->getClientOriginalExtension();
                    $fileName = time() . '_' . $index . '_' . Str::slug($file->getClientOriginalName()) . '.' . $extension;
                    $storagePath = "documents/{$document->id}/other";
                    $path = $file->storeAs($storagePath, $fileName, 'public');
                    
                    $document->files()->create([
                        'file_path' => $path,
                        'file_type' => $extension,
                        'original_name' => $file->getClientOriginalName(),
                        'category' => 'other',
                        'file_size' => $file->getSize()
                    ]);
                    
                    if ($document->file_path === 'placeholder' || empty($document->file_path)) {
                        $document->update([
                            'file_path' => $path,
                            'file_type' => $extension,
                            'original_name' => $file->getClientOriginalName()
                        ]);
                    }
                    $filesProcessed++;
                }
            }
            
            DB::commit();
            
            return redirect()->route('documents.index')
                ->with('success', 'Dokumen berhasil diupdate.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan update: ' . $e->getMessage());
        }
    }

    public function destroy(Document $document)
    {
        // Authorization sudah dihandle oleh policy via authorizeResource
        
        // Delete all physical files
        Storage::disk('public')->deleteDirectory('documents/' . $document->id);
        
        // Delete records (cascade should handle it if set, but good to be explicit or let DB handle)
        // Since we didn't set cascade in migration explicitly in previous turn (assumed), 
        // let's manually delete if needed, or rely on model boot.
        // Assuming simple delete for now.
        $document->files()->delete();
        $document->delete();
        
        return redirect()->route('documents.index')
            ->with('success', 'Dokumen berhasil dihapus.');
    }
    
    public function destroyFile($id)
    {
        $file = \App\Models\DocumentFile::findOrFail($id);
        $this->authorize('update', $file->document);
        
        try {
            if (Storage::disk('public')->exists($file->file_path)) {
                Storage::disk('public')->delete($file->file_path);
            }
            
            $file->delete();
            
            return response()->json(['success' => true, 'message' => 'File berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus file'], 500);
        }
    }

    // Custom methods (tidak dihandle oleh authorizeResource)
    public function viewFile(Document $document)
    {
        // Authorization manual untuk custom method
        $this->authorize('view', $document);
        
        if ($document->isPdf()) {
            return response()->file(storage_path('app/public/' . $document->file_path));
        } else {
            return view('documents.view', compact('document'));
        }
    }

    public function downloadFile(Document $document)
    {
        // Authorization manual untuk custom method
        $this->authorize('view', $document);
        
        $filePath = storage_path('app/public/' . $document->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'Physical file not found');
        }

        // Get MIME type explicitly
        // default to octet-stream if unknown
        $mime = mime_content_type($filePath) ?: 'application/octet-stream';

        $customFileName = $document->nama_dokumen . '.' . $document->file_type;
        $headers = [
            'Content-Type' => $mime,
        ];

        return response()->download($filePath, $customFileName, $headers);
    }

    public function downloadZip(Document $document)
    {
        $this->authorize('view', $document);
        
        // 1. ZIP Filename: nama_dokumen_noarsip.zip
        // Gunakan underscore sebagai separator
        $docName = Str::slug($document->nama_dokumen, '_');
        $noArsip = $document->no_arsip ? Str::slug($document->no_arsip, '_') : 'no-arsip';
        
        $zipFileName = "{$docName}_{$noArsip}.zip";
        $zipPath = storage_path('app/public/temp/' . $zipFileName);
        
        if (!file_exists(dirname($zipPath))) {
            mkdir(dirname($zipPath), 0755, true);
        }
        
        $zip = new \ZipArchive;
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            foreach ($document->files as $file) {
                // Gunakan helper untuk menentukan path internal ZIP sesuai aturan
                $this->addFileToZip($zip, $file);
            }
            $zip->close();
        }
        
        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    public function viewDocumentFile($id)
    {
        // Eager load document to ensure relationship exists
        $documentFile = \App\Models\DocumentFile::with('document')->findOrFail($id);
        
        // Ensure document relation is valid
        if (!$documentFile->document) {
            abort(404, 'Document not found for this file');
        }

        // Authorize action on the Parent Document
        $this->authorize('view', $documentFile->document);
        
        $filePath = storage_path('app/public/' . $documentFile->file_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'Physical file not found');
        }

        // Return file directly with correct headers (handled by Laravel)
        return response()->file($filePath);
    }

    public function downloadDocumentFile($id)
    {
        $documentFile = \App\Models\DocumentFile::with('document')->findOrFail($id);
        
        if (!$documentFile->document) {
            abort(404, 'Document not found');
        }

        $this->authorize('view', $documentFile->document);
        
        $filePath = storage_path('app/public/' . $documentFile->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'Physical file not found');
        }

        // Explicitly get MIME
        $mime = mime_content_type($filePath) ?: 'application/octet-stream';
        
        $headers = [
            'Content-Type' => $mime,
        ];

        // Use response()->download to force attachment and correct filename
        return response()->download($filePath, $documentFile->original_name, $headers);
    }

    public function downloadAllZip(Request $request)
    {
        $query = Document::with('files');
        $this->applyFilters($query, $request);

        $documents = $query->get();
        
        if ($documents->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada dokumen untuk di-download.');
        }
        
        if ($documents->count() === 1) {
            return $this->downloadZip($documents->first());
        }

        // BULK DOWNLOAD (> 1 Doc)
        $zipName = 'All_Documents_' . date('Ymd_His') . '.zip';
        $zipPath = storage_path('app/public/temp/' . $zipName);
        
        if (!file_exists(dirname($zipPath))) {
            mkdir(dirname($zipPath), 0755, true);
        }

        $zip = new \ZipArchive;
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            foreach ($documents as $doc) {
                // Folder Root per Dokumen: nama_dokumen_noarsip
                $docName = Str::slug($doc->nama_dokumen, '_');
                $noArsip = $doc->no_arsip ? Str::slug($doc->no_arsip, '_') : 'no-arsip';
                $rootFolder = "{$docName}_{$noArsip}";
                
                foreach ($doc->files as $file) {
                    $this->addFileToZip($zip, $file, $rootFolder);
                }
            }
            $zip->close();
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
    
    /**
     * Helper untuk insert file ke ZIP dengan struktur folder yang BENAR.
     * 
     * Struktur Wajib:
     * - File Perjanjian / {Agreement Type} / {Sub Folder} / {Original Name}
     * - File Lainnya / {Original Name}
     * 
     * @param \ZipArchive $zip
     * @param \App\Models\DocumentFile $file
     * @param string|null $rootFolder Optional prefix folder (untuk bulk download)
     */
    private function addFileToZip(\ZipArchive $zip, $file, $rootFolder = null)
    {
        $realPath = storage_path('app/public/' . $file->file_path);
        
        if (!file_exists($realPath)) {
            return;
        }

        // Tentukan Folder Structure
        if ($file->category === 'agreement') {
            // Format Title Case untuk Folder: "New Hire", "Rehire"
            // Asumsi value di db: 'new_hire', 'rehire' atau 'new-hire'. Kita normalisasi replace _/- jadi spasi lalu Title Case.
            $rawType = $file->agreement_type ?? 'Other';
            $typeClean = ucwords(str_replace(['_', '-'], ' ', $rawType));
            
            // Sub Folder upper case: P1, P2...
            $subFolderClean = strtoupper($file->sub_folder ?? 'Lainnya');
            
            $internalPath = "File Perjanjian/{$typeClean}/{$subFolderClean}/" . $file->original_name;
        } else {
            $internalPath = "File Lainnya/" . $file->original_name;
        }

        // Jika ada root folder (bulk download), prepend
        if ($rootFolder) {
            $internalPath = $rootFolder . '/' . $internalPath;
        }

        $zip->addFile($realPath, $internalPath);
    }

    /**
     * Shared filter logic
     */
    private function applyFilters($query, Request $request)
    {
        if ($request->filled('search')) {
             $query->search($request->search);
        }
        
        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_dokumen', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_dokumen', '<=', $request->end_date);
        }
        
        if ($request->filled('category')) {
            $category = $request->category === 'Perjanjian' ? 'agreement' : 'other';
            $query->whereHas('files', function ($q) use ($category) {
                $q->where('category', $category);
            });
        }
        
        if ($request->filled('agreement_type')) {
            $query->whereHas('files', function ($q) use ($request) {
                $q->where('agreement_type', $request->agreement_type);
            });
        }
    }

    public function exportExcel(Request $request)
    {
        // Capture all filters from request
        $filters = $request->all();
        
        // Query to gauge content for Naming
        $query = Document::query();
        $this->applyFilters($query, $request);
        
        // Ambil data dokumen utama dari hasil filter index
        // Prioritaskan hasil pertama untuk nama jika konsisten, atau gunakan 'All'
        $count = $query->count();
        
        if ($count === 0) {
            $filename = 'data_dokumen_kosong.xlsx';
        } else {
            // Ambil sample data (misal 100 pertama) untuk cek konsistensi nama?
            // Prompt: "Ambil data dokumen utama dari hasil filter index: nama_dokumen, no_arsip"
            // Strategi: Ambil distinct nama & arsip. 
            // - Jika count distinct == 1 -> Pakai nama itu.
            // - Jika > 1 -> Pakai 'data-dokumen'.
            
            $distinctNames = $query->pluck('nama_dokumen')->unique();
            $distinctArsip = $query->pluck('no_arsip')->unique();
            
            // 1. Nama Dokumen
            if ($distinctNames->count() === 1) {
                // Ganti dash default dengan underscore
                $docName = Str::slug($distinctNames->first(), '_');
            } else {
                // Jika user search, mungkin maksudnya itu?
                if ($request->filled('search')) {
                    $docName = Str::slug($request->search, '_');
                } else {
                    $docName = 'data_dokumen';
                }
            }
            
            // 2. No Arsip
            if ($distinctArsip->count() === 1) {
                $rawArsip = $distinctArsip->first();
                $noArsip = $rawArsip ? Str::slug($rawArsip, '_') : 'no-arsip';
            } else {
                $noArsip = 'all_dokumen'; // Representasi 'mixed'
            }
            
            // 3. Agreement Type
            // Jika filter agreement_type aktif -> gunakan itu
            // Jika tidak, cek apakah data filtered hanya punya 1 tipe?
            if ($request->filled('agreement_type')) {
                $type = $request->agreement_type; // 'new_hire' or 'rehire' usually
            } else {
                // Cek data di DB via relation is heavy? 
                // Cukup gunakan 'all' sesuai instruksi "Jika agreement_type kosong -> gunakan all"
                $type = 'all'; 
            }
            
            // Normalisasi Type (lowercase, no space, underscore)
            $typeSlug = Str::slug($type, '_');
            
            $filename = "{$docName}_{$noArsip}_{$typeSlug}.xlsx";
        }

        return Excel::download(new DocumentsExport($filters), $filename);
    }
}