	<div id="form-tambah" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
					<h5 class="modal-title">Enter Guest Data</h5>
				</div>
				<div class="modal-body">
					<form id="form-tambah-data" enctype="multipart/form-data">
						<div class="form-group">
							<label class="control-label mb-10" for="nama">Name</label>
							<input type="text" class="form-control" name="input_nama" id="nama" placeholder="Enter Name">
						</div>
						<div class="form-group">
							<label class="control-label mb-10" for="jenis_kelamin">Gender</label>
							<select class="form-control" name="input_jeniskelamin" id="jenis_kelamin">
								<option value="Laki-laki">Male</option>
								<option value="Perempuan">Female</option>
							</select>
						</div>
						<div class="form-group">
							<label class="control-label mb-10" for="alamat">Address</label>
							<input type="text" class="form-control" name="input_alamat" id="alamat" placeholder="Enter Address">
						</div>
						<div class="form-group">
							<label class="control-label mb-10" for="input_foto">Photo</label>
							<input type="file" class="form-control" name="input_foto" id="input_foto" accept=".jpg,.jpeg,.png,.gif">
							<small class="text-muted">Format: jpg, jpeg, png, gif. Max 2 MB.</small>
							<div class="mt-10">
								<img id="preview_foto" src="" alt="" style="max-width:120px;display:none;margin-top:10px;border-radius:6px;" />
							</div>
						</div>
						<hr/>
						<p class="text-muted" style="font-size:12px;">Optional — fill these so the guest can self check-in via the Guest Login page.</p>
						<div class="form-group">
							<label class="control-label mb-10" for="input_username">Guest Username</label>
							<input type="text" class="form-control" name="input_username" id="input_username" placeholder="Username for guest login (optional)" autocomplete="off">
						</div>
						<div class="form-group">
							<label class="control-label mb-10" for="input_password">Guest Password</label>
							<input type="password" class="form-control" name="input_password" id="input_password" placeholder="Password for guest login (optional)" autocomplete="new-password">
						</div>
						<input type="text" class="hidden" name="input_waktu" id="waktu">
					</form>
				</div>
				<div class="modal-footer">
					<button id="btn-simpan" type="button" class="btn btn-sm btn-primary ">Save</button>
				</div>
			</div>
		</div>
	</div>

	<div id="form-edit" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
					<h5 class="modal-title">Edit Guest Data</h5>
				</div>
				<div class="modal-body">
					<form id="form-edit-data" enctype="multipart/form-data">
						<input type="text" class="hidden" name="edit_idtamu" id="edit_idtamu">
						<div class="form-group">
							<label class="control-label mb-10" for="edit_">Name</label>
							<input type="text" class="form-control" name="edit_nama" id="edit_nama" placeholder="Enter Name">
						</div>
						<div class="form-group">
							<label class="control-label mb-10" for="edit_jeniskelamin">Gender</label>
							<select class="form-control" name="edit_jeniskelamin" id="edit_jeniskelamin">
								<option value="Laki-laki">Male</option>
								<option value="Perempuan">Female</option>
							</select>
						</div>
						<div class="form-group">
							<label class="control-label mb-10" for="edit_alamat">Address</label>
							<input type="text" class="form-control" name="edit_alamat" id="edit_alamat" placeholder="Enter Address">
						</div>
						<div class="form-group">
							<label class="control-label mb-10" for="edit_foto">Photo</label>
							<div class="mb-10">
								<img id="edit_foto_current" src="" alt="" style="max-width:120px;display:none;border-radius:6px;" />
							</div>
							<input type="file" class="form-control" name="edit_foto" id="edit_foto" accept=".jpg,.jpeg,.png,.gif">
							<small class="text-muted">Leave empty to keep current photo. Format: jpg, jpeg, png, gif. Max 2 MB.</small>
						</div>
						<hr/>
						<p class="text-muted" style="font-size:12px;">Guest login credentials. Leave password blank to keep the current one.</p>
						<div class="form-group">
							<label class="control-label mb-10" for="edit_username">Guest Username</label>
							<input type="text" class="form-control" name="edit_username" id="edit_username" placeholder="Username for guest login (optional)" autocomplete="off">
						</div>
						<div class="form-group">
							<label class="control-label mb-10" for="edit_password">Guest Password</label>
							<input type="password" class="form-control" name="edit_password" id="edit_password" placeholder="New password (leave empty to keep)" autocomplete="new-password">
						</div>
						<input type="text" class="hidden" name="edit_waktu" id="edit_waktu">
					</form>
				</div>
				<div class="modal-footer">
					<button id="btn-ubah" type="button" class="btn btn-sm btn-primary">Change</button>
				</div>
			</div>
		</div>
	</div>

	<div id="form-hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
					<h5 class="modal-title">Delete Data</h5>
				</div>
				<div class="modal-body">
					<p class="text-center">Are you sure you want to delete this data?</p>
					<form>
						<input type="text" class="hidden" name="hapus_idtamu" id="hapus_idtamu">
					</form>
				</div>
				<div class="modal-footer">
					<button id="btn-hapus" type="button" class="btn btn-sm btn-danger">Delete</button>
				</div>
			</div>
		</div>
	</div>

