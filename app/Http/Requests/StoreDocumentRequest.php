<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nama_dokumen' => 'required|string|max:255',
            'no_arsip' => 'nullable|string|max:100',
            'nip' => 'nullable|string|max:50',
            'no_dokumen' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'tanggal_dokumen' => 'required|date',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ];
    }

    public function messages()
    {
        return [
            'file.mimes' => 'File harus berupa PDF, JPG, JPEG, atau PNG',
            'file.max' => 'Ukuran file maksimal 5MB'
        ];
    }
}