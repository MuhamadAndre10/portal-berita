<div class="col-lg-8 col-md-8 col-sm-8">
	<div class="left_content">
		<div class="single_page">

			<h1><?php echo strtoupper($row['judul_berita']); ?></h1>
			<div class="post_commentbox"> <a href="#"><i class="fa fa-user"></i><?php echo strtoupper($row['kd_admin']);?></a> <span><i class="fa fa-calendar"></i><?php echo strtoupper($row['tgl_berita']);echo' ';echo strtoupper($row['jam_berita']); ?></span>
				<a href="#"><i class="fa fa-tags"></i><?php echo strtoupper($row['nama_kategori']);?></a> </div>
				<div class="single_page_content"> <img class="img-center" src="<?php echo base_url('assets/img_berita/'.$row['img_berita'])?>" alt="">
				<p><?php echo $row['isi_berita']; ?></p>

			</div>

		</div>
	</div>
</div>
