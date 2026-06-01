<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['KullaniciID']) || $_SESSION['Rol'] !== 'Legend Master') {
    header("Location: index.php");
    exit();
}
require_once 'config/db_baglan.php';
$sorgu = $pdo->query("SELECT * FROM tbl_kullanicilar ORDER BY KullaniciID DESC");
$kullanicilar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
require_once 'includes/ust_menu.php';
?>
<div class="container-fluid pt-4 px-4">
    <div class="row g-4 justify-content-center">
        <div class="col-12">
            <div class="bg-dark text-white rounded p-4 mb-4 border border-secondary">
                <h5 class="text-primary mb-3"><i class="fa fa-info-circle me-2"></i>Sistem İş Akışı ve Rol Senaryoları Kılavuzu</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <h6 class="text-white mb-1">1. Legend Master (Yönetici Senaryosu)</h6>
                        <p class="text-white-50 small mb-0">Sistem hiyerarşisinin en üstünde yer alır. Görev havuzuna yeni operasyonlar ekleme, mevcut görevleri silme, kullanıcıların yetki rollerini değiştirme ve sistemi regüle etme yetkisine sahiptir.</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-white mb-1">2. Guardian / Oyuncu (İş Akışı Senaryosu)</h6>
                        <p class="text-white-50 small mb-0">Sisteme kayıt olan her kullanıcı 'Guardian' (Muhafız) olarak başlar. Havuzdaki boşta duran ev görevlerini üstlenir, görev tamamlandığında dinamik olarak veritabanında XP kazanır ve skor tablosunda yükselir.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="bg-secondary text-center rounded p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0">Sistem Kullanıcıları ve Yetki Yönetimi</h6>
                </div>
                <div class="table-responsive">
                    <table class="table text-start align-middle table-bordered table-hover mb-0">
                        <thead>
                            <tr class="text-white">
                                <th scope="col">Kullanıcı Adı</th>
                                <th scope="col">Mevcut Rol</th>
                                <th scope="col">Toplam Skor</th>
                                <th scope="col">Yönetim İşlemleri</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kullanicilar as $kullanici): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($kullanici['KullaniciAdi']); ?></td>
                                <td>
                                    <?php if ($kullanici['Rol'] === 'Legend Master'): ?>
                                        <span class="badge bg-danger">Legend Master</span>
                                    <?php else: ?>
                                        <span class="badge bg-info text-dark">Oyuncu</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $kullanici['ToplamXP']; ?> XP</td>
                                <td>
                                    <?php if ($kullanici['KullaniciID'] == $_SESSION['KullaniciID']): ?>
                                        <span class="text-muted">Aktif Oturum (Siz)</span>
                                    <?php elseif ($kullanici['KullaniciAdi'] === 'umutfirat'): ?>
                                        <span class="text-muted">Süper Admin Koruması</span>
                                    <?php elseif ($_SESSION['KullaniciAdi'] === 'umutfirat'): ?>
                                        <a class="btn btn-sm btn-warning me-2" href="kullanici_aksiyon.php?islem=rol&id=<?php echo $kullanici['KullaniciID']; ?>">Rolü Değiştir</a>
                                        <a class="btn btn-sm btn-danger" href="kullanici_aksiyon.php?islem=sil&id=<?php echo $kullanici['KullaniciID']; ?>" onclick="return confirm('Bu kullanıcıyı kalıcı olarak silmek istediğinize emin misiniz?');">Kullanıcıyı Sil</a>
                                    <?php elseif ($kullanici['Rol'] === 'Legend Master'): ?>
                                        <span class="text-muted">Yönetici Koruması</span>
                                    <?php else: ?>
                                        <a class="btn btn-sm btn-warning me-2" href="kullanici_aksiyon.php?islem=rol&id=<?php echo $kullanici['KullaniciID']; ?>">Rolü Değiştir</a>
                                        <a class="btn btn-sm btn-danger" href="kullanici_aksiyon.php?islem=sil&id=<?php echo $kullanici['KullaniciID']; ?>" onclick="return confirm('Bu kullanıcıyı kalıcı olarak silmek istediğinize emin misiniz?');">Kullanıcıyı Sil</a>
                                    <?php endif; ?>
                                </td>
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