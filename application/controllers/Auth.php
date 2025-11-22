<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	private $folder	  	= "admin/";
	private $page 		= "Data Admin";
	private $redirect 	= "admin";
	private $template 	= "";

	public function __construct(){
		parent::__construct();
		//Load model
		$this->load->model('M_auth');
		error_reporting(0);
	}

	public function index()
	{
		$this->session->sess_destroy();
		$data = array(
					'page'		=> $this->page,
					'subpage' 	=> 'Read',
					'data' 		=> ''
					);
		$this->load->view($this->folder.'login', $data);
	}

public function login()
	{
		$kd 	= $this->input->post('kd_admin');
		$pwd	= md5($this->input->post('pswd_admin'));
		$data = $this->M_auth->CekLogin('admin','kd_admin',$kd);
		//jika login
		if($data['pswd_admin'] == $pwd){
			if ($data['ket_admin'] == 'admin') {
			$array = array(
				'kd_admin' 	=> $data['kd_admin'],
				'nama_admin' 	=> $data['nama_admin'],
				'img_admin' 	=> $data['img_admin'],
				'IsAdmin'		=> 1
			);
			$this->session->set_userdata($array);
			redirect('beranda_admin','refresh');
			}else{
			$array = array(
				'kd_admin' 	=> $data['kd_admin'],
				'nama_admin' 	=> $data['nama_admin'],
				'img_admin' 	=> $data['img_admin'],
				'IsAdmin'		=> 1
			);
			$this->session->set_userdata($array);
			redirect('beranda_admin','refresh');
			}

		}else{
			echo "<script>alert('Username atau Password salah!');</script>";
			redirect('auth','refresh');

		}
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('auth','refresh');
	}

}
