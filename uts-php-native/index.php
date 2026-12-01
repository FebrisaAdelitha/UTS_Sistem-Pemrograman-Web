<?php
require_once 'functions.php';

// Inisialisasi Seed Data Array Multidimensi (Minimal 5 Data)
$daftarTransaksi = [
    ['id' => 1, 'pelanggan' => 'Andi Saputra', 'layanan' => 'Print Hitam', 'jumlah' => 40, 'member' => false],
    ['id' => 2, 'pelanggan' => 'Siti Aminah', 'layanan' => 'Print Warna', 'jumlah' => 25, 'member' => true],
    ['id' => 3, 'pelanggan' => 'Budi Santoso', 'layanan' => 'Fotokopi', 'jumlah' => 150, 'member' => false],
    ['id' => 4, 'pelanggan' => 'Citra Lestari', 'layanan' => 'Jilid Spiral', 'jumlah' => 20, 'member' => true],
    ['id' => 5, 'pelanggan' => 'Rina Wulandari', 'layanan' => 'Fotokopi', 'jumlah' => 200, 'member' => true]
];

// Hitung total bayar untuk masing-masing seed data
foreach ($daftarTransaksi as &$t) {
    $t['total'] = hitungTotalBayar($t['layanan'], $t['jumlah'], $t['member']);
}
unset($t);

$errors = [];
$sukses = '';

// Proses Form POST (Tambah Transaksi)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['pelanggan'] ?? '');
    $layanan = $_POST['layanan'] ?? '';
    $jumlah = intval($_POST['jumlah'] ?? 0);
    $isMember = isset($_POST['member']);

    $daftarLayananValid = ['Print Hitam', 'Print Warna', 'Fotokopi', 'Jilid Spiral'];

    // Validasi Server-Side
    if (strlen($nama) < 3) {
        $errors[] = 'Nama Pelanggan wajib diisi minimal 3 karakter.';
    }
    if (!in_array($layanan, $daftarLayananValid)) {
        $errors[] = 'Jenis layanan yang dipilih tidak valid.';
    }
    if ($jumlah < 1) {
        $errors[] = 'Jumlah lembar wajib diisi minimal 1.';
    }

    if (empty($errors)) {
        $totalBayarBaru = hitungTotalBayar($layanan, $jumlah, $isMember);
        $newId = count($daftarTransaksi) + 1;
        
        // Tambahkan ke array transaksi
        $daftarTransaksi[] = [
            'id' => $newId,
            'pelanggan' => $nama,
            'layanan' => $layanan,
            'jumlah' => $jumlah,
            'member' => $isMember,
            'total' => $totalBayarBaru
        ];
        $sukses = 'Transaksi baru berhasil ditambahkan!';
    }
}

// Proses Filter & Pencarian GET
$filterLayanan = $_GET['layanan'] ?? 'semua';
$keywordCari = strtolower(trim($_GET['q'] ?? ''));

$filteredTransaksi = array_filter($daftarTransaksi, function($trx) use ($filterLayanan, $keywordCari) {
    $cocokLayanan = ($filterLayanan === 'semua' || $trx['layanan'] === $filterLayanan);
    $cocokCari = ($keywordCari === '' || str_contains(strtolower($trx['pelanggan']), $keywordCari));
    return $cocokLayanan && $cocokCari;
});

