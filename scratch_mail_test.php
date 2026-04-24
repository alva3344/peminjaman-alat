<?php

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "Attempting to send test email...\n";
    Mail::raw('Test connection from Laravel', function($msg) {
        $msg->to('ayamkecapp0201@gmail.com')->subject('Test Connection');
    });
    echo "Sent successfully!\n";
} catch(\Exception $e) {
    echo "Failed: " . $e->getMessage() . "\n";
    Log::error("Mail test failed: " . $e->getMessage());
}
