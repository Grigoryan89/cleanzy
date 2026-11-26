<?php
return [
  'admin_password' => env('ADMIN_PASSWORD', 'change-me'),
  'notify_email'   => env('NOTIFY_EMAIL', 'cleanzyteam@gmail.com'),
  // Armenian numbers: +374 + code + 6 digits. Mobile codes (Team, Ucom, Viva-MTS) and Yerevan landlines. Add a code here if a real number is rejected.
  'phone_codes' => ['10','11','12','15','33','41','43','44','49','50','55','66','77','88','91','93','94','95','96','97','98','99'],
  'slots' => ['10:00','11:00','12:00'], // start times (work hours are 10:00-18:00, jobs last several hours)
  // All prices in AMD. Phase 3 moves these into an admin "Prices" page.
  'prices' => [
    'seasonal_rate' => 500, 'seasonal_min1' => 25000, 'seasonal_min2' => 40000,
    'renovation_rate' => 700, 'renovation_min1' => 30000, 'renovation_min2' => 50000,
    'partial_min' => 25000,
    'dry_sofa' => 13000, 'dry_sofa_pillows' => 15000, 'dry_mattress' => 8000,
    'extra_fridge' => 3000, 'extra_oven' => 3000, 'extra_balcony' => 4000,
    'extra_hour' => 2000,
    'teams' => 1, // how many orders can start at the same time
  ],
];
