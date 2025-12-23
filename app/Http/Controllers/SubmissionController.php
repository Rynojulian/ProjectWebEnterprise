<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use App\Exports\SubmissionsExport;
use Maatwebsite\Excel\Facades\Excel;

class SubmissionController extends Controller
{
    public function export() 
    {
        return Excel::download(new SubmissionsExport, 'riwayat_pengecekan.xlsx');
    }

    public function index()
    {
        $subs = Submission::where('user_id', Auth::id())->latest()->get();
        
        // Cek apakah file ada di dashboard/submissions/index atau dashboard/index
        if (view()->exists('dashboard.submissions.index')) {
            return view('dashboard.submissions.index', compact('subs'));
        }
        return view('dashboard.index', compact('subs'));
    }

    public function create()
    {
        $subs = Submission::where('user_id', Auth::id())->latest()->get();

        // LOGIKA ANTI-ERROR: Cek keberadaan file upload
        if (view()->exists('dashboard.submissions.upload')) {
            return view('dashboard.submissions.upload', compact('subs'));
        } 
        
        if (view()->exists('submissions.upload')) {
            return view('submissions.upload', compact('subs'));
        }

        // Jika file kamu ditaruh langsung di folder views/
        return view('upload', compact('subs'));
    }

    public function store(Request $request)
    {
        // 1. Validasi: 'files' harus array dan maksimal 10 file
        $request->validate([
            'files' => 'required|array|max:10',
            'files.*' => 'required|file|mimes:pdf,docx,txt|max:10240', // 10MB per file
        ]);

        $uploadedFiles = $request->file('files');
        $count = 0;

        // 2. Loop melalui setiap file
        foreach ($uploadedFiles as $file) {
            // Buat nama unik
            $originalName = $file->getClientOriginalName();
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Simpan file ke storage
            $file->storeAs('submissions', $filename, 'public');

            // 3. Simpan record ke database
            // Catatan: Anda bisa menggunakan judul asli file sebagai title
            \App\Models\Submission::create([
                'user_id' => auth()->id(),
                'title' => $originalName,
                'filename' => $filename,
                'status' => 'pending', // atau 'processing'
                'max_similarity' => 0,
            ]);

            $count++;
        }

        // 4. Redirect dengan status sukses
        return redirect()->back()->with('status', "$count Dokumen berhasil diunggah dan sedang dianalisis.");
    }

    public function report($id)
    {
        // Ambil data submission milik user yang sedang login
        $submission = \App\Models\Submission::where('user_id', auth()->id())
            ->findOrFail($id);

        // Pastikan nama view sesuai dengan folder yang dibuat (dashboard.report)
        return view('dashboard.report', [
            'submission' => $submission
        ]);
    }
}