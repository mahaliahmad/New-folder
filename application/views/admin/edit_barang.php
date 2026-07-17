<div class="container-fluid">
<?php echo $this->session->flashdata('pesan') ?>
<h3>
 <i class="fas fa-edit"></i>   Edit Data Barang </h3>

<?php foreach ($barang as $b) {?>
            <form action="<?php echo base_url().'admin/data_barang/update';?>" method="post" enctype="multipart/form-data">
            
            <div class="form-group">
            <label>Nama Barang</label>
            <input type="hidden" name="id" class="form-control" value="<?php echo $b->id_barang?>">
            <input type="text" name="nama_barang" class="form-control" value="<?php echo $b->nama_barang?>">
        </div>
        <div class="form-group">
            <label>Keterangan</label>
            <input type="text" name="keterangan" class="form-control" value="<?php echo $b->keterangan?>">
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select class="form-control" name="kategori">
            <option value="">Pilihan Kategori</option>
                <option value="Pakaian Pria" <?php if($b->kategori == 'Pakaian Pria')echo 'selected'; ?> >Pakaian Pria</option>
                <option value="Pakaian Wanita" <?php if($b->kategori == 'Pakaian Wanita')echo 'selected'; ?> >Pakaian Wanita</option>
                <option value="Pakaian Anak" <?php if($b->kategori == 'Pakaian Anak')echo 'selected'; ?> >Pakaian Anak</option>
                <option value="Elektronik" <?php if($b->kategori == 'Elektronik')echo 'selected'; ?>>Elektronik</option>

               </select>
        </div>
        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="<?php echo $b->harga?>">
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="<?php echo $b->stok?>">
        </div>
        <div class="form-group">
        <input type="text" name="fotolama" value="<?php echo $b->gambar ?>">
        <input type="file" name="gambar" class="form-control">
        </div>
        <div class="form-group">
        <button type="reset" class="btn btn-danger" data-dismiss="modal">Reset</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
            </div>
            </form>
        <?php } ?>

</div>



