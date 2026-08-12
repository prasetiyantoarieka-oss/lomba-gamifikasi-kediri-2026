<?php
require_once 'includes/config.php';

$pengaturan = getPengaturan($pdo);

// Get totals
$stmt = $pdo->query("SELECT COUNT(*) AS total FROM pendaftar");
$total = $stmt->fetchColumn();
$kuota = $pengaturan['kuota'];

$aktif = 'beranda';
$halaman = 'Beranda';
require 'includes/header.php';

$now = time();
$tglBuka = strtotime($pengaturan['tgl_buka'] . ' 00:00:00');
$tglTutup = strtotime($pengaturan['tgl_tutup'] . ' 23:59:59');

$sudahBuka = $now >= $tglBuka;
$sudahTutup = $now > $tglTutup;
$sedangBuka = $sudahBuka && !$sudahTutup;
?>

<div class="animate-fade-up" style="text-align: center; max-width: 860px; margin: 40px auto 60px;">
  <div class="badge badge-teal animate-float" style="margin-bottom: 24px; padding: 8px 20px; font-size: 14px; box-shadow: 0 4px 15px rgba(13,148,136,0.2); border-radius: 99px;">
    <i class="fa-solid fa-trophy" style="color:var(--accent)"></i> Lomba Resmi Dinas Pendidikan Kab. Kediri
  </div>
  <h2 style="font-size: 48px; font-weight: 900; line-height: 1.1; margin-bottom: 20px; font-family: 'Outfit', sans-serif; letter-spacing: -0.03em; color: var(--ink);">
    Inovasi Gim Edukasi Berbasis<br>
    <span style="background: linear-gradient(135deg, #4f46e5, #0ea5e9); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Pembelajaran Mendalam</span>
  </h2>
  <p style="font-size: 18px; color: var(--muted); margin-bottom: 32px; font-weight: 500; line-height: 1.6;">
    Fasilitasi karya inovatif bagi pendidik SD se-Kabupaten Kediri Tahun <?= htmlspecialchars($tahun_lomba) ?>. Ciptakan media interaktif, inspirasi siswa, dan raih penghargaan bergengsi!
  </p>

  <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
    <?php if ($sedangBuka): ?>
      <a href="<?= $basePath ?>/daftar.php" class="btn btn-primary btn-lg" style="padding: 16px 40px;">
        <i class="fa-solid fa-paper-plane"></i> Daftar Sekarang
      </a>
    <?php else: ?>
      <button type="button" class="btn btn-primary btn-lg" disabled style="opacity:0.5; cursor:not-allowed; padding: 16px 40px;">
        <i class="fa-solid fa-<?= $sudahTutup ? 'lock' : 'hourglass-half' ?>"></i>
        <?= $sudahTutup ? 'Pendaftaran Ditutup' : 'Belum Dibuka' ?>
      </button>
    <?php endif; ?>
    <a href="<?= $basePath ?>/cek.php" class="btn btn-outline btn-lg" style="padding: 16px 32px;">
      <i class="fa-solid fa-magnifying-glass"></i> Cek Status
    </a>
  </div>
</div>

<?php if ($pengaturan['informasi']): ?>
  <div class="card animate-fade-up delay-100" style="margin-bottom: 40px; text-align: center; border-left: 4px solid var(--primary);">
    <i class="fa-solid fa-bullhorn" style="font-size: 24px; color: var(--primary); margin-bottom: 12px; display: block;"></i>
    <div style="font-size: 16px; font-weight: 600; color: var(--ink);"><?= htmlspecialchars($pengaturan['informasi']) ?></div>
  </div>
<?php endif; ?>

