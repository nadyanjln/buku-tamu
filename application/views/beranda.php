<?php
	if ($this->session->userdata('status') !== 'login') {
		redirect('login');
	}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
	<title>Home page | My Guest</title>
	<meta name="description" content="Doodle is a Dashboard & Admin Site Responsive Template by hencework." />
	<meta name="keywords" content="admin, admin dashboard, admin template, cms, crm, Doodle Admin, Doodleadmin, premium admin templates, responsive admin, sass, panel, software, ui, visualization, web app, application" />
	<meta name="author" content="hencework" />

	<!-- Favicon -->
	<link rel="shortcut icon" href="favicon.ico">
	<link rel="icon" href="favicon.ico" type="image/x-icon">

	<!-- Morris Charts CSS -->
	<link href="./assets/vendors/bower_components/morris.js/morris.css" rel="stylesheet" type="text/css" />

	<!-- Data table CSS -->
	<link href="./assets/vendors/bower_components/datatables/media/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css" />

	<!--alerts CSS -->
	<link href="./assets/vendors/bower_components/sweetalert/dist/sweetalert.css" rel="stylesheet" type="text/css">

	<!-- Custom CSS -->
	<link href="./assets/dist/css/style.css" rel="stylesheet" type="text/css">
</head>

<body>
	<!-- Preloader -->
	<!-- <div class="preloader-it">
		<div class="la-anim-1"></div>
	</div> -->
	<!-- /Preloader -->
	<div class="wrapper theme-1-active pimary-color-red">
		<!-- Top Menu Items -->
		<nav class="navbar navbar-inverse navbar-fixed-top">
			<div class="mobile-only-brand pull-left">
				<div class="nav-header pull-left">
					<div class="logo-wrap">
						<a href="index.html">
							<span class="brand-text">My Guest</span>
						</a>
					</div>
				</div>
				<a id="toggle_mobile_nav" class="mobile-only-view" href="javascript:void(0);"><i class="zmdi zmdi-more"></i></a>
			</div>
			<div id="mobile_only_nav" class="mobile-only-nav pull-right">
				<ul class="nav navbar-right top-nav pull-right">
					<li>
						<a href="<?php echo base_url('logintamu'); ?>" target="_blank" style="line-height:65px;">
							<i class="fa fa-qrcode"></i> Guest Check-in URL
						</a>
					</li>
					<li class="dropdown auth-drp">
						<a href="#" class="dropdown-toggle pr-0" data-toggle="dropdown"><?php echo $this->session->userdata('nama'); ?> <img src="<?php echo base_url('assets/dist/img/default-avatar.svg'); ?>" alt="user_auth" class="user-auth-img img-circle" style="background:#e0e4ea;" /><span class="user-online-status"></span></a>
						<ul class="dropdown-menu user-auth-dropdown" data-dropdown-in="flipInX" data-dropdown-out="flipOutX">
							<li>
								<a href="<?php echo base_url('login/logout'); ?>"><i class="zmdi zmdi-power"></i><span>Log Out</span></a>
							</li>
						</ul>
					</li>
				</ul>
			</div>
		</nav>
		<!-- /Top Menu Items -->

		<!-- Main Content -->
		<div class="page-wrapper" style="margin-left: 0px;">
			<div class="container pt-25">

				<!-- Row -->
				<div class="row">
					<div class="col-lg-9 col-md-9 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view panel-refresh">
							<div class="refresh-container">
								<div class="la-anim-1"></div>
							</div>
							<div class="panel-heading">
								<div class="row">
									<span class="weight-500 font-20 txt-primary ml-25"><i class="fa fa-users"></i> Guest List</span>
									<button data-toggle="modal" data-target="#form-tambah" class="btn btn-primary btn-sm pull-right" 
										id="btn-tambah" style="padding-right: 8px;padding-left: 8px; margin-right: 10px;">Add Guest</button>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div class="panel-body">
									<div class="table-wrap">
										<div class="table-responsive">
											<table id="tabel_tamu" class="table table-hover display pb-30">
												<thead>
													<tr>
														<th>ID</th>
														<th>Photo</th>
														<th>Name</th>
														<th>Gender</th>
														<th>Address</th>
														<th>Time</th>
														<th>Attendance</th>
														<th>Action</th>
													</tr>
												</thead>
												<tfoot>
													<tr>
														<th>ID</th>
														<th>Photo</th>
														<th>Name</th>
														<th>Gender</th>
														<th>Address</th>
														<th>Time</th>
														<th>Attendance</th>
														<th>Action</th>
													</tr>
												</tfoot>
												<tbody id="tampil_data">
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view">
							<div class="panel-heading">
								<span class="weight-500 font-20 block text-center txt-primary">Total Guest</span>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div class="panel-body">
									<div id="jum_tamu">
									</div>
									<div id="jum_keseluruhan">

									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- /Row -->
			</div>

		</div>
		<!-- /Main Content -->

	</div>
	<!-- /#wrapper -->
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

	<!-- JavaScript -->

	<!-- jQuery -->
	<script src="./assets/vendors/bower_components/jquery/dist/jquery.min.js"></script>

	<!-- Bootstrap Core JavaScript -->
	<script src="./assets/vendors/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
	<script src="./assets/vendors/bower_components/bootstrap-validator/dist/validator.min.js"></script>

	<!-- Data table JavaScript -->
	<script src="./assets/vendors/bower_components/datatables/media/js/jquery.dataTables.min.js"></script>

	<!-- Init JavaScript -->
	<script src="./assets/dist/js/init.js"></script>

	<!-- Slimscroll JavaScript -->
	<script src="./assets/dist/js/jquery.slimscroll.js"></script>

	<!-- Owl JavaScript -->
	<script src="./assets/vendors/bower_components/owl.carousel/dist/owl.carousel.min.js"></script>

	<!-- Switchery JavaScript -->
	<script src="./assets/vendors/bower_components/switchery/dist/switchery.min.js"></script>

	<!-- Sweet-Alert  -->
	<script src="./assets/vendors/bower_components/sweetalert/dist/sweetalert.min.js"></script>

	<!-- Fancy Dropdown JS -->
	<script src="./assets/dist/js/dropdown-bootstrap-extended.js"></script>

	<!-- QR Code Scanner  -->
	<script src="./assets/vendors/bower_components/qrcode/qrcodelib.js"></script>
	<script src="./assets/vendors/bower_components/qrcode/webcodecamjquery.js"></script>
	<script>
		var id = 0;

		$(document).ready(function () {

			tampil_tamu()
			jumlah_tamu()
			date();

			$('#tabel_tamu').DataTable({
				"language": {
					"decimal": "",
					"emptyTable": "Data Not Available",
					"info": "Show _START_ - _END_ of _TOTAL_ Data",
					"infoEmpty": "Showing 0 to 0 of 0 entries",
					"infoFiltered": "(filter dari _MAX_ total data)",
					"infoPostFix": "",
					"thousands": ",",
					"lengthMenu": "Tampilkan _MENU_ Data",
					"loadingRecords": "Loading...",
					"processing": "Proses...",
					"search": "Find:",
					"zeroRecords": "Data Not Available",
					"paginate": {
						"first": "First",
						"last": "Last",
						"next": "Continue",
						"previous": "Back"
					},
					"aria": {
						"sortAscending": ": activate to sort column ascending",
						"sortDescending": ": activate to sort column descending"
					}
				}
			});

			function tampil_tamu() {
				$.ajax({
					type: 'ajax',
					url: '<?php echo base_url('beranda/tampil_tamu'); ?>',
					async: false,
					dataType: 'json',
					success: function (data) {
						var html = '';
						var no = 1;
						for (i = 0; i < data.length; i++) {
							var fotoSrc = data[i].foto ? data[i].foto : './assets/dist/img/default-avatar.svg';
							var foto = '<img src="' + fotoSrc + '" alt="foto" style="width:50px;height:50px;object-fit:cover;border-radius:50%;background:#e0e4ea;" onerror="this.onerror=null;this.src=\'./assets/dist/img/default-avatar.svg\';" />';
							var hadir = data[i].kehadiran
								? '<span class="label label-success">Hadir<br/><small>' + data[i].kehadiran + '</small></span>'
								: '<span class="label label-default">Belum hadir</span>';
							var uname = data[i].username || '';
							html += '<tr id="' + data[i].id_tamu + '">' +
								'<td>' + no + '</td>' +
								'<td>' + foto + '</td>' +
								'<td>' + data[i].nama + '</td>' +
								'<td>' + data[i].jenis_kelamin + '</td>' +
								'<td>' + data[i].alamat + '</td>' +
								'<td>' + data[i].waktu + '</td>' +
								'<td>' + hadir + '</td>' +
								'<td>' +
								'<button class="btn btn-xs btn-primary" style="padding-left: 10px;padding-right: 10px;" data-toggle="modal" data-target="#form-edit" id="btn-edit" data-id="' + data[i].id_tamu + '" data-nama="' + data[i].nama + '" data-jk="' + data[i].jenis_kelamin + '" data-alamat="' + data[i].alamat + '" data-foto="' + (data[i].foto || '') + '" data-username="' + uname + '"> <i class="fa fa-pencil"></i></button> ' +
								'<button class="btn btn-xs btn-danger" style="padding-left: 10px;padding-right: 10px;" data-toggle="modal" data-target="#form-hapus" data-id="' + data[i].id_tamu + '"> <i class="fa fa-trash"></i> </button>' +
								'</td>' +
								'</tr>'
							no++;
						}
						$('#tampil_data').html(html);
					}

				});
			}

			function jumlah_tamu() {
				$.ajax({
					type: 'ajax',
					url: '<?php echo base_url('beranda/jumlah_tamu'); ?>',
					// async: false,
					dataType: 'json',
					success: function (data) {
						var html1 = '';
						var html2 = '';
						var jum = 0;
						for (i = 0; i < data.length; i++) {
							html1 += '<span class="pull-left inline-block capitalize-font txt-dark"> ' + data[i].wkt + '</span>' +
								'<span class="label label-success pull-right" style="font-size:14px;">' + data[i].jumlah + '</span>' +
								'<div class="clearfix"></div>' +
								'<hr class="light-grey-hr row mt-10 mb-10" />';
						}
						$('#jum_tamu').html(html1);
						for (u = 0; u < data.length; u++) {
							jum += parseInt(data[u].jumlah);
						}
						html2 += '<span class="pull-left inline-block capitalize-font txt-dark">Jumlah</span>' +
							'<span class="label label-primary pull-right" style="font-size:14px;">' + jum + '</span>' +
							'<div class="clearfix"></div>';
						$('#jum_keseluruhan').html(html2);

					}

				});
			}

			function date() {
				$.ajax({
					type: 'ajax',
					url: '<?php echo base_url('beranda/date'); ?>',
					async: false,
					dataType: 'json',
					success: function (data) {
						$('#waktu').val(data);
						$('#edit_waktu').val(data);
					}
				});
			}

			$('#form-edit').on('show.bs.modal', function (event) {
				var button = $(event.relatedTarget);
				var id = button.data('id');
				var nama = button.data('nama');
				var jk = button.data('jk');
				var alamat = button.data('alamat');
				var foto = button.data('foto');
				var uname = button.data('username') || '';
				$('#edit_idtamu').val(id);
				$('#edit_nama').val(nama);
				$('#edit_jeniskelamin').val(jk);
				$('#edit_alamat').val(alamat);
				$('#edit_username').val(uname);
				$('#edit_password').val('');
				$('#edit_foto').val('');
				if (foto) {
					$('#edit_foto_current').attr('src', foto).show();
				} else {
					$('#edit_foto_current').attr('src', '').hide();
				}
			})

			$('#input_foto').on('change', function (e) {
				var file = e.target.files[0];
				if (file) {
					var reader = new FileReader();
					reader.onload = function (ev) {
						$('#preview_foto').attr('src', ev.target.result).show();
					};
					reader.readAsDataURL(file);
				} else {
					$('#preview_foto').attr('src', '').hide();
				}
			});

			$('#edit_foto').on('change', function (e) {
				var file = e.target.files[0];
				if (file) {
					var reader = new FileReader();
					reader.onload = function (ev) {
						$('#edit_foto_current').attr('src', ev.target.result).show();
					};
					reader.readAsDataURL(file);
				}
			});

			$('#form-hapus').on('show.bs.modal', function (event) {
				var button = $(event.relatedTarget);
				var id = button.data('id');
				$('#hapus_idtamu').val(id);
			})

			$('#btn-simpan').click(function () {
				var formData = new FormData(document.getElementById('form-tambah-data'));
				$.ajax({
					url: 'beranda/simpan',
					type: 'POST',
					data: formData,
					processData: false,
					contentType: false,
					dataType: 'json',
					success: function (response) {
						if (response.status == 'sukses') {
							tampil_tamu();
							jumlah_tamu();
							swal({
								title: "Sukses",
								type: "success",
								text: "Data tamu berhasil disimpan",
								confirmButtonColor: "#469408"
							});
							$('#form-tambah').modal('hide');
						} else {
							swal({
								title: "Gagal",
								type: "error",
								text: response.error || "Data yang diinputkan harus valid"
							});
						}
					},
					error: function (xhr) {
						swal({
							title: "Error",
							type: "error",
							text: "Server error: " + xhr.status + ' ' + xhr.statusText
						});
					}
				})
			})

			$('#btn-tambah').click(function () {
				var arg = {
					resultFunction: function (result) {
						var array_tamu = result.code;
						console.log(array_tamu);
						$('#input_nama').val("asdads");
						// document.getElementById("input_nama").innerHTML = array_tamu[0];
						// document.getElementById("input_jeniskelamin").innerHTML = array_tamu[1];
						// document.getElementById("input_alamat").innerHTML = array_tamu[2];
						// document.getElementById("input_nominal").innerHTML = array_tamu[3];
						// document.getElementById("result_tamu").innerHTML = array_tamu;
					}
				};
				$("#scanner").WebCodeCamJQuery(arg).data().plugin_WebCodeCamJQuery.play();
			})

			$('#btn-hapus').click(function () {
				id = $('#hapus_idtamu').val();
				console.log(id);
				$.ajax({
					url: 'beranda/hapus/' + id, // URL tujuan
					dataType: 'json',
					beforeSend: function () {},
					success: function (response) { // Ketika proses pengiriman berhasil
						if (response.status == 'sukses') {
							// Tampilkan Tabel
							tampil_tamu()
							jumlah_tamu()
							// pesan sukses
							swal({
								title: "Sukses",
								type: "success",
								text: "Anda Telah Berhasil Menghapus Data Ini",
								confirmButtonColor: "#469408"
							});

							$('#form-hapus').modal('hide')
						} else {
							// Tampilkan Tabel
							tampil_tamu()
							jumlah_tamu()
							// pesan gagal
							swal({
								title: "Gagal",
								type: "error",
								text: "Data Ini Gagal Di Hapus",
								showConfirmButton: false,
								timer: 1500
							});

							$('#form-hapus').modal('hide')
						}
					}
				})
			})

			$("#btn-ubah").click(function () {
				id = $('#edit_idtamu').val();
				var formData = new FormData(document.getElementById('form-edit-data'));
				$.ajax({
					url: 'beranda/ubah/' + id,
					type: 'POST',
					data: formData,
					processData: false,
					contentType: false,
					dataType: 'json',
					success: function (response) {
						if (response.status == 'sukses') {
							tampil_tamu();
							jumlah_tamu();
							swal({
								title: "Sukses",
								type: "success",
								text: "Data tamu berhasil diubah",
								confirmButtonColor: "#469408"
							});
							$('#form-edit').modal('hide');
						} else {
							swal({
								title: "Gagal",
								type: "error",
								text: response.error || "Data yang diedit harus valid"
							});
						}
					},
					error: function (xhr) {
						swal({
							title: "Error",
							type: "error",
							text: "Server error: " + xhr.status + ' ' + xhr.statusText
						});
					}
				})
			});

			$('#form-tambah').on('hidden.bs.modal', function (e) {
				$('#form-tambah #nama, #form-tambah #alamat, #form-tambah #input_foto, #form-tambah #input_username, #form-tambah #input_password').val('');
				$('#preview_foto').attr('src', '').hide();
			})
		})

	</script>

</body>



</html>
