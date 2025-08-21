<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasUuids;

    protected $fillable = ['id', 'name', 'email', 'password', 'role'];

    public $incrementing = false;
    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->id = $model->id ?? \Illuminate\Support\Str::uuid()->toString();
        });
    }

     public function classLists(): HasMany
    {
        return $this->hasMany(ClassList::class, 'treasurer_id');
    }

    public function cashClassDetails(): HasMany
    {
        return $this->hasMany(CashClassDetail::class);
    }
}