<div class="stat-grid animate-fade-up delay-200">
  <div class="stat">
    <div class="stat-head"><div class="lbl">Peserta Terdaftar</div><div class="stat-icon"><i class="fa-solid fa-users"></i></div></div>
    <div class="num"><?= $total ?></div>
  </div>
  <div class="stat">
    <div class="stat-head"><div class="lbl">Maksimal Kuota</div><div class="stat-icon" style="background:#fef3c7;color:#d97706;"><i class="fa-solid fa-chart-pie"></i></div></div>
    <div class="num"><?= $kuota ?></div>
  </div>
  <div class="stat">
    <div class="stat-head"><div class="lbl">Mulai Pendaftaran</div><div class="stat-icon" style="background:#e0e7ff;color:#4f46e5;"><i class="fa-solid fa-calendar-check"></i></div></div>
    <div class="num" style="font-size: 22px; margin-top: 10px;"><?= formatTanggalSaja($pengaturan['tgl_buka']) ?></div>
  </div>
  <div class="stat">
    <div class="stat-head"><div class="lbl">Batas Penutupan</div><div class="stat-icon" style="background:#fef2f2;color:#ef4444;"><i class="fa-solid fa-calendar-xmark"></i></div></div>
    <div class="num" style="font-size: 22px; margin-top: 10px;"><?= formatTanggalSaja($pengaturan['tgl_tutup']) ?></div>
  </div>
</div>

<!-- Section: Ketentuan Teknis -->
<div class="animate-fade-up delay-300" style="margin-top: 80px; text-align: center;">
  <span class="badge badge-warning" style="margin-bottom: 12px; background: #fef3c7; color: #b45309;">SPESIFIKASI KARYA</span>
  <h3 style="font-size: 32px; font-weight: 800; color: var(--ink); margin-bottom: 12px;">Ketentuan Teknis Gim Edukasi</h3>
  <p style="color: var(--muted); margin-bottom: 40px; font-size: 16px;">Pastikan karya gim edukasi yang Anda persiapkan memenuhi kriteria teknis sesuai Juknis <?= htmlspecialchars($tahun_lomba) ?>.</p>
  
  <div class="grid-3" style="text-align: left;">
    <div class="card" style="padding: 32px; border-radius: 20px;">
      <div style="width: 48px; height: 48px; background: #dcfce7; color: #16a34a; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 20px;"><i class="fa-solid fa-code"></i></div>
      <h4 style="font-size: 18px; font-weight: 800; margin-bottom: 16px;">Bebas Platform Game</h4>
      <ul style="list-style: none; padding: 0; color: var(--muted); font-size: 14px; line-height: 1.6; display: flex; flex-direction: column; gap: 12px;">
        <li style="display: flex; gap: 10px;"><i class="fa-solid fa-check" style="color: var(--primary); margin-top: 4px;"></i> Boleh menggunakan Construct, Scratch, Unity, Godot, HTML5, PowerPoint Interaktif, Board/Card game + Digital.</li>
        <li style="display: flex; gap: 10px;"><i class="fa-solid fa-check" style="color: var(--primary); margin-top: 4px;"></i> Platform tidak menjadi objek penilaian utama.</li>
      </ul>
      <div style="margin-top: 24px; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Fokus pada Kualitas Pembelajaran</div>
    </div>

    <div class="card" style="padding: 32px; border-radius: 20px;">
      <div style="width: 48px; height: 48px; background: #e0f2fe; color: #0284c7; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 20px;"><i class="fa-solid fa-file-zipper"></i></div>
      <h4 style="font-size: 18px; font-weight: 800; margin-bottom: 16px;">Spesifikasi Berkas .ZIP</h4>
      <ul style="list-style: none; padding: 0; color: var(--muted); font-size: 14px; line-height: 1.6; display: flex; flex-direction: column; gap: 12px;">
        <li style="display: flex; gap: 10px;"><i class="fa-solid fa-check" style="color: var(--primary); margin-top: 4px;"></i> Entry Point: Wajib ada <strong>index.html</strong> di root folder.</li>
        <li style="display: flex; gap: 10px;"><i class="fa-solid fa-check" style="color: var(--primary); margin-top: 4px;"></i> Ukuran Maksimal Berkas Gim: <strong>50 MB (.ZIP)</strong></li>
        <li style="display: flex; gap: 10px;"><i class="fa-solid fa-check" style="color: var(--primary); margin-top: 4px;"></i> Seluruh aset (gambar, audio, font) tersimpan lokal.</li>
      </ul>
      <div style="margin-top: 24px; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Standar Kompatibilitas Browser</div>
    </div>

    <div class="card" style="padding: 32px; border-radius: 20px;">
      <div style="width: 48px; height: 48px; background: #fef3c7; color: #d97706; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 20px;"><i class="fa-solid fa-wifi"></i></div>
      <h4 style="font-size: 18px; font-weight: 800; margin-bottom: 16px;">Kepatuhan 100% Offline</h4>
      <p style="color: var(--muted); font-size: 14px; line-height: 1.6;">
        Gim wajib dimainkan <strong>100% secara offline</strong> tanpa memerlukan akses internet, login akun, server eksternal, atau API key berbayar saat dimainkan oleh peserta didik di sekolah.
      </p>
      <div style="margin-top: 24px; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Dapat Diakses di Semua Satuan Pendidikan</div>
    </div>
  </div>
