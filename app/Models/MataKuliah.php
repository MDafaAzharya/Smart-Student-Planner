<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'nama_mata_kuliah'])]
class MataKuliah extends Model
{
    use HasFactory;

    protected $table = 'mata_kuliah';

    protected $primaryKey = 'id_mata_kuliah';

    /**
     * Student (user) owning this course.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Tasks associated with this course.
     */
    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class, 'id_matkul', 'id_mata_kuliah');
    }

    /**
     * Study schedules associated with this course.
     */
    public function jadwalBelajar(): HasMany
    {
        return $this->hasMany(JadwalBelajar::class, 'id_matakuliah', 'id_mata_kuliah');
    }

    /**
     * Create a new course record for a user.
     *
     * @param  array{user_id: int, nama_mata_kuliah: string}  $attributes
     */
    public static function tambahMatkul(array $attributes): self
    {
        return self::create([
            'user_id' => $attributes['user_id'],
            'nama_mata_kuliah' => $attributes['nama_mata_kuliah'],
        ]);
    }

    /**
     * Update the course attributes.
     *
     * @param  array{nama_mata_kuliah?: string}  $attributes
     */
    public function editMatkul(array $attributes): bool
    {
        $this->fill(array_intersect_key($attributes, array_flip(['nama_mata_kuliah'])));

        return $this->save();
    }

    /**
     * Delete this course record.
     */
    public function hapusMatkul(): bool
    {
        return (bool) $this->delete();
    }

    /**
     * Retrieve this course with its related tasks loaded.
     */
    public function lihatMatkul(): self
    {
        return $this->load('tugas');
    }
}
