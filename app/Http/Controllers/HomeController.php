<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Document;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)  // Tambah parameter Request
    {
        $user = Auth::user();
        $search = $request->input('search');
        
        // Query dasar
        $query = Document::with('user')->latest();
        
        // Jika ada search, apply scope search
        if ($search) {
            $query->search($search);
        }
        
        $recentDocuments = $query->take(5)->get();
        
        // Statistik
        $totalDocuments = Document::count();
        $pdfCount = Document::where('file_type', 'pdf')->count();
        $imageCount = Document::whereIn('file_type', ['jpg', 'jpeg', 'png', 'gif'])->count();
        
        // Password Reset Requests (For Admin)
        $passwordRequests = [];
        if ($user->role === 'super_admin' || $user->role === 'admin') {
            $passwordRequests = \App\Models\PasswordResetRequest::with('user')
                ->where('status', 'pending')
                ->latest()
                ->get();
        }
        
        return view('home', compact(
            'totalDocuments',
            'pdfCount',
            'imageCount',
            'recentDocuments',
            'search',
            'passwordRequests'
        ));
    }
}