<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\Document;

class DocumentFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'file_path',
        'file_type',
        'original_name',
        'category',
        'agreement_type',
        'sub_folder',
        'file_size'
    ];
    
    // Accessor: Check if file exists in storage
    public function getFileExistsAttribute()
    {
        if (!$this->file_path) {
            return false;
        }
        
        return Storage::disk('public')->exists($this->file_path);
    }
    
    // Accessor: Get URL safely
    public function getFileUrlAttribute()
    {
        if (!$this->file_path) {
            return null;
        }
        
        // We can't strictly check file_exists here for every call if performance matters, 
        // but for this specific issue, let's allow it or rely on the view to check file_exists property first.
        return asset('storage/' . $this->file_path);
    }

    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id');
    }

    public function getStandardFilenameAttribute()
    {
        $docName = \Illuminate\Support\Str::slug($this->document->nama_dokumen ?? 'unknown');
        // File Naming uses NIP, not No Arsip
        $nip = \Illuminate\Support\Str::slug($this->document->nip ?? 'na');
        
        $type = $this->category === 'agreement' ? ($this->agreement_type ?? 'generic') : 'other';
        $sub = $this->sub_folder ? $this->sub_folder : 'na'; // 'na' instead of 'general' to be clear if missing
        
        $ext = $this->file_type;

        // Format: nama_dokumen_p[1-5]_[newhire|rehire]_nip.extension
        return "{$docName}_{$sub}_{$type}_{$nip}.{$ext}";
    }

    public function isImage()
    {
        return in_array(strtolower($this->file_type), ['jpg', 'jpeg', 'png', 'gif']);
    }

    public function isPdf()
    {
        return strtolower($this->file_type) === 'pdf';
    }
    
    public function getFormattedFileSizeAttribute()
    {
        if (!$this->file_size) return '0 KB';
        
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($this->file_size, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
