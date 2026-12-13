<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'classroom_id',
        'student_number',
        'name',
        'photo',
        'gender',
        'guardian_name',
        'guardian_phone',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function violations()
    {
        return $this->hasMany(Violation::class);
    }

    public function warningLetters()
    {
        return $this->hasMany(WarningLetter::class);
    }

    public function whatsappMessageLogs()
    {
        return $this->hasMany(WhatsappMessageLog::class);
    }

    public function getTotalPointsAttribute(): int
    {
        return (int) $this->violations()->sum('points');
    }
}