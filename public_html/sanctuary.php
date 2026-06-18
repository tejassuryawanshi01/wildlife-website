<?php 


 if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')   
         $url = "https://";   
    else  
         $url = "http://";   
    $url.= $_SERVER['HTTP_HOST'];   
    
    $url.= $_SERVER['REQUEST_URI'];    
  
    $filename=basename($url);

?>
	
<?php
include 'header.php';
	include 'project_sec_header.php';
if($filename=='sanctuary.php'){
	
	include 'mammals.php';
	include 'birds.php';
	include 'reptile.php';
	include 'aquatic.php';
	include 'others.php';
 	
}else{
	
	$pageid = base64url_decode($_REQUEST['id']); 
	if($pageid=='100'){
		include 'mammals.php';
	}elseif($pageid=='102'){
		include 'birds.php';
	}else if($pageid=='103'){
		include 'reptile.php';
	}else if($pageid=='104'){
		include 'aquatic.php';
	}else if($pageid=='105'){
		include 'others.php';
	}else{
		echo 'You are enter wrong url';
	}
	
}

include 'project_sec_footer.php';
include 'footer.php';
?>
	<!----> 
<script src="js/lightbox-plus-jquery.min.js"></script>
