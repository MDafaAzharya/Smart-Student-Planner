<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['account_id', 'nama', 'pekerjaan', 'no_telepon', 'institusi'])]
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
     * Update student profile attributes.
     *
     * @param  array{nama?: string, pekerjaan?: ?string, no_telepon?: ?string, institusi?: ?string}  $attributes
     */
    public function editProfile(array $attributes): bool
    {
        $allowed = ['nama', 'pekerjaan', 'no_telepon', 'institusi'];
        $this->fill(array_intersect_key($attributes, array_flip($allowed)));

        return $this->save();
    }
}
