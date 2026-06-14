<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    /**
     * Properti $fillable mengizinkan kolom-kolom berikut untuk disimpan secara massal.
     * Kita menambahkan 'mood' agar hasil analisis emosi dari Gemini bisa tersimpan.
     */
    protected $fillable = [
        'user_message',
        'ai_response',
        'mood' // Tambahkan ini agar data mood bisa disimpan ke database
    ];
}