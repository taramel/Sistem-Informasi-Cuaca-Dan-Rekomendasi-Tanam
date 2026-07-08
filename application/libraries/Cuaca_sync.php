<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| Cuaca_sync
| -------------------------------------------------------------------
| Library untuk sinkronisasi otomatis data cuaca dari OpenWeather API.
| Dipakai oleh Peta Intelijen Cuaca agar marker peta selalu menampilkan
| data terbaru tanpa perlu tombol sinkronisasi manual (mirror dari
| logika Cuaca::sync(), diekstrak agar dapat dipanggil dari controller
| lain tanpa duplikasi risiko perilaku berbeda).
*/

class Cuaca_sync {

	private $ci;

	public function __construct()
	{
		$this->ci =& get_instance();
		$this->ci->load->model('Cuaca_model');
		$this->ci->load->model('Rekomendasi_model');
		$this->ci->load->model('Komoditas_model');
		$this->ci->load->library('Openweather_api');
		$this->ci->load->library('Rekomendasi_engine');
	}

	/**
	 * Menentukan apakah data cuaca suatu wilayah perlu disinkronkan
	 * ulang dari API: karena belum ada data sama sekali, data yang
	 * ada bukan untuk hari ini, atau data hari ini sudah melewati
	 * interval kesegaran yang dikonfigurasi.
	 *
	 * @param array $data_wilayah baris hasil Wilayah_model::get_dengan_cuaca_terbaru()
	 * @param int|null $interval_menit override interval, null = pakai config
	 * @return bool
	 */
	public function perlu_sinkronisasi($data_wilayah, $interval_menit = null)
	{
		if (empty($data_wilayah['data_cuaca_id'])) {
			return true;
		}

		if ($data_wilayah['tanggal'] !== date('Y-m-d')) {
			return true;
		}

		if ($interval_menit === null) {
			$interval_menit = (int) $this->ci->config->item('openweather_sync_interval_minutes');
			if ($interval_menit <= 0) {
				$interval_menit = 15;
			}
		}

		$acuan_waktu = !empty($data_wilayah['updated_at']) ? $data_wilayah['updated_at'] : $data_wilayah['created_at'];

		if (empty($acuan_waktu)) {
			return true;
		}

		$selisih_menit = (time() - strtotime($acuan_waktu)) / 60;

		return $selisih_menit >= $interval_menit;
	}

	/**
	 * Menyinkronkan satu wilayah dari OpenWeather API dan menghitung
	 * ulang rekomendasi tanam terkait. Aman dipanggil berulang; jika
	 * data hari ini sudah ada, akan diperbarui (bukan duplikat).
	 *
	 * @param array $wilayah baris dari tabel wilayah (harus punya id, latitude, longitude)
	 * @param int|null $user_id id pengguna yang memicu sinkronisasi, boleh null (dipicu sistem)
	 * @return array array('berhasil' => bool, 'pesan' => string, 'data_cuaca_id' => int|null)
	 */
	public function sinkronkan_wilayah($wilayah, $user_id = null)
	{
		$respons_api = $this->ci->openweather_api->ambil_cuaca($wilayah['latitude'], $wilayah['longitude']);

		if (!$respons_api['berhasil']) {
			return array('berhasil' => false, 'pesan' => $respons_api['pesan'], 'data_cuaca_id' => null);
		}

		$cuaca_api = $respons_api['data'];
		$tanggal_hari_ini = date('Y-m-d');

		$data = array(
			'suhu_min'        => $cuaca_api['suhu_min'],
			'suhu_max'        => $cuaca_api['suhu_max'],
			'suhu_rata'       => $cuaca_api['suhu_rata'],
			'kelembapan'      => $cuaca_api['kelembapan'],
			'curah_hujan'     => $cuaca_api['curah_hujan'],
			'kecepatan_angin' => $cuaca_api['kecepatan_angin'],
			'kondisi_langit'  => $cuaca_api['kondisi_langit'],
			'sumber_data'     => 'openweather_api',
		);

		// Dicek ulang tepat sebelum insert untuk memperkecil celah race
		// condition apabila beberapa pengguna memuat Peta secara bersamaan.
		$data_existing = $this->ci->Cuaca_model->get_by_wilayah_tanggal($wilayah['id'], $tanggal_hari_ini);

		if ($data_existing) {
			$this->ci->Cuaca_model->update($data_existing['id'], $data);
			$data_cuaca_id = $data_existing['id'];
			$this->ci->Rekomendasi_model->hapus_by_wilayah_tanggal($wilayah['id'], $tanggal_hari_ini);
		} else {
			$data['wilayah_id']   = $wilayah['id'];
			$data['tanggal']      = $tanggal_hari_ini;
			$data['dicatat_oleh'] = $user_id;
			$data['created_at']   = date('Y-m-d H:i:s');
			$data_cuaca_id = $this->ci->Cuaca_model->create($data);
		}

		$data['id']         = $data_cuaca_id;
		$data['wilayah_id'] = $wilayah['id'];
		$data['tanggal']    = $tanggal_hari_ini;

		$this->generate_rekomendasi($data, $user_id);

		return array('berhasil' => true, 'pesan' => $respons_api['pesan'], 'data_cuaca_id' => $data_cuaca_id);
	}

	/**
	 * Menghitung dan menyimpan rekomendasi tanam untuk seluruh komoditas
	 * aktif berdasarkan satu data cuaca yang baru disinkronkan.
	 */
	private function generate_rekomendasi($data_cuaca, $user_id = null)
	{
		$daftar_komoditas = $this->ci->Komoditas_model->get_aktif();

		if (empty($daftar_komoditas)) {
			return;
		}

		$hasil_rekomendasi = $this->ci->rekomendasi_engine->rekomendasikan($data_cuaca, $daftar_komoditas);

		$batch = array();
		foreach ($hasil_rekomendasi as $hasil) {
			$batch[] = array(
				'wilayah_id'          => $data_cuaca['wilayah_id'],
				'komoditas_id'        => $hasil['komoditas_id'],
				'data_cuaca_id'       => $data_cuaca['id'],
				'tanggal_rekomendasi' => $data_cuaca['tanggal'],
				'skor_suhu'           => $hasil['skor_suhu'],
				'skor_curah_hujan'    => $hasil['skor_curah_hujan'],
				'skor_kelembapan'     => $hasil['skor_kelembapan'],
				'skor_total'          => $hasil['skor_total'],
				'kategori_kesesuaian' => $hasil['kategori_kesesuaian'],
				'catatan_analisis'    => $hasil['catatan_analisis'],
				'dibuat_oleh'         => $user_id,
				'created_at'          => date('Y-m-d H:i:s'),
			);
		}

		if (!empty($batch)) {
			$this->ci->Rekomendasi_model->create_batch($batch);
		}
	}
}
