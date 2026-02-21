<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    // Relasi: Post dimiliki oleh 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Post masuk ke 1 Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Post punya banyak Vote
    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    // Relasi: Post punya banyak Komentar
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // --- Helper Khusus Livewire / View ---

    // Mengecek apakah user yang login sudah nge-vote post ini
    public function getIsVotedAttribute()
    {
        if (!Auth::check()) {
            return false;
        }
        // Cek apakah ada vote dari user ini di post ini
        return $this->votes()->where('user_id', Auth::id())->exists();
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    // 2. OTOMATIS GENERATE SLUG SAAT CREATE
    protected static function booted()
    {
        static::creating(function ($post) {
            // Buat slug dari caption + string acak 5 huruf biar unik
            // Contoh: "Kucing Lucu" -> "kucing-lucu-a1b2c"
            $post->slug = Str::slug(Str::limit($post->caption, 50, '')) . '-' . Str::random(5);
        });
    }
}
