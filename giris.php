<?php
session_start();
require_once 'config/db_baglan.php';
$hata = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kullanici_adi = trim($_POST['kullanici_adi']);
    $sifre = trim($_POST['sifre']);
    if (!empty($kullanici_adi) && !empty($sifre)) {
        $sorgu = $pdo->prepare("SELECT * FROM Tbl_Kullanicilar WHERE KullaniciAdi = ? AND Sifre = ?");
        $sorgu->execute([$kullanici_adi, $sifre]);
        $kullanici = $sorgu->fetch();
        if ($kullanici) {
            $_SESSION['KullaniciID'] = $kullanici['KullaniciID'];
            $_SESSION['KullaniciAdi'] = $kullanici['KullaniciAdi'];
            $_SESSION['Rol'] = $kullanici['Rol'];
            header("Location: index.php");
            exit();
        } else {
            $hata = "Geçersiz kullanıcı adı veya şifre!";
        }
    } else {
        $hata = "Lütfen tüm alanları doldurun!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>HausLegend - Giriş Yap</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <link href="assets/img/favicon.ico" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet"> 
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="assets/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid position-relative d-flex p-0">
        <div id="spinner" class="show bg-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Yükleniyor...</span>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row h-100 align-items-center justify-content-center" style="min-height: 100vh;">
                <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
                    <div class="bg-secondary rounded p-4 p-sm-5 my-4 mx-3">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <a href="index.php">
                                <h3 class="text-primary"><i class="fa fa-gamepad me-2"></i>HausLegend</h3>
                            </a>
                            <h3>Giriş Yap</h3>
                        </div>
                        <?php if (!empty($hata)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $hata; ?>
                            </div>
                        <?php endif; ?>
                        <form method="POST" action="giris.php">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingInput" name="kullanici_adi" placeholder="Kullanıcı Adı" required>
                                <label for="floatingInput">Kullanıcı Adı</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input type="password" class="form-control" id="floatingPassword" name="sifre" placeholder="Şifre" required>
                                <label for="floatingPassword">Şifre</label>
                            </div>
                            <button type="submit" class="btn btn-primary py-3 w-100 mb-4">Giriş Yap</button>
                            <p class="text-center mb-0">Bir hesabınız yok mu? <a href="kayit_ol.php">Kayıt Ol</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/lib/chart/chart.min.js"></script>
    <script src="assets/lib/easing/easing.min.js"></script>
    <script src="assets/lib/waypoints/waypoints.min.js"></script>
    <script src="assets/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="assets/lib/tempusdominus/js/moment.min.js"></script>
    <script src="assets/lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="assets/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>