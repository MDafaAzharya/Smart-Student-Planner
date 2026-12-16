<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'id_matakuliah',
    'materi',
    'tanggal_belajar',
    'durasi_belajar',
    'status',
])]
class JadwalBelajar extends Model
{
    use HasFactory;

    public const STATUS_BELUM = 'Belum';
    public const STATUS_SELESAI = 'Selesai';

    public const STATUS_OPTIONS = [
        self::STATUS_BELUM,
        self::STATUS_SELESAI,
    ];

    protected $table = 'jadwal_belajar';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_belajar' => 'date',
            'durasi_belajar' => 'integer',
        ];
    }

    /**
     * Student (user) owning this study schedule.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Course associated with this study schedule.
     */
    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class, 'id_matakuliah', 'id_mata_kuliah');
    }

    /**
     * Create a new study schedule record.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function tambahJadwal(array $attributes): self
    {
        return self::create($attributes);
    }

    /**
     * Retrieve this study schedule with its course relationship loaded.
     */
    public function lihatJadwal(): self
    {
        return $this->load('mataKuliah');
    }

    /**
     * Update study schedule attributes.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function editJadwal(array $attributes): bool
    {
        $allowed = [
            'id_matakuliah',
            'materi',
            'tanggal_belajar',
            'durasi_belajar',
            'status',
        ];

        $this->fill(array_intersect_key($attributes, array_flip($allowed)));

        return $this->save();
    }

    /**
     * Delete this study schedule record.
     */
    public function hapusJadwal(): bool
    {
        return (bool) $this->delete();
    }

    /**
     * Update the study schedule completion status.
     */
    public function ubahStatus(string $status): bool
    {
        $this->status = $status;

        return $this->save();
    }

    /**
     * Determine whether this scheduled session is past due and still unfinished.
     */
    public function isTerlambat(): bool
    {
        return $this->status === self::STATUS_BELUM
            && $this->tanggal_belajar !== null
            && $this->tanggal_belajar->lt(today());
    }
}
