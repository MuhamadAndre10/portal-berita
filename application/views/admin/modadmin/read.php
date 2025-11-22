<a href="<?php echo site_url('admin/create'); ?>" title="Tambah Data"> <button type="button" class="btn btn-sm btn-primary"><i class="ace-icon fa fa-plus-circle align-top bigger-125"></i>Tambah</button> </a>
<div class="row">
<div class="col-xs-12">
	<!-- Table -->
	<table id="simple-table" class="table  table-bordered table-hover">
	<thead>
		<tr>
		<th>No</th>
		<th>Kode</th>
		<th>Nama</th>
		<th>HP</th>
		<th>Email</th>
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
			<td><?php echo $row['kd_admin'] ?></td>
			<td><?php echo $row['nama_admin'] ?></td>
			<td><?php echo $row['hp_admin'] ?></td>
			<td><?php echo $row['email_admin'] ?></td>
			<td>
				<div class="hidden-sm hidden-xs btn-group">
				<a href="<?php echo site_url('admin/edit/'.$row['kd_admin']) ?>" title="Ubah">
				<button class="btn btn-xs btn-info"><i class="ace-icon fa fa-pencil bigger-120"></i></button></a>
				<a href="<?php echo site_url('admin/delete/'.$row['kd_admin']) ?>" title="Delete" onclick="javascript: return confirm('Yakin Mau dihapus <?php echo $row['kd_admin'];?>')">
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
