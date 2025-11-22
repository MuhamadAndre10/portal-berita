<div class="col-lg-4 col-md-4 col-sm-4">
  <div class="latest_post">
    <h2><span>Berita Terkini</span></h2>
    <div class="latest_post_container">
      <div id="prev-button"><i class="fa fa-chevron-up"></i></div>
      <ul class="latest_postnav">
        <?php
        $no=1;
        foreach ($terkini->result_array() as $row) {
        ?>
        <li>
          <div class="media"> <a href="<?php echo site_url('halberita/read/'.$row['id_berita']) ?>" class="media-left"> <img alt="" src="<?php echo base_url('assets/img_berita/'.$row['img_berita'])?>"> </a>
            <div class="media-body"> <a href="<?php echo site_url('halberita/read/'.$row['id_berita']) ?>" class="catg_title"> <?php echo $row['judul_berita'] ?></a> </div>
          </div>
        </li>
        <?php
        $no++;
        }
        ?>
      </ul>
      <div id="next-button"><i class="fa  fa-chevron-down"></i></div>
    </div>
  </div>

</div>
</div>
</section>
