<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    use BersihkanCache;

    protected $table = 'foto';
    protected $fillable = ['bagian', 'file', 'keterangan', 'lebar', 'tinggi', 'ukuran_kb', 'urutan'];
}
