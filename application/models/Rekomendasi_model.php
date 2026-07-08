<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekomendasi_model extends CI_Model {

	protected $table = 'rekomendasi';

	public function get_all($filter = array())
	{
		$this->db->select('rekomendasi.*, wilayah.nama_wilayah, komoditas.nama_komoditas');
		$this->db->from($this->table);
		$this->db->join('wilayah', 'wilayah.id = rekomendasi.wilayah_id', 'left');
		$this->db->join('komoditas', 'komoditas.id = rekomendasi.komoditas_id', 'left');

		if (!empty($filter['wilayah_id'])) {
			$this->db->where('rekomendasi.wilayah_id', $filter['wilayah_id']);
		}
		if (!empty($filter['tanggal'])) {
			$this->db->where('rekomendasi.tanggal_rekomendasi', $filter['tanggal']);
		}
		if (!empty($filter['kategori_kesesuaian'])) {
			$this->db->where('rekomendasi.kategori_kesesuaian', $filter['kategori_kesesuaian']);
		}

		$this->db->order_by('rekomendasi.skor_total', 'DESC');

		if (!empty($filter['limit'])) {
			$this->db->limit($filter['limit']);
		}

		return $this->db->get()->result_array();
	}

	public function get_by_id($id)
	{
		$this->db->select('rekomendasi.*, wilayah.nama_wilayah, komoditas.*, data_cuaca.tanggal as tanggal_cuaca, data_cuaca.suhu_rata, data_cuaca.curah_hujan, data_cuaca.kelembapan, data_cuaca.kondisi_langit');
		$this->db->from($this->table);
		$this->db->join('wilayah', 'wilayah.id = rekomendasi.wilayah_id', 'left');
		$this->db->join('komoditas', 'komoditas.id = rekomendasi.komoditas_id', 'left');
		$this->db->join('data_cuaca', 'data_cuaca.id = rekomendasi.data_cuaca_id', 'left');
		$this->db->where('rekomendasi.id', $id);
		return $this->db->get()->row_array();
	}

	public function get_terbaik_by_wilayah_tanggal($wilayah_id, $tanggal, $limit = 5)
	{
		return $this->db->select('rekomendasi.*, komoditas.nama_komoditas, komoditas.gambar, komoditas.deskripsi, komoditas.tips_perawatan')
			->from($this->table)
			->join('komoditas', 'komoditas.id = rekomendasi.komoditas_id', 'left')
			->where('rekomendasi.wilayah_id', $wilayah_id)
			->where('rekomendasi.tanggal_rekomendasi', $tanggal)
			->order_by('rekomendasi.skor_total', 'DESC')
			->limit($limit)
			->get()
			->result_array();
	}

	public function hapus_by_wilayah_tanggal($wilayah_id, $tanggal)
	{
		return $this->db->where('wilayah_id', $wilayah_id)->where('tanggal_rekomendasi', $tanggal)->delete($this->table);
	}

	public function create($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function create_batch($data_batch)
	{
		return $this->db->insert_batch($this->table, $data_batch);
	}

	public function count_all()
	{
		return $this->db->count_all($this->table);
	}

	public function count_by_kategori($kategori)
	{
		return $this->db->where('kategori_kesesuaian', $kategori)->count_all_results($this->table);
	}

	public function sudah_dihitung($wilayah_id, $tanggal)
	{
		return $this->db->where('wilayah_id', $wilayah_id)
			->where('tanggal_rekomendasi', $tanggal)
			->count_all_results($this->table) > 0;
	}
}
