<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| Weather_insight_engine
| -------------------------------------------------------------------
| Library yang menghasilkan insight naratif otomatis berbasis data
| cuaca aktual dan hasil Rekomendasi_engine yang sudah ada. Tidak
| menggantikan Rekomendasi_engine, melainkan menerjemahkan angka skor
| dan parameter cuaca mentah menjadi kalimat yang mudah dipahami
| petani non-teknis, serta menyusun ringkasan kondisi
| pertanian harian.
*/

class Weather_insight_engine {

	/**
	 * Menyusun insight naratif utama untuk satu data cuaca, dipakai pada
	 * Weather Hero Section di dashboard.
	 *
	 * @param array $cuaca baris dari tabel data_cuaca
	 * @param array $daftar_rekomendasi hasil dari Rekomendasi_engine->rekomendasikan() atau data tersimpan tabel rekomendasi
	 * @return array
	 */
	public function buat_insight_utama($cuaca, $daftar_rekomendasi = array())
	{
		$insight = array();

		$insight[] = $this->insight_suhu($cuaca);
		$insight[] = $this->insight_curah_hujan($cuaca);
		$insight[] = $this->insight_kelembapan($cuaca);

		if (!empty($daftar_rekomendasi)) {
			$insight[] = $this->insight_rekomendasi_terbaik($daftar_rekomendasi);
		}

		return array_values(array_filter($insight));
	}

	/**
	 * Skor kelayakan tanam ringkasan harian: rata-rata skor seluruh
	 * komoditas yang dievaluasi, dipakai sebagai satu angka representatif
	 * "kondisi pertanian hari ini" pada hero section.
	 */
	public function skor_kelayakan_harian($daftar_rekomendasi)
	{
		if (empty($daftar_rekomendasi)) {
			return array('skor' => null, 'kategori' => null, 'label' => 'Belum ada data');
		}

		$total = 0;
		foreach ($daftar_rekomendasi as $r) {
			$total += (float) $r['skor_total'];
		}

		$rata_rata = round($total / count($daftar_rekomendasi), 1);

		return array(
			'skor'     => $rata_rata,
			'kategori' => $this->kategori_dari_skor($rata_rata),
			'label'    => $this->label_dari_skor($rata_rata),
		);
	}

	/**
	 * Ringkasan kondisi pertanian: menghitung distribusi kategori
	 * kesesuaian dari seluruh rekomendasi pada satu data cuaca, untuk
	 * ditampilkan sebagai ringkasan "X komoditas sangat sesuai, Y sesuai..."
	 */
	public function ringkasan_kondisi_pertanian($daftar_rekomendasi)
	{
		$distribusi = array(
			'sangat_sesuai' => 0,
			'sesuai'        => 0,
			'cukup_sesuai'  => 0,
			'tidak_sesuai'  => 0,
		);

		foreach ($daftar_rekomendasi as $r) {
			if (isset($distribusi[$r['kategori_kesesuaian']])) {
				$distribusi[$r['kategori_kesesuaian']]++;
			}
		}

		$total = count($daftar_rekomendasi);
		$terbaik = !empty($daftar_rekomendasi) ? $daftar_rekomendasi[0] : null;

		return array(
			'distribusi' => $distribusi,
			'total'      => $total,
			'komoditas_terbaik' => $terbaik,
		);
	}

	/**
	 * Insight untuk satu titik prakiraan (dipakai pada kartu prediksi
	 * 5 hari), versi singkat satu kalimat.
	 */
	public function insight_singkat_prakiraan($prakiraan_harian)
	{
		$kondisi = $prakiraan_harian['kondisi_langit'];

		$peta_insight = array(
			'cerah'         => 'Cuaca cerah, baik untuk penjemuran dan penyemprotan.',
			'cerah_berawan' => 'Cuaca relatif stabil, aktivitas lahan dapat berjalan normal.',
			'berawan'       => 'Langit berawan, suhu cenderung lebih sejuk dari biasanya.',
			'hujan_ringan'  => 'Waspadai hujan ringan, perhatikan drainase lahan.',
			'hujan_sedang'  => 'Hujan sedang diperkirakan turun, kurangi aktivitas pemupukan.',
			'hujan_lebat'   => 'Hujan lebat berpotensi terjadi, siapkan antisipasi genangan.',
			'badai'         => 'Potensi badai, disarankan menunda aktivitas lahan terbuka.',
		);

		return isset($peta_insight[$kondisi]) ? $peta_insight[$kondisi] : 'Pantau kondisi cuaca secara berkala.';
	}

