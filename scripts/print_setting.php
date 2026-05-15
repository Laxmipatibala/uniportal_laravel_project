<?php
$base = __DIR__ . '/..';
require $base . '/vendor/autoload.php';
$app = require $base . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$setting = App\Models\Setting::find(1);
echo "Site Name: " . ($setting?->site_name ?? 'NULL') . "\n";
echo "Session Timeout: " . ($setting?->session_timeout_minutes ?? 'NULL') . "\n";
