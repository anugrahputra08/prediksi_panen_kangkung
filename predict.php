<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Proses form jika ada data dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ph = $_POST['ph'] ?? 0;
    $nutrient = $_POST['nutrient'] ?? 0;
    $temperature = $_POST['temperature'] ?? 0;
    $humidity = $_POST['humidity'] ?? 0;
    $light = $_POST['light'] ?? 0;
    $plant_age = $_POST['plant_age'] ?? 0;
    
    // Validasi input
    $errors = [];
    if ($ph < 0 || $ph > 14) $errors[] = "Nilai pH harus antara 0-14";
    if ($nutrient < 0) $errors[] = "Konsentrasi nutrisi tidak boleh negatif";
    if ($plant_age < 0) $errors[] = "Usia tanaman tidak boleh negatif";
    
    if (empty($errors)) {
        // Simpan data input ke database
        try {
            $query = "INSERT INTO predictions 
                     (ph, nutrient, temperature, humidity, light, plant_age, predicted_yield, prediction_date) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
            
            // Hitung prediksi sederhana
            $predicted_yield = calculate_yield($ph, $nutrient, $temperature, $humidity, $light, $plant_age);
            
            $stmt = $db->prepare($query);
            $stmt->execute([
                $ph, $nutrient, $temperature, $humidity, $light, $plant_age, $predicted_yield
            ]);
            
            // Redirect ke halaman hasil
            $_SESSION['prediction_result'] = [
                'parameters' => $_POST,
                'predicted_yield' => $predicted_yield,
                'recommendations' => generate_recommendations($ph, $nutrient, $temperature, $humidity, $light, $plant_age)
            ];
            
            header("Location: predict.php?result=1");
            exit();
            
        } catch(PDOException $e) {
            $errors[] = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}

// Fungsi untuk menghitung prediksi hasil panen
function calculate_yield($ph, $nutrient, $temp, $humidity, $light, $age) {
    // Model prediksi sederhana (dalam implementasi nyata, gunakan model ML)
    $base_yield = 2.5; // kg/m2
    
    // Faktor penyesuaian
    $ph_factor = max(0.7, min(1.3, 1 - abs($ph - 6.5) / 2));
    $nutrient_factor = max(0.8, min(1.2, $nutrient / 1200));
    $temp_factor = max(0.8, min(1.2, 1 - abs($temp - 25) / 10));
    $humidity_factor = max(0.9, min(1.1, $humidity / 70));
    $light_factor = max(0.9, min(1.1, $light / 15000));
    $age_factor = min(1, $age / 30);
    
    $yield = $base_yield * $ph_factor * $nutrient_factor * $temp_factor * $humidity_factor * $light_factor * $age_factor;
    
    return round($yield, 2);
}

// Fungsi untuk menghasilkan rekomendasi
function generate_recommendations($ph, $nutrient, $temp, $humidity, $light, $age) {
    $recommendations = [];
    
    // Rekomendasi pH
    if ($ph < 5.8) {
        $recommendations[] = "Tingkatkan pH air ke range 5.8-6.8 dengan menambah larutan pH Up";
    } elseif ($ph > 6.8) {
        $recommendations[] = "Turunkan pH air ke range 5.8-6.8 dengan menambah larutan pH Down";
    }
    
    // Rekomendasi nutrisi
    if ($nutrient < 1000) {
        $recommendations[] = "Tambah konsentrasi nutrisi ke range 1000-1400 ppm untuk pertumbuhan optimal";
    } elseif ($nutrient > 1400) {
        $recommendations[] = "Kurangi konsentrasi nutrisi ke range 1000-1400 ppm untuk menghindari keracunan";
    }
    
    // Rekomendasi suhu
    if ($temp < 22) {
        $recommendations[] = "Tingkatkan suhu ke range 22-28°C dengan menggunakan pemanas atau menutup sistem";
    } elseif ($temp > 28) {
        $recommendations[] = "Turunkan suhu ke range 22-28°C dengan meningkatkan sirkulasi udara atau pendingin";
    }
    
    // Rekomendasi kelembaban
    if ($humidity < 60) {
        $recommendations[] = "Tingkatkan kelembaban ke range 60-80% dengan humidifier atau mengurangi ventilasi";
    } elseif ($humidity > 80) {
        $recommendations[] = "Turunkan kelembaban ke range 60-80% dengan meningkatkan sirkulasi udara";
    }
    
    // Rekomendasi cahaya
    if ($light < 12000) {
        $recommendations[] = "Tingkatkan intensitas cahaya ke minimal 12000 lux untuk fotosintesis optimal";
    } elseif ($light > 18000) {
        $recommendations[] = "Kurangi intensitas cahaya ke maksimal 18000 lux untuk menghindari stres tanaman";
    }
    
    // Rekomendasi usia panen
    if ($age >= 28) {
        $recommendations[] = "Tanaman sudah siap panen (usia optimal 28-35 hari)";
    } elseif ($age >= 21) {
        $recommendations[] = "Tanaman akan siap panen dalam ".(28 - $age)." hari lagi";
    }
    
    if (empty($recommendations)) {
        $recommendations[] = "Parameter tumbuh sudah optimal. Pertahankan kondisi ini untuk hasil maksimal.";
    }
    
    return $recommendations;
}

// Tampilkan hasil jika ada
if (isset($_GET['result']) && isset($_SESSION['prediction_result'])) {
    $result = $_SESSION['prediction_result'];
    unset($_SESSION['prediction_result']);
    ?>
    
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h3 class="card-title mb-0"><i class="fas fa-check-circle me-2"></i>Hasil Prediksi</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h4>Parameter Input:</h4>
                    <ul class="list-group mb-4">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            pH Air
                            <span class="badge bg-primary rounded-pill"><?php echo $result['parameters']['ph']; ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Konsentrasi Nutrisi
                            <span class="badge bg-primary rounded-pill"><?php echo $result['parameters']['nutrient']; ?> ppm</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Suhu
                            <span class="badge bg-primary rounded-pill"><?php echo $result['parameters']['temperature']; ?> °C</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Kelembaban
                            <span class="badge bg-primary rounded-pill"><?php echo $result['parameters']['humidity']; ?>%</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Intensitas Cahaya
                            <span class="badge bg-primary rounded-pill"><?php echo $result['parameters']['light']; ?> lux</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Usia Tanaman
                            <span class="badge bg-primary rounded-pill"><?php echo $result['parameters']['plant_age']; ?> hari</span>
                        </li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-success">
                        <h4 class="alert-heading">Perkiraan Hasil Panen:</h4>
                        <h1 class="display-4 text-center"><?php echo $result['predicted_yield']; ?> kg/m²</h1>
                        <hr>
                        <p class="mb-0 text-center">Untuk tanaman usia <?php echo $result['parameters']['plant_age']; ?> hari</p>
                    </div>
                </div>
            </div>
            
            <h4 class="mt-4"><i class="fas fa-lightbulb me-2"></i>Rekomendasi:</h4>
            <div class="list-group">
                <?php foreach ($result['recommendations'] as $rec): ?>
                <div class="list-group-item"><?php echo $rec; ?></div>
                <?php endforeach; ?>
            </div>
            
            <div class="mt-4 text-center">
                <a href="predict.php" class="btn btn-primary me-2"><i class="fas fa-redo me-1"></i> Prediksi Lagi</a>
                <a href="dashboard.php" class="btn btn-success"><i class="fas fa-chart-line me-1"></i> Lihat Dashboard</a>
            </div>
        </div>
    </div>
    
    <?php
} else {
    // Tampilkan form prediksi
    ?>
    
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0"><i class="fas fa-calculator me-2"></i>Form Prediksi Panen</h3>
        </div>
        <div class="card-body">
            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <h5><i class="fas fa-exclamation-triangle me-2"></i>Error:</h5>
                <ul>
                    <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="predict.php">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="ph" class="form-label">pH Air (0-14)</label>
                            <input type="number" step="0.1" class="form-control" id="ph" name="ph" 
                                   min="0" max="14" value="<?php echo $_POST['ph'] ?? 6.5; ?>" required>
                            <div class="form-text">pH optimal untuk kangkung: 5.8-6.8</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="nutrient" class="form-label">Konsentrasi Nutrisi (ppm)</label>
                            <input type="number" class="form-control" id="nutrient" name="nutrient" 
                                   min="0" value="<?php echo $_POST['nutrient'] ?? 1200; ?>" required>
                            <div class="form-text">Range optimal: 1000-1400 ppm</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="temperature" class="form-label">Suhu (°C)</label>
                            <input type="number" step="0.1" class="form-control" id="temperature" name="temperature" 
                                   value="<?php echo $_POST['temperature'] ?? 25; ?>" required>
                            <div class="form-text">Range optimal: 22-28°C</div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="humidity" class="form-label">Kelembaban Relatif (%)</label>
                            <input type="number" step="0.1" class="form-control" id="humidity" name="humidity" 
                                   min="0" max="100" value="<?php echo $_POST['humidity'] ?? 70; ?>" required>
                            <div class="form-text">Range optimal: 60-80%</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="light" class="form-label">Intensitas Cahaya (lux)</label>
                            <input type="number" class="form-control" id="light" name="light" 
                                   min="0" value="<?php echo $_POST['light'] ?? 15000; ?>" required>
                            <div class="form-text">Range optimal: 12000-18000 lux</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="plant_age" class="form-label">Usia Tanaman (hari)</label>
                            <input type="number" class="form-control" id="plant_age" name="plant_age" 
                                   min="0" value="<?php echo $_POST['plant_age'] ?? 21; ?>" required>
                            <div class="form-text">Usia panen optimal: 28-35 hari</div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-3">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-calculator me-2"></i>Hitung Prediksi
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header bg-info text-white">
            <h3 class="card-title mb-0"><i class="fas fa-info-circle me-2"></i>Panduan Penggunaan</h3>
        </div>
        <div class="card-body">
            <ol>
                <li>Isi semua parameter pertumbuhan kangkung hidroponik</li>
                <li>Pastikan nilai yang dimasukkan sesuai dengan kondisi aktual</li>
                <li>Klik tombol "Hitung Prediksi" untuk melihat hasil</li>
                <li>Sistem akan memberikan estimasi hasil panen dan rekomendasi</li>
                <li>Catat hasil prediksi untuk analisis lebih lanjut</li>
            </ol>
            <p class="mb-0">Untuk hasil terbaik, lakukan pengukuran parameter secara berkala dan akurat.</p>
        </div>
    </div>
    
    <?php
}

require_once 'includes/footer.php';
?>