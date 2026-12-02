<?php
	session_start();
	include "../connection.php";
	include "components/role_session.php";

	function headScript(){
		$headScript=file_get_contents("headScript.html");
		return $headScript;
	}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="">
		<meta name="author" content="">
		<link rel="icon" href="../img/icon.png">
		<link rel="shortcut icon" href="../img/icon.png" />
		<title>Data Sudah Dicek | PISS</title>
		<?php echo headScript(); ?>

		<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
		<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
		<!--[if lt IE 9]>
			<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
			<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
		<![endif]-->
		<script src="../js/jquery.min.js"></script>
		<script>
			/* hide all elements & show preloader*/
			document.documentElement.className += 'js';

			/* display variabel */
			var alertLoadProcess = "<span class='alert alert-danger' onclick='clearNotif()'><i class='fa fa-spinner fa-spin'></i> Loading...</span>";
		</script>
	</head>
<body>
    <div id="wrapper">
	<?php include 'components/sidebar.php'; ?>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
					<br /><br><br><br>
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <i class="fa fa-check-square-o fa-fw"></i> Data Sudah Dicek
                        </div>
                        <div class="panel-body">
							<div class="row" style="overflow-x: auto;">
								<div class="col-md-12">
										<table id="weighingView" class="table table-striped table-bordered table-hover" width="100%" style="font-size:12px;">
											<thead>
												<tr>
													<th rowspan="2" style="text-align:center;">NO</th>
													<th rowspan="2" style="text-align:center;">NO NOTA</th>
													<th rowspan="2" style="text-align:center;">NOPOL</th>
													<th rowspan="2" style="text-align:left;">PEDAGANG</th>
													<th rowspan="2" style="text-align:center;">MASUK</th>
													<th rowspan="2" style="text-align:center;">KELUAR</th>
													<th rowspan="2" style="text-align:center;">NON KOMODITI</th>
													<th rowspan="2" style="text-align:center;">RAFAKSI</th>
													<th rowspan="2" style="text-align:center;">NETTO</th>
													<th rowspan="2" style="text-align:center;">STATUS</th>
													<th rowspan="2" style="text-align:center;">STATUS MITRA</th>
													<th rowspan="2" style="text-align:center;">JAM &amp; TGL MASUK</th>
													<th colspan="3" style="text-align:center;">STATUS PRINT</th>
													<th rowspan="2" style="text-align:center;">AKSI</th>
												</tr>
												<tr>
													<th style="text-align:center;">TIMBANG</th>
													<th style="text-align:center;">CEK</th>
													<th style="text-align:center;">TAGIHAN</th>
												</tr>
											</thead>
											<tbody></tbody>
										</table>
								</div>
							</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	<!-- Modal Password -->
	<div class="modal fade" id="modalPassword" tabindex="-1" role="dialog" aria-labelledby="basicModal" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><img src='../assets/image/Delete.png' width='25' height='25'/></button>
					<h4 id="header_password">Ganti Password</h4>
				</div>
				<div class="modal-body">
					<div id="data_password" style="margin-bottom: 0px;">
						<div class="alert alert-info" onclick="clearNotif()"><h3><i class="fa fa-spinner fa-spin"></i> Loading...</h3></div>
					</div>
					<input type="hidden" id="value_id" />
				</div>
				<div class="modal-footer">
				</div>
			</div>
		</div>
	</div>
	<script>
		$(document).ready(function(){
			$('#weighingView').DataTable({
				processing: true,
				serverSide: true,
				ajax: 'improve_check.php',
				pageLength: 25,
				lengthMenu: [[25, 50, 100], [25, 50, 100]],
				order: [[0, 'desc']],
				autoWidth: false,
				deferRender: true,
				stateSave: true,
				columnDefs: [
					{ targets: [0,1,2,4,5,6,7,8,9,10,11,12,13,14,15], className: 'text-center' }
				]
			});
			setTimeout('$("html").removeClass("js")',100);
			
			//Modal Password
			$('#modalPassword').on('shown.bs.modal', function (e) {
				$("#notifArea").html(alertLoadProcess);
				$("#data_password").load("password.php",function(){clearNotif();});
			})
		});
		function clearNotif(){$("#notifArea").html("");}
    </script>
    <!-- jQuery -->
    <script src="../js/jquery.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/plugins/metisMenu/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../js/sb-admin-2.js"></script>
	<script src="../dataTables/jquery.dataTables.js"></script>
	<script src="../dataTables/dataTables.bootstrap.js"></script>
	<!-- Sweet Alert -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.5/dist/sweetalert2.all.min.js"></script>
	<?php
		// Menampilkan SweetAlert jika session success ada dan bernilai true
		if (isset($_SESSION['success'])) {
			$title = $_SESSION['title'];
			$message = $_SESSION['message'];
			$icon = $_SESSION['success'] ? 'success' : 'error';
			echo "<script>
				Swal.fire({
					title: '$title',
					text: '$message',
					icon: '$icon'
				});
			</script>";
			unset($_SESSION['success']);
			unset($_SESSION['message']);
		}
	?>
</body>
</html>