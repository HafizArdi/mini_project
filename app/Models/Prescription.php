<?php

declare(strict_types=1);
namespace App\Models;


use App\Enums\PrescriptionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\LogsActivity;

class Prescription extends Model
{
    use LogsActivity;
    
    protected $fillable = [
        'examination_id',
        'doctor_id',

        'status',
        'served_at',
        'served_by',

        // ✅ payment fields
        'receipt_no',
        'total_amount',
        'payment_method',
        'cash_received',
        'change_amount',
        'paid_at',
        'paid_by',
    ];

    protected $casts = [
        'status' => \App\Enums\PrescriptionStatus::class,
        'served_at' => 'datetime',
        'paid_at' => 'datetime',
    ];


    public function examination()
    {
        return $this->belongsTo(\App\Models\Examination::class, 'examination_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function servedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'served_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function isServed(): bool
    {
        return $this->status === PrescriptionStatus::Served;
    }

    public function isPaid(): bool
    {
        return $this->paid_at !== null;
    }
}
