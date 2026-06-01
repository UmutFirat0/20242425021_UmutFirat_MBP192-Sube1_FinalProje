<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['KullaniciID'])) {
    header("Location: giris.php");
    exit();
}
require_once 'config/db_baglan.php';
$sorgu = $pdo->query("SELECT KullaniciAdi, Rol, ToplamXP FROM Tbl_Kullanicilar ORDER BY ToplamXP DESC");
$skorlar = $sorgu->fetchAll();
require_once 'includes/ust_menu.php';
?>
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4 justify-content-center">
                    <div class="col-12">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Muhafızlar Skor Tablosu (Efsaneler Kürsüsü)</h6>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr class="text-white">
                                            <th scope="col">Sıra</th>
                                            <th scope="col">Muhafız Adı</th>
                                            <th scope="col">Klan Rolü</th>
                                            <th scope="col">Toplam Tecrübe Puanı (XP)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $sira = 1;
                                        foreach ($skorlar as $skor): 
                                        ?>
                                        <tr>
                                            <th scope="row"><?php echo $sira++; ?></th>
                                            <td><?php echo htmlspecialchars($skor['KullaniciAdi']); ?></td>
                                            <td><?php echo htmlspecialchars($skor['Rol']); ?></td>
                                            <td><span class="text-primary fw-bold"><?php echo $skor['ToplamXP']; ?> XP</span></td>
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