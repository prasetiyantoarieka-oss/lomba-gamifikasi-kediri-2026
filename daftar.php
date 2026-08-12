<?php
require_once 'includes/config.php';

$pengaturan = getPengaturan($pdo);
$now = time();
$tglBuka = strtotime($pengaturan['tgl_buka'] . ' 00:00:00');
$tglTutup = strtotime($pengaturan['tgl_tutup'] . ' 23:59:59');

$sedangBuka = $now >= $tglBuka && $now <= $tglTutup;
$sudahTutup = $now > $tglTutup;
$belumBuka  = $now < $tglBuka;

$error = null;
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $sedangBuka) {
    $old = $_POST;
    
    // Validasi kuota global
    $stmt = $pdo->query("SELECT COUNT(*) FROM pendaftar");
    $total = $stmt->fetchColumn();
    
    if ($total >= $pengaturan['kuota']) {
        $error = "Maaf, kuota pendaftaran telah terpenuhi ({$pengaturan['kuota']} peserta).";
    } else {
        $wajib = ['nama', 'nip', 'status_kepegawaian', 'sekolah', 'kecamatan', 'wa', 'judul', 'fase', 'mapel', 'file_gim', 'file_rpp', 'file_petunjuk', 'file_sk_aktif', 'file_pernyataan', 'file_implementasi', 'link_teaser'];
        $lengkap = true;
        foreach ($wajib as $f) {
            if (empty(trim($_POST[$f] ?? ''))) {
                $error = 'Kolom ' . strtoupper(str_replace('_', ' ', $f)) . ' wajib diisi.';
                $lengkap = false;
                break;
            }
        }
        
        if ($lengkap) {
            // Cek duplikat NIP
            $stmt = $pdo->prepare("SELECT id FROM pendaftar WHERE nip = ?");
            $stmt->execute([trim($_POST['nip'])]);
            if ($stmt->fetch()) {
                $error = 'NIP/NUPTK tersebut sudah terdaftar. Silakan hubungi panitia jika ini data Anda.';
            } else {
                // Cek kuota kecamatan
                $kec = trim($_POST['kecamatan']);
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM pendaftar WHERE kecamatan = ?");
                $stmt->execute([$kec]);
                $totalKec = $stmt->fetchColumn();
                
                if ($totalKec >= $pengaturan['kuota_kecamatan']) {
                    $error = "Maaf, kuota peserta dari Kecamatan $kec telah terpenuhi (maksimal {$pengaturan['kuota_kecamatan']} peserta per kecamatan).";
                } else {
                    // Simpan data
                    $noReg = buatNoRegistrasi($pdo, $tahun_lomba);
                    try {
                        $sql = "INSERT INTO pendaftar 
                                (no_registrasi, nama, nip, status_kepegawaian, sekolah, kecamatan, wa, judul, fase, mapel, deskripsi, 
                                 file_gim, file_rpp, file_petunjuk, file_sk_aktif, file_pernyataan, file_implementasi, link_teaser, link_drive)
                                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute([
                            $noReg, trim($_POST['nama']), trim($_POST['nip']), $_POST['status_kepegawaian'],
                            trim($_POST['sekolah']), $_POST['kecamatan'], trim($_POST['wa']), trim($_POST['judul']),
                            $_POST['fase'], $_POST['mapel'], trim($_POST['deskripsi'] ?? ''),
                            trim($_POST['file_gim']), trim($_POST['file_rpp']), trim($_POST['file_petunjuk']),
                            trim($_POST['file_sk_aktif']), trim($_POST['file_pernyataan']), trim($_POST['file_implementasi']),
                            trim($_POST['link_teaser']), trim($_POST['file_gim'])
                        ]);
                        header("Location: sukses.php?no=" . urlencode($noReg));
                        exit;
                    } catch (Exception $e) {
                        $error = "Gagal menyimpan pendaftaran: " . $e->getMessage();
                    }
                }
            }
        }
    }
}

// Info kuota kecamatan untuk tampilan
$stmt = $pdo->query("SELECT kecamatan, COUNT(*) as jumlah FROM pendaftar GROUP BY kecamatan");
$kecData = $stmt->fetchAll();
$kecamatanCount = [];
$kecamatanPenuh = [];
foreach ($kecData as $row) {
    $kecamatanCount[$row['kecamatan']] = $row['jumlah'];
    if ($row['jumlah'] >= $pengaturan['kuota_kecamatan']) {
        $kecamatanPenuh[] = $row['kecamatan'];
    }
}

$aktif = 'daftar';
$halaman = 'Pendaftaran';
require 'includes/header.php';
?>

<div class="page-header">
  <h2 class="page-title"><i class="fa-solid fa-file-pen" style="color:var(--teal)"></i> Formulir Pendaftaran Peserta</h2>
  <p class="page-sub">Lomba Gamifikasi Pembelajaran Berbasis Pembelajaran Mendalam — Guru SD Kabupaten Kediri <?= htmlspecialchars($tahun_lomba) ?></p>
