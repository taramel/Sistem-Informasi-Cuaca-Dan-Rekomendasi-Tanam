<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna extends Admin_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
		$this->load->model('Wilayah_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['title'] = 'Manajemen Pengguna - SICUAT';

		$filter = array(
			'role'    => $this->input->get('role'),
			'status'  => $this->input->get('status'),
			'keyword' => $this->input->get('q'),
		);

		$data['filter'] = $filter;
		$data['daftar_pengguna'] = $this->User_model->get_all($filter);

		$this->load->view('pengguna/index', $data);
	}

	public function tambah()
	{
		$data['title'] = 'Tambah Pengguna - SICUAT';
		$data['daftar_wilayah'] = $this->Wilayah_model->get_for_dropdown();
		$this->load->view('pengguna/tambah', $data);
	}

	public function simpan()
	{
		$this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim|min_length[3]');
		$this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[4]|alpha_dash|is_unique[users.username]');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
		$this->form_validation->set_rules('role', 'Role', 'required|in_list[admin,petani]');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('pengguna/tambah');
			return;
		}

		$data = array(
			'nama_lengkap' => $this->input->post('nama_lengkap', true),
			'username'     => $this->input->post('username', true),
			'email'        => $this->input->post('email', true),
			'password'     => password_hash($this->input->post('password', true), PASSWORD_BCRYPT),
			'role'         => $this->input->post('role', true),
			'no_telepon'   => $this->input->post('no_telepon', true),
			'wilayah_id'   => $this->input->post('wilayah_id', true) ?: null,
			'status'       => 'aktif',
			'created_at'   => date('Y-m-d H:i:s'),
		);

		$this->User_model->create($data);
		$this->log_activity('Menambahkan pengguna ' . $data['nama_lengkap'] . ' (' . $data['role'] . ')', 'pengguna');

		$this->session->set_flashdata('success', 'Pengguna berhasil ditambahkan.');
		redirect('pengguna');
	}

	public function edit($id)
	{
		$pengguna = $this->User_model->get_by_id($id);

		if (!$pengguna) {
			show_404();
			return;
		}

		$data['title'] = 'Edit Pengguna - SICUAT';
		$data['pengguna'] = $pengguna;
		$data['daftar_wilayah'] = $this->Wilayah_model->get_for_dropdown();

		$this->load->view('pengguna/edit', $data);
	}

	public function update($id)
	{
		$pengguna = $this->User_model->get_by_id($id);

		if (!$pengguna) {
			show_404();
			return;
		}

		$this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim|min_length[3]');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
		$this->form_validation->set_rules('role', 'Role', 'required|in_list[admin,petani]');

		if ($this->User_model->is_email_taken($this->input->post('email', true), $id)) {
			$this->session->set_flashdata('error', 'Email sudah digunakan oleh pengguna lain.');
			redirect('pengguna/edit/' . $id);
			return;
		}

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('pengguna/edit/' . $id);
			return;
		}

		$data = array(
			'nama_lengkap' => $this->input->post('nama_lengkap', true),
			'email'        => $this->input->post('email', true),
			'role'         => $this->input->post('role', true),
			'no_telepon'   => $this->input->post('no_telepon', true),
			'wilayah_id'   => $this->input->post('wilayah_id', true) ?: null,
			'status'       => $this->input->post('status', true) ?: 'aktif',
		);

		$password_baru = $this->input->post('password', true);
		if (!empty($password_baru)) {
			$data['password'] = password_hash($password_baru, PASSWORD_BCRYPT);
		}

		$this->User_model->update($id, $data);
		$this->log_activity('Mengubah data pengguna ' . $data['nama_lengkap'], 'pengguna');

		$this->session->set_flashdata('success', 'Data pengguna berhasil diperbarui.');
		redirect('pengguna');
	}

	public function hapus($id)
	{
		if ($id == $this->current_user['id']) {
			$this->session->set_flashdata('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
			redirect('pengguna');
			return;
		}

		$pengguna = $this->User_model->get_by_id($id);

		if (!$pengguna) {
			show_404();
			return;
		}

		$this->User_model->delete($id);
		$this->log_activity('Menghapus pengguna ' . $pengguna['nama_lengkap'], 'pengguna');

		$this->session->set_flashdata('success', 'Pengguna berhasil dihapus.');
		redirect('pengguna');
	}
}
