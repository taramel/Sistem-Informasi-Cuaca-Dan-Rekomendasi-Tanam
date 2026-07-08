<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peringatan_model extends CI_Model {

	protected $table = 'peringatan_cuaca';

	public function get_all($filter = array())
	{
		$this->db->select('peringatan_cuaca.*, wilayah.nama_wilayah');
		$this->db->from($this->table);
		$this->db->join('wilayah', 'wilayah.id = peringatan_cuaca.wilayah_id', 'left');

		if (!empty($filter['wilayah_id'])) {
			$this->db->where('peringatan_cuaca.wilayah_id', $filter['wilayah_id']);
		}
		if (!empty($filter['status'])) {
			$this->db->where('peringatan_cuaca.status', $filter['status']);
		}

		$this->db->order_by('peringatan_cuaca.tanggal_mulai', 'DESC');

		if (!empty($filter['limit'])) {
			$this->db->limit($filter['limit']);
		}

		return $this->db->get()->result_array();
	}

	public function get_by_id($id)
	{
		$this->db->select('peringatan_cuaca.*, wilayah.nama_wilayah');
		$this->db->from($this->table);
		$this->db->join('wilayah', 'wilayah.id = peringatan_cuaca.wilayah_id', 'left');
		$this->db->where('peringatan_cuaca.id', $id);
		return $this->db->get()->row_array();
	}

	public function get_aktif($wilayah_id = null)
	{
		$this->db->select('peringatan_cuaca.*, wilayah.nama_wilayah');
		$this->db->from($this->table);
		$this->db->join('wilayah', 'wilayah.id = peringatan_cuaca.wilayah_id', 'left');
		$this->db->where('peringatan_cuaca.status', 'aktif');

		if ($wilayah_id) {
			$this->db->where('peringatan_cuaca.wilayah_id', $wilayah_id);
		}

		$this->db->order_by('peringatan_cuaca.tingkat_bahaya', 'DESC');

		return $this->db->get()->result_array();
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

	public function count_aktif()
	{
		return $this->db->where('status', 'aktif')->count_all_results($this->table);
	}
}
