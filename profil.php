
<?php
// profil kısmı fotoğraf ayarlanmasında zorlanmamdan dolayı
//  çoğunluğu yapay zeka yardımı ile yapıldı.
// profil kısmı fotoğraf ayarlanmasında zorlanmamdan dolayı
//  çoğunluğu yapay zeka yardımı ile yapıldı.
// profil kısmı fotoğraf ayarlanmasında zorlanmamdan dolayı
//  çoğunluğu yapay zeka yardımı ile yapıldı.
// profil kısmı fotoğraf ayarlanmasında zorlanmamdan dolayı
//  çoğunluğu yapay zeka yardımı ile yapıldı.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['KullaniciID'])) {
    header("Location: index.php");
    exit();
}
require_once 'config/db_baglan.php';
$mesaj = "";
$mesajTur = "";
$userID = $_SESSION['KullaniciID'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['profil_guncelle']) && !empty($_POST['cropped_image'])) {
        $imgData = $_POST['cropped_image'];
        if (preg_match('/^data:image\/(\w+);base64,/', $imgData, $type)) {
            $imgData = substr($imgData, strpos($imgData, ',') + 1);
            $type = strtolower($type[1]);
            if (in_array($type, ['jpg', 'jpeg', 'png'])) {
                $imgData = base64_decode($imgData);
                if ($imgData !== false) {
                    if (!is_dir('uploads')) {
                        mkdir('uploads', 0777, true);
                    }
                    $yeniAd = "profil_" . $userID . "_" . time() . "." . $type;
                    $hedefYol = "uploads/" . $yeniAd;
                    if (file_put_contents($hedefYol, $imgData)) {
                        $guncelleSorgu = $pdo->prepare("UPDATE tbl_kullanicilar SET ProfilResmi = ? WHERE KullaniciID = ?");
                        if ($guncelleSorgu->execute([$hedefYol, $userID])) {
                            $mesaj = "Profil fotoğrafınız başarıyla kırpıldı ve güncellendi!";
                            $mesajTur = "success";
                        } else {
                            $mesaj = "Veritabanı güncellenirken bir hata oluştu!";
                            $mesajTur = "danger";
                        }
                    } else {
                        $mesaj = "Dosya sunucuya yazılırken bir hata oluştu!";
                        $mesajTur = "danger";
                    }
                } else {
                    $mesaj = "Görsel verisi çözümlenemedi!";
                    $mesajTur = "danger";
                }
            } else {
                $mesaj = "Desteklenmeyen dosya formatı!";
                $mesajTur = "warning";
            }
        } else {
            $mesaj = "Geçersiz görsel verisi!";
            $mesajTur = "danger";
        }
    } elseif (isset($_POST['ikon_guncelle'])) {
        $secilenIkon = trim($_POST['secilen_ikon'] ?? '');
        if (!empty($secilenIkon)) {
            $guncelleSorgu = $pdo->prepare("UPDATE tbl_kullanicilar SET ProfilResmi = ? WHERE KullaniciID = ?");
            if ($guncelleSorgu->execute([$secilenIkon, $userID])) {
                $mesaj = "Hazır efsane ikonunuz başarıyla tanımlandı!";
                $mesajTur = "success";
            } else {
                $mesaj = "İkon güncellenirken teknik bir hata oluştu!";
                $mesajTur = "danger";
            }
        } else {
            $mesaj = "Lütfen bir ikon seçimi yapın!";
            $mesajTur = "warning";
        }
    } else {
        $eskiSifre = trim($_POST['eski_sifre'] ?? '');
        $yeniSifre = trim($_POST['yeni_sifre'] ?? '');
        if (!empty($eskiSifre) && !empty($yeniSifre)) {
            $sorgu = $pdo->prepare("SELECT Sifre FROM tbl_kullanicilar WHERE KullaniciID = ?");
            $sorgu->execute([$userID]);
            $user = $sorgu->fetch(PDO::FETCH_ASSOC);
            if ($user && $user['Sifre'] === $eskiSifre) {
                $guncelle = $pdo->prepare("UPDATE tbl_kullanicilar SET Sifre = ? WHERE KullaniciID = ?");
                $guncelle->execute([$yeniSifre, $userID]);
                $mesaj = "Şifreniz başarıyla güncellendi!";
                $mesajTur = "success";
            } else {
                $mesaj = "Mevcut şifreniz hatalı!";
                $mesajTur = "danger";
            }
        } else {
            $mesaj = "Lütfen tüm alanları doldurun!";
            $mesajTur = "warning";
        }
    }
}
$sorgu = $pdo->prepare("SELECT * FROM tbl_kullanicilar WHERE KullaniciID = ?");
$sorgu->execute([$userID]);
$profil = $sorgu->fetch(PDO::FETCH_ASSOC);
require_once 'includes/ust_menu.php';
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<style>
.avatar-grid-item input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}
.avatar-grid-item label {
    cursor: pointer;
    border: 2px solid #343a40;
    border-radius: 8px;
    padding: 8px;
    display: block;
    background-color: #191c24;
    transition: all 0.2s ease-in-out;
}
.avatar-grid-item label:hover {
    border-color: #eb1616;
}
.avatar-grid-item input[type="radio"]:checked + label {
    border-color: #eb1616 !important;
    background-color: rgba(235, 22, 22, 0.15) !important;
    box-shadow: 0 0 12px rgba(235, 22, 22, 0.7);
}
.cropper-container {
    max-height: 400px;
    overflow: hidden;
    background: #191c24;
}
#cropImageTarget {
    max-width: 100%;
    display: block;
}
</style>
<div class="container-fluid pt-4 px-4">
    <?php if (!empty($mesaj)): ?>
        <div class="alert alert-<?php echo $mesajTur; ?>" role="alert">
            <?php echo $mesaj; ?>
        </div>
    <?php endif; ?>
    <div class="row g-4 justify-content-center">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4 text-center">
                <h6 class="mb-4 text-start">Profil Bilgilerim</h6>
                <div class="mb-4 d-flex justify-content-center">
                    <img class="rounded-circle border border-3 border-primary" src="<?php echo !empty($profil['ProfilResmi']) ? $profil['ProfilResmi'] : 'assets/img/user.jpg'; ?>" alt="" style="width: 110px; height: 110px; object-fit: cover; object-position: center; display: block;">
                </div>
                <div class="mb-4 p-3 bg-dark rounded text-start">
                    <label class="form-label text-white-50 small mb-2">Bilgisayardan Özel Fotoğraf Kırp & Yükle</label>
                    <input class="form-control form-control-sm bg-secondary border-0 text-white" type="file" id="uploadFileSelector" accept="image/*">
                </div>
                <form method="POST" action="profil.php" class="mb-4 p-3 bg-dark rounded text-start">
                    <label class="form-label text-white small mb-3">Hazır RPG Karakter İkonlarından Seçin (16 Efsanevi Rol)</label>
                    <div class="row g-2 mb-2 text-center">
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_1" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Dragon" required>
                            <label for="av_1">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Dragon" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Ejderha</span>
                            </label>
                        </div>
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_2" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Orc">
                            <label for="av_2">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Orc" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Ork Savaşçısı</span>
                            </label>
                        </div>
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_3" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Skeleton">
                            <label for="av_3">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Skeleton" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">İskelet</span>
                            </label>
                        </div>
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_4" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Knight">
                            <label for="av_4">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Knight" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Menzilli Şövalye</span>
                            </label>
                        </div>
                    </div>
                    <div class="row g-2 mb-2 text-center">
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_5" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Wizard">
                            <label for="av_5">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Wizard" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Büyücü</span>
                            </label>
                        </div>
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_6" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Goblin">
                            <label for="av_6">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Goblin" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Hırsız Goblin</span>
                            </label>
                        </div>
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_7" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Demon">
                            <label for="av_7">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Demon" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Karanlık İblis</span>
                            </label>
                        </div>
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_8" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Vampire">
                            <label for="av_8">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Vampire" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Kont Vampir</span>
                            </label>
                        </div>
                    </div>
                    <div class="row g-2 mb-2 text-center">
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_9" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Golem">
                            <label for="av_9">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Golem" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Taş Golem</span>
                            </label>
                        </div>
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_10" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Ninja">
                            <label for="av_10">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Ninja" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Gölge Ninjası</span>
                            </label>
                        </div>
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_11" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Angel">
                            <label for="av_11">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Angel" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Medyum</span>
                            </label>
                        </div>
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_12" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Necromancer">
                            <label for="av_12">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Necromancer" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Ruh Çağıran</span>
                            </label>
                        </div>
                    </div>
                    <div class="row g-2 mb-3 text-center">
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_13" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Ghost">
                            <label for="av_13">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Ghost" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Hayalet</span>
                            </label>
                        </div>
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_14" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Elf">
                            <label for="av_14">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Elf" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Elf Okçusu</span>
                            </label>
                        </div>
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_15" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Cyborg">
                            <label for="av_15">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Cyborg" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Zırhlı Muhafız</span>
                            </label>
                        </div>
                        <div class="col-3 avatar-grid-item">
                            <input type="radio" id="av_16" name="secilen_ikon" value="https://api.dicebear.com/7.x/pixel-art/svg?seed=Phoenix">
                            <label for="av_16">
                                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=Phoenix" class="rounded mb-1" style="width: 45px; height: 45px; object-fit: cover; object-position: center;">
                                <span class="d-block text-muted small" style="font-size: 0.65rem;">Anka Kuşu</span>
                            </label>
                        </div>
                    </div>
                    <button type="submit" name="ikon_guncelle" class="btn btn-sm btn-primary w-100">Seçilen Karakter İkonunu Tanımla</button>
                </form>
                <div class="mb-3 text-start">
                    <label class="form-label text-white">Kullanıcı Adı</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($profil['KullaniciAdi']); ?>" disabled>
                </div>
                <div class="mb-3 text-start">
                    <label class="form-label text-white">Sistem Yetki Rolü</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($profil['Rol']); ?>" disabled>
                </div>
                <div class="mb-4 text-start">
                    <label class="form-label text-white">Toplam Kazanılan Deneyim</label>
                    <input type="text" class="form-control" value="<?php echo $profil['ToplamXP']; ?> XP" disabled>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Güvenlik ve Şifre Güncelleme</h6>
                <form method="POST" action="profil.php">
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control" id="floatingEski" name="eski_sifre" placeholder="Mevcut Şifre" required>
                        <label for="floatingEski">Mevcut Şifre</label>
                    </div>
                    <div class="form-floating mb-4">
                        <input type="password" class="form-control" id="floatingYeni" name="yeni_sifre" placeholder="Yeni Şifre" required>
                        <label for="floatingYeni">Yeni Şifre</label>
                    </div>
                    <button type="submit" class="btn btn-primary py-3 w-100">Yeni Şifreyi Kaydet</button>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="cropperModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-secondary border-0">
            <div class="modal-header border-bottom border-dark">
                <h5 class="modal-title text-white">Görseli Hizala ve Kırp</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="btnCropperClose"></button>
            </div>
            <div class="modal-body p-0">
                <div class="cropper-container">
                    <img id="cropImageTarget" src="">
                </div>
            </div>
            <div class="modal-footer border-0">
                <form method="POST" action="profil.php" id="croppedFormSubmitter" class="w-100 m-0">
                    <input type="hidden" id="hiddenCroppedString" name="cropped_image" value="">
                    <button type="submit" name="profil_guncelle" class="btn btn-primary w-100 py-2">Kırp ve Fotoğrafı Güncelle</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var fileInput = document.getElementById('uploadFileSelector');
    var imageTarget = document.getElementById('cropImageTarget');
    var modalElement = document.getElementById('cropperModal');
    var hiddenInput = document.getElementById('hiddenCroppedString');
    var closeBtn = document.getElementById('btnCropperClose');
    var bootstrapModal = new bootstrap.Modal(modalElement);
    var cropperInstance = null;
    fileInput.addEventListener('change', function(e) {
        var files = e.target.files;
        if (files && files.length > 0) {
            var file = files[0];
            var reader = new FileReader();
            reader.onload = function(event) {
                imageTarget.src = event.target.result;
                bootstrapModal.show();
            };
            reader.readAsDataURL(file);
        }
    });
    modalElement.addEventListener('shown.bs.modal', function() {
        cropperInstance = new Cropper(imageTarget, {
            aspectRatio: 1,
            viewMode: 1,
            dragMode: 'move',
            autoCropArea: 1,
            restore: false,
            guides: false,
            center: true,
            highlight: false,
            cropBoxMovable: false,
            cropBoxResizable: false,
            toggleDragModeOnDblclick: false
        });
    });
    modalElement.addEventListener('hidden.bs.modal', function() {
        if (cropperInstance) {
            cropperInstance.destroy();
            cropperInstance = null;
        }
        fileInput.value = "";
    });
    closeBtn.addEventListener('click', function() {
        bootstrapModal.hide();
    });
    document.getElementById('croppedFormSubmitter').addEventListener('submit', function(e) {
        if (cropperInstance) {
            var canvas = cropperInstance.getCroppedCanvas({
                width: 300,
                height: 300
            });
            hiddenInput.value = canvas.toDataURL('image/jpeg');
        }
    });
});
</script>
<?php
require_once 'includes/alt_bilgi.php';
?>