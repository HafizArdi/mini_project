<?php

declare(strict_types=1);
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\LogsActivity;

class Patient extends Model
{
    use LogsActivity;
    
    protected $fillable = [
       'medical_record_no',
        'name',
        'date_of_birth',
        'gender',
        'phone',
        'email',
        'address',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function examinations(): HasMany
    {
        return $this->hasMany(Examination::class);
    }
}
