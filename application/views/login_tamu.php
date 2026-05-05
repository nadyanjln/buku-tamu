<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
	<title>Guest Check-in | My Guest</title>
	<link rel="shortcut icon" href="favicon.ico">
	<link rel="icon" href="favicon.ico" type="image/x-icon">
	<link href="<?php echo base_url(); ?>assets/vendors/bower_components/jasny-bootstrap/dist/css/jasny-bootstrap.min.css" rel="stylesheet" type="text/css"/>
	<link href="<?php echo base_url(); ?>assets/dist/css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
	<div class="wrapper pa-0">
		<header class="sp-header">
			<div class="sp-logo-wrap pull-left">
				<a href="<?php echo base_url(); ?>">
					<img class="brand-img mr-10" src="<?php echo base_url(); ?>assets/dist/img/logo.png" alt="brand"/>
					<span class="brand-text">My Guest</span>
				</a>
			</div>
			<div class="clearfix"></div>
		</header>

		<div class="page-wrapper pa-0 ma-0 auth-page">
			<div class="container-fluid">
				<div class="table-struct full-width full-height">
					<div class="table-cell vertical-align-middle auth-form-wrap">
						<div class="auth-form ml-auto mr-auto no-float">
							<div class="row">
								<div class="col-sm-12 col-xs-12">
									<div class="mb-30">
										<h3 class="text-center txt-dark mb-10">Guest Check-in</h3>
										<h6 class="text-center nonecase-font txt-grey">Login dengan username &amp; password tamu yang diberikan admin untuk menandai kehadiran Anda.</h6>
									</div>

									<?php
										$pesan = $this->input->get('pesan');
										if($pesan === 'gagal'){
											echo '<div class="alert alert-danger">Username atau password salah.</div>';
										} elseif($pesan === 'kosong'){
											echo '<div class="alert alert-warning">Username dan password wajib diisi.</div>';
										}
									?>

									<div class="form-wrap">
										<form action="<?php echo base_url('logintamu/aksi_login'); ?>" method="post">
											<div class="form-group">
												<label class="control-label mb-10" for="username">Username</label>
												<input type="text" class="form-control" required id="username" name="username" placeholder="Username Anda" autocomplete="username">
											</div>
											<div class="form-group">
												<label class="pull-left control-label mb-10" for="password">Password</label>
												<div class="clearfix"></div>
												<input type="password" class="form-control" required id="password" name="password" placeholder="Password Anda" autocomplete="current-password">
											</div>
											<div class="form-group text-center">
												<button type="submit" class="btn btn-primary btn-rounded">Check-in</button>
											</div>
											<div class="form-group text-center">
												<a href="<?php echo base_url('login'); ?>" class="text-muted" style="font-size:12px;">Login sebagai Admin &raquo;</a>
											</div>
										</form>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script src="<?php echo base_url(); ?>assets/vendors/bower_components/jquery/dist/jquery.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/vendors/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>
