<?php

namespace Database\Seeders;

use App\Models\CommissionRate;
use Illuminate\Database\Seeder;

class CommissionRatesSeeder extends Seeder
{
    public function run(): void
    {
        CommissionRate::query()->delete();

        $rates = [];
        for ($day = 5; $day <= 10; $day++) {
            $rates[] = ['days_from' => $day, 'days_to' => $day, 'rate' => 1.00];
        }

        $delta = 0.04;
        $base = 1.00;
        $value = $base;
        for ($day = 11; $day <= 45; $day++) {
            if ($day === 11) {
                $value = 1.04;
            } elseif ($day === 12) {
                $value = 1.07;
            } elseif ($day === 13) {
                $value = 1.11;
            } else {
                $value = round($value + 0.04, 4);
                if ($day === 14) $value = 1.14;
                if ($day === 15) $value = 1.18;
                if ($day === 16) $value = 1.21;
                if ($day === 17) $value = 1.25;
                if ($day === 18) $value = 1.29;
                if ($day === 19) $value = 1.32;
                if ($day === 20) $value = 1.36;
                if ($day === 21) $value = 1.39;
                if ($day === 22) $value = 1.43;
                if ($day === 23) $value = 1.46;
                if ($day === 24) $value = 1.50;
                if ($day === 25) $value = 1.54;
                if ($day === 26) $value = 1.57;
                if ($day === 27) $value = 1.61;
                if ($day === 28) $value = 1.64;
                if ($day === 29) $value = 1.68;
                if ($day === 30) $value = 1.71;
                if ($day === 31) $value = 1.75;
                if ($day === 32) $value = 1.79;
                if ($day === 33) $value = 1.82;
                if ($day === 34) $value = 1.86;
                if ($day === 35) $value = 1.89;
                if ($day === 36) $value = 1.93;
                if ($day === 37) $value = 1.96;
                if ($day === 38) $value = 2.00;
                if ($day === 39) $value = 2.04;
                if ($day === 40) $value = 2.07;
                if ($day === 41) $value = 2.11;
                if ($day === 42) $value = 2.14;
                if ($day === 43) $value = 2.18;
                if ($day === 44) $value = 2.21;
                if ($day === 45) $value = 2.25;
            }
            $rates[] = ['days_from' => $day, 'days_to' => $day, 'rate' => $value];
        }

        for ($day = 46; $day <= 180; $day++) {
            $rate = round(2.30 + 0.05 * ($day - 46), 4);
            $rates[] = ['days_from' => $day, 'days_to' => $day, 'rate' => $rate];
        }

        $rates[] = ['days_from' => 181, 'days_to' => null, 'rate' => 10.00];

        foreach ($rates as $rate) {
            CommissionRate::create(array_merge($rate, [
                'bank_share' => 50,
                'insurance_share' => 20,
                'admin_share' => 30,
                'tax_share' => 10,
                'is_active' => true,
            ]));
        }
    }
}
