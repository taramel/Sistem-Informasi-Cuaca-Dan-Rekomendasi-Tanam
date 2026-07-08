<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cuaca_model extends CI_Model {

	protected $table = 'data_cuaca';

	public function get_all($filter = array())
	{
		$this->db->select('data_cuaca.*, wilayah.nama_wilayah, wilayah.kabupaten');
		$this->db->from($this->table);
		$this->db->join('wilayah', 'wilayah.id = data_cuaca.wilayah_id', 'left');

		if (!empty($filter['wilayah_id'])) {
			$this->db->where('data_cuaca.wilayah_id', $filter['wilayah_id']);
		}
		if (!empty($filter['tanggal_mulai'])) {
			$this->db->where('data_cuaca.tanggal >=', $filter['tanggal_mulai']);
		}
		if (!empty($filter['tanggal_akhir'])) {
			$this->db->where('data_cuaca.tanggal <=', $filter['tanggal_akhir']);
		}

		$this->db->order_by('data_cuaca.tanggal', 'DESC');

		if (!empty($filter['limit'])) {
			$this->db->limit($filter['limit']);
		}

		return $this->db->get()->result_array();
	}

	public function get_by_id($id)
	{
		$this->db->select('data_cuaca.*, wilayah.nama_wilayah, wilayah.kabupaten, wilayah.jenis_tanah_dominan');
		$this->db->from($this->table);
		$this->db->join('wilayah', 'wilayah.id = data_cuaca.wilayah_id', 'left');
		$this->db->where('data_cuaca.id', $id);
		return $this->db->get()->row_array();
	}

	public function get_latest_by_wilayah($wilayah_id)
	{
		return $this->db->where('wilayah_id', $wilayah_id)
			->order_by('tanggal', 'DESC')
			->limit(1)
			->get($this->table)
			->row_array();
	}

	public function get_riwayat_by_wilayah($wilayah_id, $jumlah_hari = 14)
	{
		return $this->db->where('wilayah_id', $wilayah_id)
			->order_by('tanggal', 'DESC')
			->limit($jumlah_hari)
			->get($this->table)
			->result_array();
	}

	public function get_rata_bulanan($wilayah_id, $bulan, $tahun)
	{
		$this->db->select('
			AVG(suhu_rata) as rata_suhu,
			AVG(kelembapan) as rata_kelembapan,
			SUM(curah_hujan) as total_curah_hujan,
			COUNT(*) as jumlah_data
		');
		$this->db->where('wilayah_id', $wilayah_id);
		$this->db->where('MONTH(tanggal)', $bulan);
		$this->db->where('YEAR(tanggal)', $tahun);
		return $this->db->get($this->table)->row_array();
	}

	public function get_by_wilayah_tanggal($wilayah_id, $tanggal)
	{
		return $this->db->where('wilayah_id', $wilayah_id)
			->where('tanggal', $tanggal)
			->get($this->table)
			->row_array();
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

	public function sudah_ada($wilayah_id, $tanggal, $exclude_id = null)
	{
		$this->db->where('wilayah_id', $wilayah_id)->where('tanggal', $tanggal);
		if ($exclude_id) {
			$this->db->where('id !=', $exclude_id);
		}
		return $this->db->count_all_results($this->table) > 0;
	}

	public function get_untuk_grafik($wilayah_id, $jumlah_hari = 14)
	{
		$data = $this->db->select('tanggal, suhu_min, suhu_max, suhu_rata, kelembapan, curah_hujan')
			->where('wilayah_id', $wilayah_id)
			->order_by('tanggal', 'ASC')
			->limit($jumlah_hari)
			->get($this->table)
			->result_array();

		return $data;
	}

	/**
	 * Mencari id wilayah dengan jumlah catatan data_cuaca terbanyak,
	 * dipakai sebagai wilayah contoh pada grafik publik di landing page
	 * agar tidak menampilkan grafik kosong saat wilayah pertama belum
	 * memiliki data.
	 */
	public function get_wilayah_data_terbanyak()
	{
		$row = $this->db->select('wilayah_id, COUNT(*) as jumlah')
			->group_by('wilayah_id')
			->order_by('jumlah', 'DESC')
			->limit(1)
			->get($this->table)
			->row_array();

		return $row ? (int) $row['wilayah_id'] : null;
	}
}
