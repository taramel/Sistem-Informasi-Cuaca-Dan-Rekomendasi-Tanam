<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cuaca extends Petani_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Cuaca_model');
		$this->load->model('Wilayah_model');
		$this->load->model('Komoditas_model');
		$this->load->model('Rekomendasi_model');
		$this->load->library('form_validation');
		$this->load->library('Rekomendasi_engine');
		$this->load->library('Openweather_api');
	}

	public function index()
	{
		$data['title'] = 'Data Cuaca - SICUAT';

		$filter = array(
			'wilayah_id'    => $this->input->get('wilayah_id'),
			'tanggal_mulai' => $this->input->get('tanggal_mulai'),
			'tanggal_akhir' => $this->input->get('tanggal_akhir'),
		);

		$data['filter'] = $filter;
		$data['daftar_cuaca'] = $this->Cuaca_model->get_all($filter);
		$data['daftar_wilayah'] = $this->Wilayah_model->get_for_dropdown();

		$this->load->view('cuaca/index', $data);
	}

	public function tambah()
	{
		$this->require_role(array('admin'));

		$data['title'] = 'Input Data Cuaca - SICUAT';
		$data['daftar_wilayah'] = $this->Wilayah_model->get_for_dropdown();
		$this->load->view('cuaca/tambah', $data);
	}

	public function simpan()
	{
		$this->require_role(array('admin'));

		$this->form_validation->set_rules('wilayah_id', 'Wilayah', 'required|numeric');
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
		$this->form_validation->set_rules('suhu_min', 'Suhu Minimum', 'required|decimal');
		$this->form_validation->set_rules('suhu_max', 'Suhu Maksimum', 'required|decimal');
		$this->form_validation->set_rules('kelembapan', 'Kelembapan', 'required|decimal');
		$this->form_validation->set_rules('curah_hujan', 'Curah Hujan', 'required|decimal');
		$this->form_validation->set_rules('kondisi_langit', 'Kondisi Langit', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('cuaca/tambah');
			return;
		}

		$wilayah_id = $this->input->post('wilayah_id', true);
		$tanggal = $this->input->post('tanggal', true);

		if ($this->Cuaca_model->sudah_ada($wilayah_id, $tanggal)) {
			$this->session->set_flashdata('error', 'Data cuaca untuk wilayah dan tanggal tersebut sudah tercatat. Silakan edit data yang ada.');
			redirect('cuaca/tambah');
			return;
		}

		$suhu_min = (float) $this->input->post('suhu_min', true);
		$suhu_max = (float) $this->input->post('suhu_max', true);

		$data = array(
			'wilayah_id'       => $wilayah_id,
			'tanggal'          => $tanggal,
			'suhu_min'         => $suhu_min,
			'suhu_max'         => $suhu_max,
			'suhu_rata'        => round(($suhu_min + $suhu_max) / 2, 2),
			'kelembapan'       => $this->input->post('kelembapan', true),
			'curah_hujan'      => $this->input->post('curah_hujan', true),
			'kecepatan_angin'  => $this->input->post('kecepatan_angin', true) ?: null,
			'kondisi_langit'   => $this->input->post('kondisi_langit', true),
			'intensitas_uv'    => $this->input->post('intensitas_uv', true) ?: null,
			'sumber_data'      => 'manual',
			'dicatat_oleh'     => $this->current_user['id'],
			'created_at'       => date('Y-m-d H:i:s'),
		);

		$data_cuaca_id = $this->Cuaca_model->create($data);
		$data['id'] = $data_cuaca_id;

		$this->generate_rekomendasi($data);
		$this->log_activity('Menambahkan data cuaca wilayah ID ' . $wilayah_id . ' tanggal ' . $tanggal, 'cuaca');

		$this->session->set_flashdata('success', 'Data cuaca berhasil disimpan. Rekomendasi tanam telah dihitung otomatis.');
		redirect('cuaca');
	}

	public function edit($id)
	{
		$this->require_role(array('admin'));

		$cuaca = $this->Cuaca_model->get_by_id($id);

		if (!$cuaca) {
			show_404();
			return;
		}

		$data['title'] = 'Edit Data Cuaca - SICUAT';
		$data['cuaca'] = $cuaca;
		$data['daftar_wilayah'] = $this->Wilayah_model->get_for_dropdown();
		$this->load->view('cuaca/edit', $data);
	}

	public function update($id)
	{
		$this->require_role(array('admin'));

		$cuaca = $this->Cuaca_model->get_by_id($id);

		if (!$cuaca) {
			show_404();
			return;
		}

		$this->form_validation->set_rules('suhu_min', 'Suhu Minimum', 'required|decimal');
		$this->form_validation->set_rules('suhu_max', 'Suhu Maksimum', 'required|decimal');
		$this->form_validation->set_rules('kelembapan', 'Kelembapan', 'required|decimal');
		$this->form_validation->set_rules('curah_hujan', 'Curah Hujan', 'required|decimal');
		$this->form_validation->set_rules('kondisi_langit', 'Kondisi Langit', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('cuaca/edit/' . $id);
			return;
		}

		$suhu_min = (float) $this->input->post('suhu_min', true);
		$suhu_max = (float) $this->input->post('suhu_max', true);

		$data = array(
			'suhu_min'        => $suhu_min,
			'suhu_max'        => $suhu_max,
			'suhu_rata'       => round(($suhu_min + $suhu_max) / 2, 2),
			'kelembapan'      => $this->input->post('kelembapan', true),
			'curah_hujan'     => $this->input->post('curah_hujan', true),
			'kecepatan_angin' => $this->input->post('kecepatan_angin', true) ?: null,
			'kondisi_langit'  => $this->input->post('kondisi_langit', true),
			'intensitas_uv'   => $this->input->post('intensitas_uv', true) ?: null,
		);

		$this->Cuaca_model->update($id, $data);

		$data['id'] = $id;
		$data['wilayah_id'] = $cuaca['wilayah_id'];
		$data['tanggal'] = $cuaca['tanggal'];

		$this->Rekomendasi_model->hapus_by_wilayah_tanggal($cuaca['wilayah_id'], $cuaca['tanggal']);
		$this->generate_rekomendasi($data);
		$this->log_activity('Mengubah data cuaca ID ' . $id, 'cuaca');

		$this->session->set_flashdata('success', 'Data cuaca berhasil diperbarui dan rekomendasi telah dihitung ulang.');
		redirect('cuaca');
	}

	public function hapus($id)
	{
		$this->require_role(array('admin'));

		$cuaca = $this->Cuaca_model->get_by_id($id);

		if (!$cuaca) {
			show_404();
			return;
		}

		$this->Cuaca_model->delete($id);
		$this->log_activity('Menghapus data cuaca ID ' . $id, 'cuaca');

		$this->session->set_flashdata('success', 'Data cuaca berhasil dihapus.');
		redirect('cuaca');
	}

	public function detail($id)
	{
		$cuaca = $this->Cuaca_model->get_by_id($id);

		if (!$cuaca) {
			show_404();
			return;
		}

		$data['title'] = 'Detail Cuaca - SICUAT';
		$data['cuaca'] = $cuaca;
		$data['rekomendasi'] = $this->Rekomendasi_model->get_terbaik_by_wilayah_tanggal($cuaca['wilayah_id'], $cuaca['tanggal'], 10);

		$this->load->view('cuaca/detail', $data);
	}

	public function grafik()
	{
		$wilayah_id = $this->input->get('wilayah_id');

		if (!$wilayah_id) {
			$daftar_wilayah = $this->Wilayah_model->get_all();
			$wilayah_id = !empty($daftar_wilayah) ? $daftar_wilayah[0]['id'] : null;
		}

		$data['title'] = 'Grafik Tren Cuaca - SICUAT';
		$data['daftar_wilayah'] = $this->Wilayah_model->get_for_dropdown();
		$data['wilayah_id'] = $wilayah_id;
		$data['data_grafik'] = $wilayah_id ? $this->Cuaca_model->get_untuk_grafik($wilayah_id, 30) : array();

		$this->load->view('cuaca/grafik', $data);
	}

	/**
	 * Sinkronisasi data cuaca untuk satu wilayah dari OpenWeather API.
	 * Jika data untuk wilayah dan tanggal hari ini sudah ada, data akan
	 * diperbarui (bukan duplikat) dan rekomendasi dihitung ulang.
	 */
	public function sync($wilayah_id)
	{
		$this->require_role(array('admin'));

		$wilayah = $this->Wilayah_model->get_by_id($wilayah_id);

		if (!$wilayah) {
			show_404();
			return;
		}

		$hasil_sync = $this->sinkronkan_satu_wilayah($wilayah);

		if ($hasil_sync['berhasil']) {
			$this->session->set_flashdata('success', 'Sinkronisasi cuaca wilayah ' . $wilayah['nama_wilayah'] . ' berhasil. ' . $hasil_sync['pesan']);
		} else {
			$this->session->set_flashdata('error', 'Sinkronisasi wilayah ' . $wilayah['nama_wilayah'] . ' gagal: ' . $hasil_sync['pesan']);
		}

		redirect('cuaca');
	}

	/**
	 * Sinkronisasi data cuaca untuk seluruh wilayah terdaftar sekaligus.
	 * Wilayah tanpa koordinat latitude/longitude akan dilewati dan
	 * dilaporkan pada ringkasan hasil.
	 */
	public function sync_semua()
	{
		$this->require_role(array('admin'));

		$daftar_wilayah = $this->Wilayah_model->get_all();

		if (empty($daftar_wilayah)) {
			$this->session->set_flashdata('error', 'Belum ada data wilayah untuk disinkronkan.');
			redirect('cuaca');
			return;
		}

		$jumlah_berhasil = 0;
		$jumlah_gagal = 0;
		$detail_gagal = array();

		foreach ($daftar_wilayah as $wilayah) {
			$hasil_sync = $this->sinkronkan_satu_wilayah($wilayah);

			if ($hasil_sync['berhasil']) {
				$jumlah_berhasil++;
			} else {
				$jumlah_gagal++;
				$detail_gagal[] = $wilayah['nama_wilayah'] . ' (' . $hasil_sync['pesan'] . ')';
			}
		}

		if ($jumlah_berhasil > 0) {
			$pesan_sukses = $jumlah_berhasil . ' dari ' . count($daftar_wilayah) . ' wilayah berhasil disinkronkan.';
			$this->session->set_flashdata('success', $pesan_sukses);
		}

		if ($jumlah_gagal > 0) {
			$this->session->set_flashdata('error', $jumlah_gagal . ' wilayah gagal disinkronkan: ' . implode('; ', $detail_gagal));
		}

		$this->log_activity('Sinkronisasi cuaca semua wilayah (' . $jumlah_berhasil . ' berhasil, ' . $jumlah_gagal . ' gagal)', 'cuaca');

		redirect('cuaca');
	}

	/**
	 * Mengambil data cuaca aktual dari OpenWeather API untuk satu wilayah,
	 * lalu menyimpannya ke tabel data_cuaca (insert baru atau update jika
	 * data hari ini sudah ada) dan menghitung ulang rekomendasi terkait.
	 */
	private function sinkronkan_satu_wilayah($wilayah)
	{
		$respons_api = $this->openweather_api->ambil_cuaca($wilayah['latitude'], $wilayah['longitude']);

		if (!$respons_api['berhasil']) {
			return array('berhasil' => false, 'pesan' => $respons_api['pesan']);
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

		$data_existing = $this->Cuaca_model->get_by_wilayah_tanggal($wilayah['id'], $tanggal_hari_ini);

		if ($data_existing) {
			$this->Cuaca_model->update($data_existing['id'], $data);
			$data_cuaca_id = $data_existing['id'];
			$this->Rekomendasi_model->hapus_by_wilayah_tanggal($wilayah['id'], $tanggal_hari_ini);
		} else {
			$data['wilayah_id'] = $wilayah['id'];
			$data['tanggal'] = $tanggal_hari_ini;
			$data['dicatat_oleh'] = $this->current_user['id'];
			$data['created_at'] = date('Y-m-d H:i:s');
			$data_cuaca_id = $this->Cuaca_model->create($data);
		}

		$data['id'] = $data_cuaca_id;
		$data['wilayah_id'] = $wilayah['id'];
		$data['tanggal'] = $tanggal_hari_ini;

		$this->generate_rekomendasi($data);
		$this->log_activity('Sinkronisasi cuaca wilayah ' . $wilayah['nama_wilayah'] . ' via OpenWeather API', 'cuaca');

		return array('berhasil' => true, 'pesan' => $respons_api['pesan']);
	}

	/**
	 * Menghitung dan menyimpan rekomendasi untuk seluruh komoditas aktif
	 * berdasarkan satu data cuaca yang baru disimpan atau diperbarui.
	 */
	private function generate_rekomendasi($data_cuaca)
	{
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
}
