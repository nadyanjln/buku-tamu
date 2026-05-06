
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

			function formatAttendanceTime(datetimeString) {
				if (!datetimeString) {
					return '';
				}
				var isoCandidate = datetimeString.replace(' ', 'T');
				var dateObj = new Date(isoCandidate);
				if (isNaN(dateObj.getTime())) {
					return datetimeString;
				}
				var day = ('0' + dateObj.getDate()).slice(-2);
				var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
				var month = monthNames[dateObj.getMonth()];
				var year = dateObj.getFullYear();
				var hour = ('0' + dateObj.getHours()).slice(-2);
				var minute = ('0' + dateObj.getMinutes()).slice(-2);
				var second = ('0' + dateObj.getSeconds()).slice(-2);
				return day + ' ' + month + ' ' + year + ', ' + hour + ':' + minute + ':' + second + ' WIB';
			}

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
								? '<span class="label label-success" style="font-size:12px;line-height:1.5;padding:8px 10px;display:inline-block;">Hadir<br/><strong style="font-size:12px;">' + formatAttendanceTime(data[i].kehadiran) + '</strong></span>'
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

