<?php

declare(strict_types=1);

namespace App\Enums;

enum PrescriptionStatus: string
{
    case Draft = 'draft';
    case Released = 'released';
    case Served = 'served';
}
