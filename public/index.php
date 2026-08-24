<?php
declare(strict_types=1);

header('Content-Type: application/json');
echo json_encode([
    'app' => 'smartbuilding-bms-hvac-controller-laravel-hrm-v2026-b61',
    'category' => 'Smart Building BMS Energy Optimization & HVAC Controller',
    'tech' => 'PHP 8.3 / Laravel 11 & Blade Enterprise HRM & Payroll Suite',
    'source' => 'Codeberg Web Systems (codeberg.org/laravel-blade-core/hrm-payroll-suite)',
    'status' => 'OPERATIONAL',
    'timestamp' => time()
]);
