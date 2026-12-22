<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['account_id', 'nama', 'pekerjaan', 'no_telepon', 'institusi', 'profile_picture'])]
class User extends Model
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    /**
     * Parent account owning this student profile.
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    /**
     * Courses owned by this student.
     */
    public function mataKuliah(): HasMany
    {
        return $this->hasMany(MataKuliah::class, 'user_id');
    }

    /**
     * Tasks owned by this student.
     */
    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class, 'user_id');
    }

    /**
     * Study schedules owned by this student.
     */
    public function jadwalBelajar(): HasMany
    {
        return $this->hasMany(JadwalBelajar::class, 'user_id');
    }

    /**
     * Update student profile attributes.
     *
     * @param  array{nama?: string, pekerjaan?: ?string, no_telepon?: ?string, institusi?: ?string, profile_picture?: ?string}  $attributes
     */
    public function editProfile(array $attributes): bool
    {
        $allowed = ['nama', 'pekerjaan', 'no_telepon', 'institusi', 'profile_picture'];
        $this->fill(array_intersect_key($attributes, array_flip($allowed)));

        return $this->save();
    }

    /**
     * Get the public avatar endpoint URL if a profile picture is set.
     */
    public function getProfilePictureUrlAttribute(): ?string
    {
        if (! $this->profile_picture) {
            return null;
        }

        return route('user.profile.avatar', [
            'v' => $this->updated_at?->timestamp ?? time(),
        ]);
    }
}
