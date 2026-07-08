<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_login();
		$this->load->model('Wilayah_model');
		$this->load->model('Cuaca_model');
		$this->load->model('Komoditas_model');
		$this->load->model('Rekomendasi_model');
		$this->load->model('Peringatan_model');
		$this->load->model('Lahan_model');
		$this->load->model('User_model');
		$this->load->model('Artikel_model');
		$this->load->library('Weather_insight_engine');
		$this->load->library('Openweather_api');
	}

	public function index()
	{
		switch ($this->current_user['role']) {
			case 'admin':
				return $this->dashboard_admin();
			default:
				return $this->dashboard_petani();
		}
	}

	private function dashboard_admin()
	{
		$data['title'] = 'Dashboard Administrator - SICUAT';
		$data['total_wilayah'] = $this->Wilayah_model->count_all();
		$data['total_komoditas'] = $this->Komoditas_model->count_all();
		$data['total_data_cuaca'] = $this->Cuaca_model->count_all();
		$data['total_rekomendasi'] = $this->Rekomendasi_model->count_all();
		$data['total_petani'] = $this->User_model->count_by_role('petani');
		$data['peringatan_aktif'] = $this->Peringatan_model->count_aktif();
		$data['total_lahan'] = $this->Lahan_model->count_all();

		$data['sebaran_kesesuaian'] = array(
			'sangat_sesuai' => $this->Rekomendasi_model->count_by_kategori('sangat_sesuai'),
			'sesuai'        => $this->Rekomendasi_model->count_by_kategori('sesuai'),
			'cukup_sesuai'  => $this->Rekomendasi_model->count_by_kategori('cukup_sesuai'),
			'tidak_sesuai'  => $this->Rekomendasi_model->count_by_kategori('tidak_sesuai'),
		);

		$data['daftar_wilayah'] = $this->Wilayah_model->get_all();
		$data['peringatan_terbaru'] = $this->Peringatan_model->get_all(array('status' => 'aktif', 'limit' => 5));
		$data['cuaca_terbaru'] = $this->Cuaca_model->get_all(array('limit' => 8));
		$data['artikel_terbaru'] = $this->Artikel_model->get_all(array('limit' => 4));

		$this->load->view('dashboard/admin', $data);
	}

	private function dashboard_petani()
	{
		$data['title'] = 'Dashboard Petani - SICUAT';

		$user_id = $this->current_user['id'];
		$wilayah_id = $this->current_user['wilayah_id'];

		$data['lahan_saya'] = $this->Lahan_model->get_all(array('user_id' => $user_id));
		$data['cuaca_hari_ini'] = $wilayah_id ? $this->Cuaca_model->get_latest_by_wilayah($wilayah_id) : null;
		$data['peringatan_aktif'] = $wilayah_id ? $this->Peringatan_model->get_aktif($wilayah_id) : array();
		$data['wilayah_saya'] = $wilayah_id ? $this->Wilayah_model->get_by_id($wilayah_id) : null;

		$data['rekomendasi_terbaik'] = array();
		if ($wilayah_id && $data['cuaca_hari_ini']) {
			$data['rekomendasi_terbaik'] = $this->Rekomendasi_model->get_terbaik_by_wilayah_tanggal(
				$wilayah_id, $data['cuaca_hari_ini']['tanggal'], 5
			);
		}

		$data['insight_utama'] = !empty($data['cuaca_hari_ini'])
			? $this->weather_insight_engine->buat_insight_utama($data['cuaca_hari_ini'], $data['rekomendasi_terbaik'])
			: array();

		$data['skor_kelayakan'] = $this->weather_insight_engine->skor_kelayakan_harian($data['rekomendasi_terbaik']);
		$data['prakiraan_5_hari'] = $this->ambil_prakiraan_wilayah($data['wilayah_saya']);

		$data['artikel_terbaru'] = $this->Artikel_model->get_all(array('status' => 'terbit', 'limit' => 3));

		$this->load->view('dashboard/petani', $data);
	}

	/**
	 * Endpoint AJAX yang dipanggil oleh tombol refresh pada Weather Hero
	 * Section. Menarik data cuaca TERKINI secara langsung dari
	 * OpenWeather API (real-time), menyimpannya sebagai data hari ini
	 * di tabel data_cuaca (insert baru atau update jika data hari ini
	 * sudah ada), menghitung ulang rekomendasi tanam, lalu mengembalikan
	 * hasilnya untuk memperbarui tampilan tanpa memuat ulang halaman.
	 */
	public function refresh_hero()
	{
		$wilayah_id = $this->current_user['wilayah_id'];

		if (!$wilayah_id) {
			$this->output->set_content_type('application/json')->set_output(json_encode(array(
				'berhasil' => false,
				'pesan'    => 'Akun Anda belum terhubung ke wilayah manapun.',
			)));
			return;
		}

		$wilayah = $this->Wilayah_model->get_by_id($wilayah_id);

		if (!$wilayah || empty($wilayah['latitude']) || empty($wilayah['longitude'])) {
			$this->output->set_content_type('application/json')->set_output(json_encode(array(
				'berhasil' => false,
				'pesan'    => 'Wilayah Anda belum memiliki koordinat, tidak dapat menarik data cuaca terbaru.',
			)));
			return;
		}

		$respons_api = $this->openweather_api->ambil_cuaca($wilayah['latitude'], $wilayah['longitude']);

		if (!$respons_api['berhasil']) {
			$this->output->set_content_type('application/json')->set_output(json_encode(array(
				'berhasil' => false,
				'pesan'    => $respons_api['pesan'],
			)));
			return;
		}

		$cuaca_api = $respons_api['data'];
		$tanggal_hari_ini = date('Y-m-d');

		$data_cuaca = array(
			'suhu_min'        => $cuaca_api['suhu_min'],
			'suhu_max'        => $cuaca_api['suhu_max'],
			'suhu_rata'       => $cuaca_api['suhu_rata'],
			'kelembapan'      => $cuaca_api['kelembapan'],
			'curah_hujan'     => $cuaca_api['curah_hujan'],
			'kecepatan_angin' => $cuaca_api['kecepatan_angin'],
			'kondisi_langit'  => $cuaca_api['kondisi_langit'],
			'sumber_data'     => 'openweather_api',
		);

		$data_existing = $this->Cuaca_model->get_by_wilayah_tanggal($wilayah_id, $tanggal_hari_ini);

		if ($data_existing) {
			$this->Cuaca_model->update($data_existing['id'], $data_cuaca);
			$data_cuaca_id = $data_existing['id'];
			$this->Rekomendasi_model->hapus_by_wilayah_tanggal($wilayah_id, $tanggal_hari_ini);
		} else {
			$data_cuaca['wilayah_id']   = $wilayah_id;
			$data_cuaca['tanggal']      = $tanggal_hari_ini;
			$data_cuaca['dicatat_oleh'] = $this->current_user['id'];
			$data_cuaca['created_at']   = date('Y-m-d H:i:s');
			$data_cuaca_id = $this->Cuaca_model->create($data_cuaca);
		}

		$data_cuaca['id']         = $data_cuaca_id;
		$data_cuaca['wilayah_id'] = $wilayah_id;
		$data_cuaca['tanggal']    = $tanggal_hari_ini;

		$this->hitung_ulang_rekomendasi($data_cuaca);
		$this->log_activity('Refresh real-time cuaca wilayah ' . $wilayah['nama_wilayah'] . ' dari dashboard', 'cuaca');

		$cuaca_tersimpan = $this->Cuaca_model->get_by_id($data_cuaca_id);
		$rekomendasi_terbaik = $this->Rekomendasi_model->get_terbaik_by_wilayah_tanggal($wilayah_id, $tanggal_hari_ini, 5);
		$insight_utama = $this->weather_insight_engine->buat_insight_utama($cuaca_tersimpan, $rekomendasi_terbaik);
		$skor_kelayakan = $this->weather_insight_engine->skor_kelayakan_harian($rekomendasi_terbaik);

		$badge = badge_kondisi_langit($cuaca_tersimpan['kondisi_langit']);

		$this->output->set_content_type('application/json')->set_output(json_encode(array(
			'berhasil' => true,
			'pesan'    => 'Data cuaca terkini berhasil ditarik dari OpenWeather.',
			'data'     => array(
				'kondisi_langit'   => $cuaca_tersimpan['kondisi_langit'],
				'kondisi_label'    => $badge['label'],
				'tanggal'          => tanggal_indo($cuaca_tersimpan['tanggal']),
				'suhu_rata'        => format_angka($cuaca_tersimpan['suhu_rata'], 0),
				'suhu_min'         => format_angka($cuaca_tersimpan['suhu_min'], 1),
				'suhu_max'         => format_angka($cuaca_tersimpan['suhu_max'], 1),
				'kelembapan'       => format_angka($cuaca_tersimpan['kelembapan'], 0),
				'curah_hujan'      => format_angka($cuaca_tersimpan['curah_hujan'], 1),
				'kecepatan_angin'  => $cuaca_tersimpan['kecepatan_angin'] !== null ? format_angka($cuaca_tersimpan['kecepatan_angin'], 0) : null,
				'insight'          => $insight_utama,
				'skor_kelayakan'   => $skor_kelayakan,
				'gambar_cuaca_url' => base_url('assets/img/cuaca/' . $cuaca_tersimpan['kondisi_langit'] . '.png'),
			),
		)));
	}

	/**
	 * Menghitung dan menyimpan rekomendasi untuk seluruh komoditas aktif
	 * berdasarkan satu data cuaca yang baru disimpan atau diperbarui.
	 * Duplikasi minimal dari logika pada Cuaca::generate_rekomendasi()
	 * karena method tersebut bersifat private pada controller lain;
	 * dipisah di sini agar Dashboard::refresh_hero() tidak bergantung
	 * pada controller Cuaca.
	 */
	private function hitung_ulang_rekomendasi($data_cuaca)
	{
		$this->load->library('Rekomendasi_engine');
		$daftar_komoditas = $this->Komoditas_model->get_aktif();

		if (empty($daftar_komoditas)) {
			return;
		}

		$hasil_rekomendasi = $this->rekomendasi_engine->rekomendasikan($data_cuaca, $daftar_komoditas);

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
				'dibuat_oleh'         => $this->current_user['id'],
				'created_at'          => date('Y-m-d H:i:s'),
			);
		}

		if (!empty($batch)) {
			$this->Rekomendasi_model->create_batch($batch);
		}
	}

	/**
	 * Mengambil prakiraan 5 hari untuk satu wilayah dari OpenWeather API.
	 * Dipanggil langsung saat dashboard dimuat (bukan disimpan ke
	 * database) karena sifatnya sekali pakai untuk tampilan; berbeda
	 * dengan data_cuaca aktual yang disimpan permanen melalui Cuaca::sync().
	 */
	private function ambil_prakiraan_wilayah($wilayah)
	{
		if (!$wilayah || empty($wilayah['latitude']) || empty($wilayah['longitude'])) {
			return array('berhasil' => false, 'data' => array(), 'pesan' => 'Wilayah belum memiliki koordinat.');
		}

		return $this->openweather_api->ambil_prakiraan($wilayah['latitude'], $wilayah['longitude']);
	}
}
