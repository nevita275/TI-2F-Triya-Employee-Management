<?php
/**
 * FILE: views/employee_overview.php
 * FUNGSI: Menampilkan ringkasan karyawan
 */
include 'views/header.php';
?>

<h2>Ringkasan Karyawan</h2>
<p style="margin-bottom: 2rem; color: #666;">
    Menampilkan total karyawan, total gaji per bulan, rata-rata masa kerja
</p>

<div class="dashboard-cards">
    <div class="card">
        <h3>Total Karyawan</h3>
        <div class="number">
            <?php echo $overview['total_employees']; ?>
        </div>
    </div>
    
    <div class="card">
        <h3>Total Gaji (per Bulan)</h3>
        <div class="number" style="font-size: 1.7rem;">
            Rp <?php echo number_format($overview['total_monthly_salary'], 0, ',', '.'); ?>
        </div>
    </div>

    <div class="card">
        <h3>Rata-rata Masa Kerja</h3>
        <div class="number">
            <?php echo $overview['avg_years_service']; ?> tahun
        </div>
    </div>
</div>

<?php include 'views/footer.php'; ?>