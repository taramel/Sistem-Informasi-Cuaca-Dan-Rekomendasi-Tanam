<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends Petani_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
		$this->load->model('Wilayah_model');
		$this->load->library('form_validation');
		$this->load->library('upload');
	}

	public function index()
	{
		$data['title'] = 'Profil Saya - SICUAT';
		$data['pengguna'] = $this->User_model->get_by_id($this->current_user['id']);
		$data['daftar_wilayah'] = $this->Wilayah_model->get_for_dropdown();

		$this->load->view('profil/index', $data);
	}

	public function update()
	{
		$this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim|min_length[3]');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
		$this->form_validation->set_rules('no_telepon', 'No Telepon', 'trim|numeric|max_length[15]');

		$user_id = $this->current_user['id'];

		if ($this->User_model->is_email_taken($this->input->post('email', true), $user_id)) {
			$this->session->set_flashdata('error', 'Email sudah digunakan.');
			redirect('profil');
			return;
		}

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('profil');
			return;
		}

		$data = array(
			'nama_lengkap' => $this->input->post('nama_lengkap', true),
			'email'        => $this->input->post('email', true),
			'no_telepon'   => $this->input->post('no_telepon', true),
			'wilayah_id'   => $this->input->post('wilayah_id', true) ?: null,
		);

		if (!empty($_FILES['foto']['name'])) {
			$upload_dir = FCPATH . 'uploads/foto_profil/';

			if (!is_dir($upload_dir)) {
				mkdir($upload_dir, 0755, true);
			}

			$config['upload_path']   = $upload_dir;
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size']      = 2048;
			$config['encrypt_name']  = TRUE;

			$this->upload->initialize($config);

			if ($this->upload->do_upload('foto')) {
				$upload_data = $this->upload->data();
				$data['foto'] = 'uploads/foto_profil/' . $upload_data['file_name'];
			} else {
				$this->session->set_flashdata('error', $this->upload->display_errors('', ''));
				redirect('profil');
				return;
			}
		}

		$this->User_model->update($user_id, $data);

		$this->session->set_userdata(array(
			'nama_lengkap' => $data['nama_lengkap'],
			'email'        => $data['email'],
			'wilayah_id'   => $data['wilayah_id'],
		));

		if (isset($data['foto'])) {
			$this->session->set_userdata('foto', $data['foto']);
		}

		$this->log_activity('Memperbarui profil pribadi', 'profil');

		$this->session->set_flashdata('success', 'Profil berhasil diperbarui.');
		redirect('profil');
	}

	public function ubah_password()
	{
		$this->form_validation->set_rules('password_lama', 'Password Lama', 'required');
		$this->form_validation->set_rules('password_baru', 'Password Baru', 'required|min_length[6]');
		$this->form_validation->set_rules('konfirmasi_password', 'Konfirmasi Password', 'required|matches[password_baru]');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('profil');
			return;
		}

		$user = $this->User_model->get_by_id($this->current_user['id']);

		if (!password_verify($this->input->post('password_lama', true), $user['password'])) {
			$this->session->set_flashdata('error', 'Password lama tidak sesuai.');
			redirect('profil');
			return;
		}

		$this->User_model->update($this->current_user['id'], array(
			'password' => password_hash($this->input->post('password_baru', true), PASSWORD_BCRYPT),
		));

		$this->log_activity('Mengubah password akun', 'profil');

		$this->session->set_flashdata('success', 'Password berhasil diubah.');
		redirect('profil');
	}
}
