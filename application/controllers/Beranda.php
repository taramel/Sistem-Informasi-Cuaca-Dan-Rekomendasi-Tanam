<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Beranda extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Wilayah_model');
		$this->load->model('Komoditas_model');
		$this->load->model('Cuaca_model');
	}

	public function index()
	{
		if ($this->session->userdata('logged_in') === true) {
			redirect('dashboard');
			return;
		}

		$data['title'] = 'SICUAT - Presisi Cuaca, Harapan Panen';
		$data['total_wilayah'] = $this->Wilayah_model->count_all();
		$data['total_komoditas'] = $this->Komoditas_model->count_all();

		$this->load->view('beranda/index', $data);
	}

	/**
	 * Endpoint JSON publik (tidak memerlukan login) untuk menyusun
	 * marker pada peta cuaca di landing page. Hanya mengembalikan data
	 * cuaca dasar tanpa skor kelayakan atau daftar rekomendasi
	 * komoditas, karena detail tersebut merupakan nilai tambah yang
	 * baru ditampilkan setelah pengguna masuk ke sistem.
	 */
	public function data_peta_publik()
	{
		$daftar_wilayah = $this->Wilayah_model->get_dengan_cuaca_terbaru();
		$hasil = array();

		foreach ($daftar_wilayah as $w) {
			$item = array(
				'id'               => (int) $w['id'],
				'nama_wilayah'     => $w['nama_wilayah'],
				'kabupaten'        => $w['kabupaten'],
				'latitude'         => $w['latitude'] !== null ? (float) $w['latitude'] : null,
				'longitude'        => $w['longitude'] !== null ? (float) $w['longitude'] : null,
				'punya_data_cuaca' => !empty($w['data_cuaca_id']),
			);

			if (!empty($w['data_cuaca_id'])) {
				$item['suhu_rata']       = (float) $w['suhu_rata'];
				$item['kelembapan']      = (float) $w['kelembapan'];
				$item['curah_hujan']     = (float) $w['curah_hujan'];
				$item['kondisi_langit']  = $w['kondisi_langit'];
			}

			$hasil[] = $item;
		}

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array('berhasil' => true, 'data' => $hasil)));
	}

	/**
	 * Endpoint JSON publik untuk grafik tren cuaca contoh di landing
	 * page. Mengambil data dari wilayah dengan jumlah catatan cuaca
	 * terbanyak agar grafik tidak kosong, dan secara eksplisit
	 * menandai nama wilayah yang ditampilkan supaya transparan bagi
	 * pengunjung bahwa ini adalah contoh data aktual, bukan ilustrasi.
	 */
	public function data_grafik_publik()
	{
		$wilayah_id = $this->Cuaca_model->get_wilayah_data_terbanyak();

		if (!$wilayah_id) {
			$this->output->set_content_type('application/json')->set_output(json_encode(array(
				'berhasil' => false,
				'pesan'    => 'Belum ada data cuaca tercatat di sistem.',
			)));
			return;
		}

		$wilayah = $this->Wilayah_model->get_by_id($wilayah_id);
		$data_grafik = $this->Cuaca_model->get_untuk_grafik($wilayah_id, 14);

		$this->output->set_content_type('application/json')->set_output(json_encode(array(
			'berhasil'     => true,
			'nama_wilayah' => $wilayah ? $wilayah['nama_wilayah'] : 'Wilayah Contoh',
			'data'         => $data_grafik,
		)));
	}
}
