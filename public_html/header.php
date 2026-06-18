<!DOCTYPE HTML>
<html>
<head>
	<title>Wildlife a Animal Category Flat Bootstarp Responsive Website Template | Home :: Wildlife</title>
	<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
	<!-- jQuery (necessary JavaScript plugins) -->
	<script src="js/bootstrap.js"></script>
	<!-- Custom Theme files -->
	<link rel="stylesheet" href="css/lightbox.css">
	<link href="css/style.css" rel='stylesheet' type='text/css' />
	<!-- Custom Theme files -->
	<!--//theme-style-->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="keywords" content="Wildlife Responsive web template, Bootstrap Web Templates, Flat Web Templates, Andriod Compatible web template, 
	Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyErricsson, Motorola web design" />
	<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.js"></script>

</head>
<body>
	<!-- banner -->
	<div class="banner">
		<div class="header-top">
			<div class="container">
				<div class="logo">			
					<h1  style="padding-top: 0px;"><a href="index.php">WILDLIFE</a></h1>			
				</div> 
				<!-- <div class="details">				 
					<div class="locate">
						<img style="height:70px" src="images/logo1.jpg" alt=""/>
					</div>
				</div> -->
				<div class="clearfix"></div>
				</div>
			</div>
			<div class="header">
				<div class="container">
					<div class="top-menu" id="myDIV">
						<span class="menu"><img src="images/menu.png" alt=""></span>
						<ul class="nav1">
							<li class=" menu_btn"><a href="index.php">Home</a></li>
							<li class="menu_btn"><a href="about.php">About</a></li>
							<li class=" menu_btn dropdown"><a href="sanctuary.php" a href="javascript:void(0)" class="dropbtn">Sanctuary</a>
							<div class="dropdown-content">
							    	<a href="<?php echo "sanctuary.php?id=".base64url_encode('100')?>"> Mammals</a>
							    	<a href="<?php echo "sanctuary.php?id=".base64url_encode('102')?>">Birds</a>
							    	<a href="<?php echo "sanctuary.php?id=".base64url_encode('103')?>">Reptiles</a>
							    	<a href="<?php echo "sanctuary.php?id=".base64url_encode('104')?>">Aquatic</a>
							    	<a href="<?php echo "sanctuary.php?id=".base64url_encode('105')?>">Others</a>
							</div>
							</li>
							<li class="menu_btn"><a href="gallery.php">Gallery</a></li>
							<li class="menu_btn"><a href="news.php">News</a></li>
							<li class="menu_btn"><a href="contact.php">Contact</a></li>
						</ul>
					</div>
					<!-- script-for-menu -->
					<script>
						$( "span.menu" ).click(function() {
							$( "ul.nav1" ).slideToggle( 300, function() {
								 // Animation complete.
								});
						});
					</script>
					<!-- /script-for-menu -->

					
				</div>
			</div>
		</div>

			<?php

				function base64url_encode($str) {
				    return strtr(base64_encode($str), '+/', '-_');
				}

				function base64url_decode($base64url) {
				    return base64_decode(strtr($base64url, '-_', '+/'));
				}
			?>
			<style type="text/css">
					.dropdown-content {
				 	display: none;
				 	position: absolute;
				 	background-color: #3c300a;
				 	min-width: 130px;
				 	box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
				 	z-index: 1;
				}

				.dropdown-content a {
				 	color: black;
				 	padding: 12px 16px;
				 	text-decoration: none;
				 	display: block;
				 	text-align: left;
				}

				.dropdown-content a:hover {background-color: #f1f1f1;}

				.dropdown:hover .dropdown-content {
				 display: block;
				}
				.active, .menu_btn:hover {
				  background-color: #666;
				  color: white;
				}



			</style>

			<script>
				var header = document.getElementById("myDIV");
				var btns = header.getElementsByClassName("menu_btn");
				console.log(btns);
				for (var i = 0; i < btns.length; i++) {
				  btns[i].addEventListener("click", function() {
				  var current = document.getElementsByClassName("active");
				  current[0].className = current[0].className.replace(" active", "");
				  this.className += " active";
				  });
				}
			</script>