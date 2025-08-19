<?php
include "../connect.php";
include "../auth.php"; 

// php update data in mysql database using PDO
$id=1;

$daftar = "SELECT * FROM  meja ";
$daftar_query = mysqli_query($koneksi,$daftar);
$detail = mysqli_fetch_array($daftar_query);
$kapasitas_per_meja = $detail["kapasitas_meja"];
$harga_meja='Rp ' . number_format($detail["harga"], 0, ",", ".");

if(isset($_POST['ubah'])){
   
     $harga = filter_input(INPUT_POST, 'harga', FILTER_SANITIZE_STRING);
     $kapasitas = filter_input(INPUT_POST, 'kapasitas', FILTER_SANITIZE_STRING);

    $sql = "UPDATE meja SET  harga=$harga, kapasitas_meja=$kapasitas WHERE id=$id";
    $query = mysqli_query($koneksi,$sql);
    if($query){
        header("Location: index_admin.php");
    }
}

?>


<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
   <link rel="icon" href="../assets/images/logosolcafe.jpeg">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Comforter&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Comforter&display=swap" rel="stylesheet">
    
    <title>Sol Cafe</title>

    <!-- Bootstrap core CSS -->
    <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="../assets/css/fontawesome.css">
    <link rel="stylesheet" href="../assets/css/stylee.css">
    <link rel="stylesheet" href="../assets/css/owl.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.1/jquery.validate.min.js"></script>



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
                <li class="nav-item">
                    <a class="nav-link active" href="index_admin.php">Beranda
                      <span class="sr-only">(current)</span>
                    </a>
                </li> 

                <li class="nav-item"><a class="nav-link " href="hidangan_admin.php">Menu</a></li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Pesanan</a>
                    
                    <div class="dropdown-menu">
                      <a class="dropdown-item" href="konfirmasi_pesanan.php">Konfirmasi Pesanan</a>
                      <a class="dropdown-item" href="daftar_pesanan.php">Daftar Pesanan</a>
                    </div>
                </li>

                <li class="nav-item"><a class="nav-link " href="contact_admin.php">Tentang</a></li>

                </li>
                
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




<div class="banner header-text">


    

    <div class="send-message">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>Ubah Pemesanan Meja</h2>
            </div>
          </div>
          <div class="col-md-8">
            <div class="contact-form">
              <form id="contact" action="" method="post">
                <div class="row">
                
                
                  

                  <div class="col-sm-12">
                    <fieldset>
                      <p class="text-left"> Harga Pemesanan Meja </p>
                      <input  value="<?= $detail['harga'] ?>"name="harga" type="number" class="form-control" id="date" placeholder="Jumlah Pengunjung" required="" min="1">
                    </fieldset>
                  </div>


                  
                  <div class="col-sm-12">
                    <fieldset>
                      <p class="text-left"> Pengunjung per meja </p>
                      <input  value="<?= $detail['kapasitas_meja'] ?>"name="kapasitas" type="number" class="form-control" id="date" placeholder="Jumlah Pengunjung" required="" min="1">
                    </fieldset>
                  </div>


                  



                
                
                  <div class="col-lg-12">
                    <fieldset>
                      <button type="submit" id="form-submit" class="filled-button" name="ubah">Ubah</button>
                    </fieldset>
                  </div>
                </div>
              </form>
            </div>
          </div>
        
          <div class="col-md-4">
            <img src="../assets/images/other-image-fullscren-1-1920x900.jpeg" width="100%" class="img-fluid" alt="">

          </div>
        </div>
      </div>
    </div>
         
    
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


  </body>

  <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>


    <!-- Additional Scripts -->
    <script src="../assets/js/custom.js"></script>
    <script src="../assets/js/owl.js"></script>

