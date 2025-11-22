<div class="col-lg-8 col-md-8 col-sm-8">
<?php
	foreach ($berita->result_array() as $row) {
?>
<div class="row" title="<?php echo strtoupper($row['judul_berita']) ?>">
	<div class="col-lg-3">
		<img src="<?php echo base_url('assets/img_berita/'.$row['img_berita'])?>" alt="<?php echo strtoupper($row['judul_berita']) ?>" width="100%">
	</div>

	<div class="col-lg-9">
		<a href="<?php echo site_url('halberita/read/'.$row['id_berita']) ?>" title="<?php echo strtoupper($row['judul_berita']) ?>">
			<h4><?php echo strtoupper($row['judul_berita']) ?></h4>
		</a>
			<small>
				<?php echo substr($row['isi_berita'],0,450) ?>...
			</small>
			<a href="<?php echo site_url('halberita/read/'.$row['id_berita']) ?>" title="<?php echo strtoupper($row['judul_berita']) ?>">
				Selanjutnya
			</a>

	</div>
</div>
<hr>
<?php } ?>
</div>
