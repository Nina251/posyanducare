<?php

/*
 * Titik masuk untuk Vercel (runtime vercel-php).
 *
 * File sistem Vercel hanya bisa ditulis di /tmp, dan isinya tidak bertahan antar
 * pemanggilan. Karena itu storage Laravel (view terkompilasi, cache bootstrap,
 * upload sementara) diarahkan ke /tmp. Session dan cache memakai database.
 * Lingkungan lokal tetap memakai public/index.php seperti biasa.
 */

// sys_get_temp_dir() bernilai /tmp di Vercel (dan folder Temp pengguna bila diuji di Windows).
$storage = rtrim(str_replace('\\', '/', sys_get_temp_dir()), '/').'/storage';

foreach (['app/public', 'framework/cache/data', 'framework/views', 'logs'] as $dir) {
    if (! is_dir("{$storage}/{$dir}")) {
        @mkdir("{$storage}/{$dir}", 0755, true);
    }
}

$_ENV['LARAVEL_STORAGE_PATH'] = $_SERVER['LARAVEL_STORAGE_PATH'] = $storage;

require __DIR__.'/../public/index.php';
