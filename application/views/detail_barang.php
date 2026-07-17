<div class="container-fluid">
   
    <div class="card">
      <div class="card-header">
       Detail Barang
      </div>
        <div class="card-body">
            <?php foreach ($barang as $b) {
                
             ?>
            <div class="row">
                <div class="col-md-4"><img src="<?php echo base_url().'/uploads/'.$b->gambar?>" class="card-img-top"> </div>
                <div class="col-md-8">
                    <table class="table">
                        <tr>
                            <td>Nama Barang</td>
                            <td><strong><?php echo $b->nama_barang ?></strong></td>
                        </tr>
                        <tr>
                            <td>Keterangan</td>
                            <td><strong><?php echo $b->keterangan ?></strong></td>
                        </tr>
                        <tr>
                            <td>Kategori</td>
                            <td><strong><?php echo $b->kategori ?></strong></td>
                        </tr>
                        <tr>
                            <td>Stok</td>
                            <td><strong><?php echo $b->stok ?></strong></td>
                        </tr>
                        <tr>
                            <td>Harga</td>
                            <td><strong><div class="btn btn-sm btn-success">Rp. <?php echo number_format($b->harga,0,',','.')  ?></div></strong></td>
                        </tr>
                    </table>
                    <?php echo anchor('dashboard_controller/tambah_ke_keranjang/'.$b->id_barang,
    '<div class="btn btn-sm btn-primary">Tambah Ke Keranjang</div>')?>
    <?php echo anchor('dashboard_controller/index/',
    '<div class="btn btn-sm btn-danger">Kembali</div>')?>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
    
</div>