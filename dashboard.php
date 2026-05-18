<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Ambil data untuk chart
try {
    $query = "SELECT 
              DATE(prediction_date) as date,
              AVG(predicted_yield) as avg_yield
              FROM predictions
              GROUP BY DATE(prediction_date)
              ORDER BY date DESC
              LIMIT 7";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    $chart_data = $stmt->fetchAll();
    
    // Format data untuk Chart.js
    $labels = [];
    $data = [];
    
    foreach ($chart_data as $row) {
        $labels[] = date('d M', strtotime($row['date']));
        $data[] = $row['avg_yield'];
    }
    
    $labels = array_reverse($labels);
    $data = array_reverse($data);
    
} catch(PDOException $e) {
    $chart_error = "Gagal memuat data chart: " . $e->getMessage();
}

// Ambil data statistik
try {
    $stats_query = "SELECT 
                   COUNT(*) as total_prediksi,
                   AVG(predicted_yield) as avg_yield,
                   MAX(predicted_yield) as max_yield,
                   MIN(predicted_yield) as min_yield
                   FROM predictions";
    
    $stmt = $db->prepare($stats_query);
    $stmt->execute();
    $stats = $stmt->fetch();
    
} catch(PDOException $e) {
    $stats_error = "Gagal memuat statistik: " . $e->getMessage();
}
?>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0"><i class="fas fa-chart-line me-2"></i>Grafik Hasil Prediksi 7 Hari Terakhir</h3>
            </div>
            <div class="card-body">
                <?php if (isset($chart_error)): ?>
                <div class="alert alert-warning"><?php echo $chart_error; ?></div>
                <?php else: ?>
                <canvas id="yieldChart" height="200"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h3 class="card-title mb-0"><i class="fas fa-chart-pie me-2"></i>Statistik Prediksi</h3>
            </div>
            <div class="card-body">
                <?php if (isset($stats_error)): ?>
                <div class="alert alert-warning"><?php echo $stats_error; ?></div>
                <?php else: ?>
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="card bg-light p-3">
                            <h5 class="text-muted">Total Prediksi</h5>
                            <h3 class="text-primary"><?php echo $stats['total_prediksi']; ?></h3>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="card bg-light p-3">
                            <h5 class="text-muted">Rata-rata</h5>
                            <h3 class="text-success"><?php echo round($stats['avg_yield'], 2); ?> kg/m²</h3>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="card bg-light p-3">
                            <h5 class="text-muted">Tertinggi</h5>
                            <h3 class="text-success"><?php echo round($stats['max_yield'], 2); ?> kg/m²</h3>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="card bg-light p-3">
                            <h5 class="text-muted">Terendah</h5>
                            <h3 class="text-danger"><?php echo round($stats['min_yield'], 2); ?> kg/m²</h3>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-info text-white">
        <h3 class="card-title mb-0"><i class="fas fa-table me-2"></i>Data Prediksi Terbaru</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>pH</th>
                        <th>Nutrisi</th>
                        <th>Suhu</th>
                        <th>Kelembaban</th>
                        <th>Cahaya</th>
                        <th>Usia</th>
                        <th>Prediksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        $recent_query = "SELECT * FROM predictions ORDER BY prediction_date DESC LIMIT 5";
                        $stmt = $db->prepare($recent_query);
                        $stmt->execute();
                        $recent_data = $stmt->fetchAll();
                        
                        foreach ($recent_data as $row):
                    ?>
                    <tr>
                        <td><?php echo date('d M', strtotime($row['prediction_date'])); ?></td>
                        <td><?php echo $row['ph']; ?></td>
                        <td><?php echo $row['nutrient']; ?> ppm</td>
                        <td><?php echo $row['temperature']; ?>°C</td>
                        <td><?php echo $row['humidity']; ?>%</td>
                        <td><?php echo $row['light']; ?> lux</td>
                        <td><?php echo $row['plant_age']; ?> hari</td>
                        <td><strong><?php echo $row['predicted_yield']; ?> kg/m²</strong></td>
                    </tr>
                    <?php
                        endforeach;
                    } catch(PDOException $e) {
                        echo '<tr><td colspan="8" class="text-center">Gagal memuat data terbaru</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div class="text-center mt-3">
            <a href="data-historis.php" class="btn btn-outline-primary">Lihat Semua Data</a>
        </div>
    </div>
</div>

<script>
// Inisialisasi chart
document.addEventListener('DOMContentLoaded', function() {
    <?php if (!isset($chart_error) && !empty($labels)): ?>
    var ctx = document.getElementById('yieldChart').getContext('2d');
    var chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: 'Rata-rata Hasil Panen (kg/m²)',
                data: <?php echo json_encode($data); ?>,
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 2,
                tension: 0.1,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y + ' kg/m²';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    title: {
                        display: true,
                        text: 'Hasil Panen (kg/m²)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Tanggal'
                    }
                }
            }
        }
    });
    <?php endif; ?>
});
</script>

<?php
require_once 'includes/footer.php';
?>