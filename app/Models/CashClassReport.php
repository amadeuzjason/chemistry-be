<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class CashClassReport extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['class_id', 'year', 'month', 'total_income', 'total_expense', 'balance'];

    public function classList(): BelongsTo
    {
        return $this->belongsTo(ClassList::class, 'class_id');
    }
}
