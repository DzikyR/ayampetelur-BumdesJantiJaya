<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tahapan extends Model
{
    use BersihkanCache;

    protected $table = 'tahapan';
    protected $fillable = ['grup', 'judul', 'label', 'isi', 'urutan'];
}
