<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>WMIMC</title>
  <!-- Bootstrap CSS -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> 

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Lato&display=swap" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-light">
     <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>   
    <div class="collapse navbar-collapse nav-contents-div justifycontent-center" id="navbarNav">
     
      <ul class="navbar-nav nav-ul">
           
        <li class="nav-item active">
          <a class="nav-link" href="#"><b>HOME</b></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="wmimc-profile.html"><b>WMIMC PROFILE</b></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="member-profile.html"><b>MEMBER PROFILE</b></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="pdf/Certificate_231223_135228 (1).pdf" target="_blank"><b>MEMBER CERTIFICATE</b></a>
        </li>        
        <li class="nav-item">
          <a class="nav-link" href="contact.php"><b>CONTACT</b></a>
        </li>
        <li class="nav-item">
              <a href="get-membership.php" class="inbtn">
      <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      GET MEMBERSHIP
    </button>
    </a>  
        </li>
      </ul>
    
    </div>
              <a href="get-membership.php" class="outbtn">
      <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      GET MEMBERSHIP
    </button>
    </a>
  </nav>
<div class="container" style="padding-top:18px;">
         <?php

    if (isset($_GET['status']) && $_GET['status'] === 'success') {
        echo "<p>Your message has been sent successfully!</p>";
    
            } elseif (isset($_GET['status']) && $_GET['status'] === 'error') {
            echo "<p>Oops! Something went wrong. Please try again later.</p>";
        }
    ?>   
    <form method="post" action="membership-mail.php">
  <div class="row">
      <div class="col-md-6">
          <label>Member Name</label>
          <input type="text" class="form-control" name="member_name">
      </div>
      <div class="col-md-6">
          <label>Member Tel No</label>
          <input type="number" class="form-control" name="member_tel_no">
      </div>
        <div class="col-md-6">
          <label>Member Place & District</label>
          <input type="text" class="form-control" name="member_place_and_district">
      </div>
      <div class="col-md-6">
          <label>Member Places in India or Abroad</label>
          <input type="text" class="form-control" name="member_places_in_india_and_abroad">
      </div>
      <div class="col-md-12">
          <label>Full Name & Address Of Member
          </label>      
      <textarea class="form-control" rows="4" name="full_name_and_address_of_member"></textarea>
      </div>
        <div class="col-md-6">
          <label>Member Grand Father Full Name</label>
          <input type="text" class="form-control" name="member_grand_father_full_name">
      </div>
      <div class="col-md-6">
          <label>Age</label>
          <input type="number" class="form-control" name="member_grand_father_age">
      </div>    
              <div class="col-md-6">
          <label>Member Father Full Name</label>
          <input type="text" class="form-control" name="member_father_full_name">
      </div>
      <div class="col-md-6">
          <label>Age</label>
          <input type="number" class="form-control" name="member_father_age">
      </div> 
              <div class="col-md-6">
          <label>Member Mother Full Name</label>
          <input type="text" class="form-control" name="member_mother_full_name">
      </div>
      <div class="col-md-6">
          <label>Age</label>
          <input type="number" class="form-control" name="member_mother_age">
      </div> 
              <div class="col-md-4">
          <label>Member Wife Full Name</label>
          <input type="text" class="form-control" name="member_wife_full_name">
      </div>
      <div class="col-md-4">
          <label>Adhaar</label>
          <input type="number" class="form-control" name="member_wife_adhaar">
      </div>      
      <div class="col-md-4">
          <label>Age</label>
          <input type="number" class="form-control" name="member_wife_age">
      </div>    
                    <div class="col-md-4">
          <label>Member Wife Father Name</label>
          <input type="text" class="form-control" name="member_wife_father_name">
      </div>
      <div class="col-md-4">
          <label>Adhaar</label>
          <input type="number" class="form-control" name="member_wife_father_adhaar">
      </div>      
      <div class="col-md-4">
          <label>Age</label>
          <input type="number" class="form-control" name="member_wife_father_age">
      </div> 
                    <div class="col-md-4">
          <label>Member Children Name</label>
          <input type="text" class="form-control" name="member_children_name">
      </div>
      <div class="col-md-4">
          <label>Adhaar</label>
          <input type="number" class="form-control" name="member_children_adhaar">
      </div>      
      <div class="col-md-4">
          <label>Age</label>
          <input type="number" class="form-control" name="member_children_age">
      </div> 
     
            <div class="col-md-6">
                <br>
          <button type="submit" class="btn btn-primary">Submit</button>
      </div>
  </div>
  </form>
</div>
  <img src="images/footerimage.png" class="footer-img">

<div class="prefooter">
    <center>
    <img src="images/logowimic.png" width="209" height="153"><br>
    <p>At WIMIC, we stand at the forefront of medical education and healthcare,<br> offering a comprehensive range of amenities and cutting-edge autonomous<br> technology to our students.
<br>
Call Us: 999 530 1028 | 989 520 1028<br>
Email Us: wimic23@gmail.com </p>
</center>
</div>
    <footer class="footer">
    <div class="row">
        <div class="col-md-3" >
   Copyright © 2023 wmimc 
          
        </div>
         <div class="col-md-6">
            
        </div>
         <div class="col-md-3">
            
        </div>       
    </div>
  </footer>
  <!-- Bootstrap JS -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>