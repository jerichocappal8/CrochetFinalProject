<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use App\Models\Order;
use Carbon\Carbon;

class Customer extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'password',
        'phone',
        'address',

        // LOCATION IDS
        'province_id',
        'city_id',
        'barangay_id',

        // LOCATION NAMES (IMPORTANT to include)
        'province',
        'city',
        'barangay',

        'house_number',
        'street',
        'postal_code',

        'archived_at',   // <-- for archive feature
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'archived_at' => 'datetime',   // <-- allow date casting
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Password mutator: only hash when necessary.
     */
    public function setPasswordAttribute($value): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $this->attributes['password'] =
            Hash::needsRehash($value) ? Hash::make($value) : $value;
    }

    /*
    |--------------------------------------------------------------------------
    |  ARCHIVE SYSTEM (Soft Delete Alternative)
    |--------------------------------------------------------------------------
    */

    // show only active (not archived) customers
    public function scopeActive($query)
    {
        return $query->whereNull('archived_at');
    }

    // show only archived customers
    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at');
    }

    // check if archived
    public function isArchived(): bool
    {
        return ! is_null($this->archived_at);
    }

    // archive customer
    public function archive(): bool
    {
        $this->archived_at = Carbon::now();
        return $this->save();
    }

    // restore customer
    public function restoreFromArchive(): bool
    {
        $this->archived_at = null;
        return $this->save();
    }
}
