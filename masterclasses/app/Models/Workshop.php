<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Workshop extends Model
{
    protected $fillable = [
        'workshop_type_id',
        'user_id',
        'title',
        'description',
        'date',
        'time_slot',
        'max_participants',
        'price',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(WorkshopType::class, 'workshop_type_id');
    }

    public function master(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }
}
