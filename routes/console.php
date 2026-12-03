<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes - SmartKebun
|--------------------------------------------------------------------------
|
| Definisikan perintah Artisan berbasis closure di sini. Setiap closure
| terikat ke instance command penuh sehingga input/output mudah diakses.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Menampilkan kutipan inspiratif di terminal');