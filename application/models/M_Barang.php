<?php
class M_Barang extends CI_Model{
    public function get_data(){
     return $this->db->get('tbl_barang');
    }
    public function input_data($data,$tbl){
        $this->db->insert($tbl, $data);
    }
    public function edit_data($where,$table){
        return $this->db->get_where($table,$where);
    }
    public function update_data($where,$data,$table){
        $this->db->where($where);
        $this->db->update($table, $data);
    }
    public function hapus_data($id,$table){
        $this->db->where($id);
        $this->db->delete($table);
    }
    public function find($id){
        $result=$this->db->where('id_barang',$id)
                        ->limit(1)
                        ->get('tbl_barang');
                        
        if($result->num_rows()>0){
            return $result->row();
        }else{
            return array();
        }
    }
    public function detail_brg($id){
        $result=$this->db->where('id_barang',$id)->get('tbl_barang');
                        
        if($result->num_rows()>0){
            return $result->result();
        }else{
            return false;
        }
    }
}
?>