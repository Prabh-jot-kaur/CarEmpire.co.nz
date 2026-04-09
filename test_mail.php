<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "Mailer: " . config('mail.default') . "\n";
    echo "Host: " . config('mail.mailers.smtp.host') . "\n";
    echo "Port: " . config('mail.mailers.smtp.port') . "\n";
    echo "Encryption: " . config('mail.mailers.smtp.encryption') . "\n";
    echo "Username: " . config('mail.mailers.smtp.username') . "\n";
    
    Mail::raw('SMTP Test', function ($message) {
        $message->to('info@webwibe.com')->subject('SMTP Test');
    });
    echo "SUCCESS: Email sent!";
} catch (\Exception $e) {
    echo "FAILURE: " . $e->getMessage();
}