</div>

<!-- Section: AI Policy -->
<div class="animate-fade-up" style="margin-top: 60px; background: #0f172a; border-radius: 24px; padding: 40px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);">
  <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 32px; flex-wrap: wrap; gap: 16px;">
    <div>
      <div style="font-size: 12px; font-weight: 700; color: #f59e0b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">Etika Penggunaan Teknologi</div>
      <h3 style="font-size: 28px; font-weight: 800; color: #fff;">Kebijakan Penggunaan Artificial Intelligence (AI)</h3>
    </div>
    <div class="badge badge-warning" style="background: rgba(245,158,11,0.1); color: #fcd34d; border: 1px solid rgba(245,158,11,0.3);">Kepatuhan Penilaian</div>
  </div>
  
  <div class="grid-2">
    <div style="background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.2); border-radius: 16px; padding: 24px;">
      <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
        <i class="fa-solid fa-circle-check" style="color: #34d399; font-size: 20px;"></i>
        <h4 style="color: #6ee7b7; font-size: 16px; font-weight: 800; text-transform: uppercase;">Diperbolehkan (AI Statis / Asisten Guru)</h4>
      </div>
      <p style="color: #94a3b8; font-size: 14.5px; line-height: 1.6;">
        Penggunaan AI (seperti ChatGPT, Gemini, Canva Magic, ElevenLabs, DALL-E, AI Coding) untuk membantu ide, naskah, ilustrasi, audio, atau koding saat tahap pembuatan gim. Hasil AI <strong>wajib diekspor menjadi file lokal</strong> (PNG, MP3, HTML, JS) dalam folder karya.
      </p>
    </div>
    
    <div style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.2); border-radius: 16px; padding: 24px;">
      <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
        <i class="fa-solid fa-circle-xmark" style="color: #f87171; font-size: 20px;"></i>
        <h4 style="color: #fca5a5; font-size: 16px; font-weight: 800; text-transform: uppercase;">Dilarang (AI Dinamis / Live API Key)</h4>
      </div>
      <p style="color: #94a3b8; font-size: 14.5px; line-height: 1.6;">
        Gim dilarang keras terhubung secara <em>real-time/runtime</em> dengan layanan AI, meminta masukan API Key/Token AI, atau bergantung pada respon server AI eksternal saat dimainkan oleh peserta didik.
      </p>
    </div>
  </div>
</div>

