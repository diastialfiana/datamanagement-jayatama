<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDocumentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nama_dokumen' => 'required|string|max:255',
            'category' => 'required|string',
            'agreement_type' => 'nullable|required_if:category,Perjanjian|string',
            'no_arsip' => 'nullable|string|max:100',
            'nip' => 'nullable|string|max:50',
            'no_dokumen' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'tanggal_dokumen' => 'required|date',
            // 'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', // Legacy single file
            'files_agreement' => 'nullable|array',
            'files_agreement.*' => 'nullable|array',
            'files_agreement.*.*' => 'file|mimes:pdf,jpg,jpeg,png|max:10240',
            'files_other' => 'nullable|array',
            'files_other.*' => 'file|mimes:pdf,jpg,jpeg,png|max:10240',
        ];
    }
}