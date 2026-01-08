<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_dokumen',
        'no_arsip',
        'nip',
        'no_dokumen',
        'deskripsi',
        'tanggal_dokumen',
        'file_path',
        'file_type',
        'original_name', // Ditambahkan
        'user_id'
    ];

    protected $casts = [
        'tanggal_dokumen' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function files()
    {
        return $this->hasMany(DocumentFile::class);
    }

    public function getFileUrlAttribute()
    {
        return asset('storage/' . $this->file_path);
    }

    public function isImage()
    {
        return in_array($this->file_type, ['jpg', 'jpeg', 'png', 'gif']);
    }

    public function isPdf()
    {
        return $this->file_type === 'pdf';
    }
    
    public function getFormattedTanggalDokumenAttribute()
    {
        return Carbon::parse($this->tanggal_dokumen)->format('d/m/Y');
    }
    
    public function getTanggalDokumenInputAttribute()
    {
        return Carbon::parse($this->tanggal_dokumen)->format('Y-m-d');
    }
    
    // Scope untuk search
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('nama_dokumen', 'like', "%{$search}%")
              ->orWhere('no_arsip', 'like', "%{$search}%")
              ->orWhere('nip', 'like', "%{$search}%")
              ->orWhere('no_dokumen', 'like', "%{$search}%")
              ->orWhere('deskripsi', 'like', "%{$search}%")
              ->orWhereHas('user', function($userQuery) use ($search) {
                  $userQuery->where('name', 'like', "%{$search}%");
              });
        });
    }
    
    // Get file size
    public function getFileSizeAttribute()
    {
        if (Storage::disk('public')->exists($this->file_path)) {
            $size = Storage::disk('public')->size($this->file_path);
            return $this->formatBytes($size);
        }
        return '0 KB';
    }
    
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
    // Get standard directory name for ZIP/Exports
    public function getStandardDirectoryNameAttribute()
    {
        // Must match format: nama_dokumen_newhire_p1_noarsip
        // We try to infer metadata from the LATEST agreement file to capture current state
        
        $docName = \Illuminate\Support\Str::slug($this->nama_dokumen);
        $arsip = \Illuminate\Support\Str::slug($this->no_arsip ?? 'na');
        
        // Use latest file to avoid "always p1" issue if p1 was uploaded first but p3 is relevant
        $agreementFile = $this->files->sortByDesc('created_at')->where('category', 'agreement')->first();
        
        if ($agreementFile) {
            $type = $agreementFile->agreement_type ?? 'generic';
            $sub = $agreementFile->sub_folder ?? 'na'; 
        } else {
            // Check other files if no agreement
            $otherFile = $this->files->sortByDesc('created_at')->first();
            $type = 'other';
            $sub = 'na';
            
            // If strictly following format, maybe use placeholders
        }
        
        return "{$docName}_{$type}_{$sub}_{$arsip}";
    }
}