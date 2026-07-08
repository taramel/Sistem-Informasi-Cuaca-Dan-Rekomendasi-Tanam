<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Activity_log_model extends CI_Model {

	protected $table = 'activity_log';

	public function get_all($filter = array())
	{
		$this->db->select('activity_log.*, users.nama_lengkap, users.role');
		$this->db->from($this->table);
		$this->db->join('users', 'users.id = activity_log.user_id', 'left');

		if (!empty($filter['modul'])) {
			$this->db->where('activity_log.modul', $filter['modul']);
		}
		if (!empty($filter['user_id'])) {
			$this->db->where('activity_log.user_id', $filter['user_id']);
		}
		if (!empty($filter['tanggal_mulai'])) {
			$this->db->where('activity_log.created_at >=', $filter['tanggal_mulai'] . ' 00:00:00');
		}
		if (!empty($filter['tanggal_akhir'])) {
			$this->db->where('activity_log.created_at <=', $filter['tanggal_akhir'] . ' 23:59:59');
		}

		$this->db->order_by('activity_log.created_at', 'DESC');
		$this->db->limit(!empty($filter['limit']) ? $filter['limit'] : 100);

		return $this->db->get()->result_array();
	}

	public function get_daftar_modul()
	{
		$this->db->distinct();
		$this->db->select('modul');
		$this->db->where('modul IS NOT NULL');
		$rows = $this->db->get($this->table)->result_array();
		$hasil = array();
		foreach ($rows as $row) {
			$hasil[] = $row['modul'];
		}
		return $hasil;
	}

	public function count_all()
	{
		return $this->db->count_all($this->table);
	}

	public function count_hari_ini()
	{
		return $this->db->where('DATE(created_at)', date('Y-m-d'))->count_all_results($this->table);
	}

	public function hapus_log_lama($hari = 90)
	{
		$batas_tanggal = date('Y-m-d', strtotime('-' . $hari . ' days'));
		return $this->db->where('created_at <', $batas_tanggal)->delete($this->table);
	}
}