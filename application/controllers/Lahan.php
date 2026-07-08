<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lahan extends Petani_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Lahan_model');
		$this->load->model('Wilayah_model');
		$this->load->model('Komoditas_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['title'] = 'Lahan Saya - SICUAT';

		$filter = $this->current_user['role'] === 'petani'
			? array('user_id' => $this->current_user['id'])
			: array();

		$data['daftar_lahan'] = $this->Lahan_model->get_all($filter);

		$lahan_ids = array();
		foreach ($data['daftar_lahan'] as $l) {
			$lahan_ids[] = $l['id'];
		}
		$data['ringkasan_panen'] = $this->Lahan_model->ringkasan_panen($lahan_ids);

		$this->load->view('lahan/index', $data);
	}

	public function tambah()
	{
		$data['title'] = 'Tambah Lahan - SICUAT';
		$data['daftar_wilayah'] = $this->Wilayah_model->get_for_dropdown();
		$data['daftar_komoditas'] = $this->Komoditas_model->get_for_dropdown();
		$this->load->view('lahan/tambah', $data);
	}

	public function simpan()
	{
		$this->form_validation->set_rules('nama_lahan', 'Nama Lahan', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('wilayah_id', 'Wilayah', 'required|numeric');
		$this->form_validation->set_rules('luas_lahan', 'Luas Lahan', 'permit_empty|decimal');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('lahan/tambah');
			return;
		}

		$data = array(
			'user_id'             => $this->current_user['id'],
			'wilayah_id'          => $this->input->post('wilayah_id', true),
			'nama_lahan'          => $this->input->post('nama_lahan', true),
			'luas_lahan'          => $this->input->post('luas_lahan', true) ?: null,
			'jenis_tanah'         => $this->input->post('jenis_tanah', true),
			'komoditas_aktif_id'  => $this->input->post('komoditas_aktif_id', true) ?: null,
			'tanggal_tanam'       => $this->input->post('tanggal_tanam', true) ?: null,
			'estimasi_panen'      => $this->input->post('estimasi_panen', true) ?: null,
			'status_lahan'        => $this->input->post('status_lahan', true) ?: 'persiapan',
			'created_at'          => date('Y-m-d H:i:s'),
		);

		$this->Lahan_model->create($data);
		$this->log_activity('Menambahkan lahan ' . $data['nama_lahan'], 'lahan');

		$this->session->set_flashdata('success', 'Data lahan berhasil ditambahkan.');
		redirect('lahan');
	}

	public function detail($id)
	{
		$lahan = $this->Lahan_model->get_by_id($id);

		if (!$lahan) {
			show_404();
			return;
		}

		if ($this->current_user['role'] === 'petani' && $lahan['user_id'] != $this->current_user['id']) {
			show_error('Anda tidak memiliki akses ke lahan ini.', 403, 'Akses Ditolak');
			return;
		}

		$data['title'] = 'Detail Lahan - SICUAT';
		$data['lahan'] = $lahan;
		$data['riwayat_panen'] = $this->Lahan_model->get_riwayat_panen($id);

		$this->load->view('lahan/detail', $data);
	}

	public function edit($id)
	{
		$lahan = $this->Lahan_model->get_by_id($id);

		if (!$lahan) {
			show_404();
			return;
		}

		if ($this->current_user['role'] === 'petani' && $lahan['user_id'] != $this->current_user['id']) {
			show_error('Anda tidak memiliki akses ke lahan ini.', 403, 'Akses Ditolak');
			return;
		}

		$data['title'] = 'Edit Lahan - SICUAT';
		$data['lahan'] = $lahan;
		$data['daftar_wilayah'] = $this->Wilayah_model->get_for_dropdown();
		$data['daftar_komoditas'] = $this->Komoditas_model->get_for_dropdown();

		$this->load->view('lahan/edit', $data);
	}

	public function update($id)
	{
		$lahan = $this->Lahan_model->get_by_id($id);

		if (!$lahan) {
			show_404();
			return;
		}

		if ($this->current_user['role'] === 'petani' && $lahan['user_id'] != $this->current_user['id']) {
			show_error('Anda tidak memiliki akses ke lahan ini.', 403, 'Akses Ditolak');
			return;
		}

		$this->form_validation->set_rules('nama_lahan', 'Nama Lahan', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('wilayah_id', 'Wilayah', 'required|numeric');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('lahan/edit/' . $id);
			return;
		}

		$data = array(
			'wilayah_id'         => $this->input->post('wilayah_id', true),
			'nama_lahan'         => $this->input->post('nama_lahan', true),
			'luas_lahan'         => $this->input->post('luas_lahan', true) ?: null,
			'jenis_tanah'        => $this->input->post('jenis_tanah', true),
			'komoditas_aktif_id' => $this->input->post('komoditas_aktif_id', true) ?: null,
			'tanggal_tanam'      => $this->input->post('tanggal_tanam', true) ?: null,
			'estimasi_panen'     => $this->input->post('estimasi_panen', true) ?: null,
			'status_lahan'       => $this->input->post('status_lahan', true) ?: 'persiapan',
		);

		$this->Lahan_model->update($id, $data);
		$this->log_activity('Mengubah data lahan ' . $data['nama_lahan'], 'lahan');

		$this->session->set_flashdata('success', 'Data lahan berhasil diperbarui.');
		redirect('lahan');
	}

	public function hapus($id)
	{
		$lahan = $this->Lahan_model->get_by_id($id);

		if (!$lahan) {
			show_404();
			return;
		}

		if ($this->current_user['role'] === 'petani' && $lahan['user_id'] != $this->current_user['id']) {
			show_error('Anda tidak memiliki akses ke lahan ini.', 403, 'Akses Ditolak');
			return;
		}

		$this->Lahan_model->delete($id);
		$this->log_activity('Menghapus lahan ' . $lahan['nama_lahan'], 'lahan');

		$this->session->set_flashdata('success', 'Data lahan berhasil dihapus.');
		redirect('lahan');
	}

	public function catat_panen($id)
	{
		$lahan = $this->Lahan_model->get_by_id($id);

		if (!$lahan) {
			show_404();
			return;
		}

		if ($this->current_user['role'] === 'petani' && $lahan['user_id'] != $this->current_user['id']) {
			show_error('Anda tidak memiliki akses ke lahan ini.', 403, 'Akses Ditolak');
			return;
		}

		$this->form_validation->set_rules('tanggal_panen', 'Tanggal Panen', 'required');
		$this->form_validation->set_rules('hasil_kg', 'Hasil Panen', 'permit_empty|decimal');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('lahan/detail/' . $id);
			return;
		}

		$data = array(
			'lahan_id'      => $id,
			'tanggal_panen' => $this->input->post('tanggal_panen', true),
			'hasil_kg'      => $this->input->post('hasil_kg', true) ?: null,
			'kualitas'      => $this->input->post('kualitas', true) ?: null,
			'catatan'       => $this->input->post('catatan', true),
			'created_at'    => date('Y-m-d H:i:s'),
		);

		$this->Lahan_model->create_panen($data);
		$this->Lahan_model->update($id, array('status_lahan' => 'panen'));

		$this->session->set_flashdata('success', 'Catatan panen berhasil disimpan.');
		redirect('lahan/detail/' . $id);
	}
}