<!-- Section: Dokumen Wajib -->
<div class="animate-fade-up" style="margin-top: 60px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 24px; padding: 40px;">
  <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 32px; flex-wrap: wrap; gap: 16px;">
    <div style="display: flex; gap: 16px;">
      <div style="width: 56px; height: 56px; background: #f59e0b; color: #fff; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 24px;"><i class="fa-solid fa-file-pdf"></i></div>
      <div>
        <h3 style="font-size: 24px; font-weight: 800; color: var(--ink);">4 Dokumen Lampiran Wajib (Format PDF / Link Drive)</h3>
        <p style="color: var(--muted); font-size: 14.5px; margin-top: 4px;">Dokumen administrasi & pedagogis yang wajib dilampirkan saat pendaftaran online.</p>
      </div>
    </div>
    <div style="display: flex; gap: 12px;">
      <a href="<?= $basePath ?>/template_surat.php" class="btn btn-primary" style="background: #2563eb; padding: 10px 20px; box-shadow: none;"><i class="fa-solid fa-download"></i> Unduh Surat Keaslian (.DOC)</a>
      <a href="javascript:void(0);" onclick="previewSurat()" class="btn btn-outline" style="background: #0f172a; color: #fff; border-color: #0f172a;"><i class="fa-solid fa-file-contract"></i> Pratinjau Surat Keaslian</a>
    </div>
  </div>
  
  <div class="grid-2" style="gap: 16px; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
    <?php
    $docs = [
      ['icon'=>'1', 'title'=>'Modul Ajar / RPM', 'desc'=>'RPP / RPM yang memuat integrasi gim dalam proses Pembelajaran Mendalam di kelas (Maks 10MB).'],
      ['icon'=>'2', 'title'=>'Petunjuk Media', 'desc'=>'Panduan pengoperasian gim, spesifikasi perangkat, troubleshooting, dan kredit aset (Maks 5MB).'],
      ['icon'=>'3', 'title'=>'Surat Keaslian', 'desc'=>'Surat pernyataan orisinalitas bermaterai Rp10.000 (sesuai templat resmi Juknis) (Maks 1MB).'],
      ['icon'=>'4', 'title'=>'Laporan Implementasi', 'desc'=>'Laporan nyata pemanfaatan gim di kelas, foto dokumentasi, refleksi guru, dan respon siswa (Maks 5MB).']
    ];
    foreach($docs as $d): ?>
    <div style="background: #fff; border: 1px solid #fde68a; border-radius: 16px; padding: 20px;">
      <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
        <div style="width: 24px; height: 24px; background: #f59e0b; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;"><?= $d['icon'] ?></div>
        <h4 style="font-size: 15px; font-weight: 800; color: var(--ink);"><?= $d['title'] ?></h4>
      </div>
      <p style="color: var(--muted); font-size: 13px; line-height: 1.6;"><?= $d['desc'] ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Section: Rubrik Penilaian -->
