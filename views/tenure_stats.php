<?php
/**
 * FILE: views/tenure_stats.php
 * FUNGSI: Menampilkan statistik masa kerja
 */
include 'views/header.php';
?>

<h2>Statistik Masa Kerja Karyawan</h2>
<p style="margin-bottom: 2rem; color: #666;">
    Menampilkan karyawan berdasarkan masa kerja (Junior: < 1 tahun, Middle: 1-3 tahun, Senior:
>3 tahun)
</p>

<table class="data-table">
    <thead>
        <tr>
            <th>Level Masa Kerja</th>
            <th>Jumlah Karyawan</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($stats->rowCount() > 0): ?>
            <?php while ($row = $stats->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($row['experience_level']); ?></strong>
                    </td>
                    <td>
                        <span style="font-size: 1.2rem; font-weight: bold; color: #667eea;">
                            <?php echo $row['total_employees']; ?> orang
                        </span>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="2" style="text-align: center; padding: 2rem;">
                    <p>Tidak ada data statistik masa kerja untuk ditampilkan.</p>
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'views/footer.php'; ?>