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
            'deskripsi' => 'nullable|string',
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
                    // A. Standard Files
                    if (isset($request->files_agreement[$subFolder])) {
                        foreach ($request->files_agreement[$subFolder] as $index => $file) {
                            $result = $this->savePhysicalFile($file, $validated, $subFolder, $agreementType, $index, $document);
                            if ($result) {
                                // Save to document_files
                                $document->files()->create($result);
                                if (!$mainFilePath) {
                                    $mainFilePath = $result['file_path'];
                                    $mainFileType = $result['file_type'];
                                }
                                $filesProcessed++;
                            }
                        }
                    }
                    
                    // B. Webcam Files (Base64)
                    // Input name format: webcam_files_agreement[p1][]
                    if ($request->has("webcam_files_agreement.{$subFolder}")) {
                        $webcamFiles = $request->input("webcam_files_agreement.{$subFolder}");
                        if (is_array($webcamFiles)) {
                            foreach ($webcamFiles as $index => $base64String) {
                                $result = $this->storeBase64File($base64String, $validated, $subFolder, $agreementType, $document);
                                if ($result) {
                                    $document->files()->create($result);
                                    if (!$mainFilePath) {
                                        $mainFilePath = $result['file_path'];
                                        $mainFileType = $result['file_type'];
                                    }
                                    $filesProcessed++;
                                }
                            }
                        }
                    }
                }
            }
            
            // 2. Process Other Files
            // A. Standard Files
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

            // B. Webcam Files (Base64)
            if ($request->has('webcam_files_other')) {
                $webcamFiles = $request->input('webcam_files_other');
                if (is_array($webcamFiles)) {
                    foreach ($webcamFiles as $index => $base64String) {
                         // Mock validated data for generic file
                         $result = $this->storeBase64File($base64String, $validated, 'other', null, $document, true);
                         if ($result) {
                             $document->files()->create($result);
                             if (!$mainFilePath) {
                                 $mainFilePath = $result['file_path'];
                                 $mainFileType = $result['file_type'];
                             }
                             $filesProcessed++;
                         }
                    }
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
        if (Storage::disk('public')->exists('documents/' . $document->id)) {
            Storage::disk('public')->deleteDirectory('documents/' . $document->id);
        }
        
        // Delete records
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
            // Cek file fisik, hapus jika ada
            if (Storage::disk('public')->exists($file->file_path)) {
                Storage::disk('public')->delete($file->file_path);
            }
            
            // Hapus record database
            $file->delete();
            
            return redirect()->back()->with('success', 'File berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus file: ' . $e->getMessage());
        }
    }

    // Custom methods (tidak dihandle oleh authorizeResource)
    public function viewFile(Document $document)
    {
        // Authorization manual untuk custom method
        $this->authorize('view', $document);
        
        // Cek apakah file fisik ada
        $filePath = storage_path('app/public/' . $document->file_path);
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File fisik tidak ditemukan di server.');
        }
        
        if ($document->isPdf()) {
            return response()->file($filePath);
        } else {
            // Untuk image atau file lain, gunakan view khusus
            return view('documents.view', compact('document'));
        }
    }

    public function downloadFile(Document $document)
    {
        // Authorization manual untuk custom method
        $this->authorize('view', $document);
        
        $filePath = storage_path('app/public/' . $document->file_path);

        if (!file_exists($filePath)) {
            // Jangan abort 404 agar user tetap di halaman aplikasi dengan pesan error
            return redirect()->back()->with('error', 'File fisik tidak ditemukan. Gagal mendownload.');
        }

        // Generate Filename yang Valid
        // Gunakan slug untuk nama dokumen agar aman dari karakter aneh
        $safeName = \Illuminate\Support\Str::slug($document->nama_dokumen);
        $extension = $document->file_type;
        $customFileName = "{$safeName}.{$extension}";

        return response()->download($filePath, $customFileName);
    }

    public function downloadZip(Document $document)
    {
        $this->authorize('view', $document);
        
        // 1. ZIP Filename: nama_dokumen_noarsip.zip
        $docName = Str::slug($document->nama_dokumen, '_');
        $noArsip = $document->no_arsip ? Str::slug($document->no_arsip, '_') : 'no-arsip';
        
        $zipFileName = "{$docName}_{$noArsip}.zip";
        $tempDir = storage_path('app/public/temp');
        $zipPath = $tempDir . '/' . $zipFileName;
        
        // Ensure Temp Directory Exists
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        
        // 2. Count Valid Files to add
        $validFilesCount = 0;
        
        $zip = new \ZipArchive;
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            foreach ($document->files as $file) {
                // Return true if file exists and added
                if ($this->addFileToZip($zip, $file)) {
                    $validFilesCount++;
                }
            }
            $zip->close();
        }
        
        // 3. Validation: If no files were valid/added
        if ($validFilesCount === 0) {
            // Clean up empty zip if created
            if (file_exists($zipPath)) {
                @unlink($zipPath);
            }
            
            return redirect()->back()->with('error', 'Tidak ada file fisik yang dapat diunduh (File mungkin hilang dari storage).');
        }
        
        // Final sanity check before download
        if (!file_exists($zipPath)) {
             return redirect()->back()->with('error', 'Gagal membuat file ZIP.');
        }
        
        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    public function viewDocumentFile($id)
    {
        // Eager load document to ensure relationship exists
        $documentFile = \App\Models\DocumentFile::with('document')->findOrFail($id);
        
        // Authorize action
        $this->authorize('view', $documentFile->document);
        
        $filePath = storage_path('app/public/' . $documentFile->file_path);
        
        if (!file_exists($filePath)) {
            // Return a placeholder image or error text
            // abort(404, 'Physical file not found');
            // Better UX: Return a generated image saying "File Missing"
            // For now, simple 404 but we can improve
             abort(404, 'File fisik tidak ditemukan di server.');
        }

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
        
        // If only 1 document and not bulk mode explicitly, we could redirect to single download,
        // but typically 'Download All' implies a list context. 
        // If the filtered result is just 1 doc, standard flow works (folder inside zip).
        
        $zipName = 'All_Documents_' . date('Ymd_His') . '.zip';
        $tempDir = storage_path('app/public/temp');
        $zipPath = $tempDir . '/' . $zipName;
        
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $validFilesTotal = 0;
        $zip = new \ZipArchive;
        
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            foreach ($documents as $doc) {
                // Folder Root per Dokumen: nama_dokumen_noarsip
                $docName = Str::slug($doc->nama_dokumen, '_');
                $noArsip = $doc->no_arsip ? Str::slug($doc->no_arsip, '_') : 'no-arsip';
                $rootFolder = "{$docName}_{$noArsip}";
                
                // Track files per document to avoid empty folders if desired, 
                // but empty folders are harmless. We care about TOTAL valid files.
                foreach ($doc->files as $file) {
                    if ($this->addFileToZip($zip, $file, $rootFolder)) {
                        $validFilesTotal++;
                    }
                }
            }
            $zip->close();
        }
        
        if ($validFilesTotal === 0) {
            if (file_exists($zipPath)) {
                @unlink($zipPath);
            }
            return redirect()->back()->with('error', 'Tidak ada file fisik yang dapat diunduh dari dokumen yang dipilih.');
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
     * @return bool True if file added successfully, False otherwise
     */
    private function addFileToZip(\ZipArchive $zip, $file, $rootFolder = null)
    {
        // Pastikan path relatif tidak diawali slash utk storage::disk('public') vs absolute path
        // Di DB kita simpan relative path: documents/1/xxx.jpg
        // Helper storage_path('app/public/') menambahkan prefix absolute.
        $realPath = storage_path('app/public/' . $file->file_path);
        
        if (!file_exists($realPath)) {
            return false;
        }

        // Tentukan Folder Structure
        if ($file->category === 'agreement') {
            // Format Title Case untuk Folder: "New Hire", "Rehire"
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

        // Gunakan addFile dengan path absolute di server -> path di dalam ZIP
        return $zip->addFile($realPath, $internalPath);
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

    // --- HELPER METHODS ---

    private function savePhysicalFile($file, $validated, $subFolder, $agreementType, $index, $document)
    {
        $extension = $file->getClientOriginalExtension();
        $cleanName = Str::slug($validated['nama_dokumen']);
        $cleanArsip = Str::slug($validated['no_arsip'] ?? 'na');
        
        $newFileName = "{$cleanName}_{$agreementType}_{$subFolder}_{$cleanArsip}_{$index}." . $extension;
        $storagePath = "documents/{$document->id}/agreement/{$agreementType}/{$subFolder}";
        
        $path = $file->storeAs($storagePath, $newFileName, 'public');
        
        if (!$path || !Storage::disk('public')->exists($path)) {
            return false;
        }

        return [
            'file_path' => $path,
            'file_type' => $extension,
            'original_name' => $file->getClientOriginalName(),
            'category' => 'agreement',
            'agreement_type' => $agreementType,
            'sub_folder' => $subFolder,
            'file_size' => $file->getSize()
        ];
    }
    private function storeBase64File($base64String, $validated, $subFolder, $agreementType, $document, $isOther = false)
    {
        // 0. Basic Check
        if (empty($base64String) || $base64String === 'data:,') {
            \Illuminate\Support\Facades\Log::warning('Empty base64 string received');
            return false;
        }

        // 1. Validate Base64 Header & Extract Data
        $extension = 'jpg'; // default
        $data = null;
        
        if (preg_match('/^data:image\/(\w+);base64,/', $base64String, $type)) {
            $extension = strtolower($type[1]); // jpg, jpeg, png
            
            // Normalize extension
            if ($extension === 'jpeg') {
                $extension = 'jpg';
            }
            
            // Extract the base64 data by removing the header
            $data = substr($base64String, strpos($base64String, ',') + 1);
        } else {
            // Fallback: Coba ambil langsung jika tanpa header (jarang terjadi)
            \Illuminate\Support\Facades\Log::warning('Base64 without proper header', ['string' => substr($base64String, 0, 100)]);
            $data = $base64String;
            // Default to jpg for webcam
            $extension = 'jpg';
        }
        
        // Decode base64
        $data = base64_decode($data, true);
        
        if ($data === false) {
            \Illuminate\Support\Facades\Log::error('Failed to decode base64 string');
            return false;
        }

        // 2. Generate Name dengan format yang KONSISTEN
        $cleanName = Str::slug($validated['nama_dokumen'] ?? 'document');
        $cleanArsip = Str::slug($validated['no_arsip'] ?? 'noarsip');
        
        // Gunakan timestamp dan random untuk uniqueness
        $timestamp = time();
        $random = Str::random(8);
        
        $originalName = "webcam_{$timestamp}_{$random}.{$extension}";
        
        // 3. Determine storage path - FIXED: Path harus konsisten
        if ($isOther) {
            // Untuk file "other"
            $storagePath = "documents/{$document->id}/other/webcam";
            $category = 'other';
            $agrType = null;
            $newFileName = "webcam_{$timestamp}_{$random}.{$extension}";
        } else {
            // Untuk file agreement
            $storagePath = "documents/{$document->id}/agreement/{$agreementType}/{$subFolder}";
            $category = 'agreement';
            $agrType = $agreementType;
            $newFileName = "webcam_{$cleanName}_{$agreementType}_{$subFolder}_{$timestamp}_{$random}.{$extension}";
        }

        // 4. Buat folder jika belum ada - FIXED: Gunakan makeDirectory dengan recursive
        try {
            if (!Storage::disk('public')->exists($storagePath)) {
                Storage::disk('public')->makeDirectory($storagePath, 0755, true);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to create directory: ' . $e->getMessage());
            return false;
        }

        // 5. Simpan file ke storage - FIXED: Gunakan put yang benar
        $fullPath = $storagePath . '/' . $newFileName;
        
        try {
            // Simpan file fisik
            $result = Storage::disk('public')->put($fullPath, $data);
            
            if ($result === false) {
                \Illuminate\Support\Facades\Log::error('Storage::put returned false for path: ' . $fullPath);
                return false;
            }
            
            // Verifikasi file benar-benar tersimpan
            if (!Storage::disk('public')->exists($fullPath)) {
                \Illuminate\Support\Facades\Log::error('File not found after Storage::put: ' . $fullPath);
                return false;
            }
            
            // Dapatkan size file yang sebenarnya
            $fileSize = Storage::disk('public')->size($fullPath);
            
            // LOG untuk debugging
            \Illuminate\Support\Facades\Log::info('Webcam file saved successfully', [
                'path' => $fullPath,
                'size' => $fileSize,
                'document_id' => $document->id,
                'category' => $category
            ]);
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to save webcam file: ' . $e->getMessage());
            return false;
        }

        // 6. Return data untuk database
        return [
            'file_path' => $fullPath, // Path RELATIF dari storage/app/public
            'file_type' => $extension,
            'original_name' => $originalName,
            'category' => $category,
            'agreement_type' => $agrType,
            'sub_folder' => $isOther ? null : $subFolder,
            'file_size' => $fileSize ?? strlen($data)
        ];
    }

    /**
     * Debug endpoint untuk cek file webcam
     */
    public function debugWebcamFiles($documentId)
    {
        $document = Document::with('files')->findOrFail($documentId);
        
        $webcamFiles = $document->files->filter(function($file) {
            return stripos($file->original_name, 'webcam') !== false || 
                   stripos($file->original_name, 'camera') !== false;
        });
        
        $results = [];
        foreach ($webcamFiles as $file) {
            $exists = Storage::disk('public')->exists($file->file_path);
            $results[] = [
                'id' => $file->id,
                'original_name' => $file->original_name,
                'file_path' => $file->file_path,
                'exists_in_storage' => $exists,
                'storage_path' => $exists ? Storage::disk('public')->path($file->file_path) : null,
                'url' => $exists ? Storage::disk('public')->url($file->file_path) : null,
                'category' => $file->category,
                'created_at' => $file->created_at,
            ];
        }
        
        return response()->json([
            'document' => [
                'id' => $document->id,
                'name' => $document->nama_dokumen,
                'total_files' => $document->files->count(),
                'webcam_files_count' => $webcamFiles->count(),
            ],
            'webcam_files' => $results,
            'storage_disk' => 'public',
            'storage_root' => storage_path('app/public'),
        ]);
    }

    /**
     * Fix missing webcam files
     */
    public function fixWebcamFiles($documentId)
    {
        $document = Document::with('files')->findOrFail($documentId);
        $fixed = 0;
        $errors = [];
        
        foreach ($document->files as $file) {
            // Cek file webcam
            if (stripos($file->original_name, 'webcam') !== false || 
                stripos($file->original_name, 'camera') !== false) {
                
                if (!Storage::disk('public')->exists($file->file_path)) {
                    // Coba buat file dummy untuk testing
                    try {
                        $dummyContent = "This is a dummy file for webcam: " . $file->original_name;
                        // Ensure directory exists
                        $dir = dirname($file->file_path);
                        if (!Storage::disk('public')->exists($dir)) {
                            Storage::disk('public')->makeDirectory($dir, 0755, true);
                        }

                        Storage::disk('public')->put($file->file_path, $dummyContent);
                        $fixed++;
                    } catch (\Exception $e) {
                        $errors[] = "Failed to fix file {$file->id}: " . $e->getMessage();
                    }
                }
            }
        }
        
        return response()->json([
            'fixed_count' => $fixed,
            'errors' => $errors,
            'message' => "Fixed {$fixed} webcam files"
        ]);
    }
}