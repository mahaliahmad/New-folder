<?php
class M_Kategori extends CI_Model{
    public function data_elektronik(){
        return $this->db->get_where("tbl_barang",
        array('kategori'=>'elektronik'));
    }
    public function data_pakaian_pria(){
        return $this->db->get_where("tbl_barang",
        array('kategori'=>'Pakaian Pria'));
    }
}
?>