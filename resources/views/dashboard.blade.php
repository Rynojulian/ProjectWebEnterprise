@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl p-8 text-white mb-8 shadow-lg">
        <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h1>
        <p class="opacity-90">Siap untuk mengecek keaslian dokumen Anda hari ini?</p>
        <div class="mt-6">
            <a href="{{ route('submissions.create') }}" class="bg-white text-blue-600 px-6 py-3 rounded-xl font-semibold hover:bg-gray-100 transition shadow-md inline-block">
                + Mulai Cek Dokumen
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="text-gray-500 text-sm mb-1">Total Unggahan</div>
            <div class="text-2xl font-bold text-gray-800">{{ $subs->count() }}</div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="text-gray-500 text-sm mb-1">Rata-rata Similarity</div>
            <div class="text-2xl font-bold text-blue-600">{{ number_format($subs->avg('max_similarity'), 1) }}%</div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="text-gray-500 text-sm mb-1">Status Akun</div>
            <div class="text-2xl font-bold text-green-500">Aktif</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h2 class="font-bold text-gray-800">Riwayat Pengecekan Terakhir</h2>
            <a href="#" class="text-blue-600 text-sm hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-4">Judul</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Skor</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($subs as $s)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $s->title }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $s->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <span class="font-bold {{ $s->max_similarity > 25 ? 'text-red-500' : 'text-green-500' }}">
                                {{ $s->max_similarity }}%
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $s->status == 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ strtoupper($s->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('submissions.report', $s->id) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada data pengecekan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection