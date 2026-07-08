<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wilayah_model extends CI_Model {

	protected $table = 'wilayah';

	public function get_all($keyword = null)
	{
		if ($keyword) {
			$this->db->group_start();
			$this->db->like('nama_wilayah', $keyword);
			$this->db->or_like('kabupaten', $keyword);
			$this->db->group_end();
		}
		$this->db->order_by('nama_wilayah', 'ASC');
		return $this->db->get($this->table)->result_array();
	}

	public function get_by_id($id)
	{
		return $this->db->where('id', $id)->get($this->table)->row_array();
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
		$rows = $this->db->select('id, nama_wilayah, kabupaten')
			->order_by('nama_wilayah', 'ASC')
			->get($this->table)
			->result_array();

		$result = array();
		foreach ($rows as $row) {
			$result[$row['id']] = $row['nama_wilayah'] . ' - ' . $row['kabupaten'];
		}
		return $result;
	}

	/**
	 * Mengambil seluruh wilayah beserta data cuaca terbarunya (jika ada)
	 * dalam satu query, dipakai untuk menyusun marker pada Weather
	 * Intelligence Map. Menggunakan subquery korelasi untuk mengambil
	 * baris data_cuaca dengan tanggal terbaru per wilayah_id, karena
	 * MySQL versi lama pada XAMPP belum tentu mendukung window function.
	 */
	public function get_dengan_cuaca_terbaru()
	{
		$sql = "
			SELECT
				w.id, w.nama_wilayah, w.kabupaten, w.provinsi,
				w.latitude, w.longitude, w.ketinggian_mdpl, w.jenis_tanah_dominan,
				dc.id AS data_cuaca_id, dc.tanggal, dc.suhu_min, dc.suhu_max, dc.suhu_rata,
				dc.kelembapan, dc.curah_hujan, dc.kecepatan_angin, dc.kondisi_langit,
				dc.sumber_data, dc.created_at, dc.updated_at
			FROM wilayah w
			LEFT JOIN data_cuaca dc ON dc.id = (
				SELECT dc2.id FROM data_cuaca dc2
				WHERE dc2.wilayah_id = w.id
				ORDER BY dc2.tanggal DESC, dc2.id DESC
				LIMIT 1
			)
			ORDER BY w.nama_wilayah ASC
		";

		return $this->db->query($sql)->result_array();
	}

	/**
	 * Versi satu-wilayah dari get_dengan_cuaca_terbaru(), dipakai untuk
	 * mengambil ulang data terbaru setelah sinkronisasi otomatis
	 * dijalankan pada satu wilayah tertentu, tanpa perlu query ulang
	 * seluruh wilayah lain.
	 */
	public function get_satu_dengan_cuaca_terbaru($wilayah_id)
	{
		$sql = "
			SELECT
				w.id, w.nama_wilayah, w.kabupaten, w.provinsi,
				w.latitude, w.longitude, w.ketinggian_mdpl, w.jenis_tanah_dominan,
				dc.id AS data_cuaca_id, dc.tanggal, dc.suhu_min, dc.suhu_max, dc.suhu_rata,
				dc.kelembapan, dc.curah_hujan, dc.kecepatan_angin, dc.kondisi_langit,
				dc.sumber_data, dc.created_at, dc.updated_at
			FROM wilayah w
			LEFT JOIN data_cuaca dc ON dc.id = (
				SELECT dc2.id FROM data_cuaca dc2
				WHERE dc2.wilayah_id = w.id
				ORDER BY dc2.tanggal DESC, dc2.id DESC
				LIMIT 1
			)
			WHERE w.id = ?
			LIMIT 1
		";

		return $this->db->query($sql, array($wilayah_id))->row_array();
	}

	/**
	 * Mengecek apakah kombinasi nama wilayah dan kabupaten sudah terdaftar,
	 * dipakai untuk validasi anti-duplikat sebelum simpan/update. Pencarian
	 * tidak case-sensitive dan mengabaikan spasi berlebih di awal/akhir,
	 * karena "Sambas Kota" dan "sambas kota " secara substansi adalah
	 * wilayah yang sama meski berbeda secara penulisan literal.
	 */
	public function nama_sudah_ada($nama_wilayah, $kabupaten, $exclude_id = null)
	{
		$this->db->where("LOWER(TRIM(nama_wilayah)) = LOWER(TRIM('" . $this->db->escape_str($nama_wilayah) . "'))", null, false);
		$this->db->where("LOWER(TRIM(kabupaten)) = LOWER(TRIM('" . $this->db->escape_str($kabupaten) . "'))", null, false);

		if ($exclude_id) {
			$this->db->where('id !=', $exclude_id);
		}

		return $this->db->count_all_results($this->table) > 0;
	}
}
