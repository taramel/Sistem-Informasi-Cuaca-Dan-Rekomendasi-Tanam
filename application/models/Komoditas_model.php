<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Komoditas_model extends CI_Model {

	protected $table = 'komoditas';

	public function get_all($filter = array())
	{
		$this->db->select('komoditas.*, kategori_tanaman.nama_kategori, kategori_tanaman.icon as icon_kategori');
		$this->db->from($this->table);
		$this->db->join('kategori_tanaman', 'kategori_tanaman.id = komoditas.kategori_id', 'left');

		if (!empty($filter['kategori_id'])) {
			$this->db->where('komoditas.kategori_id', $filter['kategori_id']);
		}
		if (!empty($filter['status'])) {
			$this->db->where('komoditas.status', $filter['status']);
		}
		if (!empty($filter['keyword'])) {
			$this->db->like('komoditas.nama_komoditas', $filter['keyword']);
		}
		if (!empty($filter['musim_tanam_ideal'])) {
			$this->db->where('komoditas.musim_tanam_ideal', $filter['musim_tanam_ideal']);
		}

		$this->db->order_by('komoditas.nama_komoditas', 'ASC');

		return $this->db->get()->result_array();
	}

	public function get_by_id($id)
	{
		$this->db->select('komoditas.*, kategori_tanaman.nama_kategori, kategori_tanaman.icon as icon_kategori');
		$this->db->from($this->table);
		$this->db->join('kategori_tanaman', 'kategori_tanaman.id = komoditas.kategori_id', 'left');
		$this->db->where('komoditas.id', $id);
		return $this->db->get()->row_array();
	}

	public function get_aktif()
	{
		return $this->db->where('status', 'aktif')->order_by('nama_komoditas', 'ASC')->get($this->table)->result_array();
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

	public function count_all()
	{
		return $this->db->count_all($this->table);
	}

	public function get_for_dropdown()
	{
		$rows = $this->db->select('id, nama_komoditas')
			->where('status', 'aktif')
			->order_by('nama_komoditas', 'ASC')
			->get($this->table)
			->result_array();

		$result = array();
		foreach ($rows as $row) {
			$result[$row['id']] = $row['nama_komoditas'];
		}
		return $result;
	}

	public function get_all_kategori()
	{
		return $this->db->order_by('nama_kategori', 'ASC')->get('kategori_tanaman')->result_array();
	}

	public function create_kategori($data)
	{
		$this->db->insert('kategori_tanaman', $data);
		return $this->db->insert_id();
	}

	public function get_kategori_for_dropdown()
	{
		$rows = $this->db->select('id, nama_kategori')->order_by('nama_kategori', 'ASC')->get('kategori_tanaman')->result_array();
		$result = array();
		foreach ($rows as $row) {
			$result[$row['id']] = $row['nama_kategori'];
		}
		return $result;
	}

	/**
	 * Mengecek apakah nama komoditas sudah terdaftar (case-insensitive,
	 * mengabaikan spasi awal/akhir), dipakai untuk validasi anti-duplikat
	 * sebelum simpan/update komoditas baru.
	 */
	public function nama_komoditas_sudah_ada($nama_komoditas, $exclude_id = null)
	{
		$this->db->where("LOWER(TRIM(nama_komoditas)) = LOWER(TRIM('" . $this->db->escape_str($nama_komoditas) . "'))", null, false);

		if ($exclude_id) {
			$this->db->where('id !=', $exclude_id);
		}

		return $this->db->count_all_results($this->table) > 0;
	}

	/**
	 * Mengecek apakah nama kategori tanaman sudah terdaftar, dipakai
	 * sebelum menambahkan kategori baru agar tidak terjadi duplikasi
	 * seperti "Sayuran" dan "sayuran " sebagai dua baris berbeda.
	 */
	public function nama_kategori_sudah_ada($nama_kategori)
	{
		$this->db->where("LOWER(TRIM(nama_kategori)) = LOWER(TRIM('" . $this->db->escape_str($nama_kategori) . "'))", null, false);
		return $this->db->count_all_results('kategori_tanaman') > 0;
	}
}
