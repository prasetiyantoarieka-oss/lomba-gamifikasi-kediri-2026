<?php
require_once 'includes/config.php';

$q = trim($_POST['query'] ?? $_GET['query'] ?? '');
$hasil = null;

if ($q) {
    $stmt = $pdo->prepare("SELECT * FROM pendaftar WHERE no_registrasi = ? OR nip = ? LIMIT 1");
    $stmt->execute([$q, $q]);
    $hasil = $stmt->fetch();
}

$aktif = 'cek';
$halaman = 'Cek Status Pendaftaran';
require 'includes/header.php';
?>

<div class="page-header">
  <h2 class="page-title"><i class="fa-solid fa-magnifying-glass" style="color:var(--teal)"></i> Cek Status Pendaftaran</h2>
  <p class="page-sub">Masukkan Nomor Registrasi atau NIP Anda untuk melihat status verifikasi dan penilaian.</p>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto 30px;">
  <form method="POST" action="cek.php" style="display: flex; gap: 10px;">
    <input type="text" name="query" value="<?= htmlspecialchars($q) ?>" placeholder="Masukkan No Registrasi / NIP..." required style="flex: 1;">
    <button type="submit" class="btn btn-brand"><i class="fa-solid fa-search"></i> Cari</button>
  </form>
</div>

<?php if ($q && !$hasil): ?>
  <div class="alert alert-error" style="max-width: 600px; margin: 0 auto;">
    <i class="fa-solid fa-circle-xmark"></i>
    <div>Data dengan nomor registrasi / NIP <strong><?= htmlspecialchars($q) ?></strong> tidak ditemukan.</div>
  </div>
<?php elseif ($hasil): ?>
  <div class="card" style="max-width: 700px; margin: 0 auto;">
    <h3 style="margin-bottom: 20px; font-size: 16px; border-bottom: 1px solid var(--border); padding-bottom: 12px;">
      <i class="fa-solid fa-address-card" style="color:var(--teal)"></i> Data Peserta
    </h3>
    <table class="detail-table">
      <tr><th>No Registrasi</th><td><strong><?= htmlspecialchars($hasil['no_registrasi']) ?></strong></td></tr>
      <tr><th>Nama Lengkap</th><td><?= htmlspecialchars($hasil['nama']) ?></td></tr>
      <tr><th>NIP / PegID</th><td><?= htmlspecialchars($hasil['nip']) ?></td></tr>
      <tr><th>Asal Sekolah</th><td><?= htmlspecialchars($hasil['sekolah']) ?> (Kec. <?= htmlspecialchars($hasil['kecamatan']) ?>)</td></tr>
      <tr><th>Judul Gim</th><td><?= htmlspecialchars($hasil['judul']) ?></td></tr>
      <tr><th>Status Verifikasi</th>
        <td>
          <?php if ($hasil['status_verifikasi'] === 'Terverifikasi'): ?>
            <span class="badge badge-success"><i class="fa-solid fa-check"></i> Terverifikasi</span>
          <?php elseif ($hasil['status_verifikasi'] === 'Perlu Perbaikan'): ?>
            <span class="badge badge-error"><i class="fa-solid fa-xmark"></i> Perlu Perbaikan</span>
          <?php else: ?>
            <span class="badge badge-warning"><i class="fa-solid fa-clock"></i> Belum Diverifikasi</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php if ($hasil['catatan_admin']): ?>
        <tr><th>Catatan Admin</th><td><strong style="color:var(--error);"><?= htmlspecialchars($hasil['catatan_admin']) ?></strong></td></tr>
      <?php endif; ?>
    </table>

    <?php if ($hasil['status_verifikasi'] === 'Terverifikasi'): ?>
      <div style="margin-top: 24px; text-align: center;">
        <a href="kartu.php?no=<?= urlencode($hasil['no_registrasi']) ?>" target="_blank" class="btn btn-brand">
          <i class="fa-solid fa-print"></i> Cetak Kartu Peserta
        </a>
      </div>
    <?php endif; ?>
  </div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
