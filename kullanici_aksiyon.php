<?php
session_start();
if (!isset($_SESSION['KullaniciID']) || $_SESSION['Rol'] !== 'Legend Master') {
    header("Location: index.php");
    exit();
}
require_once 'config/db_baglan.php';
if (isset($_GET['islem']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $islem = $_GET['islem'];
    if ($id > 0 && $id != $_SESSION['KullaniciID']) {
        $kontrolSorgu = $pdo->prepare("SELECT * FROM tbl_kullanicilar WHERE KullaniciID = ?");
        $kontrolSorgu->execute([$id]);
        $hedefKullanici = $kontrolSorgu->fetch(PDO::FETCH_ASSOC);
        if ($hedefKullanici && $hedefKullanici['KullaniciAdi'] !== 'umutfirat') {
            if ($_SESSION['KullaniciAdi'] === 'umutfirat' || $hedefKullanici['Rol'] !== 'Legend Master') {
                if ($islem === 'sil') {
                    $pdo->query("SET FOREIGN_KEY_CHECKS = 0");
                    $sorgu = $pdo->prepare("DELETE FROM tbl_kullanicilar WHERE KullaniciID = ?");
                    $sorgu->execute([$id]);
                    $pdo->query("SET FOREIGN_KEY_CHECKS = 1");
                } elseif ($islem === 'rol') {
                    $yeniRol = ($hedefKullanici['Rol'] === 'Legend Master') ? 'Oyuncu' : 'Legend Master';
                    $guncelle = $pdo->prepare("UPDATE tbl_kullanicilar SET Rol = ? WHERE KullaniciID = ?");
                    $guncelle->execute([$yeniRol, $id]);
                }
            }
        }
    }
}
header("Location: kullanici_yonetimi.php");
exit();