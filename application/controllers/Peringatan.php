<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peringatan extends Petani_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Peringatan_model');
		$this->load->model('Wilayah_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['title'] = 'Peringatan Cuaca - SICUAT';

		$filter = array(
			'wilayah_id' => $this->input->get('wilayah_id'),
			'status'     => $this->input->get('status'),
		);

		$data['filter'] = $filter;
		$data['daftar_peringatan'] = $this->Peringatan_model->get_all($filter);
		$data['daftar_wilayah'] = $this->Wilayah_model->get_for_dropdown();

		$this->load->view('peringatan/index', $data);
	}

	public function tambah()
	{
		$this->require_role(array('admin'));

		$data['title'] = 'Buat Peringatan Cuaca - SICUAT';
		$data['daftar_wilayah'] = $this->Wilayah_model->get_for_dropdown();
		$this->load->view('peringatan/tambah', $data);
	}

	public function simpan()
	{
		$this->require_role(array('admin'));

		$this->form_validation->set_rules('wilayah_id', 'Wilayah', 'required|numeric');
		$this->form_validation->set_rules('judul', 'Judul', 'required|trim|max_length[150]');
		$this->form_validation->set_rules('jenis_peringatan', 'Jenis Peringatan', 'required');
		$this->form_validation->set_rules('tingkat_bahaya', 'Tingkat Bahaya', 'required');
		$this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
		$this->form_validation->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('peringatan/tambah');
			return;
		}

		$data = array(
			'wilayah_id'            => $this->input->post('wilayah_id', true),
			'judul'                 => $this->input->post('judul', true),
			'jenis_peringatan'      => $this->input->post('jenis_peringatan', true),
			'tingkat_bahaya'        => $this->input->post('tingkat_bahaya', true),
			'deskripsi'             => $this->input->post('deskripsi', true),
			'rekomendasi_tindakan'  => $this->input->post('rekomendasi_tindakan', true),
			'tanggal_mulai'         => $this->input->post('tanggal_mulai', true),
			'tanggal_selesai'       => $this->input->post('tanggal_selesai', true) ?: null,
			'status'                => 'aktif',
			'dibuat_oleh'           => $this->current_user['id'],
			'created_at'            => date('Y-m-d H:i:s'),
		);

		$this->Peringatan_model->create($data);
		$this->log_activity('Membuat peringatan cuaca: ' . $data['judul'], 'peringatan');

		$this->session->set_flashdata('success', 'Peringatan cuaca berhasil diterbitkan.');
		redirect('peringatan');
	}

	public function detail($id)
	{
		$peringatan = $this->Peringatan_model->get_by_id($id);

		if (!$peringatan) {
			show_404();
			return;
		}

		$data['title'] = 'Detail Peringatan - SICUAT';
		$data['peringatan'] = $peringatan;

		$this->load->view('peringatan/detail', $data);
	}

	public function selesaikan($id)
	{
		$this->require_role(array('admin'));

		$peringatan = $this->Peringatan_model->get_by_id($id);

		if (!$peringatan) {
			show_404();
			return;
		}

		$this->Peringatan_model->update($id, array(
			'status'          => 'berakhir',
			'tanggal_selesai' => date('Y-m-d'),
		));

		$this->log_activity('Menyelesaikan peringatan: ' . $peringatan['judul'], 'peringatan');

		$this->session->set_flashdata('success', 'Peringatan telah ditandai berakhir.');
		redirect('peringatan');
	}

	public function hapus($id)
	{
		$this->require_role(array('admin'));

		$peringatan = $this->Peringatan_model->get_by_id($id);

		if (!$peringatan) {
			show_404();
			return;
		}

		$this->Peringatan_model->delete($id);
		$this->log_activity('Menghapus peringatan: ' . $peringatan['judul'], 'peringatan');

		$this->session->set_flashdata('success', 'Peringatan berhasil dihapus.');
		redirect('peringatan');
	}
}
