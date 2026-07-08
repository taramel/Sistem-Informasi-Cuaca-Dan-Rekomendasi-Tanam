<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| MY_Controller
| -------------------------------------------------------------------
| Base controller yang menangani pengecekan sesi login dan otorisasi
| berbasis role. Seluruh controller yang membutuhkan area terotentikasi
| harus extend salah satu turunan di bawah, bukan langsung CI_Controller.
*/

class MY_Controller extends CI_Controller {

	protected $current_user;
	public $jumlah_peringatan_aktif_global = 0;

	public function __construct()
	{
		parent::__construct();

		if ($this->session->userdata('logged_in') === true) {
			$this->current_user = array(
				'id'           => $this->session->userdata('user_id'),
				'nama_lengkap' => $this->session->userdata('nama_lengkap'),
				'username'     => $this->session->userdata('username'),
				'email'        => $this->session->userdata('email'),
				'role'         => $this->session->userdata('role'),
				'foto'         => $this->session->userdata('foto'),
				'wilayah_id'   => $this->session->userdata('wilayah_id'),
			);

			$this->hitung_peringatan_aktif_global();
		}
	}

	/**
	 * Menghitung jumlah peringatan cuaca aktif yang relevan untuk
	 * ditampilkan sebagai badge pada menu sidebar di seluruh halaman.
	 * Admin tanpa wilayah terikat melihat total seluruh peringatan
	 * aktif; petani dengan wilayah_id melihat yang relevan untuk
	 * wilayahnya saja.
	 */
	private function hitung_peringatan_aktif_global()
	{
		$this->load->database();

		if ($this->current_user['role'] === 'admin' || empty($this->current_user['wilayah_id'])) {
			$this->jumlah_peringatan_aktif_global = $this->db->where('status', 'aktif')->count_all_results('peringatan_cuaca');
		} else {
			$this->jumlah_peringatan_aktif_global = $this->db
				->where('status', 'aktif')
				->where('wilayah_id', $this->current_user['wilayah_id'])
				->count_all_results('peringatan_cuaca');
		}
	}

	protected function require_login()
	{
		if (empty($this->current_user)) {
			$this->session->set_flashdata('error', 'Silakan login untuk mengakses halaman ini.');
			redirect('auth');
			exit;
		}
	}

	protected function require_role($allowed_roles)
	{
		$this->require_login();

		if (!in_array($this->current_user['role'], (array) $allowed_roles, true)) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403, 'Akses Ditolak');
			exit;
		}
	}

	protected function log_activity($aktivitas, $modul = null)
	{
		$this->db->insert('activity_log', array(
			'user_id'    => isset($this->current_user['id']) ? $this->current_user['id'] : null,
			'aktivitas'  => $aktivitas,
			'modul'      => $modul,
			'ip_address' => $this->input->ip_address(),
			'created_at' => date('Y-m-d H:i:s'),
		));
	}
}

/*
| Turunan khusus per role agar controller lebih ringkas dan eksplisit
*/

class Admin_Controller extends MY_Controller {
	public function __construct()
	{
		parent::__construct();
		$this->require_role(array('admin'));
	}
}

class Petani_Controller extends MY_Controller {
	public function __construct()
	{
		parent::__construct();
		$this->require_role(array('admin', 'petani'));
	}
}
