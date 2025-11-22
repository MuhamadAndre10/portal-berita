<a href="<?php echo site_url('berita/create'); ?>" title="Tambah Data"> <button type="button" class="btn btn-sm btn-primary"><i class="ace-icon fa fa-plus-circle align-top bigger-125"></i>Tambah</button> </a>
<div class="row">
<div class="col-xs-12">
	<!-- Table -->
	<table id="simple-table" class="table  table-bordered table-hover">
	<thead>
	<tr>
		<th>No</th>
		<th>berita</th>
		<th>Tanggal</th>
		<th>Status</th>
		<th>Judul</th>
		<th>Aksi</th>
	</tr>
</thead>
<tbody>
	<?php
		$no=1;
		foreach ($data->result_array() as $row) {
		?>
		<tr>
			<td><?php echo $no; ?></td>
		  <td><?php echo $row['nama_kategori'] ?></td>
			<td><?php echo $row['tgl_berita'];echo' ';echo $row['jam_berita'] ?></td>
			<td><?php echo $row['st_berita'] ?></td>
			<td><?php echo $row['judul_berita'] ?></td>
			<td>
				<div class="hidden-sm hidden-xs btn-group">
				<?php
				if($row['st_berita']=='Publik'){
				?>
				<a href="<?php echo site_url('berita/status/'.$row['id_berita']).'/'.'Blokir'; ?>" title="Ubah status ke Blok">
				<button class="btn btn-xs btn-success"><i class="ace-icon fa fa-leaf bigger-120"></i></button></a>
				<?php
			}elseif($row['st_berita']=='Blokir'){
				?>
				<a href="<?php echo site_url('berita/status/'.$row['id_berita']).'/'.'Publik'; ?>" title="Ubah status ke Publik">
				<button class="btn btn-xs btn-warning"><i class="ace-icon fa fa-ban bigger-120"></i></button></a>
				<?php
				}
				?>

				<a href="<?php echo site_url('berita/edit/'.$row['id_berita']) ?>" title="Ubah">
				<button class="btn btn-xs btn-info"><i class="ace-icon fa fa-pencil bigger-120"></i></button></a>
				<a href="<?php echo site_url('berita/delete/'.$row['id_berita']) ?>" title="Delete" onclick="javascript: return confirm('Yakin Mau dihapus <?php echo $row['judul_berita'];?>')">
				<button class="btn btn-xs btn-danger"><i class="ace-icon fa fa-trash-o bigger-120"></i></button></a>
				</div>
			</td>
		</tr>
		<?php
		$no++;
		}
	?>
</tbody>
</table>
<!-- EndTable -->
</div>
</div>
<?php //echo $paging ?>
