<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Pengaturan extends Model
{
    use BersihkanCache;

    protected $table = 'pengaturan';
    protected $primaryKey = 'kunci';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['kunci', 'nilai'];

    /** Semua pengaturan: nilai tersimpan menimpa nilai awal di config/tur.php */
    public static function semua(): array
    {
        return Cache::rememberForever('tur:pengaturan', function () {
            $awal = [];
            foreach (config('tur.grup') as $isi) {
                foreach ($isi as $k => $def) {
                    $awal[$k] = $def['awal'];
                }
            }

            return array_merge($awal, static::query()->pluck('nilai', 'kunci')->map(fn ($v) => (string) $v)->all());
        });
    }

    public static function simpan(string $kunci, ?string $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai ?? '']);
    }
}
