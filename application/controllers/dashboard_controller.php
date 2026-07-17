<?php
class Dashboard_controller extends CI_Controller{

    public function __construct(){
        parent::__construct();
        if($this->session->userdata('role_id') != '2'){
            $this->session->set_flashdata('pesan','<div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Login Gagal</strong> Anda Belum Login !
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>');
          redirect('auth/login');
        }
    }
    
    public function index(){
        $data['barang']=$this->M_Barang->get_data()->result();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('dashboard',$data);
        $this->load->view('template/footer');
    }

    public function tambah_ke_keranjang($id){
        $barang = $this->M_Barang->find($id);
        $data = array(
            'id'      => $barang->id_barang,
            'qty'     => 1,
            'price'   => $barang->harga,
            'name'    => $barang->keterangan
    );
    $this->cart->insert($data);
    redirect('dashboard_controller');
    }

    public function detail_keranjang(){
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('keranjang');
        $this->load->view('template/footer');
    }
    public function hapus_cart($id){
        $data= array(
            'rowid'=>$id,
            'qty'=>0
        );
        $this->cart->update($data);
        redirect('dashboard_controller/detail_keranjang');
    }
    public function pembayaran(){
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('pembayaran');
        $this->load->view('template/footer');
    }
    public function detail($id){
        $data['barang']=$this->M_Barang->detail_brg($id);
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('detail_barang',$data);
        $this->load->view('template/footer');
    }
}
?>