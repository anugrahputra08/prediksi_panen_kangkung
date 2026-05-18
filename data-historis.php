<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

try {
    // Hitung total data
    $count_query = "SELECT COUNT(*) as total FROM predictions";
    $stmt = $db->prepare($count_query);
    $stmt->execute();
    $total_data = $stmt->fetch()['total'];
    $total_pages = ceil($total_data / $limit);
    
    // Ambil data dengan pagination
    $query = "SELECT * FROM predictions ORDER BY prediction_date DESC LIMIT :limit OFFSET :offset";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $predictions = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $error = "Gagal memuat data: " . $e->getMessage();
}
?>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title mb-0"><i class="fas fa-database me-2"></i>Data Historis Prediksi</h3>
    </div>
    <div class="card-body">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Tanggal</th>
                            <th>pH</th>
                            <th>Nutrisi (ppm)</th>
                            <th>Suhu (°C)</th>
                            <th>Kelembaban (%)</th>
                            <th>Prediksi Hasil (kg/m²)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($predictions as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['prediction_date']); ?></td>
                                <td><?php echo htmlspecialchars($row['ph']); ?></td>
                                <td><?php echo htmlspecialchars($row['nutrient']); ?></td>
                                <td><?php echo htmlspecialchars($row['temperature']); ?></td>
                                <td><?php echo htmlspecialchars($row['humidity']); ?></td>
                                <td><?php echo round($row['predicted_yield'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Navigasi Pagination -->
            <nav>
                <ul class="pagination justify-content-center mt-3">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
