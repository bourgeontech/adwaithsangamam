<?php
// One-time maintenance script: generates QR codes for devotees who
// registered before QR generation existed (qr_code column is empty).
// Visit this file directly in the browser: https://yourdomain.com/fix-qr.php
// Safe to reload — it only ever picks up devotees still missing a qr_code.
// DELETE THIS FILE from the server once it reports "All done".

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Devotee;

$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 200;

$devotees = Devotee::where(function ($q) {
    $q->whereNull('qr_code')->orWhere('qr_code', '');
})->orderBy('id')->limit($limit)->get();

$qrDirectory = public_path('uploads/qrcodes');
if (!file_exists($qrDirectory)) {
    mkdir($qrDirectory, 0755, true);
}

$done = 0;
$failed = [];

foreach ($devotees as $devotee) {
    $qrContent  = urlencode($devotee->unique_number . '|' . $devotee->name . '|' . $devotee->mobile . '|' . $devotee->attending_for);
    $qrFileName = 'qr_' . $devotee->unique_number . '.png';
    $qrFullPath = $qrDirectory . '/' . $qrFileName;

    $qrImageData = @file_get_contents(
        'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . $qrContent
    );

    if ($qrImageData !== false) {
        file_put_contents($qrFullPath, $qrImageData);
        $devotee->update(['qr_code' => 'uploads/qrcodes/' . $qrFileName]);
        $done++;
    } else {
        $failed[] = $devotee->unique_number;
    }
}

$remaining = Devotee::where(function ($q) {
    $q->whereNull('qr_code')->orWhere('qr_code', '');
})->count();

echo "Fixed in this batch: {$done}<br>";
echo "Failed: " . (count($failed) ? implode(', ', $failed) : 'none') . "<br>";
echo "Still remaining: {$remaining}<br><br>";
echo $remaining > 0
    ? "Reload this same page again to fix the next batch."
    : "All done — no more devotees are missing a QR code. You can delete this file now.";
