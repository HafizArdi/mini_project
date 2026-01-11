<?php

declare(strict_types=1);
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\LogsActivity;

class Examination extends Model
{
    use LogsActivity;
    
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'examined_at',
        'height_cm',
        'weight_kg',
        'systole',
        'diastole',
        'heart_rate',
        'respiration_rate',
        'temperature_c',
        'oxygen_saturation',
        'doctor_note',
    ];

    protected $casts = [
        'examined_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ExaminationAttachment::class);
    }

    public function prescription()
    {
        return $this->hasOne(\App\Models\Prescription::class, 'examination_id');
    }
}
