<?php 
session_start();

?>

<!DOCTYPE html>
<html>
<head>


	<style>


		img{
			height:195px ;
			width: 316px;
			padding: 20px;
			padding-bottom: 0px;
			
		}

     html body{
     background-color: #B1B1B1;
}
header{
     background-color: #B1B1B1;
}

nav.navbar{
     background-color: #4C5A65;
     height: 130px;
}









p{
 font-size: 20px;
}

    


	
	.main-content{
			display: flex;
		}

		.main-content .box{
			flex-basis: 50%;
			padding: 10px 20px;
		}

		.main-content .box img{
			width: 160px;
			height: auto;
			position: absolute;
			top: 50%;
			left: 10%;
			transform: translate(-50%, -50%);
			border: 0px solid black;
			border-radius: 5px;
		}

		.box h2{
			font-size: 1.800rem;
			font-weight: 600;
			text-transform: uppercase;
		}

		.box .content{
			margin: 20px 0 0 0;
		}


		.right .content p{
			text-align: justify;
			font-size: 16px;
		}

		.right .content .social{
			margin: 20px 0 0 0;
		}

		

		
		
	
		html{
			background-color: #B1B1B1;
		}

		.sub-menu-1{
			background-color:#B1B1B1 ;
		}




</style>

	<title>Home</title>
	
	<script src="https://kit.fontawesome.com/a076d05399.js"></script>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

</head>
<body>

	<header class="header">
	<nav class="navbar navbar-style">
		<div class="container">
			<div class="navbar-header">
			<a href="index.php"><img class="logo" src="Pictures/RecoTyre2.png" style="width: 250px; height: 80px; "></a>
	</nav>


<div class="w3-sidebar w3-bar-block" style="width:15%; height:100%; background-color:#4C5A65; color: white;">
  

<!-- START OF THE TIRE QUALITY TESTER  -->
<form acton="Search.php" method="POST" class="sideform" style="background-color: #4C5A65;">
  <center><h3>Test Quality</h3></center>
  <br>
 


<center><h3>Tyre Type</h3></center>
<center>
	<select name="TyreType"  style="color:black;">
		<option value=" ">Select</option>
  		<option value="0">Tube</option>
  		<option value="1">Tubeless</option>
  </select>

</center>

<center><h3>Load Index</h3></center>
<center><input type="text" name="LoadIndex" style="color:black;"></center>
<br>


<center><h3>Tyre Size</h3></center>

<center>
Width<br><input type="text" name="Width" style="color:black;">
<br>
Aspect Ratio<br><input type="text" name="Ratio" style="color:black;" >
<br>
Rim Diameter<br><input type="text" name="Diameter" style="color:black;" >
<br>

</center>
<br>

<center><h3>Speed Rating</h3></center>
<center>
	<select name="TyreType"  style="color:black;">
		<option value="">Select</option>
  		<option value="0">H</option>
  		<option value="1">M</option>
  		<option value="2">Q</option>
  		<option value="3">R</option>
  		<option value="4">S</option>
  		<option value="5">T</option>
  		<option value="6">V</option>
  		<option value="7">W</option>
  		<option value="8">Y</option>
  		
  </select>

</center>
<br>

<center><h3>Road Type</h3></center>
<center>
	<select name="TyreType"  style="color:black;">
		<option value="">Select</option>
  		<option value="0">Commercial</option>
  		<option value="1">Offroad</option>
  		
  		
  </select>

</center>
<br>


<center>
	<input type="submit" value="Test" name="Filter" style="color:red; width: 150px;">
</center>

	<br>

<center>
<input type="reset" value="Clear" style="color:red; width: 150px;">
</center>



</form>

<!-- END OF FORM  -->



<!-- OUTPUT  -->
</div>

<div style="margin-left:20%">
________OUTPUT__________
</div>

<!-- END OF OUTPUT  -->



<!-- RECOMMENDATION  -->
<div style="margin-left:20%;">
________RECOMMENDATION__________
</div>

<!-- END OF RECOMMENDATION -->


















  




</body>
</html>