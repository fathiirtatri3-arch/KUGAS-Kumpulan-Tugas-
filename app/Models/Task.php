<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_tugas',
        'mata_pelajaran',  // tambah
        'deskripsi',       // tambah
        'prioritas',       // tambah
        'kategori',        // tambah
        'lampiran',        // tambah
        'deadline',
        'status'
    ];

    protected $casts = [
        'deadline' => 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}