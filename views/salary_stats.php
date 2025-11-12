<?php
/**
 * FILE: views/salary_stats.php
 * FUNGSI: Menampilkan statistik gaji
 */
include 'views/header.php';
?>

<h2>Statistik Gaji per Departemen</h2>
<p style="margin-bottom: 2rem; color: #666;">
    Menampilkan rata-rata gaji, gaji tertinggi, gaji terendah per departemen.
</p>

<table class="data-table">
    <thead>
        <tr>
            <th>Departemen</th>
            <th>Gaji Rata-rata</th>
            <th>Gaji Tertinggi</th>
            <th>Gaji Terendah</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($stats->rowCount() > 0): ?>
            <?php while ($row = $stats->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($row['department']); ?></strong>
                    </td>
                    <td>
                        <strong style="color: #667eea;">
                            Rp <?php echo number_format($row['avg_salary'], 0, ',', '.'); ?>
                        </strong>
                    </td>
                    <td>
                        <strong style="color: #27ae60;">
                            Rp <?php echo number_format($row['max_salary'], 0, ',', '.'); ?>
                        </strong>
                    </td>
                    <td>
                        <strong style="color: #dc3545;">
                            Rp <?php echo number_format($row['min_salary'], 0, ',', '.'); ?>
                        </strong>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" style="text-align: center; padding: 2rem;">
                    <p>Tidak ada data statistik gaji untuk ditampilkan.</p>
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'views/footer.php'; ?>