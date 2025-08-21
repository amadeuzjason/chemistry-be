<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class CashClassDetail extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['cash_class_id', 'user_id', 'amount', 'description'];

    public function cashClass(): BelongsTo
    {
        return $this->belongsTo(CashClass::class, 'cash_class_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
