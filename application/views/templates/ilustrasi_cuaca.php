<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| Partial: Ilustrasi Cuaca
| -------------------------------------------------------------------
| Dipanggil dari Weather Hero Section dan kartu Prakiraan 5 Hari,
| menerima variabel $kondisi (enum kondisi_langit) untuk menentukan
| gambar mana yang ditampilkan. Menggunakan aset gambar asli
| (assets/img/cuaca/) bukan SVG vektor.
*/

$kondisi = isset($kondisi) ? $kondisi : 'cerah_berawan';

$kondisi_valid = array('cerah', 'cerah_berawan', 'berawan', 'hujan_ringan', 'hujan_sedang', 'hujan_lebat', 'badai');
if (!in_array($kondisi, $kondisi_valid, true)) {
	$kondisi = 'cerah_berawan';
}

$label_alt = array(
	'cerah'         => 'Ilustrasi cuaca cerah',
	'cerah_berawan' => 'Ilustrasi cuaca cerah berawan',
	'berawan'       => 'Ilustrasi cuaca berawan',
	'hujan_ringan'  => 'Ilustrasi cuaca hujan ringan',
	'hujan_sedang'  => 'Ilustrasi cuaca hujan sedang',
	'hujan_lebat'   => 'Ilustrasi cuaca hujan lebat',
	'badai'         => 'Ilustrasi cuaca badai',
);
?>
<div class="ilustrasi-cuaca ilustrasi-cuaca-<?= $kondisi ?>">
	<img src="<?= base_url('assets/img/cuaca/' . $kondisi . '.png') ?>" alt="<?= $label_alt[$kondisi] ?>" class="gambar-cuaca" loading="lazy">
</div>
