<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use BersihkanCache;

    protected $table = 'faq';
    protected $casts = ['aktif' => 'boolean'];
    protected $fillable = ['kategori', 'pertanyaan', 'jawaban', 'aktif', 'urutan'];
}
