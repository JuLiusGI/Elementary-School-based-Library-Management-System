<?php

namespace App\Services;

use App\Models\Setting;

class AccessionNumberService
{
    public function generate(): string
    {
        $prefix = Setting::get('accession_prefix', date('Y'));
        $lastNumber = Setting::get('accession_last_number', 0);

        $nextNumber = $lastNumber + 1;

        Setting::set('accession_last_number', $nextNumber);

        return sprintf('%s-%04d', $prefix, $nextNumber);
    }
}
