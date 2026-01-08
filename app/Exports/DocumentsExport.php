<?php

namespace App\Exports;

use App\Models\Document;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class DocumentsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Document::with('user');

        // Filter: Search (Global)
        if (!empty($this->filters['search'])) {
            $query->search($this->filters['search']);
        }

        // Filter: Tanggal Dokumen (Start Date)
        if (!empty($this->filters['start_date'])) {
            $query->whereDate('tanggal_dokumen', '>=', $this->filters['start_date']);
        }

        // Filter: Tanggal Dokumen (End Date)
        if (!empty($this->filters['end_date'])) {
            $query->whereDate('tanggal_dokumen', '<=', $this->filters['end_date']);
        }

        // Filter: Category / Tipe Dokumen (via relation)
        // Values: 'Perjanjian', 'Lainnya' mapping to 'agreement', 'other' in DB files
        if (!empty($this->filters['category'])) {
            $category = $this->filters['category'] === 'Perjanjian' ? 'agreement' : 'other';
            $query->whereHas('files', function ($q) use ($category) {
                $q->where('category', $category);
            });
        }

        // Filter: Agreement Type (New Hire / Rehire) - Only if category is Perjanjian or generic
        if (!empty($this->filters['agreement_type'])) {
            $query->whereHas('files', function ($q) {
                $q->where('agreement_type', $this->filters['agreement_type']);
            });
        }

        // Sort
        if (!empty($this->filters['sort_by']) && !empty($this->filters['sort_order'])) {
            if ($this->filters['sort_by'] === 'tanggal_dokumen') {
                $query->orderBy('tanggal_dokumen', $this->filters['sort_order']);
            } elseif ($this->filters['sort_by'] === 'created_at') {
                $query->orderBy('created_at', $this->filters['sort_order']);
            } else {
                $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->latest();
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'NO',
            'NAMA DOKUMEN',
            'DESKRIPSI',
            'TANGGAL DOKUMEN',
            'TIPE FILE',
            'PEMILIK DOKUMEN',
            'TANGGAL UPLOAD',
            'TERAKHIR DIUPDATE'
        ];
    }

    public function map($document): array
    {
        // Format tanggal dengan Carbon
        $tanggalDokumen = $document->tanggal_dokumen 
            ? Carbon::parse($document->tanggal_dokumen)->format('d/m/Y')
            : '-';
        
        $createdAt = $document->created_at 
            ? $document->created_at->format('d/m/Y H:i')
            : '-';
            
        $updatedAt = $document->updated_at 
            ? $document->updated_at->format('d/m/Y H:i')
            : '-';

        return [
            $document->id,
            $document->nama_dokumen,
            $document->deskripsi,
            $tanggalDokumen,
            strtoupper($document->file_type),
            $document->user ? $document->user->name : '-',
            $createdAt,
            $updatedAt
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Style untuk header
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F81BD']
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ]
        ]);

        // Auto filter
        $sheet->setAutoFilter('A1:H1');

        return [
            // Style baris genap
            'A2:H1000' => [
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP,
                    'wrapText' => true
                ]
            ],
            // Wrap text untuk deskripsi
            'C' => [
                'alignment' => [
                    'wrapText' => true
                ]
            ]
        ];
    }
}