<?php
require_once 'includes/config.php';

$tahun = $tahun_lomba;

$html = "\xEF\xBB\xBF" . '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">
<head><meta charset="utf-8"><title>Surat Pernyataan Keaslian</title>
<style>
  body { font-family: "Times New Roman", Times, serif; font-size: 12pt; line-height: 1.5; margin: 2cm; }
  h3 { text-align: center; text-decoration: underline; }
  h4 { text-align: center; }
  .line { border-top: 2px solid #000; height: 1px; margin: 5px 0 15px 0; }
  table { border-collapse: collapse; width: 100%; margin: 10px 0; }
  .label { width: 35%; vertical-align: top; }
  .colon { width: 3%; vertical-align: top; }
  .signature-table td { vertical-align: top; }
  .materai-box { border: 1px dashed #666; width: 130px; height: 65px; margin: 15px auto; line-height: 65px; text-align: center; font-size: 9pt; color: #555; }
</style></head>
<body>
<h3><u>SURAT PERNYATAAN KEASLIAN KARYA</u></h3>
<h4>LOMBA GAMIFIKASI PEMBELAJARAN BERBASIS PEMBELAJARAN MENDALAM BAGI GURU SD KABUPATEN KEDIRI TAHUN ' . $tahun . '</h4>
<div class="line"></div>
<p>Yang bertanda tangan di bawah ini:</p>
<table>
  <tr><td class="label">Nama Lengkap &amp; Gelar</td><td class="colon">:</td><td>...........................................................</td></tr>
  <tr><td class="label">NIP / NUPTK / PegID</td><td class="colon">:</td><td>...........................................................</td></tr>
  <tr><td class="label">Status Kepegawaian</td><td class="colon">:</td><td>PNS / PPPK / Non-ASN *</td></tr>
  <tr><td class="label">Unit Kerja / Sekolah</td><td class="colon">:</td><td>SD ............................................................</td></tr>
  <tr><td class="label">Kecamatan</td><td class="colon">:</td><td>...........................................................</td></tr>
  <tr><td class="label">Nomor WhatsApp / HP</td><td class="colon">:</td><td>...........................................................</td></tr>
</table>
<p>Menyatakan dengan sesungguhnya bahwa karya gim edukasi dengan rincian berikut:</p>
<table>
  <tr><td class="label">Judul Karya Gim</td><td class="colon">:</td><td><b>....................................................</b></td></tr>
  <tr><td class="label">Target Sasaran Fase SD</td><td class="colon">:</td><td>Fase A (Kelas 1-2) / Fase B (Kelas 3-4) / Fase C (Kelas 5-6) *</td></tr>
  <tr><td class="label">Mata Pelajaran Utama</td><td class="colon">:</td><td>...........................................................</td></tr>
</table>
<p>Adalah benar-benar <b>HASIL KARYA ORISINAL SAYA SENDIRI</b> dan memenuhi ketentuan sebagai berikut:</p>
<ol>
  <li>Bebas dari segala bentuk penjiplakan, rekayasa, atau plagiarisme hak cipta milik pihak lain.</li>
  <li>Dapat dijalankan secara <b>100% Offline</b> tanpa memerlukan koneksi internet, API Key, atau server eksternal saat dimainkan.</li>
  <li>Seluruh penggunaan Artificial Intelligence (AI) bersifat statis untuk alat bantu pengembangan awal, serta tidak menggunakan AI dinamis/live AI saat gim dimainkan.</li>
  <li>Seluruh aset pihak ketiga (gambar, audio, font, script) yang digunakan telah diberikan lisensi atau pencantuman kredit resmi dalam dokumen petunjuk.</li>
  <li>Karya gim ini belum pernah menjuarai lomba sejenis pada tingkat nasional.</li>
</ol>
<p>Demikian surat pernyataan ini saya buat dengan sebenarnya, penuh kesadaran, dan tanpa paksaan dari pihak manapun. Apabila di kemudian hari terbukti pernyataan ini tidak benar atau terjadi pelanggaran hak cipta, saya bersedia didiskualifikasi dan menerima sanksi sesuai ketentuan hukum yang berlaku.</p>
<br>
<table class="signature-table">
  <tr><td style="width:50%"></td><td style="width:50%; text-align:center;">Kediri, .................................... ' . $tahun . '<br>Yang membuat pernyataan,<br><br>
  <div class="materai-box">Materai Rp10.000,-</div><br>
  <b><u>( .................................................... )</u></b><br>NIP. ....................................................
  </td></tr>
</table>
</body></html>';

header('Content-Type: application/msword');
header('Content-Disposition: attachment; filename=Surat_Pernyataan_Keaslian_Karya_Gim_Kediri_' . $tahun . '.doc');
echo $html;
