<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Komoditas extends Petani_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Komoditas_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['title'] = 'Data Komoditas Tanaman - SICUAT';

		$filter = array(
			'kategori_id' => $this->input->get('kategori_id'),
			'keyword'     => $this->input->get('q'),
		);

		$data['filter'] = $filter;
		$data['daftar_komoditas'] = $this->Komoditas_model->get_all($filter);
		$data['daftar_kategori'] = $this->Komoditas_model->get_all_kategori();

		$this->load->view('komoditas/index', $data);
	}

	public function tambah()
	{
		$this->require_role(array('admin'));

		$data['title'] = 'Tambah Komoditas - SICUAT';
		$data['daftar_kategori'] = $this->Komoditas_model->get_kategori_for_dropdown();
		$this->load->view('komoditas/tambah', $data);
	}

	public function simpan()
	{
		$this->require_role(array('admin'));

		$this->form_validation->set_rules('nama_komoditas', 'Nama Komoditas', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('suhu_min_ideal', 'Suhu Minimum Ideal', 'required|decimal');
		$this->form_validation->set_rules('suhu_max_ideal', 'Suhu Maksimum Ideal', 'required|decimal');
		$this->form_validation->set_rules('curah_hujan_min_ideal', 'Curah Hujan Minimum Ideal', 'required|decimal');
		$this->form_validation->set_rules('curah_hujan_max_ideal', 'Curah Hujan Maksimum Ideal', 'required|decimal');
		$this->form_validation->set_rules('kelembapan_min_ideal', 'Kelembapan Minimum Ideal', 'required|decimal');
		$this->form_validation->set_rules('kelembapan_max_ideal', 'Kelembapan Maksimum Ideal', 'required|decimal');
		$this->form_validation->set_rules('musim_tanam_ideal', 'Musim Tanam Ideal', 'required');
		$this->form_validation->set_rules('kebutuhan_sinar_matahari', 'Kebutuhan Sinar Matahari', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('komoditas/tambah');
			return;
		}

		$nama_komoditas = $this->input->post('nama_komoditas', true);

		if ($this->Komoditas_model->nama_komoditas_sudah_ada($nama_komoditas)) {
			$this->session->set_flashdata('error', 'Komoditas "' . $nama_komoditas . '" sudah terdaftar sebelumnya.');
			redirect('komoditas/tambah');
			return;
		}

		$data = array(
			'kategori_id'              => $this->input->post('kategori_id', true) ?: null,
			'nama_komoditas'           => $nama_komoditas,
			'nama_latin'               => $this->input->post('nama_latin', true),
			'suhu_min_ideal'           => $this->input->post('suhu_min_ideal', true),
			'suhu_max_ideal'           => $this->input->post('suhu_max_ideal', true),
			'curah_hujan_min_ideal'    => $this->input->post('curah_hujan_min_ideal', true),
			'curah_hujan_max_ideal'    => $this->input->post('curah_hujan_max_ideal', true),
			'kelembapan_min_ideal'     => $this->input->post('kelembapan_min_ideal', true),
			'kelembapan_max_ideal'     => $this->input->post('kelembapan_max_ideal', true),
			'jenis_tanah_cocok'        => $this->input->post('jenis_tanah_cocok', true),
			'ph_tanah_min'             => $this->input->post('ph_tanah_min', true) ?: null,
			'ph_tanah_max'             => $this->input->post('ph_tanah_max', true) ?: null,
			'lama_masa_tanam_hari'     => $this->input->post('lama_masa_tanam_hari', true) ?: null,
			'musim_tanam_ideal'        => $this->input->post('musim_tanam_ideal', true),
			'kebutuhan_sinar_matahari' => $this->input->post('kebutuhan_sinar_matahari', true),
			'deskripsi'                => $this->input->post('deskripsi', true),
			'tips_perawatan'           => $this->input->post('tips_perawatan', true),
			'status'                   => 'aktif',
			'created_at'               => date('Y-m-d H:i:s'),
		);

		$this->Komoditas_model->create($data);
		$this->log_activity('Menambahkan komoditas ' . $data['nama_komoditas'], 'komoditas');

		$this->session->set_flashdata('success', 'Data komoditas berhasil ditambahkan.');
		redirect('komoditas');
	}

	public function detail($id)
	{
		$komoditas = $this->Komoditas_model->get_by_id($id);

		if (!$komoditas) {
			show_404();
			return;
		}

		$data['title'] = 'Detail Komoditas - SICUAT';
		$data['komoditas'] = $komoditas;
		$this->load->view('komoditas/detail', $data);
	}

	public function edit($id)
	{
		$this->require_role(array('admin'));

		$komoditas = $this->Komoditas_model->get_by_id($id);

		if (!$komoditas) {
			show_404();
			return;
		}

		$data['title'] = 'Edit Komoditas - SICUAT';
		$data['komoditas'] = $komoditas;
		$data['daftar_kategori'] = $this->Komoditas_model->get_kategori_for_dropdown();
		$this->load->view('komoditas/edit', $data);
	}

	public function update($id)
	{
		$this->require_role(array('admin'));

		$komoditas = $this->Komoditas_model->get_by_id($id);

		if (!$komoditas) {
			show_404();
			return;
		}

		$this->form_validation->set_rules('nama_komoditas', 'Nama Komoditas', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('suhu_min_ideal', 'Suhu Minimum Ideal', 'required|decimal');
		$this->form_validation->set_rules('suhu_max_ideal', 'Suhu Maksimum Ideal', 'required|decimal');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('komoditas/edit/' . $id);
			return;
		}

		$nama_komoditas = $this->input->post('nama_komoditas', true);

		if ($this->Komoditas_model->nama_komoditas_sudah_ada($nama_komoditas, $id)) {
			$this->session->set_flashdata('error', 'Komoditas "' . $nama_komoditas . '" sudah digunakan oleh komoditas lain.');
			redirect('komoditas/edit/' . $id);
			return;
		}

		$data = array(
			'kategori_id'              => $this->input->post('kategori_id', true) ?: null,
			'nama_komoditas'           => $nama_komoditas,
			'nama_latin'               => $this->input->post('nama_latin', true),
			'suhu_min_ideal'           => $this->input->post('suhu_min_ideal', true),
			'suhu_max_ideal'           => $this->input->post('suhu_max_ideal', true),
			'curah_hujan_min_ideal'    => $this->input->post('curah_hujan_min_ideal', true),
			'curah_hujan_max_ideal'    => $this->input->post('curah_hujan_max_ideal', true),
			'kelembapan_min_ideal'     => $this->input->post('kelembapan_min_ideal', true),
			'kelembapan_max_ideal'     => $this->input->post('kelembapan_max_ideal', true),
			'jenis_tanah_cocok'        => $this->input->post('jenis_tanah_cocok', true),
			'ph_tanah_min'             => $this->input->post('ph_tanah_min', true) ?: null,
			'ph_tanah_max'             => $this->input->post('ph_tanah_max', true) ?: null,
			'lama_masa_tanam_hari'     => $this->input->post('lama_masa_tanam_hari', true) ?: null,
			'musim_tanam_ideal'        => $this->input->post('musim_tanam_ideal', true),
			'kebutuhan_sinar_matahari' => $this->input->post('kebutuhan_sinar_matahari', true),
			'deskripsi'                => $this->input->post('deskripsi', true),
			'tips_perawatan'           => $this->input->post('tips_perawatan', true),
			'status'                   => $this->input->post('status', true) ?: 'aktif',
		);

		$this->Komoditas_model->update($id, $data);
		$this->log_activity('Mengubah data komoditas ' . $data['nama_komoditas'], 'komoditas');

		$this->session->set_flashdata('success', 'Data komoditas berhasil diperbarui.');
		redirect('komoditas');
	}

	public function hapus($id)
	{
		$this->require_role(array('admin'));

		$komoditas = $this->Komoditas_model->get_by_id($id);

		if (!$komoditas) {
			show_404();
			return;
		}

		$this->Komoditas_model->delete($id);
		$this->log_activity('Menghapus komoditas ' . $komoditas['nama_komoditas'], 'komoditas');

		$this->session->set_flashdata('success', 'Data komoditas berhasil dihapus.');
		redirect('komoditas');
	}

	public function tambah_kategori()
	{
		$this->require_role(array('admin'));

		$nama_kategori = $this->input->post('nama_kategori', true);

		if (empty($nama_kategori)) {
			$this->session->set_flashdata('error', 'Nama kategori wajib diisi.');
			redirect('komoditas');
			return;
		}

		if ($this->Komoditas_model->nama_kategori_sudah_ada($nama_kategori)) {
			$this->session->set_flashdata('error', 'Kategori "' . $nama_kategori . '" sudah terdaftar sebelumnya.');
			redirect('komoditas');
			return;
		}

		$this->Komoditas_model->create_kategori(array('nama_kategori' => $nama_kategori, 'icon' => 'leaf'));

		$this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
		redirect('komoditas');
	}
}
