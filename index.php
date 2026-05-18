<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0"><i class="fas fa-info-circle me-2"></i>Tentang Sistem</h3>
            </div>
            <div class="card-body">
                <p>Sistem ini menggunakan teknologi AI untuk memprediksi hasil panen kangkung hidroponik berdasarkan parameter pertumbuhan tanaman.</p>
                <p>Fitur utama:</p>
                <ul>
                    <li>Prediksi hasil panen berdasarkan parameter lingkungan</li>
                    <li>Visualisasi data pertumbuhan tanaman</li>
                    <li>Rekomendasi untuk optimalisasi hasil panen</li>
                    <li>Pencatatan data historis</li>
                </ul>
                <a href="predict.php" class="btn btn-primary mt-2">Coba Prediksi Sekarang</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h3 class="card-title mb-0"><i class="fas fa-chart-line me-2"></i>Statistik Terkini</h3>
            </div>
            <div class="card-body">
                <?php
                try {
                    // Query untuk statistik
                    $query = "SELECT 
                             COUNT(*) as total_prediksi,
                             AVG(predicted_yield) as rata_rata,
                             MAX(predicted_yield) as maksimal,
                             MIN(predicted_yield) as minimal
                             FROM predictions";
                    
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    $stats = $stmt->fetch();

                    if ($stats) {
                        echo '<div class="row text-center">';

                        echo '<div class="col-md-6 mb-3"><div class="card bg-light p-3">';
                        echo '<h5 class="text-muted">Total Prediksi</h5>';
                        echo '<h3 class="text-primary">' . $stats['total_prediksi'] . '</h3>';
                        echo '</div></div>';

                        echo '<div class="col-md-6 mb-3"><div class="card bg-light p-3">';
                        echo '<h5 class="text-muted">Rata-rata Hasil</h5>';
                        echo '<h3 class="text-success">' . round($stats['rata_rata'], 2) . ' kg/m²</h3>';
                        echo '</div></div>';

                        echo '<div class="col-md-6 mb-3"><div class="card bg-light p-3">';
                        echo '<h5 class="text-muted">Hasil Tertinggi</h5>';
                        echo '<h3 class="text-success">' . round($stats['maksimal'], 2) . ' kg/m²</h3>';
                        echo '</div></div>';

                        echo '<div class="col-md-6 mb-3"><div class="card bg-light p-3">';
                        echo '<h5 class="text-muted">Hasil Terendah</h5>';
                        echo '<h3 class="text-danger">' . round($stats['minimal'], 2) . ' kg/m²</h3>';
                        echo '</div></div>';

                        echo '</div>';
                    } else {
                        echo '<div class="alert alert-info">Belum ada data prediksi.</div>';
                    }
                } catch(PDOException $e) {
                    echo '<div class="alert alert-warning">Database belum diinisialisasi. Silakan buat tabel terlebih dahulu.</div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-secondary text-white">
        <h3 class="card-title mb-0"><i class="fas fa-image me-2"></i>Ilustrasi Kangkung Hidroponik</h3>
    </div>
    <div class="card-body text-center">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSNAV-rPah7X2uBoWyIDd_prmJroH0uYWD56A&s" 
             alt="Kangkung Hidroponik" class="img-fluid rounded" style="max-height: 300px;">
        <p class="mt-3">Contoh tanaman kangkung hidroponik dalam sistem pertanian urban.</p>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
