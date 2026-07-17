<?php
class Kategori extends CI_Controller{
    public function elektronik(){
        $data['elektronik']=$this->M_Kategori->data_elektronik()->result();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('elektronik',$data);
        $this->load->view('template/footer');
    }
    public function pakaian_pria(){
        $data['pakaian_pria']=$this->M_Kategori->data_pakaian_pria()->result();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('pakaian_pria',$data);
        $this->load->view('template/footer');
    }
    
}
?>