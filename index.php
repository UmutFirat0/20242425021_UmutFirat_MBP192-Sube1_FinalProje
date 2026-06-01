<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['KullaniciID'])) {
    header("Location: giris.php");
    exit();
}
require_once 'config/db_baglan.php';
$userID = $_SESSION['KullaniciID'];
$userSorgu = $pdo->prepare("SELECT * FROM tbl_kullanicilar WHERE KullaniciID = ?");
$userSorgu->execute([$userID]);
$mevcutKullanici = $userSorgu->fetch(PDO::FETCH_ASSOC);
$toplamXP = $mevcutKullanici['ToplamXP'] ?? 0;
$aktifGorevSorgu = $pdo->query("SELECT COUNT(*) FROM tbl_gorevler WHERE Durum = 0");
$aktifGorev = $aktifGorevSorgu->fetchColumn();
$tamamGorevSorgu = $pdo->query("SELECT COUNT(*) FROM tbl_gorevler WHERE Durum = 1");
$tamamlananGorev = $tamamGorevSorgu->fetchColumn();
$evSaglik = 100 - ($aktifGorev * 5);
if ($evSaglik < 0) {
    $evSaglik = 0;
}
if (isset($_GET['aksiyon']) && isset($_GET['id'])) {
    $gID = intval($_GET['id']);
    $aksiyon = $_GET['aksiyon'];
    if ($gID > 0) {
        if ($aksiyon === 'ustlen') {
            $uSorgu = $pdo->prepare("UPDATE tbl_gorevler SET AtananKullaniciID = ? WHERE GorevID = ? AND (AtananKullaniciID IS NULL OR AtananKullaniciID = 0)");
            $uSorgu->execute([$userID, $gID]);
        } elseif ($aksiyon === 'tamamla') {
            $gKontrol = $pdo->prepare("SELECT * FROM tbl_gorevler WHERE GorevID = ? AND AtananKullaniciID = ? AND Durum = 0");
            $gKontrol->execute([$gID, $userID]);
            $gVeri = $gKontrol->fetch(PDO::FETCH_ASSOC);
            if ($gVeri) {
                $gTamamla = $pdo->prepare("UPDATE tbl_gorevler SET Durum = 1 WHERE GorevID = ?");
                if ($gTamamla->execute([$gID])) {
                    $xpEkle = intval($gVeri['XPDegeri']);
                    $xpGuncelle = $pdo->prepare("UPDATE tbl_kullanicilar SET ToplamXP = ToplamXP + ? WHERE KullaniciID = ?");
                    $xpGuncelle->execute([$xpEkle, $userID]);
                }
            }
        }
    }
    header("Location: index.php");
    exit();
}
$gorevSorgu = $pdo->query("SELECT g.*, k.KullaniciAdi FROM tbl_gorevler g LEFT JOIN tbl_kullanicilar k ON g.AtananKullaniciID = k.KullaniciID ORDER BY g.GorevID DESC");
$gorevler = $gorevSorgu->fetchAll(PDO::FETCH_ASSOC);
$lSorgu = $pdo->query("SELECT KullaniciAdi, Rol, ToplamXP FROM tbl_kullanicilar ORDER BY ToplamXP DESC");
$liderlik_tablosu = $lSorgu->fetchAll(PDO::FETCH_ASSOC);
require_once 'includes/ust_menu.php';
?>
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-star fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Toplam XP Puanınız</p>
                    <h6 class="mb-0"><?php echo $toplamXP; ?> XP</h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-tasks fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Aktif Görevler</p>
                    <h6 class="mb-0"><?php echo $aktifGorev; ?> Görev</h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-check-circle fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Tamamlananlar</p>
                    <h6 class="mb-0"><?php echo $tamamlananGorev; ?> Görev</h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-heart fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Ev Konfor Sağlığı</p>
                    <h6 class="mb-0">%<?php echo $evSaglik; ?> HP</h6>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-8">
            <div class="bg-secondary text-center rounded p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0">Mevcut Görev Havuzu</h6>
                </div>
                <div class="table-responsive">
                    <table class="table text-start align-middle table-bordered table-hover mb-0">
                        <thead>
                            <tr class="text-white">
                                <th scope="col">Görev Adı</th>
                                <th scope="col">Zorluk</th>
                                <th scope="col">Ödül</th>
                                <th scope="col">Sorumlu</th>
                                <th scope="col">Durum</th>
                                <th scope="col">Aksiyon</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($gorevler as $g): ?>
                            <tr>
                                <td>
                                    <span class="text-white fw-bold" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#gModal<?php echo $g['GorevID']; ?>">
                                        <?php echo htmlspecialchars($g['GorevAdi']); ?>
                                    </span>
                                    <i class="fa fa-eye text-primary ms-2" style="cursor: pointer; font-size: 0.85rem;" data-bs-toggle="modal" data-bs-target="#gModal<?php echo $g['GorevID']; ?>"></i>
                                    <div class="modal fade" id="gModal<?php echo $g['GorevID']; ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content bg-secondary text-white border-0">
                                                <div class="modal-header border-bottom border-dark">
                                                    <h5 class="modal-title text-primary"><i class="fa fa-scroll me-2"></i><?php echo htmlspecialchars($g['GorevAdi']); ?></h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-start pt-3">
                                                    <p class="mb-0 text-white-50" style="line-height: 1.6; font-size: 0.95rem;">
                                                        <?php echo !empty($g['Aciklama']) ? nl2br(htmlspecialchars($g['Aciklama'])) : 'Bu göreve ait detaylı senaryo açıklaması tanımlanmamıştır.'; ?>
                                                    </p>
                                                </div>
                                                <div class="modal-footer border-0 pt-0">
                                                    <button type="button" class="btn btn-sm btn-outline-light" data-bs-dismiss="modal">Kapat</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-muted"><?php echo htmlspecialchars($g['Zorluk'] ?? 'Orta'); ?></td>
                                <td class="text-muted"><?php echo $g['XPDegeri']; ?> XP</td>
                                <td>
                                    <?php if (!empty($g['KullaniciAdi'])): ?>
                                        <span class="text-primary"><?php echo htmlspecialchars($g['KullaniciAdi']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">Boşta (Havuzda)</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($g['Durum'] == 1 || $g['Durum'] == '1'): ?>
                                        <span class="badge bg-success">Tamamlandı</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Bekliyor</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($g['Durum'] == 0 || $g['Durum'] == '0'): ?>
                                        <?php if (empty($g['AtananKullaniciID'])): ?>
                                            <a class="btn btn-sm btn-info text-dark" href="index.php?aksiyon=ustlen&id=<?php echo $g['GorevID']; ?>">Üstlen</a>
                                        <?php elseif (intval($g['AtananKullaniciID']) === intval($userID)): ?>
                                            <a class="btn btn-sm btn-success" href="index.php?aksiyon=tamamla&id=<?php echo $g['GorevID']; ?>">Tamamla</a>
                                        <?php else: ?>
                                            <span class="text-muted">Kilitli</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-xl-4">
            <div class="bg-secondary text-center rounded p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0">Efsaneler Skor Tablosu</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless table-hover mb-0">
                        <thead>
                            <tr class="text-white">
                                <th scope="col">Kullanıcı & Rütbe</th>
                                <th scope="col">Rol</th>
                                <th scope="col">Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($liderlik_tablosu as $lider): 
                                $liderXP = $lider['ToplamXP'] ?? 0;
                                $sub_rutbe_listesi = [
                                    "Baslangic" => "Squire (Çırak Muhafız)",
                                    "Orta_Seviye" => "Guardian (Ev Muhafızı)",
                                    "Zirve" => "Legend (Ev Efsanesi)"
                                ];
                                if ($lider['Rol'] === 'Legend Master') {
                                    $liderUnvan = "Legend Master";
                                } else {
                                    if ($liderXP >= 101) {
                                        $liderUnvan = $sub_rutbe_listesi["Zirve"];
                                    } elseif ($liderXP >= 41) {
                                        $liderUnvan = $sub_rutbe_listesi["Orta_Seviye"];
                                    } else {
                                        $liderUnvan = $sub_rutbe_listesi["Baslangic"];
                                    }
                                }
                            ?>
                            <tr>
                                <td>
                                    <span class="d-block text-white fw-bold" style="font-size: 0.9rem;"><?php echo htmlspecialchars($lider['KullaniciAdi']); ?></span>
                                    <small class="text-primary" style="font-size: 0.7rem; font-weight: 500;"><?php echo $liderUnvan; ?></small>
                                </td>
                                <td>
                                    <?php if ($lider['Rol'] === 'Legend Master'): ?>
                                        <small class="text-danger">Yönetici</small>
                                    <?php else: ?>
                                        <small class="text-info">Oyuncu</small>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo $lider['ToplamXP']; ?> XP</strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
require_once 'includes/alt_bilgi.php';
?>