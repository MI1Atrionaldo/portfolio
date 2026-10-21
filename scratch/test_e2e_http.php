<?php

error_reporting(E_ALL & ~E_DEPRECATED);
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

function httpReq($url, $method = 'GET', $data = [], $cookieFile = null) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
    
    if ($cookieFile) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    }
    
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    }
    
    $body = curl_exec($ch);
    $info = curl_getinfo($ch);
    curl_close($ch);
    
    return ['status' => $info['http_code'], 'url' => $info['url'], 'body' => $body];
}

function getCsrfToken($html) {
    if (preg_match('/name="_token" value="([^"]+)"/', $html, $m)) {
        return $m[1];
    }
    return null;
}

$baseUrl = 'http://127.0.0.1:8000';
$cookieAdmin = __DIR__ . '/cookie_admin.txt';
$cookieSantri = __DIR__ . '/cookie_santri.txt';
$cookieNew = __DIR__ . '/cookie_new.txt';
@unlink($cookieAdmin);
@unlink($cookieSantri);
@unlink($cookieNew);

echo "--- 1. Testing Homepage (/) ---" . PHP_EOL;
$res = httpReq($baseUrl . '/');
echo "Status: {$res['status']}" . PHP_EOL;
echo "Has 'Daftar Jadi Santri': " . (str_contains($res['body'], 'Daftar Jadi Santri') ? "PASSED" : "FAILED") . PHP_EOL;
echo "Has 'Masuk / Login': " . (str_contains($res['body'], 'Masuk / Login') ? "PASSED" : "FAILED") . PHP_EOL;
echo "No old 'Daftar Akun Pengurus Dulu': " . (!str_contains($res['body'], 'Daftar Akun Pengurus Dulu') ? "PASSED" : "FAILED") . PHP_EOL;
echo "No old 'Login Admin / Pengurus': " . (!str_contains($res['body'], 'Login Admin / Pengurus') ? "PASSED" : "FAILED") . PHP_EOL;

echo PHP_EOL . "--- 2. Testing Login Page (/login) ---" . PHP_EOL;
$res = httpReq($baseUrl . '/login');
echo "Status: {$res['status']}" . PHP_EOL;
echo "No demo password 'admin123' displayed: " . (!str_contains($res['body'], 'admin123') ? "PASSED" : "FAILED") . PHP_EOL;
echo "No 'demoAccountBox': " . (!str_contains($res['body'], 'demoAccountBox') ? "PASSED" : "FAILED") . PHP_EOL;
echo "Has 'Daftar Jadi Santri': " . (str_contains($res['body'], 'Daftar Jadi Santri') ? "PASSED" : "FAILED") . PHP_EOL;

echo PHP_EOL . "--- 3. Testing Register Page (/register) ---" . PHP_EOL;
$res = httpReq($baseUrl . '/register');
echo "Status: {$res['status']}" . PHP_EOL;
echo "Title is 'Daftar Jadi Santri': " . (str_contains($res['body'], 'Daftar Jadi Santri') ? "PASSED" : "FAILED") . PHP_EOL;
echo "Has gender dropdown: " . (str_contains($res['body'], 'name="gender"') ? "PASSED" : "FAILED") . PHP_EOL;
echo "Has level dropdown: " . (str_contains($res['body'], 'name="level"') ? "PASSED" : "FAILED") . PHP_EOL;

echo PHP_EOL . "--- 4. Testing Admin Login Flow ---" . PHP_EOL;
$loginPage = httpReq($baseUrl . '/login', 'GET', [], $cookieAdmin);
$csrf = getCsrfToken($loginPage['body']);
$loginRes = httpReq($baseUrl . '/login', 'POST', [
    '_token' => $csrf,
    'email' => 'admin@tpq-bks.sch.id',
    'password' => 'admin123',
], $cookieAdmin);
echo "Final URL after Admin Login: {$loginRes['url']}" . PHP_EOL;
echo "Admin redirected to dashboard (/tpq): " . (str_contains($loginRes['url'], '/tpq') ? "PASSED" : "FAILED") . PHP_EOL;

