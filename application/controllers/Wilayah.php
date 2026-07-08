<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wilayah extends Admin_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Wilayah_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['title'] = 'Data Wilayah - SICUAT';
		$keyword = $this->input->get('q');
		$data['keyword'] = $keyword;
		$data['daftar_wilayah'] = $this->Wilayah_model->get_all($keyword);
		$this->load->view('wilayah/index', $data);
	}

	public function tambah()
	{
		$data['title'] = 'Tambah Wilayah - SICUAT';
		$this->load->view('wilayah/tambah', $data);
	}

	public function simpan()
	{
		$this->form_validation->set_rules('nama_wilayah', 'Nama Wilayah', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('kabupaten', 'Kabupaten', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('provinsi', 'Provinsi', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('latitude', 'Latitude', 'permit_empty|numeric');
		$this->form_validation->set_rules('longitude', 'Longitude', 'permit_empty|numeric');
		$this->form_validation->set_rules('ketinggian_mdpl', 'Ketinggian', 'permit_empty|numeric');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('wilayah/tambah');
			return;
		}

		$nama_wilayah = $this->input->post('nama_wilayah', true);
		$kabupaten = $this->input->post('kabupaten', true);

		if ($this->Wilayah_model->nama_sudah_ada($nama_wilayah, $kabupaten)) {
			$this->session->set_flashdata('error', 'Wilayah "' . $nama_wilayah . '" di kabupaten "' . $kabupaten . '" sudah terdaftar sebelumnya.');
			redirect('wilayah/tambah');
			return;
		}

		$data = array(
			'nama_wilayah'        => $nama_wilayah,
			'kabupaten'           => $kabupaten,
			'provinsi'            => $this->input->post('provinsi', true),
			'latitude'            => $this->input->post('latitude', true) ?: null,
			'longitude'           => $this->input->post('longitude', true) ?: null,
			'ketinggian_mdpl'     => $this->input->post('ketinggian_mdpl', true) ?: null,
			'jenis_tanah_dominan' => $this->input->post('jenis_tanah_dominan', true),
			'keterangan'          => $this->input->post('keterangan', true),
			'created_at'          => date('Y-m-d H:i:s'),
		);

		$this->Wilayah_model->create($data);
		$this->log_activity('Menambahkan wilayah ' . $data['nama_wilayah'], 'wilayah');

		$this->session->set_flashdata('success', 'Data wilayah berhasil ditambahkan.');
		redirect('wilayah');
	}

	public function edit($id)
	{
		$wilayah = $this->Wilayah_model->get_by_id($id);

		if (!$wilayah) {
			show_404();
			return;
		}

		$data['title'] = 'Edit Wilayah - SICUAT';
		$data['wilayah'] = $wilayah;
		$this->load->view('wilayah/edit', $data);
	}

	public function update($id)
	{
		$wilayah = $this->Wilayah_model->get_by_id($id);

		if (!$wilayah) {
			show_404();
			return;
		}

		$this->form_validation->set_rules('nama_wilayah', 'Nama Wilayah', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('kabupaten', 'Kabupaten', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('provinsi', 'Provinsi', 'required|trim|max_length[100]');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('wilayah/edit/' . $id);
			return;
		}

		$nama_wilayah = $this->input->post('nama_wilayah', true);
		$kabupaten = $this->input->post('kabupaten', true);

		if ($this->Wilayah_model->nama_sudah_ada($nama_wilayah, $kabupaten, $id)) {
			$this->session->set_flashdata('error', 'Wilayah "' . $nama_wilayah . '" di kabupaten "' . $kabupaten . '" sudah digunakan oleh wilayah lain.');
			redirect('wilayah/edit/' . $id);
			return;
		}

		$data = array(
			'nama_wilayah'        => $nama_wilayah,
			'kabupaten'           => $kabupaten,
			'provinsi'            => $this->input->post('provinsi', true),
			'latitude'            => $this->input->post('latitude', true) ?: null,
			'longitude'           => $this->input->post('longitude', true) ?: null,
			'ketinggian_mdpl'     => $this->input->post('ketinggian_mdpl', true) ?: null,
			'jenis_tanah_dominan' => $this->input->post('jenis_tanah_dominan', true),
			'keterangan'          => $this->input->post('keterangan', true),
		);

		$this->Wilayah_model->update($id, $data);
		$this->log_activity('Mengubah data wilayah ' . $data['nama_wilayah'], 'wilayah');

		$this->session->set_flashdata('success', 'Data wilayah berhasil diperbarui.');
		redirect('wilayah');
	}

	public function hapus($id)
	{
		$wilayah = $this->Wilayah_model->get_by_id($id);

		if (!$wilayah) {
			show_404();
			return;
		}

		$this->Wilayah_model->delete($id);
		$this->log_activity('Menghapus wilayah ' . $wilayah['nama_wilayah'], 'wilayah');

		$this->session->set_flashdata('success', 'Data wilayah berhasil dihapus.');
		redirect('wilayah');
	}
}
