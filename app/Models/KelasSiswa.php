<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class KelasSiswa extends Pivot
{
    /** @var list<string> */
    protected $fillable = ['siswa_id', 'kelas_id', 'tahun_id'];

    protected $table = 'kelas_siswa';

    public $incrementing = true;
}
