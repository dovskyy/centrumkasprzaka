<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../inc/widget-zl.php';
cmk_require_login();
cmk_sprawdz_csrf();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$url = trim((string) ($_POST['profilZl'] ?? ''));
try {
    $wynik = cmk_profil_zl($url);
} catch (Throwable $e) {
    $wynik = ['blad' => $e instanceof RuntimeException ? $e->getMessage() : 'Nie udało się sprawdzić profilu.'];
}
$token = bin2hex(random_bytes(16));
$_SESSION['zl'][$token] = ['url' => $url, 'wynik' => $wynik];
$_SESSION['zl'] = array_slice($_SESSION['zl'], -20, null, true);
echo json_encode(['token' => $token] + $wynik);
