<div class="container-fluid">
    <div class="row">
        <div class="col-md-2">
            <div class="col-md-8">
                <div class="btn btn-sm btn-success">
                    <?php
                    $grand_total=0;
                    if($keranjang=$this->cart->contents()){
                        foreach ($keranjang as $item) {
                            $grand_total = $grand_total + $item['subtotal'];
                        }
                    echo"<h4>Total Belanja Anda : Rp. ".number_format($grand_total,0,',','.');
                    //$tot=$this->cart->total();
                    //echo $tot;
                }
                    ?>
                </div>
            </div>
            <h3>Input Alamat Pengiriman dan Pembayaran</h3>
        <form method="post" action="<?php echo base_url()?>/dashboard_controller/proses_pesanan">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" id="" placeholder="Nama Lengkap Anda" >
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="alamat" id="" placeholder="Alamat Lengkap Anda" >
                </div>
                <div class="form-group">
                    <label>No.Telpon</label>
                    <input type="text" name="no_telpon" id="" placeholder="Nomor Telepon Anda" >
                </div>
                <div class="form-group">
                    <label>Jasa Pengiriman</label>
                   <select name="kirim">
                    <option>JNE</option>
                    <option>TIKI</option>
                    <option>POS INDONESIA</option>
                    <option>GRAB</option>
                    <option>GOJEK</option>
                   </select>
                </div>
                <div class="form-group">
                    <label>Pembayarab</label>
                   <select name="bayar">
                    <option>BCA</option>
                    <option>BNI</option>
                    <option>BRI</option>
                    <option>MANDIRI</option>
             
                   </select>
                </div>
        </form>
        </div>
        
        <div class="col-md-2"></div>
    </div>
</div>