</div>

<?php if ($sudahTutup): ?>
  <div style="background:linear-gradient(135deg,#7f1d1d,#991b1b);border-radius:16px;padding:28px 30px;display:flex;align-items:flex-start;gap:18px;border:1px solid #ef4444;margin-bottom:24px;">
    <div style="font-size:36px;color:#fca5a5;flex-shrink:0;"><i class="fa-solid fa-lock"></i></div>
    <div>
      <div style="font-weight:800;font-size:20px;color:#fecaca;margin-bottom:8px;">Pendaftaran Telah Ditutup</div>
      <div style="font-size:14px;color:#fca5a5;line-height:1.8;">
        Periode pendaftaran untuk Lomba Gamifikasi Pembelajaran Kediri <?= htmlspecialchars($tahun_lomba) ?> telah berakhir pada<br>
        <strong style="color:#fff;font-size:16px;"><?= formatTanggalSaja($pengaturan['tgl_tutup']) ?></strong>.<br><br>
        Untuk informasi lebih lanjut, silakan hubungi panitia Dinas Pendidikan Kabupaten Kediri.
      </div>
    </div>
  </div>
<?php elseif ($belumBuka): ?>
  <div style="background:linear-gradient(135deg,#1c1917,#292524);border-radius:16px;padding:28px 30px;display:flex;align-items:flex-start;gap:18px;border:1px solid #fbbf24;margin-bottom:24px;">
    <div style="font-size:36px;color:#fbbf24;flex-shrink:0;"><i class="fa-solid fa-hourglass-half"></i></div>
    <div>
      <div style="font-weight:800;font-size:20px;color:#fde68a;margin-bottom:8px;">Pendaftaran Belum Dibuka</div>
      <div style="font-size:14px;color:#fcd34d;line-height:1.8;">
        Pendaftaran akan dibuka mulai <strong style="color:#fff;font-size:16px;"><?= formatTanggalSaja($pengaturan['tgl_buka']) ?></strong><br>
        dan ditutup pada <strong style="color:#fff;"><?= formatTanggalSaja($pengaturan['tgl_tutup']) ?></strong>.
      </div>
    </div>
  </div>
