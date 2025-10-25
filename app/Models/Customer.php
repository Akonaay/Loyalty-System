<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'name',
        'email',
        'phone',
        'address',
        'region',
        'card_number',
        'favorite_jewellers',
        'created_by',
    ];

    // Auto-generate card number
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($customer) {
            $customer->card_number = self::generateCardNumber();
        });
    }

    protected static function generateCardNumber(): string
    {
        $prefix = 'CMC';
        $year = date('Y');
        $last = self::orderBy('id', 'desc')->first();
        $next = $last ? $last->id + 1 : 1;

        return sprintf('%s-%s-%04d', $prefix, $year, $next);
    }


    // Relationships
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function points(): HasMany
    {
        return $this->hasMany(Point::class);
    }
}
