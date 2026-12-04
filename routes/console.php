<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Http\Controllers\PaymentController;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Bekleyen ödemeleri sorgula
Artisan::command('payments:reconcile', function () {

    $results = app(PaymentController::class)
        ->reconcilePending();

    $this->info('Odeme kontrolu tamamlandi.');

    $this->table(
        ['Islem', 'Sayi'],
        [
            ['Kontrol edilen', $results['checked']],
            ['Basarili', $results['paid']],
            ['Basarisiz', $results['failed']],
            ['Bekleyen', $results['pending']],
            ['Atlanan', $results['skipped']],
        ]
    );

})->purpose('Bekleyen iyzico odemelerini sorgula');

// Her 5 dakikada bir otomatik kontrol
Schedule::command('payments:reconcile')
    ->everyFiveMinutes()
    ->withoutOverlapping();