// Hitung Statistik Berdasarkan Data (Opsional menggunakan data terfilter atau keseluruhan)
$rekap = hitungRekap($filteredTransaksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Kasir Percetakan Kampus - UTS PHP Native</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <!-- 4 Kartu Statistik -->
    <div class="stats-container">
        <div class="card-stat">
            <span class="stat-title">TOTAL TRANSAKSI</span>
            <span class="stat-value"><?= $rekap['totalTransaksi'] ?></span>
        </div>
        <div class="card-stat">
            <span class="stat-title">TOTAL LEMBAR</span>
            <span class="stat-value"><?= $rekap['totalLembar'] ?></span>
        </div>
        <div class="card-stat">
            <span class="stat-title">TOTAL PENDAPATAN</span>
            <span class="stat-value"><?= rupiah($rekap['totalOmzet']) ?></span>
        </div>
        <div class="card-stat">
            <span class="stat-title">RATA-RATA / ORDER</span>
            <span class="stat-value"><?= rupiah($rekap['rataRata']) ?></span>
        </div>
    </div>

    <div class="main-content">
        <!-- Panel Kiri: Form Input Transaksi (POST) -->
        <div class="panel-form">
            <h3>Form Input Transaksi <span class="badge-method">method="POST"</span></h3>
            
            <?php if (!empty($errors)): ?>
                <div class="alert error">
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= bersihkan($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php elseif ($sukses): ?>
                <div class="alert sukses">
                    <p><?= bersihkan($sukses) ?></p>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Nama Pelanggan *</label>
                    <input type="text" name="pelanggan" value="<?= bersihkan($_POST['pelanggan'] ?? '') ?>" placeholder="Nama lengkap...">
                </div>

                <div class="form-group">
                    <label>Jenis Layanan *</label>
                    <select name="layanan">
                        <?php 
                        $optLayanan = ['Print Hitam' => 'Print Hitam (Rp500)', 'Print Warna' => 'Print Warna (Rp1.500)', 'Fotokopi' => 'Fotokopi (Rp300)', 'Jilid Spiral' => 'Jilid Spiral (Rp10.000)'];
                        $selectedLayanan = $_POST['layanan'] ?? '';
                        foreach ($optLayanan as $val => $label):
                        ?>
                            <option value="<?= $val ?>" <?= ($selectedLayanan === $val) ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah Lembar *</label>
                    <input type="number" name="jumlah" min="1" value="<?= bersihkan($_POST['jumlah'] ?? '1') ?>">
                    <small>> 100 lembar dapat diskon 10%</small>
                </div>

                <div class="form-group checkbox-group">
                    <label>
                        <input type="checkbox" name="member" value="1" <?= (isset($_POST['member'])) ? 'checked' : '' ?>> 
                        Pelanggan Member (+ Diskon 5%)
                    </label>
                </div>

                <button type="submit" class="btn-submit">+ Proses & Tambah Transaksi (POST)</button>
            </form>
        </div>

        <!-- Panel Kanan: Filter GET & Rekapitulasi Transaksi -->
        <div class="panel-table">
            <div class="table-header-flex">
                <h3>Filter (GET) & Rekapitulasi Transaksi</h3>
                <span class="badge-tag">foreach + Array 2D</span>
            </div>

            <form action="" method="GET" class="filter-form">
                <div class="filter-group">
                    <label>Layanan:</label>
                    <select name="layanan" onchange="this.form.submit()">
                        <option value="semua" <?= ($filterLayanan === 'semua') ? 'selected' : '' ?>>[ Semua ]</option>
                        <option value="Print Hitam" <?= ($filterLayanan === 'Print Hitam') ? 'selected' : '' ?>>Print Hitam</option>
                        <option value="Print Warna" <?= ($filterLayanan === 'Print Warna') ? 'selected' : '' ?>>Print Warna</option>
                        <option value="Fotokopi" <?= ($filterLayanan === 'Fotokopi') ? 'selected' : '' ?>>Fotokopi</option>
                        <option value="Jilid Spiral" <?= ($filterLayanan === 'Jilid Spiral') ? 'selected' : '' ?>>Jilid Spiral</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Cari:</label>
                    <input type="text" name="q" value="<?= bersihkan($_GET['q'] ?? '') ?>" placeholder="Nama pelanggan...">
                </div>
                <button type="submit" class="btn-filter">Filter (GET)</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Jumlah</th>
                        <th>Member</th>
                        <th>Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($filteredTransaksi)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">Tidak ada data transaksi yang ditemukan.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($filteredTransaksi as $trx): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= bersihkan($trx['pelanggan']) ?></td>
                                <td><?= bersihkan($trx['layanan']) ?></td>
                                <td><?= bersihkan($trx['jumlah']) ?></td>
                                <td><?= $trx['member'] ? 'Ya (5%)' : 'Tidak' ?></td>
                                <td><?= rupiah($trx['total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>