<?php
 require_once("../auth.php");
 include "../connect.php";
 date_default_timezone_set("Asia/Jakarta");


?>



<!DOCTYPE html>
<html>

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="../assets/images/logosolcafe.jpeg">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>

    <title>Sol Cafe</title>

    <!-- Bootstrap core CSS -->
    <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="../assets/css/fontawesome.css">
    <link rel="stylesheet" href="../assets/css/stylee.css">
    <link rel="stylesheet" href="../assets/css/owl.css">
    <link rel="stylesheet" href="../assets/css/comment.css">


    <style>
        body{
          font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }

      </style>
  </head>

  <body>

    <!-- ***** Preloader Start ***** -->
    
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>  
    <!-- ***** Preloader End ***** -->

    <!-- Header -->
    <header class="">
      <nav class="navbar navbar-expand-lg">
        <div class="container">
          <a class="navbar-brand" href="index_admin.php"><h2><span style= color:#80C4E9>Sol</span><em><span style= color:#fff>Cafe</span>
</h2></a>


          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="index.php">Beranda
                      <span class="sr-only">(current)</span>
                    </a>
                </li> 
                



                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Pemesanan</a>
                    
                    <div class="dropdown-menu">
                      <a class="dropdown-item" href="pemesanan.php">Pemesanan Meja</a>
                      <a class="dropdown-item" href="daftar_pesanan.php">Daftar Antrian Pesanan</a>
                      <a class="dropdown-item" href="konfirmasi_pesanan.php">Konfirmasi Pesanan</a>
                    </div>
                </li>
                
                <li class="nav-item"><a class="nav-link" href="contact.php">Tentang </a></li>
                <li class="nav-item"><a class="nav-link" href="testimoni.php">Testimoni</a></li>
                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"> <?php echo  $_SESSION["user"]["name"] ?>
                <div class="dropdown-menu">
                      <p class="dropdown-item"><?php echo $_SESSION["user"]["email"] ?></p>
                      <a class="dropdown-item" href="../logout.php">Log Out</a>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <!-- Page Content -->
    <!-- Banner Starts Here -->
    <div class="banner header-text">
      <div class="owl-banner owl-carousel">
        <div class="banner-item-01">
          <div class="text-content">
            <h2 style="width:700px;margin:auto; box-shadow: 1px 2px 4px 5px;background-color:#80C4E9
;color:aliceblue;border-radius:10px">Selamat Datang</h2>
          </div>
        </div>
        <div class="banner-item-02">
        <div class="text-content">
            <h2 style="width:700px;margin:auto; box-shadow: 1px 2px 4px 5px;background-color:#80C4E9
;color:aliceblue">Selamat Datang</h2>
          </div>
        </div>
        <div class="banner-item-03">
        <div class="text-content">
            <h2 style="width:700px;margin:auto; box-shadow: 1px 2px 4px 5px;background-color:#80C4E9
;color:aliceblue">Selamat Datang</h2>
          </div>
        </div>
      </div>
    </div>
   
    
         


<br>
<br>
      <div class="services" >
      <div class="container" style=" box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
        <div class="row">
          <div class="col-md-12 ">   
            <div class="section-heading">
              <h2 style="color:black">Menu</h2>

              <a  class="btn btn-primary" href="pemesanan.php"style="color:#fff;padding:10px">Lakukan Pemesanan Meja <i class="fa fa-angle-right"></i></a>
            </div>
          </div>
 
  <div  id="data"></div>  


</div>
<script>
 $(document).ready(function(){
      load_data();
      function load_data(page){
           $.ajax({
                url:"../data.php",
                method:"POST",
                data:{page:page},
                success:function(data){
                     $('#data').html(data);
                }
           })
      }
      $(document).on('click', '.halaman', function(){
           var page = $(this).attr("id");
           load_data(page);
      });
 });
 </script>

      </div>
      </div>
</div>









    </div>
    </div>

<br>
<br>
<footer>
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="inner-content">
              <ul class="social-icons">
                  <li><a target="_blank" href="https://www.facebook.com/profile.php?id=100080413418704"><i class="fa fa-facebook"></i></a></li>
               <li><a target="_blank" href="https://wa.me/6285732944855"><i class="fa fa-whatsapp"></i></a></li>
                  <li><a target="_blank" href="https://www.instagram.com/solcafe.id?igsh=Z2lyOGl5MDY3b3M="><i class="fa fa-instagram"></i></a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </footer>

                    

    <!-- Bootstrap core JavaScript -->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>


    <!-- Additional Scripts -->
    <script src="../assets/js/custom.js"></script>
    <script src="../assets/js/owl.js"></script>
  </body>
</html>