<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lahan_model extends CI_Model {

	protected $table = 'lahan_petani';

	public function get_all($filter = array())
	{
		$this->db->select('lahan_petani.*, users.nama_lengkap, wilayah.nama_wilayah, komoditas.nama_komoditas');
		$this->db->from($this->table);
		$this->db->join('users', 'users.id = lahan_petani.user_id', 'left');
		$this->db->join('wilayah', 'wilayah.id = lahan_petani.wilayah_id', 'left');
		$this->db->join('komoditas', 'komoditas.id = lahan_petani.komoditas_aktif_id', 'left');

		if (!empty($filter['user_id'])) {
			$this->db->where('lahan_petani.user_id', $filter['user_id']);
		}
		if (!empty($filter['wilayah_id'])) {
			$this->db->where('lahan_petani.wilayah_id', $filter['wilayah_id']);
		}
		if (!empty($filter['status_lahan'])) {
			$this->db->where('lahan_petani.status_lahan', $filter['status_lahan']);
		}

		$this->db->order_by('lahan_petani.created_at', 'DESC');

		return $this->db->get()->result_array();
	}

	public function get_by_id($id)
	{
		$this->db->select('lahan_petani.*, users.nama_lengkap, wilayah.nama_wilayah, komoditas.nama_komoditas, komoditas.lama_masa_tanam_hari');
		$this->db->from($this->table);
		$this->db->join('users', 'users.id = lahan_petani.user_id', 'left');
		$this->db->join('wilayah', 'wilayah.id = lahan_petani.wilayah_id', 'left');
		$this->db->join('komoditas', 'komoditas.id = lahan_petani.komoditas_aktif_id', 'left');
		$this->db->where('lahan_petani.id', $id);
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

	public function count_by_user($user_id)
	{
		return $this->db->where('user_id', $user_id)->count_all_results($this->table);
	}

	public function count_all()
	{
		return $this->db->count_all($this->table);
	}

	public function is_owner($lahan_id, $user_id)
	{
		return $this->db->where('id', $lahan_id)->where('user_id', $user_id)->count_all_results($this->table) > 0;
	}

	public function get_riwayat_panen($lahan_id)
	{
		return $this->db->where('lahan_id', $lahan_id)->order_by('tanggal_panen', 'DESC')->get('catatan_panen')->result_array();
	}

	public function create_panen($data)
	{
		$this->db->insert('catatan_panen', $data);
		return $this->db->insert_id();
	}

	/**
	 * Ringkasan hasil panen untuk satu set lahan (misalnya seluruh lahan
	 * milik satu petani, atau seluruh lahan wilayah binaan), dipakai
	 * untuk menampilkan insight di halaman daftar lahan.
	 *
	 * @param array $lahan_ids daftar id lahan yang dilibatkan
	 * @return array
	 */
	public function ringkasan_panen($lahan_ids)
	{
		if (empty($lahan_ids)) {
			return array(
				'total_panen'   => 0,
				'total_hasil_kg' => 0,
				'rata_hasil_kg' => 0,
				'distribusi_kualitas' => array('sangat_baik' => 0, 'baik' => 0, 'cukup' => 0, 'buruk' => 0),
			);
		}

		$this->db->where_in('lahan_id', $lahan_ids);
		$rows = $this->db->get('catatan_panen')->result_array();

		$total_hasil = 0;
		$jumlah_dengan_hasil = 0;
		$distribusi = array('sangat_baik' => 0, 'baik' => 0, 'cukup' => 0, 'buruk' => 0);

		foreach ($rows as $row) {
			if ($row['hasil_kg'] !== null) {
				$total_hasil += (float) $row['hasil_kg'];
				$jumlah_dengan_hasil++;
			}
			if (!empty($row['kualitas']) && isset($distribusi[$row['kualitas']])) {
				$distribusi[$row['kualitas']]++;
			}
		}

		return array(
			'total_panen'         => count($rows),
			'total_hasil_kg'      => round($total_hasil, 1),
			'rata_hasil_kg'       => $jumlah_dengan_hasil > 0 ? round($total_hasil / $jumlah_dengan_hasil, 1) : 0,
			'distribusi_kualitas' => $distribusi,
		);
	}
}
