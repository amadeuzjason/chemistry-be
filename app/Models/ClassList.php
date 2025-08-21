<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ClassList extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['name', 'treasurer_id'];

    public function treasurer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'treasurer_id');
    }

    public function cashClasses()
    {
        return $this->hasMany(CashClass::class, 'class_id');
    }
}
