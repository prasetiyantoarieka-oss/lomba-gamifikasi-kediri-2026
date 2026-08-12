<?php
require_once 'includes/config.php';

$no = $_GET['no'] ?? '';
$halaman = 'Pendaftaran Sukses';
require 'includes/header.php';
?>

<div class="card" style="max-width: 600px; margin: 40px auto; text-align: center; padding: 40px 20px;">
  <div style="font-size: 64px; color: var(--success); margin-bottom: 20px;">
    <i class="fa-solid fa-circle-check"></i>
  </div>
  <h2 style="font-size: 24px; font-weight: 800; margin-bottom: 12px; color: var(--teal-dark);">
    Pendaftaran Berhasil!
  </h2>
  <p style="font-size: 15px; color: var(--ink); line-height: 1.6; margin-bottom: 24px;">
    Terima kasih telah mendaftarkan karya inovasi gim edukasi Anda pada<br>Lomba Gamifikasi Pembelajaran Kabupaten Kediri <?= htmlspecialchars($tahun_lomba) ?>.
  </p>
  
  <?php if ($no): ?>
  <div style="background: #f1f5f9; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 20px; margin-bottom: 24px;">
    <div style="font-size: 13px; color: #64748b; margin-bottom: 8px;">NOMOR REGISTRASI ANDA:</div>
    <div style="font-size: 28px; font-weight: 900; color: var(--brand); letter-spacing: 1px;">
      <?= htmlspecialchars($no) ?>
    </div>
    <div style="font-size: 12px; color: #64748b; margin-top: 8px;">Simpan nomor ini untuk mengecek status dan mencetak kartu peserta.</div>
  </div>
  <?php endif; ?>

  <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
    <a href="<?= $basePath ?>/cek.php?query=<?= urlencode($no) ?>" class="btn btn-brand">
      <i class="fa-solid fa-magnifying-glass"></i> Cek Status Sekarang
    </a>
    <a href="<?= $basePath ?>/" class="btn btn-outline">
      <i class="fa-solid fa-house"></i> Kembali ke Beranda
    </a>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
