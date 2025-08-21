<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class CashClass extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['class_id', 'date', 'type', 'amount', 'description'];

    protected $casts = [
        'date' => 'date',
    ];

    public function classList(): BelongsTo
    {
        return $this->belongsTo(ClassList::class, 'class_id');
    }

    public function cashClassDetails(): HasMany
    {
        return $this->hasMany(CashClassDetail::class, 'cash_class_id');
    }
}
