<?php
session_start();
if (!isset($_SESSION['KullaniciID']) || $_SESSION['Rol'] !== 'Legend Master') {
    header("Location: index.php");
    exit();
}
require_once 'config/db_baglan.php';
if (isset($_GET['id'])) {
    $gorevID = intval($_GET['id']);
    if ($gorevID > 0) {
        $bulSorgu = $pdo->prepare("SELECT * FROM tbl_gorevler WHERE GorevID = ?");
        $bulSorgu->execute([$gorevID]);
        $gorev = $bulSorgu->fetch(PDO::FETCH_ASSOC);
        if ($gorev) {
            $xpDus = intval($gorev['XPDegeri']);
            if (!empty($gorev['AtananKullaniciID']) && intval($gorev['AtananKullaniciID']) > 0) {
                $uid = intval($gorev['AtananKullaniciID']);
                $xpSorgu = $pdo->prepare("UPDATE tbl_kullanicilar SET ToplamXP = ToplamXP - ? WHERE KullaniciID = ?");
                $xpSorgu->execute([$xpDus, $uid]);
            }
            $pdo->query("SET FOREIGN_KEY_CHECKS = 0");
            $sorgu = $pdo->prepare("DELETE FROM tbl_gorevler WHERE GorevID = ?");
            $sorgu->execute([$gorevID]);
            $pdo->query("SET FOREIGN_KEY_CHECKS = 1");
        }
    }
}
header("Location: gorev_islemleri.php");
exit();