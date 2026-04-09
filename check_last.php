<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$inquiry = App\Models\Inquiry::latest()->first();
echo $inquiry ? $inquiry->toJson() : 'No inquiry found';
