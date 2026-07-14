<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	public function index()
	{
		// Redirect telah dihapus agar pengguna yang sudah login tetap bisa melihat landing page publik

		$data['title'] = 'Beranda';
		
		$this->load->view('layout/header', $data);
		$this->load->view('public/home', $data);
		$this->load->view('layout/footer');
	}
}
