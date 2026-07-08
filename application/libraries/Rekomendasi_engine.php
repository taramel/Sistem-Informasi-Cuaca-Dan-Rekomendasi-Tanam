<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| Rekomendasi_engine
| -------------------------------------------------------------------
| Library inti yang menghitung tingkat kesesuaian antara kondisi cuaca
| aktual suatu wilayah dengan syarat tumbuh ideal setiap komoditas.
|
| Metode penilaian:
| Setiap parameter (suhu, curah hujan, kelembapan) dinilai dengan skema
| toleransi linier terhadap rentang ideal komoditas. Skor akhir adalah
| rata-rata tertimbang dari ketiga parameter tersebut.
|
| Bobot:
|   Suhu          40%
|   Curah hujan   35%
|   Kelembapan    25%
*/

class Rekomendasi_engine {

	const BOBOT_SUHU = 0.40;
	const BOBOT_CURAH_HUJAN = 0.35;
	const BOBOT_KELEMBAPAN = 0.25;

	const TOLERANSI_SUHU = 5;
	const TOLERANSI_CURAH_HUJAN_PERSEN = 0.5;
	const TOLERANSI_KELEMBAPAN = 15;

	/**
	 * Menghitung skor kesesuaian satu komoditas terhadap satu data cuaca.
	 * Curah hujan harian dikonversi menjadi estimasi bulanan (x30) untuk
	 * dibandingkan dengan rentang ideal komoditas yang berbasis mm/bulan.
	 *
	 * @param array $cuaca data baris dari tabel data_cuaca
	 * @param array $komoditas data baris dari tabel komoditas
	 * @return array hasil analisis lengkap
	 */
	public function hitung_skor($cuaca, $komoditas)
	{
		$suhu_aktual = (float) $cuaca['suhu_rata'];
		$curah_hujan_estimasi_bulanan = (float) $cuaca['curah_hujan'] * 30;
		$kelembapan_aktual = (float) $cuaca['kelembapan'];

		$skor_suhu = $this->skor_rentang(
			$suhu_aktual,
			(float) $komoditas['suhu_min_ideal'],
			(float) $komoditas['suhu_max_ideal'],
			self::TOLERANSI_SUHU
		);

		$rentang_curah_hujan = (float) $komoditas['curah_hujan_max_ideal'] - (float) $komoditas['curah_hujan_min_ideal'];
		$toleransi_curah_hujan = max($rentang_curah_hujan * self::TOLERANSI_CURAH_HUJAN_PERSEN, 20);

		$skor_curah_hujan = $this->skor_rentang(
			$curah_hujan_estimasi_bulanan,
			(float) $komoditas['curah_hujan_min_ideal'],
			(float) $komoditas['curah_hujan_max_ideal'],
			$toleransi_curah_hujan
		);

		$skor_kelembapan = $this->skor_rentang(
			$kelembapan_aktual,
			(float) $komoditas['kelembapan_min_ideal'],
			(float) $komoditas['kelembapan_max_ideal'],
			self::TOLERANSI_KELEMBAPAN
		);

		$skor_total = ($skor_suhu * self::BOBOT_SUHU)
			+ ($skor_curah_hujan * self::BOBOT_CURAH_HUJAN)
			+ ($skor_kelembapan * self::BOBOT_KELEMBAPAN);

		$skor_total = round(max(0, min(100, $skor_total)), 2);

		return array(
			'skor_suhu'           => round($skor_suhu, 2),
			'skor_curah_hujan'    => round($skor_curah_hujan, 2),
			'skor_kelembapan'     => round($skor_kelembapan, 2),
			'skor_total'          => $skor_total,
			'kategori_kesesuaian' => $this->tentukan_kategori($skor_total),
			'catatan_analisis'    => $this->buat_catatan($cuaca, $komoditas, $skor_suhu, $skor_curah_hujan, $skor_kelembapan, $curah_hujan_estimasi_bulanan),
		);
	}

	/**
	 * Menghitung daftar rekomendasi komoditas terbaik untuk satu data cuaca,
	 * diurutkan dari skor tertinggi.
	 *
	 * @param array $cuaca
	 * @param array $daftar_komoditas
	 * @return array
	 */
	public function rekomendasikan($cuaca, $daftar_komoditas)
	{
		$hasil = array();

		foreach ($daftar_komoditas as $komoditas) {
			$analisis = $this->hitung_skor($cuaca, $komoditas);
			$hasil[] = array_merge(
				array(
					'komoditas_id'   => $komoditas['id'],
					'nama_komoditas' => $komoditas['nama_komoditas'],
				),
				$analisis
			);
		}

		usort($hasil, function ($a, $b) {
			return $b['skor_total'] <=> $a['skor_total'];
		});

		return $hasil;
	}

	/**
	 * Skema penilaian rentang dengan toleransi linier.
	 * Nilai di dalam rentang ideal mendapat skor 100.
	 * Nilai di luar rentang menurun secara linier sebesar toleransi yang ditentukan,
	 * mencapai skor 0 ketika selisih sama dengan toleransi.
	 */
	private function skor_rentang($nilai_aktual, $batas_min, $batas_max, $toleransi)
	{
		if ($nilai_aktual >= $batas_min && $nilai_aktual <= $batas_max) {
			return 100;
		}

		if ($nilai_aktual < $batas_min) {
			$selisih = $batas_min - $nilai_aktual;
		} else {
			$selisih = $nilai_aktual - $batas_max;
		}

		if ($toleransi <= 0) {
			return 0;
		}

		$skor = 100 - (($selisih / $toleransi) * 100);

		return max(0, $skor);
	}

	private function tentukan_kategori($skor_total)
	{
		if ($skor_total >= 80) return 'sangat_sesuai';
		if ($skor_total >= 60) return 'sesuai';
		if ($skor_total >= 40) return 'cukup_sesuai';
		return 'tidak_sesuai';
	}

	private function buat_catatan($cuaca, $komoditas, $skor_suhu, $skor_curah_hujan, $skor_kelembapan, $curah_hujan_bulanan)
	{
		$catatan = array();

		if ($skor_suhu < 60) {
			if ((float) $cuaca['suhu_rata'] < (float) $komoditas['suhu_min_ideal']) {
				$catatan[] = 'Suhu rata-rata terlalu rendah dibanding kebutuhan ideal ' . $komoditas['nama_komoditas'] . '.';
			} else {
				$catatan[] = 'Suhu rata-rata terlalu tinggi dibanding kebutuhan ideal ' . $komoditas['nama_komoditas'] . '.';
			}
		}

		if ($skor_curah_hujan < 60) {
			if ($curah_hujan_bulanan < (float) $komoditas['curah_hujan_min_ideal']) {
				$catatan[] = 'Estimasi curah hujan bulanan masih di bawah kebutuhan, berisiko kekurangan air.';
			} else {
				$catatan[] = 'Estimasi curah hujan bulanan berlebih, berisiko genangan atau busuk akar.';
			}
		}

		if ($skor_kelembapan < 60) {
			if ((float) $cuaca['kelembapan'] < (float) $komoditas['kelembapan_min_ideal']) {
				$catatan[] = 'Kelembapan udara cenderung rendah, perhatikan kebutuhan penyiraman tambahan.';
			} else {
				$catatan[] = 'Kelembapan udara cenderung tinggi, waspadai potensi serangan jamur dan penyakit.';
			}
		}

		if (empty($catatan)) {
			$catatan[] = 'Kondisi cuaca saat ini berada dalam rentang ideal untuk ' . $komoditas['nama_komoditas'] . '.';
		}

		return implode(' ', $catatan);
	}
}
