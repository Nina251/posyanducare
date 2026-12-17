# PosyanduCare - menjalankan database dan server dev dengan satu perintah.
# Pemakaian (dari folder proyek):  .\start.ps1
# Berhenti: tekan Ctrl+C di jendela ini. Jendela MySQL ditutup terpisah
# (atau klik Stop di Laragon bila MySQL dinyalakan lewat Laragon).

$ErrorActionPreference = 'Stop'

$Php     = 'C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe'
$Mysqld  = 'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqld.exe'
$MyIni   = 'C:\laragon\bin\mysql\mysql-8.4.3-winx64\my.ini'
$DbPort  = 3308
$AppPort = 8010
$AppUrl  = "http://127.0.0.1:$AppPort"

function Test-PortOpen([int]$Port) {
    $client = New-Object System.Net.Sockets.TcpClient
    try {
        $client.Connect('127.0.0.1', $Port)
        return $true
    } catch {
        return $false
    } finally {
        $client.Dispose()
    }
}

Set-Location -Path $PSScriptRoot

foreach ($file in @($Php, $Mysqld, $MyIni)) {
    if (-not (Test-Path $file)) {
        Write-Host "File tidak ditemukan: $file" -ForegroundColor Red
        Write-Host 'Periksa instalasi Laragon, lalu sesuaikan path di bagian atas start.ps1.'
        exit 1
    }
}

# 1. Database (Laragon MySQL 8.4 di port 3308)
if (Test-PortOpen $DbPort) {
    Write-Host "[1/3] MySQL sudah menyala di port $DbPort." -ForegroundColor Green
} else {
    Write-Host "[1/3] Menyalakan MySQL Laragon di port $DbPort (jendela terpisah)..."
    Start-Process -FilePath $Mysqld `
        -ArgumentList "--defaults-file=`"$MyIni`"", "--port=$DbPort", '--mysqlx=OFF', '--console' `
        -WindowStyle Minimized

    $ready = $false
    for ($i = 0; $i -lt 30; $i++) {
        Start-Sleep -Seconds 1
        if (Test-PortOpen $DbPort) { $ready = $true; break }
    }
    if (-not $ready) {
        Write-Host "MySQL belum siap setelah 30 detik. Cek jendela MySQL untuk pesan error." -ForegroundColor Red
        exit 1
    }
    Write-Host "      MySQL siap." -ForegroundColor Green
}

# 2. Server sudah berjalan? Cukup buka browser.
if (Test-PortOpen $AppPort) {
    Write-Host "[2/3] Server PosyanduCare sudah berjalan di $AppUrl." -ForegroundColor Green
    Start-Process $AppUrl
    exit 0
}

# 3. Buka browser sesaat setelah server hidup, lalu jalankan server di jendela ini.
Write-Host "[2/3] Membuka $AppUrl di browser..."
Start-Job -ScriptBlock {
    param($url, $port)
    # Tunggu sampai server benar-benar menerima koneksi (maks. 60 detik).
    for ($i = 0; $i -lt 60; $i++) {
        Start-Sleep -Seconds 1
        $client = New-Object System.Net.Sockets.TcpClient
        try { $client.Connect('127.0.0.1', $port); $client.Dispose(); break } catch { $client.Dispose() }
    }
    Start-Process $url
} -ArgumentList $AppUrl, $AppPort | Out-Null

Write-Host "[3/3] Menjalankan server PosyanduCare. Tekan Ctrl+C untuk berhenti." -ForegroundColor Green
Write-Host "      Situs publik : $AppUrl"
Write-Host "      Login        : $AppUrl/login  (password ada di .env)"
& $Php artisan serve --host=127.0.0.1 --port=$AppPort
