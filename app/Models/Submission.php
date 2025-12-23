<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database (opsional, tapi bagus untuk mempertegas)
     */
    protected $table = 'submissions';

    /**
     * Mass Assignment: Daftar kolom yang diizinkan untuk diisi.
     * Masukkan semua kolom yang dipanggil di Controller store() Anda di sini.
     */
    protected $fillable = [
        'user_id',
        'title',
        'status',
        'max_similarity',
        'file_path',
        'content', // Jika Anda menyimpan teks ekstrak file
    ];

    /**
     * Relasi: Setiap submission dimiliki oleh satu User (Many to One)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor: Mempermudah pemformatan skor similarity saat dipanggil di View
     * Contoh penggunaan di Blade: {{ $sub->similarity_label }}
     */
    public function getSimilarityLabelAttribute()
    {
        return ($this->max_similarity ?? 0) . '%';
    }

    /**
     * Scope: Untuk mempermudah query data milik user tertentu yang terbaru
     * Contoh penggunaan di Controller: Submission::forUser(Auth::id())->get()
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId)->latest();
    }
}