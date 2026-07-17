<div class="container-fluid">
    <h4>| Keranjang Belanja Anda |</h4>
    <table class="table table-bordered table-striped table-hover">
        <tr>
            <th class="text-center">NO</th>
            <th class="text-center">NAMA PRODUK</th>
            <th class="text-center">JUMLAH</th>
            <th class="text-center">HARGA</th>
            <th class="text-center">SUB TOTAL</th>
            <th class="text-center">AKSI</th>
        </tr>
        <?php
        $no=1;
        foreach ($this->cart->contents() as $items) { ?>
        <tr>
            <td><?php echo $no++ ?></td>
           
            <td><?php echo $items['name'] ?></td>
            <td><?php echo $items['qty'] ?></td>
            <td align="right">Rp <?php echo number_format($items['price'],0,',','.') ?></td>
            <td align="right">Rp <?php echo number_format($items['subtotal'],0,',','.') ?></td>
            <td align="center"><?php echo anchor('dashboard_controller/hapus_cart/'.$items['rowid'], '<div class="btn btn-danger btn-sm">
            <i class="fa fa-trash"></i></div>')?>
                </td>        
        </tr>
                 
        <?php } ?>
        <tr>
        <td colspan="4"><b>Total </b></td>
        <td align="right" ><b>Rp <?php echo number_format($this->cart->total(),0,',','.') ?></b></td> 
        </tr>

    </table>
    <div align="right">
        <a href="<?php echo base_url('dashboard_controller/hapus_keranjang')?>">
        <div class="btn btn-sm btn-danger mb-3">
        <i class="fas fa-trash fa-sm"></i>   Bersihkan Keranjang
        </div></a>
        <a href="<?php echo base_url('dashboard_controller/index')?>">
        <div class="btn btn-sm btn-success mb-3">
        <i class="fas fa-shopping-cart fa-sm"></i>   Lanjutkan Belanja
        </div></a>
        <a href="<?php echo base_url('dashboard_controller/pembayaran')?>">
        <div class="btn btn-sm btn-success mb-3">
        <i class="fa fa-rocket fa-sm"></i>   Pembayaran
        </div></a>
    </div>
</div>