<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| Konfigurasi OpenWeatherMap API
| -------------------------------------------------------------------
| Isi 'openweather_api_key' dengan API key dari akun OpenWeatherMap
| Anda (Members > API keys). Key yang baru dibuat umumnya butuh waktu
| aktivasi hingga sekitar 2 jam sebelum dapat digunakan.
|
| Daftar gratis di: https://home.openweathermap.org/users/sign_up
*/

$config['openweather_api_key'] = 'ba49ea889654f545286cc43c842e5f77';

/*
| -------------------------------------------------------------------
| Interval sinkronisasi otomatis (menit)
| -------------------------------------------------------------------
| Menentukan seberapa lama data cuaca hasil sinkronisasi API dianggap
| masih "segar". Jika data terakhir untuk suatu wilayah sudah melewati
| interval ini (atau tanggalnya bukan hari ini), Peta Intelijen Cuaca
| akan otomatis menyinkronkan ulang data wilayah tersebut dari
| OpenWeather saat dimuat, tanpa perlu tombol sinkronisasi manual.
*/
$config['openweather_sync_interval_minutes'] = 15;
