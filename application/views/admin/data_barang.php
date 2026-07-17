<div class="container-fluid">
<?php echo $this->session->flashdata('pesan') ?>
<button class="btn btn-sm btn-primary mb-3" data-toggle="modal" data-target="#exampleModal">
 <i class="fas fa-plus fa-sm"></i>   Tambah Barang
</button>

<table class="table table-bordered">
    <tr>
        <th>NO</th>
        <th>NAMA BARANG</th>
        <th>KETERANGAN</th>
        <th>KATEGORI</th>
        <th>HARGA</th>
        <th>STOK</th>
        <th colspan="3">AKSI</th>
    </tr>

    <?php 
    $no=1;
    foreach ($barang as $k) {?>
        <tr>
            <td><?php echo $no++ ?></td>
            <td><?php echo $k->nama_barang ?></td>
            <td><?php echo $k->keterangan ?></td>
            <td><?php echo $k->kategori ?></td>
            <td><?php echo $k->harga ?></td> 
            <td><?php echo $k->stok ?></td>
            <td><div class="btn btn-success btn-sm"><i class="fas fa-search-plus"></i></td>
            <td><?php echo anchor('admin/data_barang/edit/'.$k->id_barang,'<div class="btn btn-primary btn-sm">
            <i class="fa fa-edit"></i></div>')?></td>
            <td onclick="javascript: return confirm('Yakin Mo Hapus ?')">
            <?php echo anchor('admin/data_barang/hapus/'.$k->id_barang,'<div class="btn btn-danger btn-sm">
            <i class="fa fa-trash"></i></div>')?>
            </td>
             <?php } ?>
   


</table>

</div>



<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Form Tambah Barang</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <?php //echo form_open_multipart('mahasiswa/tambah_aksi'); ?>
            <form method="post" action="<?php echo base_url().'admin/Data_barang/tambah_aksi'?>" enctype="multipart/form-data">
        
            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" placeholder="isikan nama barang" required>
            </div>
            <div class="form-group">
                <label>Keterangan</label>
                <input type="text" name="keterangan" class="form-control" placeholder="isikan keterangan" required>
            </div>
            <div class="form-group">
            <label>Kategori</label>
            <select class="form-control" name="kategori" required>
                <option value="">Pilihan Kategori</option>
                <option value="Pakaian Pria">Pakaian Pria</option>
                <option value="Pakaian Wanita">Pakaian Wanita</option>
                <option value="Pakaian Anak">Pakaian Anak</option>
                <option value="Elektronik">Elektronik</option>
            </select>
        </div>
            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control" placeholder="isikan harga" required>
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" placeholder="isikan stok" required>
            </div>
            <div class="form-group">
                <label>Gambar</label>
                <input type="file" name="gambar" class="form-control"  required>
            </div>
      </div>
      <div class="modal-footer">
      <button type="reset" class="btn btn-danger" data-dismiss="modal">Reset</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </div>
  </div>
</div>