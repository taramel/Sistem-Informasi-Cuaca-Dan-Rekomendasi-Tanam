<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siku_agent {

	private $api_key;
	private $base_url = 'https://api.llm7.io/v1';
	private $model = 'fast';

	private $system_prompt = 'Kamu adalah SIKU, asisten AI pada aplikasi SICUAT (Sistem Informasi Cuaca dan Rekomendasi Tanam). '
		. 'Tugasmu membantu petani dan administrator memahami kondisi cuaca, rekomendasi tanam, pengelolaan lahan, '
		. 'dan komoditas pertanian di wilayah Sambas, Kalimantan Barat. '
		. 'Jawab dalam Bahasa Indonesia yang mudah dipahami petani. '
		. 'Berikan jawaban yang ringkas, praktis, dan dapat langsung diterapkan.';

	public function __construct()
	{
		$CI =& get_instance();
		$CI->config->load('llm7', true);
		$this->api_key = $CI->config->item('llm7_api_key', 'llm7');
	}

	public function get_response($prompt)
	{
		if (empty(trim($prompt))) {
			return 'Pertanyaan tidak boleh kosong.';
		}

		if (empty($this->api_key)) {
			return 'API Key LLM7 belum dikonfigurasi. Hubungi administrator sistem.';
		}

		$url     = $this->base_url . '/chat/completions';
		$payload = array(
			'model'    => $this->model,
			'messages' => array(
				array('role' => 'system', 'content' => $this->system_prompt),
				array('role' => 'user',   'content' => trim($prompt)),
			),
			'max_tokens'  => 1024,
			'temperature' => 0.7,
		);

		$ch = curl_init();
		curl_setopt_array($ch, array(
			CURLOPT_URL            => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST           => true,
			CURLOPT_POSTFIELDS     => json_encode($payload),
			CURLOPT_HTTPHEADER     => array(
				'Content-Type: application/json',
				'Authorization: Bearer ' . $this->api_key,
			),
			CURLOPT_TIMEOUT        => 30,
			CURLOPT_SSL_VERIFYPEER => false,
		));

		$response   = curl_exec($ch);
		$curl_errno = curl_errno($ch);
		$curl_error = curl_error($ch);
		$http_code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		if ($curl_errno !== 0) {
			return 'Koneksi gagal (' . $curl_errno . '): ' . $curl_error;
		}

		$data = json_decode($response, true);

		if ($http_code !== 200) {
			$pesan = isset($data['error']['message']) ? $data['error']['message'] : 'Unknown API Error';
			return 'API Error (HTTP ' . $http_code . '): ' . $pesan;
		}

		if (isset($data['choices'][0]['message']['content'])) {
			return $data['choices'][0]['message']['content'];
		}

		return 'Respons dari API tidak dapat diparsing. Silakan coba lagi.';
	}
}
