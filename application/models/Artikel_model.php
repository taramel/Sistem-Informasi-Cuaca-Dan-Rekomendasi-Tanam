<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel_model extends CI_Model {

	protected $table = 'artikel';

	public function get_all($filter = array())
	{
		$this->db->select('artikel.*, users.nama_lengkap as nama_penulis');
		$this->db->from($this->table);
		$this->db->join('users', 'users.id = artikel.penulis_id', 'left');

		if (!empty($filter['status'])) {
			$this->db->where('artikel.status', $filter['status']);
		}
		if (!empty($filter['kategori'])) {
			$this->db->where('artikel.kategori', $filter['kategori']);
		}
		if (!empty($filter['keyword'])) {
			$this->db->like('artikel.judul', $filter['keyword']);
		}

		$this->db->order_by('artikel.created_at', 'DESC');

		if (!empty($filter['limit'])) {
			$this->db->limit($filter['limit']);
		}

		return $this->db->get()->result_array();
	}

	public function get_by_id($id)
	{
		$this->db->select('artikel.*, users.nama_lengkap as nama_penulis');
		$this->db->from($this->table);
		$this->db->join('users', 'users.id = artikel.penulis_id', 'left');
		$this->db->where('artikel.id', $id);
		return $this->db->get()->row_array();
	}

	public function get_by_slug($slug)
	{
		$this->db->select('artikel.*, users.nama_lengkap as nama_penulis');
		$this->db->from($this->table);
		$this->db->join('users', 'users.id = artikel.penulis_id', 'left');
		$this->db->where('artikel.slug', $slug);
		return $this->db->get()->row_array();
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

	public function tambah_dilihat($id)
	{
		return $this->db->set('dilihat', 'dilihat + 1', false)->where('id', $id)->update($this->table);
	}

	public function count_all()
	{
		return $this->db->count_all($this->table);
	}

	public function slug_exists($slug, $exclude_id = null)
	{
		$this->db->where('slug', $slug);
		if ($exclude_id) {
			$this->db->where('id !=', $exclude_id);
		}
		return $this->db->count_all_results($this->table) > 0;
	}
}
