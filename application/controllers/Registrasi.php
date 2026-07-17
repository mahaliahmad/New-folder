<?php
class Registrasi extends CI_Controller{
    public function index(){
        $this->form_validation->set_rules('nama','Nama','required',[
            'required' => 'nama wajib diisi!'
        ]);
        $this->form_validation->set_rules('username','Username','required',[
            'required' => 'Username wajib diisi!'
        ]);
        $this->form_validation->set_rules('pasword1','Password','required|matches[pasword2]',[
            'required' => 'password wajib diisi!',
            'matches' => 'Password tidak cocok'
        ]);
        $this->form_validation->set_rules('pasword2','Password','required|matches[pasword1]',[
            'required' => 'password wajib diisi!',
            'matches' => 'Ulangi Password tidak cocok'
        ]);
       
        
        if($this->form_validation->run() == false){
            //echo "sampe sini";
             $this->load->view('template/header');
             $this->load->view('registrasi');
             $this->load->view('template/footer');
        }
        
        else{
            $data=array(
                'id' => '',
                'nama' => $this->input->post('nama'),
                'username' => $this->input->post('username'),
                'password' => $this->input->post('pasword1'),
                'role_id' => 2
            );
            $this->db->insert('tbl_user',$data);
            redirect('auth/login');
        }
        
    }
}
?>