<div class="animate-fade-up" style="margin-top: 80px; text-align: center;">
  <span class="badge badge-success" style="margin-bottom: 12px; background: #ecfdf5; color: #059669;">STANDAR EVALUASI JUKNIS</span>
  <h3 style="font-size: 32px; font-weight: 800; color: var(--ink); margin-bottom: 12px;">Rubrik Penilaian Resmi Dewan Juri</h3>
  <p style="color: var(--muted); margin-bottom: 40px; font-size: 16px;">Total Bobot 100% dievaluasi menggunakan Skala Likert (1 - 4) yang dikonversikan ke Nilai Akhir (0 - 100).</p>

  <div class="grid-3" style="text-align: left; gap: 20px;">
    <?php
    $rubrik = [
      ['title'=>'1. Substansi Pedagogis', 'bobot'=>'25%', 'desc'=>'Kesesuaian CP/TP, integrasi RPM Deep Learning (berkesadaran, bermakna, menggembirakan), HOTS, dan umpan balik belajar.', 'highlight'=>false],
      ['title'=>'2. Dampak Pembelajaran', 'bobot'=>'25% (Pemutus Seri)', 'desc'=>'Bukti penerapan kelas nyata, kemandirian siswa, peningkatan motivasi/keterlibatan belajar, dan refleksi guru.', 'highlight'=>true],
      ['title'=>'3. Kreativitas & Inovasi', 'bobot'=>'20%', 'desc'=>'Orisinalitas ide, gameplay unik, cerita relevan, kearifan lokal Kediri, dan penggunaan AI etis.', 'highlight'=>false],
      ['title'=>'4. Interaktivitas & Kualitas Teknis', 'bobot'=>'15%', 'desc'=>'Navigasi intuitif, 100% offline, bebas error/bug, aset lokal, dan tampilan ramah anak SD.', 'highlight'=>false],
      ['title'=>'5. Kemudahan & Keberlanjutan', 'bobot'=>'10%', 'desc'=>'Kemudahan replikasi oleh guru lain, kejelasan petunjuk pengoperasian, dan potensi pengembangan lanjutan.', 'highlight'=>false],
      ['title'=>'6. Kelengkapan Dokumen', 'bobot'=>'5%', 'desc'=>'Kelengkapan RPP, Petunjuk Media, Surat Keaslian Bermaterai, Laporan Implementasi, dan Kredit Aset.', 'highlight'=>false]
    ];
    foreach($rubrik as $r): 
      $bg = $r['highlight'] ? '#fffbeb' : '#ffffff';
      $border = $r['highlight'] ? '#f59e0b' : 'var(--border)';
    ?>
    <div class="card" style="padding: 24px; border-radius: 16px; background: <?= $bg ?>; border-color: <?= $border ?>; <?= $r['highlight'] ? 'box-shadow: 0 4px 15px rgba(245,158,11,0.15); transform: translateY(-4px);' : '' ?>">
      <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
        <h4 style="font-size: 15px; font-weight: 800; color: var(--ink); width: 70%;"><?= $r['title'] ?></h4>
        <div class="badge badge-success" style="font-size: 11px; padding: 4px 8px; <?= $r['highlight'] ? 'background:#f59e0b;color:#fff;border:none;' : '' ?>">Bobot <?= $r['bobot'] ?></div>
      </div>
      <p style="color: var(--muted); font-size: 13.5px; line-height: 1.6;"><?= $r['desc'] ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Section: Lini Masa -->
<div class="animate-fade-up" style="margin-top: 80px; background: #0b1120; border-radius: 24px; padding: 48px; text-align: center;">
  <div style="font-size: 12px; font-weight: 700; color: #f59e0b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">AGUSTUS <?= htmlspecialchars($tahun_lomba) ?></div>
  <h3 style="font-size: 32px; font-weight: 800; color: #fff; margin-bottom: 40px;">Lini Masa Pelaksanaan Lomba</h3>
  
  <div style="display: flex; flex-wrap: wrap; gap: 12px; justify-content: center;">
    <?php
    $timeline = [
      ['tgl'=>'3 Ags ' . $tahun_lomba, 'title'=>'Technical Meeting', 'active'=>true],
      ['tgl'=>'4-17 Ags ' . $tahun_lomba, 'title'=>'Pendaftaran Online', 'active'=>true],
      ['tgl'=>'18 Ags ' . $tahun_lomba, 'title'=>'Penilaian Tahap I', 'active'=>false],
      ['tgl'=>'19 Ags ' . $tahun_lomba, 'title'=>'Pengumuman Finalis', 'active'=>false],
      ['tgl'=>'20 Ags ' . $tahun_lomba, 'title'=>'Coaching Clinic', 'active'=>false],
      ['tgl'=>'27 Ags ' . $tahun_lomba, 'title'=>'Grand Final', 'active'=>false]
    ];
    foreach($timeline as $t): 
      $bg = $t['active'] ? 'rgba(16,185,129,0.15)' : 'rgba(255,255,255,0.05)';
      $border = $t['active'] ? 'rgba(16,185,129,0.3)' : 'rgba(255,255,255,0.1)';
      $color = $t['active'] ? '#6ee7b7' : '#94a3b8';
    ?>
    <div style="background: <?= $bg ?>; border: 1px solid <?= $border ?>; border-radius: 16px; padding: 20px; flex: 1; min-width: 150px;">
      <div style="font-size: 14px; font-weight: 800; color: #fcd34d; margin-bottom: 8px;"><?= $t['tgl'] ?></div>
      <div style="font-size: 13px; font-weight: 700; color: <?= $color ?>;"><?= $t['title'] ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
