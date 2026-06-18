<?php include 'header.php';

if(isset($_REQUEST['submit'])){

$to = 'wildlifemlg@gmail.com';
$subject = "Contact Form Feedback";
$headers = "From:" .$_REQUEST['email']. "\r\n";
$headers .= "Content-type: text/html\r\n";

 $html ="<html><body><p>Hi Team,</p><p><strong>Name:</strong>".$_REQUEST['name']."</p><p><strong>Phone No:</strong>".$_REQUEST['phone']."</p>
 <p><strong>Message:</strong>".$_REQUEST['msg']."</p></p></body>
</html>";


$res = mail($to,$subject,$html,$headers);
if($res){ ?>
   <script>
   alert("Your form send successfully.....")
    window.location = "https://wildlifeaminals.000webhostapp.com/contact.php";
 </script>';
  
<?php

}

//print_r($_REQUEST);
}


?>
	<!----> 
	<div class="contact">
		<div class="container">
			<div class="contact-top">
				<h2>Contact</h2>
			</div>
			<div class="contact-bottom">
				<div class="contact-text">
					<div class="col-md-3 contact-right">
						<div class="address">
							<h5>Address</h5>
							<p>Bhaygaon Raod, Camp
								<span> Malegaon Dist Nashik</span>
							Maharashtra 423105</p>
						</div>
						<div class="address">
							<h5>Contact Info</h5>
							<p>
								<span>Email: wildlifemlg@gmail.com</span> </p>
								
							</div>
							<div class="clearfix"></div>
						</div>
						<div class="col-md-9">
							<form action="contact.php" method="post">
								<input type="text"  value="" id="name" name="name"  placeholder="Name"  required=""/>
								<input type="email" value="" id="email" name="email"  placeholder="Email"  required=""/>
								<input type="text" value="" id="phone" name="phone"  placeholder="Mobile No" required=""/>
								<br><br>
								<textarea  rows="8" cols="68" value="" name="msg" id="msg" placeholder="Message..."  required="" ></textarea>
								<div class="submit-btn">								
									<input type="submit" id="submit" name="submit" value="SUBMIT">							
								</div>
							</form>
						</div>						
						<div class="clearfix"></div>
					</div>
					<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d119534.29421609356!2d74.46687105307737!3d20.569807822602687!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bde99b980a72691%3A0x2670392bc1c3ce16!2sMalegaon%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1670082577285!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
					
				</div>
			</div>
		</div>	

<?php include'footer.php';?>