	// -------------------------------------------------------------------
	// Insight per parameter (privat)
	// -------------------------------------------------------------------

	private function insight_suhu($cuaca)
	{
		$suhu = (float) $cuaca['suhu_rata'];

		if ($suhu >= 32) {
			return array('tipe' => 'peringatan', 'ikon' => 'thermometer', 'teks' => 'Suhu tergolong tinggi (' . number_format($suhu, 1) . '°C). Tanaman berisiko mengalami stres panas, pastikan kebutuhan air tercukupi.');
		}

		if ($suhu <= 22) {
			return array('tipe' => 'info', 'ikon' => 'thermometer', 'teks' => 'Suhu tergolong sejuk (' . number_format($suhu, 1) . '°C). Sesuai untuk komoditas dataran tinggi, kurang ideal untuk tanaman tropis penuh.');
		}

		return array('tipe' => 'baik', 'ikon' => 'thermometer', 'teks' => 'Suhu berada pada rentang nyaman (' . number_format($suhu, 1) . '°C) untuk sebagian besar komoditas tropis.');
	}

	private function insight_curah_hujan($cuaca)
	{
		$curah = (float) $cuaca['curah_hujan'];

		if ($curah >= 40) {
			return array('tipe' => 'peringatan', 'ikon' => 'cloud-rain', 'teks' => 'Curah hujan tinggi hari ini (' . number_format($curah, 1) . ' mm). Periksa drainase lahan untuk mencegah genangan dan busuk akar.');
		}

		if ($curah <= 2) {
			return array('tipe' => 'info', 'ikon' => 'sun', 'teks' => 'Tidak ada hujan signifikan hari ini. Pertimbangkan penyiraman tambahan untuk komoditas yang sensitif kekeringan.');
		}

		return array('tipe' => 'baik', 'ikon' => 'cloud-rain', 'teks' => 'Curah hujan moderat (' . number_format($curah, 1) . ' mm), mendukung ketersediaan air tanpa risiko genangan berlebih.');
	}

	private function insight_kelembapan($cuaca)
	{
		$lembap = (float) $cuaca['kelembapan'];

		if ($lembap >= 85) {
			return array('tipe' => 'peringatan', 'ikon' => 'droplets', 'teks' => 'Kelembapan udara sangat tinggi (' . number_format($lembap, 0) . '%). Waspadai risiko jamur dan penyakit daun pada tanaman hortikultura.');
		}

		if ($lembap <= 55) {
			return array('tipe' => 'info', 'ikon' => 'droplets', 'teks' => 'Kelembapan udara rendah (' . number_format($lembap, 0) . '%). Tanaman berdaun tipis berisiko kehilangan air lebih cepat.');
		}

		return null;
	}

	private function insight_rekomendasi_terbaik($daftar_rekomendasi)
	{
		$terbaik = $daftar_rekomendasi[0];

		if ((float) $terbaik['skor_total'] >= 80) {
			return array(
				'tipe' => 'baik',
				'ikon' => 'sparkles',
				'teks' => $terbaik['nama_komoditas'] . ' menunjukkan kesesuaian sangat tinggi (' . round($terbaik['skor_total']) . '/100) dengan kondisi cuaca saat ini, waktu yang baik untuk penanaman.',
			);
		}

		if ((float) $terbaik['skor_total'] < 50) {
			return array(
				'tipe' => 'peringatan',
				'ikon' => 'alert-triangle',
				'teks' => 'Belum ada komoditas dengan kesesuaian tinggi pada kondisi cuaca saat ini. Pertimbangkan menunda penanaman baru.',
			);
		}

		return array(
			'tipe' => 'info',
			'ikon' => 'leaf',
			'teks' => $terbaik['nama_komoditas'] . ' menjadi pilihan terbaik saat ini dengan skor kesesuaian ' . round($terbaik['skor_total']) . '/100.',
		);
	}

	private function kategori_dari_skor($skor)
	{
		if ($skor >= 80) return 'sangat_sesuai';
		if ($skor >= 60) return 'sesuai';
		if ($skor >= 40) return 'cukup_sesuai';
		return 'tidak_sesuai';
	}

	private function label_dari_skor($skor)
	{
		if ($skor >= 80) return 'Kondisi Sangat Mendukung';
		if ($skor >= 60) return 'Kondisi Mendukung';
		if ($skor >= 40) return 'Kondisi Cukup Mendukung';
		return 'Kondisi Kurang Mendukung';
	}
}
