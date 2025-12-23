<?php

namespace App\Exports;

use App\Models\Submission;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Facades\Auth;

class SubmissionsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Hanya ambil data milik user yang sedang login
        return Submission::where('user_id', Auth::id())->latest()->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Judul Dokumen',
            'Skor Plagiasi',
            'Status',
            'Tanggal Unggah',
        ];
    }

    public function map($submission): array
    {
        return [
            $submission->id,
            $submission->title,
            $submission->max_similarity . '%',
            strtoupper($submission->status),
            $submission->created_at->format('d/m/Y H:i'),
        ];
    }
}