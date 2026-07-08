<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

	protected $table = 'users';

	public function __construct()
	{
		parent::__construct();
	}

	public function get_by_username_or_email($identifier)
	{
		return $this->db->where('username', $identifier)
			->or_where('email', $identifier)
			->get($this->table)
			->row_array();
	}

	public function get_by_id($id)
	{
		return $this->db->where('id', $id)->get($this->table)->row_array();
	}

	public function get_all($filter = array())
	{
		$this->db->select('users.*, wilayah.nama_wilayah');
		$this->db->from($this->table);
		$this->db->join('wilayah', 'wilayah.id = users.wilayah_id', 'left');

		if (!empty($filter['role'])) {
			$this->db->where('users.role', $filter['role']);
		}
		if (!empty($filter['status'])) {
			$this->db->where('users.status', $filter['status']);
		}
		if (!empty($filter['keyword'])) {
			$this->db->group_start();
			$this->db->like('users.nama_lengkap', $filter['keyword']);
			$this->db->or_like('users.username', $filter['keyword']);
			$this->db->or_like('users.email', $filter['keyword']);
			$this->db->group_end();
		}

		$this->db->order_by('users.created_at', 'DESC');

		return $this->db->get()->result_array();
	}

	public function count_by_role($role)
	{
		return $this->db->where('role', $role)->count_all_results($this->table);
	}

	public function create($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		return $this->db->where('id', $id)->update($this->table, $data);
	}

	public function delete($id)
	{
		return $this->db->where('id', $id)->delete($this->table);
	}

	public function is_username_taken($username, $exclude_id = null)
	{
		$this->db->where('username', $username);
		if ($exclude_id) {
			$this->db->where('id !=', $exclude_id);
		}
		return $this->db->count_all_results($this->table) > 0;
	}

	public function is_email_taken($email, $exclude_id = null)
	{
		$this->db->where('email', $email);
		if ($exclude_id) {
			$this->db->where('id !=', $exclude_id);
		}
		return $this->db->count_all_results($this->table) > 0;
	}

	public function update_last_login($id)
	{
		return $this->db->where('id', $id)->update($this->table, array('last_login' => date('Y-m-d H:i:s')));
	}

	/**
	 * Menyimpan token reset password beserta waktu kedaluwarsanya.
	 * Token berlaku 1 jam dari saat dibuat.
	 */
	public function simpan_reset_token($email, $token)
	{
		return $this->db->where('email', $email)->update($this->table, array(
			'reset_token'            => $token,
			'reset_token_expired_at' => date('Y-m-d H:i:s', strtotime('+1 hour')),
		));
	}

	/**
	 * Mengambil pengguna berdasarkan token reset password, hanya jika
	 * token tersebut belum kedaluwarsa.
	 */
	public function get_by_reset_token($token)
	{
		return $this->db->where('reset_token', $token)
			->where('reset_token_expired_at >=', date('Y-m-d H:i:s'))
			->get($this->table)
			->row_array();
	}

	/**
	 * Mengganti password pengguna dan menghapus token reset agar tidak
	 * dapat dipakai ulang (single-use token).
	 */
	public function reset_password($user_id, $password_hash)
	{
		return $this->db->where('id', $user_id)->update($this->table, array(
			'password'               => $password_hash,
			'reset_token'            => null,
			'reset_token_expired_at' => null,
		));
	}
}
