<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['KullaniciID'])) {
    header("Location: giris.php");
    exit();
}
require_once 'config/db_baglan.php';
if (isset($_GET['id'])) {
    $gorevID = intval($_GET['id']);
    $userID = $_SESSION['KullaniciID'];
    $gorevSorgu = $pdo->prepare("SELECT XPDegeri, Durum FROM tbl_gorevler WHERE GorevID = ?");
    $gorevSorgu->execute([$gorevID]);
    $gorev = $gorevSorgu->fetch(PDO::FETCH_ASSOC);
    if ($gorev && $gorev['Durum'] == 0) {
        $xp = $gorev['XPDegeri'];
        $guncelleGorev = $pdo->prepare("UPDATE tbl_gorevler SET Durum = 1, AtananKullaniciID = ? WHERE GorevID = ?");
        $guncelleGorev->execute([$userID, $gorevID]);
        $guncelleUser = $pdo->prepare("UPDATE tbl_kullanicilar SET ToplamXP = ToplamXP + ? WHERE KullaniciID = ?");
        $guncelleUser->execute([$xp, $userID]);
    }
}
header("Location: index.php");
exit();
?>