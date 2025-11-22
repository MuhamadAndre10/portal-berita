<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_halberita extends CI_Model {

	function beritaberanda(){
		$this->db->where('st_berita', 'Publik');
		$this->db->limit(6);
		$this->db->order_by ('tgl_berita', 'desc');
		$this->db->order_by ('jam_berita', 'desc');
		$this->db->join('kategori','berita.id_kategori=kategori.id_kategori');
		return $this->db->get('berita');
	}

	function kategori(){
		return $this->db->get('kategori');
	}

	function beritaterkini(){
		$this->db->where('st_berita', 'Publik');
		$this->db->limit(5);
		$this->db->order_by ('tgl_berita', 'desc');
		$this->db->order_by ('jam_berita', 'desc');
		$this->db->join('kategori','berita.id_kategori=kategori.id_kategori');
		return $this->db->get('berita');
	}

	function beritakategori($id_kategori){
		$this->db->where('id_kategori', $id_kategori);
		$this->db->where('st_berita', 'Publik');
		$this->db->order_by('id_berita', 'desc');
	//	$this->db->join('kategori','berita.id_kategori=kategori.id_kategori');
		return $this->db->get('berita');
	}

	function beritaread($id_berita){
		$this->db->where('id_berita', $id_berita);
		$this->db->where('st_berita', 'Publik');
		$this->db->limit(1);
		$this->db->order_by('id_berita', 'desc');
		$this->db->join('kategori','berita.id_kategori=kategori.id_kategori');
		return $this->db->get('berita');
	}


}

/* End of file M_halberita.php */
/* Location: ./application/models/M_halberita.php */
