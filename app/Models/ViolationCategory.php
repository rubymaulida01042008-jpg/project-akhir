<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViolationCategory extends Model
{
    protected $fillable = [
        'name',
        'severity',
        'description',
        'points',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function violations()
    {
        return $this->hasMany(Violation::class);
    }
}
