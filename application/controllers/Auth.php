<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
		$this->load->model('Wilayah_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		if ($this->session->userdata('logged_in') === true) {
			redirect('dashboard');
		}

		$data['title'] = 'Masuk - SICUAT';
		$this->load->view('auth/login', $data);
	}

	public function login()
	{
		$this->form_validation->set_rules('identifier', 'Username/Email', 'required|trim');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('auth');
			return;
		}

		$identifier = $this->input->post('identifier', true);
		$password = $this->input->post('password', true);
		$ingat_saya = $this->input->post('remember') ? true : false;

		$user = $this->User_model->get_by_username_or_email($identifier);

		if (!$user) {
			$this->session->set_flashdata('error', 'Username/email atau password salah.');
			redirect('auth');
			return;
		}

		if ($user['status'] !== 'aktif') {
			$this->session->set_flashdata('error', 'Akun Anda nonaktif. Hubungi administrator.');
			redirect('auth');
			return;
		}

		if (!password_verify($password, $user['password'])) {
			$this->session->set_flashdata('error', 'Username/email atau password salah.');
			redirect('auth');
			return;
		}

		$session_data = array(
			'logged_in'    => true,
			'user_id'      => $user['id'],
			'nama_lengkap' => $user['nama_lengkap'],
			'username'     => $user['username'],
			'email'        => $user['email'],
			'role'         => $user['role'],
			'foto'         => $user['foto'],
			'wilayah_id'   => $user['wilayah_id'],
		);

		$this->session->set_userdata($session_data);

		/*
		 * "Ingat Saya": memperpanjang umur cookie sesi menjadi 30 hari
		 * alih-alih mengikuti sess_expiration default (2 jam). CodeIgniter
		 * 3 menentukan umur cookie sesi dari konfigurasi saat cookie
		 * ditulis, sehingga di sini kita set ulang cookie sesi secara
		 * langsung dengan masa berlaku yang lebih panjang.
		 */
		if ($ingat_saya) {
			$nama_cookie = $this->config->item('sess_cookie_name') ?: 'sicuat_session';
			if (isset($_COOKIE[$nama_cookie])) {
				$nilai_cookie = $_COOKIE[$nama_cookie];
				set_cookie(array(
					'name'   => $nama_cookie,
					'value'  => $nilai_cookie,
					'expire' => 30 * 24 * 60 * 60,
				));
			}
		}

		$this->User_model->update_last_login($user['id']);

		$this->db->insert('activity_log', array(
			'user_id'    => $user['id'],
			'aktivitas'  => 'Login ke sistem' . ($ingat_saya ? ' (ingat saya aktif)' : ''),
			'modul'      => 'auth',
			'ip_address' => $this->input->ip_address(),
			'created_at' => date('Y-m-d H:i:s'),
		));

		redirect('dashboard');
	}

	public function register()
	{
		if ($this->session->userdata('logged_in') === true) {
			redirect('dashboard');
		}

		$data['title'] = 'Daftar - SICUAT';
		$data['daftar_wilayah'] = $this->Wilayah_model->get_for_dropdown();
		$this->load->view('auth/register', $data);
	}

	public function proses_register()
	{
		$this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim|min_length[3]');
		$this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[4]|alpha_dash|is_unique[users.username]');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
		$this->form_validation->set_rules('konfirmasi_password', 'Konfirmasi Password', 'required|matches[password]');
		$this->form_validation->set_rules('wilayah_id', 'Wilayah', 'required|numeric');
		$this->form_validation->set_rules('no_telepon', 'No Telepon', 'permit_empty|numeric|min_length[8]');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('auth/register');
			return;
		}

		$data = array(
			'nama_lengkap' => $this->input->post('nama_lengkap', true),
			'username'     => $this->input->post('username', true),
			'email'        => $this->input->post('email', true),
			'password'     => password_hash($this->input->post('password', true), PASSWORD_BCRYPT),
			'role'         => 'petani',
			'no_telepon'   => $this->input->post('no_telepon', true),
			'wilayah_id'   => $this->input->post('wilayah_id', true),
			'status'       => 'aktif',
			'created_at'   => date('Y-m-d H:i:s'),
		);

		$this->User_model->create($data);

		$this->session->set_flashdata('success', 'Pendaftaran berhasil. Silakan masuk dengan akun Anda.');
		redirect('auth');
	}

	public function logout()
	{
		if ($this->session->userdata('logged_in') === true) {
			$this->db->insert('activity_log', array(
				'user_id'    => $this->session->userdata('user_id'),
				'aktivitas'  => 'Logout dari sistem',
				'modul'      => 'auth',
				'ip_address' => $this->input->ip_address(),
				'created_at' => date('Y-m-d H:i:s'),
			));
		}

		$this->session->sess_destroy();
		redirect('auth');
	}

	public function lupa_password()
	{
		if ($this->session->userdata('logged_in') === true) {
			redirect('dashboard');
		}

		$data['title'] = 'Lupa Password - SICUAT';
		$this->load->view('auth/lupa_password', $data);
	}

	public function proses_lupa_password()
	{
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('auth/lupa_password');
			return;
		}

		$email = $this->input->post('email', true);
		$user = $this->User_model->get_by_username_or_email($email);

		/*
		 * Pesan sukses ditampilkan terlepas dari apakah email ditemukan
		 * atau tidak, agar formulir ini tidak dapat dipakai untuk
		 * menerka-nerka email mana yang terdaftar di sistem (user
		 * enumeration). Link reset hanya benar-benar dibuat jika email
		 * valid ditemukan.
		 */
		if ($user && $user['status'] === 'aktif') {
			$token = bin2hex(random_bytes(32));
			$this->User_model->simpan_reset_token($user['email'], $token);

			$link_reset = base_url('auth/reset_password/' . $token);

			$this->log_activity_publik($user['id'], 'Meminta reset password', 'auth');

			$data['title'] = 'Tautan Reset Password - SICUAT';
			$data['link_reset'] = $link_reset;
			$data['email'] = $user['email'];
			$this->load->view('auth/lupa_password_berhasil', $data);
			return;
		}

		$this->session->set_flashdata('success', 'Jika email terdaftar di sistem kami, tautan reset password telah dibuat.');
		redirect('auth/lupa_password');
	}

	public function reset_password($token)
	{
		if ($this->session->userdata('logged_in') === true) {
			redirect('dashboard');
		}

		$user = $this->User_model->get_by_reset_token($token);

		if (!$user) {
			$this->session->set_flashdata('error', 'Tautan reset password tidak valid atau sudah kedaluwarsa. Silakan ajukan permintaan baru.');
			redirect('auth/lupa_password');
			return;
		}

		$data['title'] = 'Atur Ulang Password - SICUAT';
		$data['token'] = $token;
		$this->load->view('auth/reset_password', $data);
	}

	public function proses_reset_password()
	{
		$token = $this->input->post('token', true);
		$user = $this->User_model->get_by_reset_token($token);

		if (!$user) {
			$this->session->set_flashdata('error', 'Tautan reset password tidak valid atau sudah kedaluwarsa.');
			redirect('auth/lupa_password');
			return;
		}

		$this->form_validation->set_rules('password_baru', 'Password Baru', 'required|min_length[6]');
		$this->form_validation->set_rules('konfirmasi_password', 'Konfirmasi Password', 'required|matches[password_baru]');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('auth/reset_password/' . $token);
			return;
		}

		$password_hash = password_hash($this->input->post('password_baru', true), PASSWORD_BCRYPT);
		$this->User_model->reset_password($user['id'], $password_hash);

		$this->log_activity_publik($user['id'], 'Mengatur ulang password melalui tautan reset', 'auth');

		$this->session->set_flashdata('success', 'Password berhasil diatur ulang. Silakan masuk dengan password baru Anda.');
		redirect('auth');
	}

	/**
	 * Mencatat aktivitas untuk konteks di mana pengguna belum memiliki
	 * sesi login aktif (proses lupa password dan reset password terjadi
	 * sebelum sesi terbentuk), sehingga tidak dapat memakai log_activity
	 * milik MY_Controller yang mengandalkan current_user dari sesi.
	 */
	private function log_activity_publik($user_id, $aktivitas, $modul = null)
	{
		$this->db->insert('activity_log', array(
			'user_id'    => $user_id,
			'aktivitas'  => $aktivitas,
			'modul'      => $modul,
			'ip_address' => $this->input->ip_address(),
			'created_at' => date('Y-m-d H:i:s'),
		));
	}
}
