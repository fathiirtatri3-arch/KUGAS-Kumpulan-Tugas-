<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'photo',
        'bio',
        'phone',
        'nim',
        'jurusan',
        'angkatan',
        'tanggal_lahir',
        'alamat',
        'social_instagram',
        'social_github',
        'social_linkedin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tanggal_lahir' => 'date',
        ];
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // Accessor untuk foto profile
    public function getPhotoUrlAttribute()
    {
        return $this->photo 
            ? Storage::url($this->photo) 
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=7F9CF5&background=EBF4FF';
    }
}