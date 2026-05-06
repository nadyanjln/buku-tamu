<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
	<title>Check-in Berhasil | My Guest</title>
	<link rel="shortcut icon" href="favicon.ico">
	<link rel="icon" href="favicon.ico" type="image/x-icon">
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
						<div class="auth-form ml-auto mr-auto no-float text-center" style="max-width:480px;">
							<?php
								$foto = !empty($tamu->foto) ? base_url($tamu->foto) : base_url('assets/dist/img/default-avatar.svg');
							?>
							<img src="<?php echo $foto; ?>" alt="foto" style="width:120px;height:120px;object-fit:cover;border-radius:50%;background:#e0e4ea;margin-bottom:20px;" onerror="this.onerror=null;this.src='<?php echo base_url('assets/dist/img/default-avatar.svg'); ?>';" />
							<h3 class="txt-dark mb-10">Halo, <?php echo htmlspecialchars($tamu->nama); ?>!</h3>
							<h5 class="txt-success mb-20"><i class="fa fa-check-circle"></i> Anda sudah berhasil check-in</h5>
							<?php
								$timestamp_raw = $tamu->kehadiran;
								$timestamp_tampil = '-';
								if (!empty($timestamp_raw)) {
									$parsed_time = strtotime($timestamp_raw);
									if ($parsed_time !== false) {
										$timestamp_tampil = date('d M Y, H:i:s', $parsed_time) . ' WIB';
									}
								}
							?>
							<p class="txt-grey">Waktu kehadiran tercatat:</p>
							<div style="display:inline-block;background:#E8F5E9;border:1px solid #A5D6A7;border-radius:10px;padding:10px 16px;">
								<p style="margin:0;font-size:22px;color:#1B5E20;font-weight:700;letter-spacing:0.4px;">
									<?php echo $timestamp_tampil; ?>
								</p>
							</div>
							<hr/>
							<a href="<?php echo base_url('logintamu/logout'); ?>" class="btn btn-primary btn-rounded">Logout</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
