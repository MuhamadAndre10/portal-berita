<div class="row">
<div class="col-sm-12">
<div class="widget-box">
<div class="widget-header">
<h4 class="widget-title"><?php echo $sub; ?></h4>
</div>
<div class="widget-body">
<div class="widget-main no-padding">
<!--Form-->
  <form method="post" action="<?php echo site_url('berita/save') ?>" enctype="multipart/form-data">
  <fieldset>

<label>Judul Berita</label><br>
<input type="text" name="judul_berita" class="form-control" placeholder="Masukan Judul Berita" value="" required oninvalid="this.setCustomValidity('Judul Berita Harus Di Isi')" oninput="setCustomValidity('')"><p></p>

<label>Kategori</label><br>
<select name="id_kategori" class="form-control" required>
  <option value=0 selected>- Pilih kategori -</option>
  <?php
  foreach ($row->result_array() as $r) {
  ?>
  <option value="<?php echo $r['id_kategori'] ?>"><?php echo $r['nama_kategori']; ?></option>
  <?php } ?>
</select><p></p>


<label>Isi Berita</label><br>
<textarea name="isi_berita" class="form-control ckeditor" id="ckeditor" placeholder="isi Berita" required></textarea>

<label>Foto Berita</label><br>
<input type="file" name="img_berita" required><p></p>

<div class="form-actions center">
<button class="btn btn-info" type="submit"><i class="ace-icon fa fa-check bigger-110"></i>Simpan</button>
<a href="<?php echo site_url('berita') ?>"><button class="btn btn-warning" type="button"><i class="ace-icon fa fa-undo bigger-110"></i>Batal</button></a>
</div>
</fieldset>
</form>
<!--EndForm-->
</div>
</div>
</div>
</div>
</div>