<?php else: ?>

  <?php if ($error): ?>
    <div class="alert alert-error">
      <i class="fa-solid fa-triangle-exclamation"></i>
      <div><?= htmlspecialchars($error) ?></div>
    </div>
  <?php endif; ?>

  <div class="card">
    <form method="POST" action="daftar.php" id="formDaftar">
      <h3 style="font-size:16px;margin-bottom:16px;color:var(--teal-dark);border-bottom:2px solid var(--teal-light);padding-bottom:8px;" class="page-title">
        <i class="fa-solid fa-user-gear"></i> 1. Data Identitas Peserta
      </h3>
      <div class="form-grid">
        <div class="field">
          <label for="nama">Nama Lengkap & Gelar <span class="req">*</span></label>
          <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($old['nama'] ?? '') ?>" placeholder="contoh: Budi Santoso, S.Pd." required>
        </div>
        <div class="field">
          <label for="nip">NIP / NUPTK / PegID <span class="req">*</span></label>
          <input type="text" id="nip" name="nip" value="<?= htmlspecialchars($old['nip'] ?? '') ?>" placeholder="1985xxxxxx / NUPTK" required>
        </div>
        <div class="field">
          <label for="status_kepegawaian">Status Kepegawaian <span class="req">*</span></label>
          <select id="status_kepegawaian" name="status_kepegawaian" required>
            <option value="">— Pilih Status —</option>
            <?php foreach ($STATUS_KEPEGAWAIAN as $s): ?>
              <option value="<?= $s ?>" <?= ($old['status_kepegawaian'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="sekolah">Unit Kerja / Sekolah (SD) <span class="req">*</span></label>
          <input type="text" id="sekolah" name="sekolah" value="<?= htmlspecialchars($old['sekolah'] ?? '') ?>" placeholder="contoh: SDN Pare 1" required>
        </div>
        <div class="field">
          <label for="kecamatan">Kecamatan <span class="req">*</span></label>
          <select id="kecamatan" name="kecamatan" required>
            <option value="">— Pilih Kecamatan —</option>
            <?php foreach ($KECAMATAN as $k): 
                $count = $kecamatanCount[$k] ?? 0;
                $isPenuh = in_array($k, $kecamatanPenuh);
                $label = $k . " (" . $count . "/" . $pengaturan['kuota_kecamatan'] . ($isPenuh ? ' - PENUH' : '') . ")";
            ?>
              <option value="<?= $k ?>" <?= $isPenuh ? 'disabled' : '' ?> <?= ($old['kecamatan'] ?? '') === $k ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="wa">Nomor WhatsApp Aktif <span class="req">*</span></label>
          <input type="text" id="wa" name="wa" value="<?= htmlspecialchars($old['wa'] ?? '') ?>" placeholder="08123456xxxx" required>
        </div>
      </div>

      <h3 style="font-size:16px;margin:24px 0 16px;color:var(--teal-dark);border-bottom:2px solid var(--teal-light);padding-bottom:8px;" class="page-title">
        <i class="fa-solid fa-gamepad"></i> 2. Informasi Karya Gim
      </h3>
      <div class="form-grid">
        <div class="field full">
          <label for="judul">Judul / Nama Gim Edukasi <span class="req">*</span></label>
          <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($old['judul'] ?? '') ?>" required>
        </div>
        <div class="field">
          <label for="fase">Target Fase (Siswa SD) <span class="req">*</span></label>
          <select id="fase" name="fase" required>
            <option value="">— Pilih Fase —</option>
            <?php foreach ($FASE as $f): ?>
              <option value="<?= $f ?>" <?= ($old['fase'] ?? '') === $f ? 'selected' : '' ?>><?= $f ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="mapel">Mata Pelajaran Utama <span class="req">*</span></label>
          <select id="mapel" name="mapel" required>
            <option value="">— Pilih Mapel —</option>
            <?php foreach ($MAPEL as $m): ?>
              <option value="<?= $m ?>" <?= ($old['mapel'] ?? '') === $m ? 'selected' : '' ?>><?= $m ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field full">
          <label for="deskripsi">Deskripsi Singkat Gim (Opsional)</label>
          <textarea id="deskripsi" name="deskripsi" rows="3"><?= htmlspecialchars($old['deskripsi'] ?? '') ?></textarea>
        </div>
      </div>

      <h3 style="font-size:16px;margin:24px 0 16px;color:var(--teal-dark);border-bottom:2px solid var(--teal-light);padding-bottom:8px;" class="page-title">
        <i class="fa-solid fa-link"></i> 3. Tautan (Link) Berkas Bukti (Google Drive)
      </h3>
      <div class="alert alert-info" style="margin-bottom:16px;">Pastikan pengaturan akses (Sharing) folder/file Google Drive diset menjadi <strong>"Siapa saja yang memiliki link dapat melihat"</strong> (Anyone with the link can view).</div>
      <div class="form-grid">
        <div class="field">
          <label for="file_gim">Link File Gim (.ZIP) <span class="req">*</span></label>
          <input type="url" id="file_gim" name="file_gim" value="<?= htmlspecialchars($old['file_gim'] ?? '') ?>" required>
        </div>
        <div class="field">
          <label for="file_rpp">Link Modul Ajar/RPP <span class="req">*</span></label>
          <input type="url" id="file_rpp" name="file_rpp" value="<?= htmlspecialchars($old['file_rpp'] ?? '') ?>" required>
        </div>
        <div class="field">
          <label for="file_petunjuk">Link Petunjuk Pemanfaatan <span class="req">*</span></label>
          <input type="url" id="file_petunjuk" name="file_petunjuk" value="<?= htmlspecialchars($old['file_petunjuk'] ?? '') ?>" required>
        </div>
        <div class="field">
          <label for="file_sk_aktif">Link SK Aktif Mengajar <span class="req">*</span></label>
          <input type="url" id="file_sk_aktif" name="file_sk_aktif" value="<?= htmlspecialchars($old['file_sk_aktif'] ?? '') ?>" required>
        </div>
        <div class="field">
          <label for="file_pernyataan">Link Surat Keaslian <span class="req">*</span></label>
          <input type="url" id="file_pernyataan" name="file_pernyataan" value="<?= htmlspecialchars($old['file_pernyataan'] ?? '') ?>" required>
        </div>
        <div class="field">
          <label for="file_implementasi">Link Lap. Implementasi <span class="req">*</span></label>
          <input type="url" id="file_implementasi" name="file_implementasi" value="<?= htmlspecialchars($old['file_implementasi'] ?? '') ?>" required>
        </div>
        <div class="field full">
          <label for="link_teaser">Link Video Teaser (YouTube) <span class="req">*</span></label>
          <input type="url" id="link_teaser" name="link_teaser" value="<?= htmlspecialchars($old['link_teaser'] ?? '') ?>" placeholder="https://youtube.com/watch?v=..." required>
        </div>
      </div>

      <div style="margin-top:24px;">
        <button type="submit" class="btn btn-block" style="background:#10b981; color:#ffffff; font-size:16px; padding:14px; border-radius:12px; font-weight:800;">
          <i class="fa-solid fa-paper-plane"></i> Kirim Pendaftaran Karya Gim
        </button>
      </div>
    </form>
  </div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
