<a href="<?php echo site_url('kategori/create'); ?>" title="Tambah Data"> <button type="button" class="btn btn-sm btn-primary"><i class="ace-icon fa fa-plus-circle align-top bigger-125"></i>Tambah</button> </a>
<div class="row">
<div class="col-xs-12">
	<!-- Table -->
	<table id="simple-table" class="table  table-bordered table-hover">
	<thead>
		<tr>
		<th>No</th>
		<th>Kategori</th>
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
		<td>
		<div class="hidden-sm hidden-xs btn-group">
		<a href="<?php echo site_url('kategori/edit/'.$row['id_kategori']) ?>" title="Ubah">
		<button class="btn btn-xs btn-info"><i class="ace-icon fa fa-pencil bigger-120"></i></button>
		</a>
		<a href="<?php echo site_url('kategori/delete/'.$row['id_kategori']) ?>" title="Delete" onclick="javascript: return confirm('Yakin Mau dihapus <?php echo $row['nama_kategori'];?>')">
		<button class="btn btn-xs btn-danger"><i class="ace-icon fa fa-trash-o bigger-120"></i></button>
		</a>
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
