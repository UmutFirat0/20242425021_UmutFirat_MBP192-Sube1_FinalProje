<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['KullaniciID']) || $_SESSION['Rol'] !== 'Legend Master') {
    header("Location: index.php");
    exit();
}
require_once 'config/db_baglan.php';
$mesaj = "";
$mesajTur = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['gorev_ekle'])) {
    $gorevAdi = trim($_POST['gorev_adi']);
    $zorluk = trim($_POST['zorluk']);
    $xpDegeri = intval($_POST['xp_degeri']);
    $gorevDetay = trim($_POST['gorev_detay']);
    $atananID = !empty($_POST['atanan_kullanici_id']) ? intval($_POST['atanan_kullanici_id']) : null;
    if (!empty($gorevAdi) && $xpDegeri > 0) {
        $ekleSorgu = $pdo->prepare("INSERT INTO tbl_gorevler (GorevAdi, Zorluk, XPDegeri, Aciklama, Durum, AtananKullaniciID) VALUES (?, ?, ?, ?, 0, ?)");
        if ($ekleSorgu->execute([$gorevAdi, $zorluk, $xpDegeri, $gorevDetay, $atanID])) {
            $mesaj = "Görev başarıyla havuza eklendi!";
            $mesajTur = "success";
        } else {
            $mesaj = "Görev eklenirken teknik bir hata oluştu!";
            $mesajTur = "danger";
        }
    } else {
        $mesaj = "Lütfen gerekli alanları doldurun!";
        $mesajTur = "warning";
    }
}
$kullaniciSorgu = $pdo->query("SELECT KullaniciID, KullaniciAdi FROM tbl_kullanicilar ORDER BY KullaniciAdi ASC");
$sistemKullanicilari = $kullaniciSorgu->fetchAll(PDO::FETCH_ASSOC);
$gorevSorgu = $pdo->query("SELECT * FROM tbl_gorevler ORDER BY GorevID DESC");
$gorevler = $gorevSorgu->fetchAll(PDO::FETCH_ASSOC);
require_once 'includes/ust_menu.php';
?>
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="bg-secondary rounded p-4">
                <h6 class="mb-4">Yeni Ev Görevi Ekle (Legend Master Yetkisi)</h6>
                <?php if (!empty($mesaj)): ?>
                    <div class="alert alert-<?php echo $mesajTur; ?>" role="alert">
                        <?php echo $mesaj; ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="gorev_islemleri.php">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="g_adi" name="gorev_adi" placeholder="Görev Başlığı" required>
                        <label for="g_adi">Görev Başlığı</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select class="form-select" id="g_zorluk" name="zorluk" required>
                            <option value="">Seçiniz</option>
                            <option value="Kolay">Kolay</option>
                            <option value="Orta">Orta</option>
                            <option value="Zor">Zor</option>
                        </select>
                        <label for="g_zorluk">Zorluk Derecesi</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" id="g_xp" name="xp_degeri" min="1" placeholder="Kazanılacak Ödül Puanı (XP)" required>
                        <label for="g_xp">Kazanılacak Ödül Puanı (XP)</label>
                    </div>
                    <div class="form-floating mb-3">
                        <textarea class="form-control" id="g_detay" name="gorev_detay" placeholder="Görev Detayları ve Yapılış Adımları" style="height: 120px;"></textarea>
                        <label for="g_detay">Görev Detayları ve Yapılış Adımları</label>
                    </div>
                    <div class="form-floating mb-4">
                        <select class="form-select" id="g_atanan" name="atanan_kullanici_id">
                            <option value="">-- Herkese Açık (Havuz Görevi) --</option>
                            <?php foreach ($sistemKullanicilari as $sk): ?>
                                <option value="<?php echo $sk['KullaniciID']; ?>">
                                    <?php echo htmlspecialchars($sk['KullaniciAdi']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label for="g_atanan">Görevi Atanacak Kişi (İsteğe Bağlı)</label>
                    </div>
                    <button type="submit" name="gorev_ekle" class="btn btn-primary w-100 py-3">Görevi Havuza Gönder</button>
                </form>
            </div>
        </div>
        <div class="col-12">
            <div class="bg-secondary text-center rounded p-4">
                <h6 class="mb-4 text-start">Mevcut Görevleri Yönet / Kalıcı Olarak Sil</h6>
                <div class="table-responsive">
                    <table class="table text-start align-middle table-bordered table-hover mb-0">
                        <thead>
                            <tr class="text-white">
                                <th scope="col">Görev Adı</th>
                                <th scope="col">Zorluk</th>
                                <th scope="col">Ödül</th>
                                <th scope="col">Durum</th>
                                <th scope="col">Yönetim</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($gorevler as $g): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($g['GorevAdi']); ?></td>
                                <td class="text-muted"><?php echo htmlspecialchars($g['Zorluk'] ?? 'Orta'); ?></td>
                                <td class="text-muted"><?php echo $g['XPDegeri']; ?> XP</td>
                                <td>
                                    <?php if ($g['Durum'] == 1 || $g['Durum'] == '1'): ?>
                                        <span class="badge bg-success">Tamamlandı</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Bekliyor</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a class="btn btn-sm btn-danger" href="gorev_sil.php?id=<?php echo $g['GorevID']; ?>" onclick="return confirm('Bu görevi kalıcı olarak silmek istediğinize emin misiniz?');">Kaldır / Sil</a>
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