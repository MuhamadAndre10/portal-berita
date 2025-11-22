<div class="col-lg-8 col-md-8 col-sm-8">
<?php
$no=1;
foreach ($berita->result_array() as $row) {
  if ($no%2 == 1) {
?>
<div class="fashion_technology_area">
  <div class="fashion">
    <div class="single_post_content">
      <h2><span><?php echo strtoupper($row['nama_kategori']) ?></span></h2>
      <ul class="business_catgnav wow fadeInDown">
        <li>
          <figure class="bsbig_fig"> <a href="<?php echo site_url('halberita/read/'.$row['id_berita']) ?>" class="featured_img"> <img alt="" src="<?php echo base_url('assets/img_berita/'.$row['img_berita'])?>" height="200"> <span class="overlay"></span> </a>
            <figcaption> <a href="<?php echo site_url('halberita/read/'.$row['id_berita']) ?>"><?php echo strtoupper($row['judul_berita']) ?></a> </figcaption>
            <p><?php echo substr($row['isi_berita'],0,200) ?>...
              <a href="<?php echo site_url('halberita/read/'.$row['id_berita']) ?>" title="<?php echo strtoupper($row['judul_berita']) ?>">
                Selanjutnya
              </a>
            </p>
          </figure>
        </li>
      </ul>
    </div>
  </div>

<?php
  }else{
?>
  <div class="technology">
    <div class="single_post_content">
      <h2><span><?php echo strtoupper($row['nama_kategori']) ?></span></h2>
      <ul class="business_catgnav">
        <li>
          <figure class="bsbig_fig wow fadeInDown"> <a href="pages/single_page.html" class="featured_img"> <img alt="" src="<?php echo base_url('assets/img_berita/'.$row['img_berita'])?>" height="200"> <span class="overlay"></span> </a>
            <figcaption> <a href="<?php echo site_url('halberita/read/'.$row['id_berita']) ?>"><?php echo strtoupper($row['judul_berita']) ?></a> </figcaption>
            <p><?php echo substr($row['isi_berita'],0,200) ?>...
              <a href="<?php echo site_url('halberita/read/'.$row['id_berita']) ?>" title="<?php echo strtoupper($row['judul_berita']) ?>">
                Selanjutnya
              </a>
            </p>
          </figure>
        </li>
      </ul>
    </div>
  </div>
</div>

<?php
}
$no++;
}
?>
</div>
