<?php

namespace App\Models;

use Database\Factories\AdminFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['account_id', 'nama'])]
class Admin extends Model
{
    /** @use HasFactory<AdminFactory> */
    use HasFactory;

    /**
     * Parent account owning this admin profile.
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    /**
     * Update admin profile attributes.
     *
     * @param  array{nama?: string}  $attributes
     */
    public function editProfile(array $attributes): bool
    {
        $this->fill(array_intersect_key($attributes, array_flip(['nama'])));

        return $this->save();
    }
}
