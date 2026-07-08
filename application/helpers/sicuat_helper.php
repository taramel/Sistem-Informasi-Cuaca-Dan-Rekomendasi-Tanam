<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| SICUAT HELPER
| -------------------------------------------------------------------
| Kumpulan fungsi bantu yang dipakai lintas controller dan view.
*/

if (!function_exists('tanggal_indo')) {
	function tanggal_indo($tanggal, $tampilkan_hari = false)
	{
		if (empty($tanggal)) {
			return '-';
		}

		$bulan = array(
			1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
			5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
			9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
		);

		$hari_array = array(
			'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
			'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
		);

		$timestamp = strtotime($tanggal);
		$tgl = date('j', $timestamp);
		$bln = (int) date('n', $timestamp);
		$thn = date('Y', $timestamp);

		$hasil = $tgl . ' ' . $bulan[$bln] . ' ' . $thn;

		if ($tampilkan_hari) {
			$nama_hari_en = date('l', $timestamp);
			$hasil = $hari_array[$nama_hari_en] . ', ' . $hasil;
		}

		return $hasil;
	}
}

if (!function_exists('waktu_lalu')) {
	function waktu_lalu($datetime)
	{
		if (empty($datetime)) {
			return '-';
		}

		$selisih = time() - strtotime($datetime);

		if ($selisih < 60) {
			return 'Baru saja';
		} elseif ($selisih < 3600) {
			return floor($selisih / 60) . ' menit lalu';
		} elseif ($selisih < 86400) {
			return floor($selisih / 3600) . ' jam lalu';
		} elseif ($selisih < 2592000) {
			return floor($selisih / 86400) . ' hari lalu';
		} else {
			return tanggal_indo($datetime);
		}
	}
}

if (!function_exists('badge_role')) {
	function badge_role($role)
	{
		$map = array(
			'admin'    => array('label' => 'Administrator', 'class' => 'badge-role-admin'),
			'petani'   => array('label' => 'Petani', 'class' => 'badge-role-petani'),
		);

		$data = isset($map[$role]) ? $map[$role] : array('label' => $role, 'class' => 'badge-role-default');

		return '<span class="badge-role ' . $data['class'] . '">' . $data['label'] . '</span>';
	}
}

if (!function_exists('badge_kesesuaian')) {
	function badge_kesesuaian($kategori)
	{
		$map = array(
			'sangat_sesuai' => array('label' => 'Sangat Sesuai', 'class' => 'badge-sesuai-tinggi'),
			'sesuai'        => array('label' => 'Sesuai', 'class' => 'badge-sesuai-baik'),
			'cukup_sesuai'  => array('label' => 'Cukup Sesuai', 'class' => 'badge-sesuai-cukup'),
			'tidak_sesuai'  => array('label' => 'Tidak Sesuai', 'class' => 'badge-sesuai-rendah'),
		);

		$data = isset($map[$kategori]) ? $map[$kategori] : array('label' => $kategori, 'class' => 'badge-sesuai-default');

		return '<span class="badge-sesuai ' . $data['class'] . '">' . $data['label'] . '</span>';
	}
}

if (!function_exists('badge_kondisi_langit')) {
	function badge_kondisi_langit($kondisi)
	{
		$map = array(
			'cerah'         => array('label' => 'Cerah', 'icon' => 'sun'),
			'cerah_berawan' => array('label' => 'Cerah Berawan', 'icon' => 'cloud-sun'),
			'berawan'       => array('label' => 'Berawan', 'icon' => 'cloud'),
			'hujan_ringan'  => array('label' => 'Hujan Ringan', 'icon' => 'cloud-drizzle'),
			'hujan_sedang'  => array('label' => 'Hujan Sedang', 'icon' => 'cloud-rain'),
			'hujan_lebat'   => array('label' => 'Hujan Lebat', 'icon' => 'cloud-rain-wind'),
			'badai'         => array('label' => 'Badai', 'icon' => 'zap'),
		);

		return isset($map[$kondisi]) ? $map[$kondisi] : array('label' => $kondisi, 'icon' => 'help-circle');
	}
}

if (!function_exists('badge_tingkat_bahaya')) {
	function badge_tingkat_bahaya($tingkat)
	{
		$map = array(
			'rendah' => array('label' => 'Rendah', 'class' => 'badge-bahaya-rendah'),
			'sedang' => array('label' => 'Sedang', 'class' => 'badge-bahaya-sedang'),
			'tinggi' => array('label' => 'Tinggi', 'class' => 'badge-bahaya-tinggi'),
			'darurat' => array('label' => 'Darurat', 'class' => 'badge-bahaya-darurat'),
		);

		$data = isset($map[$tingkat]) ? $map[$tingkat] : array('label' => $tingkat, 'class' => 'badge-bahaya-default');

		return '<span class="badge-bahaya ' . $data['class'] . '">' . $data['label'] . '</span>';
	}
}

if (!function_exists('format_angka')) {
	function format_angka($angka, $desimal = 1)
	{
		if ($angka === null) {
			return '-';
		}
		return number_format((float) $angka, $desimal, ',', '.');
	}
}

if (!function_exists('skor_warna')) {
	function skor_warna($skor)
	{
		$skor = (float) $skor;
		if ($skor >= 80) return '#16a34a';
		if ($skor >= 60) return '#65a30d';
		if ($skor >= 40) return '#d97706';
		return '#dc2626';
	}
}

if (!function_exists('slugify')) {
	function slugify($text)
	{
		$text = preg_replace('~[^\pL\d]+~u', '-', $text);
		$text = trim($text, '-');
		$text = function_exists('iconv') ? @iconv('utf-8', 'us-ascii//TRANSLIT', $text) : $text;
		$text = strtolower($text);
		$text = preg_replace('~[^-\w]+~', '', $text);

		if (empty($text)) {
			return 'n-a-' . time();
		}

		return $text;
	}
}

if (!function_exists('csrf_field')) {
	/**
	 * Menghasilkan input hidden CSRF token, kompatibel dengan mekanisme
	 * CSRF protection bawaan CodeIgniter 3 (csrf_token_name dan
	 * csrf_hash). Dipanggil di dalam <form> pada seluruh view sebagai
	 * pengganti penulisan manual.
	 */
	function csrf_field()
	{
		$ci =& get_instance();

		$nama_field = $ci->security->get_csrf_token_name();
		$nilai_token = $ci->security->get_csrf_hash();

		return '<input type="hidden" name="' . $nama_field . '" value="' . $nilai_token . '">';
	}
}
