<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Halkontak extends CI_Controller {
	private $folderview  	= "frontend/modkontak/";
	private $redirect 	= "Halkontak";
	private $template 	= "frontend/template/";

	public function __construct(){
		parent::__construct();
		$this->load->model('M_halberita');
	}

	public function index(){
		$q = $this->M_halberita->beritaberanda();
		$data = array(
					'kategori' => $this->M_halberita->kategori(),
					'berita' 		=> $q
					);
		$this->load->view($this->template.'head', $data);
		$this->load->view($this->folderview.'read', $data);
		$this->load->view($this->template.'footer', $data);


}
}

/* End of file Portal.php */
/* Location: ./application/controllers/Portal.php */
?>
