<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Prescription;
use App\Models\User;

class PrescriptionPolicy
{
    public function update(User $user, Prescription $prescription): bool
    {
        // hanya dokter pemilik, dan belum served apoteker
        return $user->isDoctor()
            && $prescription->doctor_id === $user->id
            && !$prescription->isServed();
    }

    public function view(User $user, Prescription $prescription): bool
    {
        // dokter pemilik atau apoteker
        return ($user->isDoctor() && $prescription->doctor_id === $user->id)
            || $user->isPharmacist();
    }
}
