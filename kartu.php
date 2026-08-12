<?php
require_once 'includes/config.php';

$no = $_GET['no'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM pendaftar WHERE (no_registrasi = ? OR id = ?) AND status_verifikasi = 'Terverifikasi'");
$stmt->execute([$no, $no]);
$peserta = $stmt->fetch();

if (!$peserta) {
    die("Kartu peserta tidak ditemukan atau pendaftaran belum terverifikasi.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Peserta - <?= htmlspecialchars($peserta['no_registrasi']) ?></title>
    <style>
        @page { size: A4 portrait; margin: 0; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background: #eee; margin: 0; padding: 20px; }
        .kartu { background: #fff; width: 210mm; min-height: 297mm; padding: 40px; box-sizing: border-box; margin: 0 auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { text-align: center; border-bottom: 3px solid #10b981; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { font-size: 24px; color: #0f766e; margin: 0 0 10px; }
        .header h2 { font-size: 16px; color: #64748b; margin: 0; font-weight: normal; }
        .title { text-align: center; font-size: 20px; font-weight: bold; margin-bottom: 30px; text-transform: uppercase; }
        .no-reg { text-align: center; background: #f1f5f9; border: 2px dashed #94a3b8; padding: 15px; font-size: 28px; font-weight: bold; color: #334155; margin-bottom: 40px; letter-spacing: 2px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { width: 35%; color: #475569; }
        td { font-weight: bold; color: #1e293b; }
        .footer { text-align: center; font-size: 12px; color: #94a3b8; margin-top: 50px; border-top: 1px solid #e2e8f0; padding-top: 20px; }
        
        @media print {
            body { background: #fff; padding: 0; }
            .kartu { box-shadow: none; border: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div style="text-align: center; margin-bottom: 20px;" class="no-print">
        <button onclick="window.print()" style="padding: 10px 20px; background: #10b981; color: #fff; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">
            🖨️ Cetak / Simpan sebagai PDF
        </button>
    </div>

    <div class="kartu">
        <div class="header">
            <h1>KARTU TANDA PESERTA</h1>
            <h2>Lomba Gamifikasi Pembelajaran Kabupaten Kediri <?= htmlspecialchars($tahun_lomba) ?></h2>
        </div>
        
        <div class="no-reg">
            <?= htmlspecialchars($peserta['no_registrasi']) ?>
        </div>

        <table>
            <tr><th>Nama Lengkap</th><td><?= htmlspecialchars($peserta['nama']) ?></td></tr>
            <tr><th>NIP / PegID</th><td><?= htmlspecialchars($peserta['nip']) ?></td></tr>
            <tr><th>Asal Sekolah / Instansi</th><td><?= htmlspecialchars($peserta['sekolah']) ?></td></tr>
            <tr><th>Kecamatan</th><td><?= htmlspecialchars($peserta['kecamatan']) ?></td></tr>
            <tr><th>Judul Gim Edukasi</th><td><?= htmlspecialchars($peserta['judul']) ?></td></tr>
            <tr><th>Mata Pelajaran</th><td><?= htmlspecialchars($peserta['mapel']) ?></td></tr>
            <tr><th>Target Sasaran</th><td><?= htmlspecialchars($peserta['fase']) ?></td></tr>
            <tr><th>Tanggal Pendaftaran</th><td><?= formatTanggal($peserta['created_at']) ?></td></tr>
        </table>

        <div style="border: 1px solid #e2e8f0; padding: 20px; border-radius: 8px; background: #f8fafc; font-size: 13px; line-height: 1.6; color: #475569;">
            <strong>Catatan Penting:</strong>
            <ul style="margin-top: 10px; margin-bottom: 0; padding-left: 20px;">
                <li>Kartu ini adalah bukti sah keikutsertaan Anda dalam lomba.</li>
                <li>Pendaftaran Anda telah <strong>DIVERIFIKASI</strong> oleh panitia.</li>
                <li>Harap menyimpan nomor registrasi ini untuk mengecek status nilai dan pengumuman selanjutnya.</li>
            </ul>
        </div>

        <div class="footer">
            Dicetak otomatis oleh Sistem Portal Lomba Gamifikasi Kediri pada <?= date('d M Y H:i:s') ?>
        </div>
    </div>
</body>
</html>
