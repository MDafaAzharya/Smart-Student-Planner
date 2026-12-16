<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'id_matkul',
    'nama_tugas',
    'jenis_tugas',
    'tempat_pengumpulan',
    'deadline',
    'notes',
    'file_tugas',
    'file_jawaban_tugas',
    'status',
])]
class Tugas extends Model
{
    use HasFactory;

    public const JENIS_OPTIONS = [
        'Tugas',
        'Ujian',
        'Kuis',
        'UTS',
        'UAS',
        'Praktikum',
    ];

    public const STATUS_BELUM = 'Belum';
    public const STATUS_PROSES = 'Proses';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_TERLAMBAT = 'Terlambat';
    public const STATUS_MENDESAK = 'Mendesak';

    public const STATUS_OPTIONS = [
        self::STATUS_BELUM,
        self::STATUS_PROSES,
        self::STATUS_SELESAI,
        self::STATUS_TERLAMBAT,
        self::STATUS_MENDESAK,
    ];

    protected $table = 'tugas';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
        ];
    }

    /**
     * Student (user) owning this task.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Course associated with this task.
     */
    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class, 'id_matkul', 'id_mata_kuliah');
    }

    /**
     * Create a new task record.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function tambahTugas(array $attributes): self
    {
        return self::create($attributes);
    }

    /**
     * Update task attributes.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function editTugas(array $attributes): bool
    {
        $allowed = [
            'id_matkul',
            'nama_tugas',
            'jenis_tugas',
            'tempat_pengumpulan',
            'deadline',
            'notes',
            'file_tugas',
            'file_jawaban_tugas',
            'status',
        ];

        $this->fill(array_intersect_key($attributes, array_flip($allowed)));

        return $this->save();
    }

    /**
     * Delete this task record.
     */
    public function hapusTugas(): bool
    {
        return (bool) $this->delete();
    }

    /**
     * Retrieve this task with its course relationship loaded.
     */
    public function lihatTugas(): self
    {
        return $this->load('mataKuliah');
    }

    /**
     * Update the task completion status.
     */
    public function ubahStatus(string $status): bool
    {
        $this->status = $status;

        return $this->save();
    }

    /**
     * Extract clean display filename from stored attachment path.
     */
    public static function extractDisplayFilename(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $base = basename($path);
        $parts = explode('__', $base, 2);

        return count($parts) === 2 ? $parts[1] : $base;
    }

    /**
     * Display name for the attached task file.
     */
    public function getFileTugasNameAttribute(): ?string
    {
        return self::extractDisplayFilename($this->file_tugas);
    }

    /**
     * Display name for the attached answer file.
     */
    public function getFileJawabanNameAttribute(): ?string
    {
        return self::extractDisplayFilename($this->file_jawaban_tugas);
    }
}
