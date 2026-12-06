<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/indo_rpl/');
include ROOTPATH . '/includes/header.php';
include ROOTPATH . '/config/config.php';

// Ambil data ringkasan
$total_kasir = 0;
$total_produk = 0;
$total_donasi = 0;
$total_transaksi = 0;
$total_pendapatan = 0;

$q1 = mysqli_query($connection, "SELECT COUNT(*) AS total FROM kasir");
if ($q1) {
    $total_kasir = mysqli_fetch_assoc($q1)['total'] ?? 0;
}

$q2 = mysqli_query($connection, "SELECT COUNT(*) AS total FROM produk");
if ($q2) {
    $total_produk = mysqli_fetch_assoc($q2)['total'] ?? 0;
}

$q3 = mysqli_query($connection, "SELECT COUNT(*) AS total FROM donasi");
if ($q3) {
    $total_donasi = mysqli_fetch_assoc($q3)['total'] ?? 0;
}

$q4 = mysqli_query($connection, "SELECT COUNT(*) AS total FROM transaksi");
if ($q4) {
    $total_transaksi = mysqli_fetch_assoc($q4)['total'] ?? 0;
}

$q5 = mysqli_query($connection, "SELECT SUM(total) AS total FROM transaksi");
if ($q5) {
    $row = mysqli_fetch_assoc($q5);
    $total_pendapatan = $row['total'] ?? 0;
}
?>

<div class="dashboard-wrapper">
    <h2>Dashboard</h2>
    <p class="dashboard-subtitle">Ringkasan Data Indomaret</p>

    <div class="dashboard-cards">
        <div class="dash-card card-kasir">
            <div class="dash-card-label">TOTAL KASIR</div>
            <div class="dash-card-value"><?php echo $total_kasir; ?></div>
            <div class="dash-card-desc">Kasir Terdaftar</div>
        </div>

        <div class="dash-card card-produk">
            <div class="dash-card-label">TOTAL PRODUK</div>
            <div class="dash-card-value"><?php echo $total_produk; ?></div>
            <div class="dash-card-desc">Produk Tersedia</div>
        </div>

        <div class="dash-card card-donasi">
            <div class="dash-card-label">TOTAL DONASI</div>
            <div class="dash-card-value"><?php echo $total_donasi; ?></div>
            <div class="dash-card-desc">Program Donasi</div>
        </div>

        <div class="dash-card card-transaksi">
            <div class="dash-card-label">TOTAL TRANSAKSI</div>
            <div class="dash-card-value"><?php echo $total_transaksi; ?></div>
            <div class="dash-card-desc">Transaksi Tercatat</div>
        </div>
    </div>

    <div class="dash-revenue">
        <div class="dash-revenue-label">Total Pendapatan</div>
        <div class="dash-revenue-value">
            Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?>
        </div>
    </div>
</div>

<?php include ROOTPATH . '/includes/footer.php'; ?>