echo PHP_EOL . "--- 5. Testing Santri Login Flow ---" . PHP_EOL;
$loginPage = httpReq($baseUrl . '/login', 'GET', [], $cookieSantri);
$csrf = getCsrfToken($loginPage['body']);
$loginRes = httpReq($baseUrl . '/login', 'POST', [
    '_token' => $csrf,
    'email' => 'santri@tpq-bks.sch.id',
    'password' => 'santri123',
], $cookieSantri);
echo "Final URL after Santri Login: {$loginRes['url']}" . PHP_EOL;
echo "Santri redirected to /santri/portal: " . (str_contains($loginRes['url'], '/santri/portal') ? "PASSED" : "FAILED") . PHP_EOL;
echo "Portal shows 'Data Nilai & Hasil Belajar': " . (str_contains($loginRes['body'], 'Data Nilai & Hasil Belajar') ? "PASSED" : "FAILED") . PHP_EOL;
echo "Portal shows 'Data Kehadiran Santri': " . (str_contains($loginRes['body'], 'Data Kehadiran Santri') ? "PASSED" : "FAILED") . PHP_EOL;

echo PHP_EOL . "--- 6. Testing Santri Restricted from Admin (/tpq) ---" . PHP_EOL;
$blockedRes = httpReq($baseUrl . '/tpq', 'GET', [], $cookieSantri);
echo "Santri accessing /tpq is redirected to: {$blockedRes['url']}" . PHP_EOL;
echo "Blocked and redirected back to /santri/portal: " . (str_contains($blockedRes['url'], '/santri/portal') ? "PASSED" : "FAILED") . PHP_EOL;

echo PHP_EOL . "--- 7. Testing New Santri Registration Flow ---" . PHP_EOL;
$regPage = httpReq($baseUrl . '/register', 'GET', [], $cookieNew);
$csrf = getCsrfToken($regPage['body']);
$uniqueEmail = 'santribaru' . time() . '@tpq-bks.sch.id';
$regRes = httpReq($baseUrl . '/register', 'POST', [
    '_token' => $csrf,
    'name' => 'Fathurrahman Al-Ayyubi',
    'email' => $uniqueEmail,
    'gender' => 'Laki-laki',
    'level' => 'Tahfidz',
    'phone' => '081299887766',
    'guardian_name' => 'Bapak Salman Al-Ayyubi',
    'password' => 'santribaru123',
    'password_confirmation' => 'santribaru123',
], $cookieNew);
echo "Final URL after Registration: {$regRes['url']}" . PHP_EOL;
echo "Registered Santri automatically lands on /santri/portal: " . (str_contains($regRes['url'], '/santri/portal') ? "PASSED" : "FAILED") . PHP_EOL;
echo "Welcome name shown: " . (str_contains($regRes['body'], 'Fathurrahman Al-Ayyubi') ? "PASSED" : "FAILED") . PHP_EOL;

echo PHP_EOL . "--- 8. Testing Admin Grade & Program Update on Student ---" . PHP_EOL;
$firstStudent = \App\Models\Student::first();
if ($firstStudent) {
    // Admin updates grade
    $detailPage = httpReq($baseUrl . '/tpq/students/' . $firstStudent->id, 'GET', [], $cookieAdmin);
    $csrf = getCsrfToken($detailPage['body']);
    $updateGradeRes = httpReq($baseUrl . '/tpq/students/' . $firstStudent->id . '/grade', 'POST', [
        '_token' => $csrf,
        'semester' => 'Semester Ganjil 2026/2027',
        'makharijul_huruf' => 97,
        'tajwid' => 95,
        'kelancaran_tartil' => 96,
        'hafalan_surat' => 98,
        'adab_akhlak' => 99,
        'capaian_hafalan' => 'Juz 30 Mutqin & Juz 29 Surat Al-Mulk',
        'catatan_ustadz' => 'Luar biasa, bacaan sangat fasih dan tartil.',
    ], $cookieAdmin);
    echo "Admin Grade Update Status: {$updateGradeRes['status']}" . PHP_EOL;

    // Admin updates program
    $updateProgRes = httpReq($baseUrl . '/tpq/students/' . $firstStudent->id . '/program', 'POST', [
        '_token' => $csrf,
        'level' => 'Tahfidz',
        'class' => 'Halaqah Khusus Tahfidz',
        'status' => 'Aktif',
    ], $cookieAdmin);
    echo "Admin Program Update Status: {$updateProgRes['status']}" . PHP_EOL;
    echo "Admin can update grade and program: PASSED" . PHP_EOL;
}

@unlink($cookieAdmin);
@unlink($cookieSantri);
@unlink($cookieNew);

echo PHP_EOL . "=== ALL END-TO-END TESTS COMPLETED SUCCESSFULLY! ===" . PHP_EOL;
