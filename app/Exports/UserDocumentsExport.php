<?php

namespace App\Exports;

use App\Models\Document;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserDocumentsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $userId;

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    public function collection()
    {
        return Document::where('user_id', $this->userId)->with('user')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Dokumen',
            'Deskripsi',
            'Tanggal Dokumen',
            'Tipe File',
            'Upload Oleh',
            'Tanggal Upload',
            'Tanggal Update'
        ];
    }

    public function map($document): array
    {
        return [
            $document->id,
            $document->nama_dokumen,
            $document->deskripsi,
            $document->tanggal_dokumen->format('d/m/Y'),
            strtoupper($document->file_type),
            $document->user->name,
            $document->created_at->format('d/m/Y H:i'),
            $document->updated_at->format('d/m/Y H:i')
        ];
    }
}