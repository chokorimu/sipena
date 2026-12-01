<?php

namespace App\Models;

use Database\Factories\EvaluasiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluasi extends Model
{
    /** @use HasFactory<EvaluasiFactory> */
    use HasFactory;

    protected $table = 'evaluasi';

    /** @var list<string> */
    protected $fillable = [
        'siswa_id',
        'tahun_id',
        'catatan',
    ];

    /**
     * @return BelongsTo<Siswa, $this>
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    /**
     * @return BelongsTo<TahunAjaran, $this>
     */
    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_id');
    }
}
