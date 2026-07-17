<?php
class Data_barang extends CI_Controller{
    public function index(){
        $data['barang']=$this->M_Barang->get_data()->result();
        $this->load->view('template_admin/header');
        $this->load->view('template_admin/sidebar');
        $this->load->view('admin/data_barang',$data);
        $this->load->view('template_admin/footer');
    }
    public function tambah_aksi(){
        $nm=$this->input->post('nama_barang');
        $ket=$this->input->post('keterangan');
        $kat=$this->input->post('kategori');
        $hrg=$this->input->post('harga');
        $stok=$this->input->post('stok');
        $gambar=$_FILES['gambar'];
        if($gambar == ''){}
        else{
            $config['upload_path']='./uploads';
            $config['allowed_types']='jpeg|jpg|png|gif';
            $this->load->library('upload',$config);
            if(!$this->upload->do_upload('gambar')){
                echo"Upload Gagal";die();
            }else{
                $gambar=$this->upload->data('file_name');
            }
        }
        $data = array(
            'nama_barang'=>$nm,
            'keterangan'=>$ket,
            'kategori'=>$kat,
            'harga'=>$hrg,
            'stok'=>$stok,
            'gambar'=>$gambar
        );

        $this->M_Barang->input_data($data,'tbl_barang');
        $this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <strong>Selamat !</strong> Data berhasil ditambah</div>');
        redirect('admin/Data_barang/index');
    }
    public function edit($id){
        $where = array(
            'id_barang'=>$id
        );
        $data['barang']=$this->M_Barang->edit_data($where,'tbl_barang')->result();
        $this->load->view('template_admin/header');
        $this->load->view('template_admin/sidebar');
        $this->load->view('admin/edit_barang',$data);
        $this->load->view('template_admin/footer');
    }
    
    public function update(){
        $id=$this->input->post('id');
        $nm=$this->input->post('nama_barang');
        $ket=$this->input->post('keterangan');
        $kat=$this->input->post('kategori');
        $harga=$this->input->post('harga');
        $stok=$this->input->post('stok');
        $gambarlama=$this->input->post('fotolama');
        $gambar=$_FILES['gambar'];
        if(!empty($_FILES['gambar']['name'])){ 
            echo"foto di ganti";
           
            $config['upload_path']='./uploads';
            $config['allowed_types']='jpeg|jpg|png|gif';
            $this->load->library('upload',$config);
            if(!$this->upload->do_upload('gambar')){
                echo"Upload Gagal";die();
            }else{
                $gambar=$this->upload->data('file_name');
            }
            $path = './uploads/'.$gambarlama;
            echo $path;
            unlink($path);
        }else{
            echo"foto tidak di ganti";
            $gambar=$gambarlama;
        }
        $data = array(
            'nama_barang'=>$nm,
            'keterangan'=>$ket,
            'kategori'=>$kat,
            'harga'=>$harga,
            'stok'=>$stok,
            'gambar'=>$gambar
        );

        $where = array(
            'id_barang'=>$id
        );

        $this->M_Barang->update_data($where,$data,'tbl_barang');
        $this->session->set_flashdata('pesan','<div class="alert alert-info alert-dismissible" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <strong>Selamat !</strong> Data berhasil diubah</div>');
        redirect('admin/data_barang/index');
            
        
    }

    public function hapus($id){
        $where = array(
            'id_barang'=>$id
        );
        $this->M_Barang->hapus_data($where,'tbl_barang');
        $this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible" role="alert" id="delete-alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <strong>Selamat !</strong> Data berhasil dihapus</div>');
        redirect('admin/data_barang/index');
    }

}
?>