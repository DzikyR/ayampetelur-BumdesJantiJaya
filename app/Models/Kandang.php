<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kandang extends Model
{
    use BersihkanCache;

    protected $table = 'kandang';
    protected $fillable = ['nama', 'populasi', 'status', 'kolam', 'catatan', 'urutan'];
}
