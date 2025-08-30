<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="apple-mobile-web-app-capable" content="yes" /> 
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="mobile-web-app-capable" content="yes">
	<title>PANFILA LOGIPORT SYSTEM</title>

	<!-- Bootstrap CSS 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	-->
	<link href="<?= base_url('assets/bootstrap-5.0.2/css/bootstrap.css'); ?>" rel="stylesheet" >

    <!-- fontawesome -->
    <link href="<?= base_url('assets/fontawesome/css/fontawesome.css'); ?>" rel="stylesheet" >
    <link href="<?= base_url('assets/fontawesome/css/brands.css'); ?>" rel="stylesheet" >
    <link href="<?= base_url('assets/fontawesome/css/solid.css'); ?>" rel="stylesheet" >

    <!-- DataTable 
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.css">
	-->
	<link href="<?= base_url('assets/DataTables/datatables.css'); ?>" rel="stylesheet" >

	<link href="<?php echo base_url('HRS.ico');?>" rel="shortcut icon">

	<script type='text/javascript' charset='utf-8'>
    	// Hides mobile browser's address bar when page is done loading.
      window.addEventListener('load', function(e) {
        setTimeout(function() { window.scrollTo(0, 1); }, 1);
      }, false);
	</script>

</head>

<body>
	<div class="container-fluid">
		<!--	
		<img src="<?= base_url('HRS.ico');?>" alt="" width="30" height="24" class="d-inline-block align-text-top">
		<a class="navbar-brand" href="#">Gate Log</a>
		<div class="collapse navbar-collapse" id="navbarNavDarkDropdown">
			<ul class="navbar-nav">
				<li class="nav-item">
					<a class="nav-link" href="#">
						
					</a></li>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="<?php echo base_url('logout'); ?>">Logout</a></li>
				</li>
				
			</ul>
		</div>
		-->
		<header class="justify-content-between border-bottom">
			<div class ="row align-items-center py-1">	
				<div class="col-3 justify-content-start ">
					<a href="#" class="mb-3 mb-md-0 me-md-auto">
						<img src="<?= base_url('HRS.ico');?>" alt="" width="55" height="50" class="d-inline-block align-text-top">
					</a>
				</div>
				<div class="col-6 text-center">
					<h5>LOGIPORT</h5>
					<h6>Logistic Report</h6>
				</div>
				<div class="col-3 d-flex justify-content-end">
					<ul class="nav nav-pills">
						<li class="nav-item">
							&nbsp;
						</li>
						<li class="nav-item">
							<a href="#" class="nav-link active btn-sm" aria-current="page">
								<?php 
									$ses = session();
									echo $ses->get("user_name");
								?>
							</a>
						</li>
						<li class="nav-item">
							<a href="<?php echo base_url('logout'); ?>" class="nav-link">Logout</a>
						</li>
					</ul>
				</div>
			</div>
		</header>

	</div>
	
    
	<!-- Jquery dan Bootsrap JS -->
	<script src="https://code.jquery.com/jquery-3.7.1.js" 
	integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
	
	<!-- Jquery dan Bootsrap JS 
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.js"></script>
	-->
	<script src="<?= base_url('assets/bootstrap-5.0.2/js/bootstrap.bundle.js'); ?>"></script>
	<script src="<?= base_url('assets/DataTables/datatables.js'); ?>"></script>


    <div class="container-fluid mt-1">
		
		<?= $this->renderSection('content') ?>
    </div>

	<script>
		setTimeout(function(){
   		window.location.reload(1);
		}, 180000);
	</script>

	<div class="container-fluid">
		<footer class="d-flex flex-wrap justify-content-between align-items-center py-3 my-4 border-top">
			<div class="col-md-4 d-flex align-items-center">
				<span class="mb-3 mb-md-0 text-body-secondary">&copy; 2024 Panfila Indosari, PT</span>
			</div>
		</footer>
	</div>

	
</body>

</html>