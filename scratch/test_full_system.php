<?php

require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

function testUrl($method, $uri, $data = [], $sessionUser = null) {
    global $kernel;
    
    if ($sessionUser) {
        \Illuminate\Support\Facades\Auth::login($sessionUser);
    } else {
        \Illuminate\Support\Facades\Auth::logout();
    }
    
    $request = \Illuminate\Http\Request::create($uri, $method, $data);
    if ($sessionUser) {
        $request->setUserResolver(fn() => $sessionUser);
    }
    $response = $kernel->handle($request);
    $status = $response->getStatusCode();
    $content = $response->getContent();
    
    return ['status' => $status, 'content' => $content, 'response' => $response];
}

echo "=== TEST 1: Public Homepage ===" . PHP_EOL;
$resHome = testUrl('GET', '/');
echo "Status: " . $resHome['status'] . PHP_EOL;
$hasDaftarSantri = str_contains($resHome['content'], 'Daftar Jadi Santri');
$hasMasukLogin = str_contains($resHome['content'], 'Masuk / Login');
$hasDaftarPengurus = str_contains($resHome['content'], 'Daftar Akun Pengurus Dulu');
$hasLoginAdmin = str_contains($resHome['content'], 'Login Admin / Pengurus');
echo "Contains 'Daftar Jadi Santri': " . ($hasDaftarSantri ? "YES" : "NO") . PHP_EOL;
echo "Contains 'Masuk / Login': " . ($hasMasukLogin ? "YES" : "NO") . PHP_EOL;
echo "Old 'Daftar Akun Pengurus Dulu' removed: " . (!$hasDaftarPengurus ? "YES" : "NO") . PHP_EOL;
echo "Old 'Login Admin / Pengurus' removed: " . (!$hasLoginAdmin ? "YES" : "NO") . PHP_EOL;

echo PHP_EOL . "=== TEST 2: Login Page ===" . PHP_EOL;
$resLogin = testUrl('GET', '/login');
echo "Status: " . $resLogin['status'] . PHP_EOL;
$hasDemoBox = str_contains($resLogin['content'], 'demoAccountBox');
$hasDemoPass = str_contains($resLogin['content'], 'admin123');
$hasDaftarJadiSantri = str_contains($resLogin['content'], 'Daftar Jadi Santri');
echo "Demo account box removed: " . (!$hasDemoBox ? "YES" : "NO") . PHP_EOL;
echo "Visible password removed: " . (!$hasDemoPass ? "YES" : "NO") . PHP_EOL;
echo "Points to 'Daftar Jadi Santri': " . ($hasDaftarJadiSantri ? "YES" : "NO") . PHP_EOL;

echo PHP_EOL . "=== TEST 3: Register Page ===" . PHP_EOL;
$resReg = testUrl('GET', '/register');
echo "Status: " . $resReg['status'] . PHP_EOL;
$hasSantriTitle = str_contains($resReg['content'], 'Daftar Jadi Santri');
echo "Title is 'Daftar Jadi Santri': " . ($hasSantriTitle ? "YES" : "NO") . PHP_EOL;

echo PHP_EOL . "=== TEST 4: Role-based RBAC Check ===" . PHP_EOL;
$adminUser = \App\Models\User::where('role', 'admin')->first();
$santriUser = \App\Models\User::where('role', 'santri')->first();

echo "Admin user: " . ($adminUser ? $adminUser->email : 'NOT FOUND') . PHP_EOL;
echo "Santri user: " . ($santriUser ? $santriUser->email : 'NOT FOUND') . PHP_EOL;

if ($adminUser && $santriUser) {
    // Admin access /tpq
    $resAdminDashboard = testUrl('GET', '/tpq', [], $adminUser);
    echo "Admin access /tpq status: " . $resAdminDashboard['status'] . PHP_EOL;
    
    // Santri access /santri/portal
    $resSantriPortal = testUrl('GET', '/santri/portal', [], $santriUser);
    echo "Santri access /santri/portal status: " . $resSantriPortal['status'] . PHP_EOL;
    $hasGrades = str_contains($resSantriPortal['content'], 'Data Nilai & Hasil Belajar');
    $hasAttendance = str_contains($resSantriPortal['content'], 'Data Kehadiran Santri');
    echo "Santri portal contains Data Nilai: " . ($hasGrades ? "YES" : "NO") . PHP_EOL;
    echo "Santri portal contains Kehadiran: " . ($hasAttendance ? "YES" : "NO") . PHP_EOL;

    // Santri access /tpq (Should be blocked/redirected)
    $resSantriBlocked = testUrl('GET', '/tpq', [], $santriUser);
    echo "Santri access /tpq response status (should redirect 302): " . $resSantriBlocked['status'] . PHP_EOL;
}

echo PHP_EOL . "=== ALL TESTS COMPLETED ===" . PHP_EOL;
