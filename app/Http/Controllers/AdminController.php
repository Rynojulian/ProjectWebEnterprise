<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
// use App\Models\Submission; // Pastikan model ini ada jika digunakan

class AdminController extends Controller
{
    public function dashboard()
    {
        // Mengambil data untuk box informasi di view
        $data = [
            'totalUsers'       => User::count(),
            'totalSubmissions' => 0, // Ganti dengan Submission::count() jika model sudah ada
            'newRegistrations' => User::where('created_at', '>=', now()->subDays(7))->count(),
            'pendingReports'   => 0, // Sesuaikan dengan logika laporan Anda
        ];

        return view('admin.dashboard', $data);
    }

    public function usersIndex()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function reportsIndex()
    {
        return view('admin.reports.index');
    }
}