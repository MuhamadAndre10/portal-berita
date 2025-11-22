<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Halberita extends CI_Controller {
	private $folderview  	= "frontend/modberita/";
	private $redirect 	= "frontend";
	private $template 	= "frontend/template/";


	public function __construct(){
		parent::__construct();
		$this->load->model('M_halberita');
	}

	public function index(){
	/*	if ($this->input->get('search')) {
			$q = $this->M_halberita->search($this->input->get('search'));
		}else{
			$q = $this->M_halberita->beritaberanda();
		}*/
		$berita = $this->M_halberita->beritaberanda();
		$terkini = $this->M_halberita->beritaterkini();
		$data = array(
					'kategori' => $this->M_halberita->kategori(),
					'terkini' 		=> $terkini,
					'berita' 		=> $berita
					);

		$this->load->view($this->template.'head', $data);
		$this->load->view($this->template.'slide', $data);
		$this->load->view($this->template.'latest_berita', $data);
		$this->load->view($this->folderview.'beranda', $data);
		$this->load->view($this->template.'footer', $data);
	}

	public function kategori(){
		$data = array(
					'kategori' 	=> $this->M_halberita->kategori(),
					'berita' 		=> $this->M_halberita->beritakategori($this->uri->segment(3))
					);

		$this->load->view($this->template.'head', $data);
	  $this->load->view($this->folderview.'kategori', $data);
		$this->load->view($this->template.'footer', $data);
	}


	public function read(){
		$data = array(
					'kategori' 	=> $this->M_halberita->kategori(),
					'row' 	=> $this->M_halberita->beritaread($this->uri->segment(3))->row_array()
					);
		$this->load->view($this->template.'head', $data);
	  $this->load->view($this->folderview.'read', $data);
		$this->load->view($this->template.'footer', $data);
	}

}

/* End of file Portal.php */
/* Location: ./application/controllers/Portal.php */
?>
