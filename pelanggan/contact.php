
<?php
require_once("../auth.php");
require_once("../connect.php");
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
    <style>
         body{
          font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
                background-color:#28292a;
            }
            .containerr{
                margin:auto;
                width : 1000px;
                margin-bottom:100px;
            }
            .containerr h1{
                /* font-family:comforter; */
                font-size:bold;
                margin-top:200px; 
                color:#fff;
            }
            .containerr p{
                /* font-family:comforter; */
                font-size:bold;
                color:#fff;
                font-size:20px;
            }
            .containerr .row .col table{
              font-size:bold;
                color:#fff;
                font-size:10px;

            }
            .jam{
              margin-top:-150px
            }
            .jumbotron h1{
              border:2px solid white;
              border-bottom-width: 20px;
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
                <li class="nav-item ">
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
                
                <li class="nav-item"><a class="nav-link active" href="contact.php">Tentang </a></li>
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
    </div>
   
    <div class="jumbotron text-white jumbotron-image shadow" style="background-image: url(https://images.unsplash.com/photo-1552152974-19b9caf99137?fit=crop&w=1350&q=80);">
      <h1 class="text-center" style="margin-top:120px;">
        TENTANG
      </h1>
<hr> <hr>
      <div class="row">
          <div class="col">
            <div class="inner-content">
              <div class="row" >
                  <h4 style="font-size: 24px;color:white;margin:auto;">Profil Sol Cafe</h4> <hr style="border: 1px solid white;width:100%">
                  <p style="font-size: 20px;color:white;">
                    Sol Cafe adalah sebuah kafe yang hadir untuk menyajikan pengalaman bersantai yang hangat, ramah, dan penuh cita rasa. Berlokasi strategis, Sol Cafe menawarkan suasana nyaman dengan sentuhan desain modern dan hangat, membuatnya menjadi tempat yang sempurna untuk menikmati secangkir kopi, bekerja, atau berbagi cerita dengan orang tersayang.

                    Kami percaya bahwa kopi adalah seni yang dapat menyatukan semua orang. Oleh karena itu, setiap cangkir yang kami sajikan diracik dengan penuh cinta dan keahlian oleh barista profesional kami.
                    </p>

                    <p style="font-size: 20px;color:white;">Visi : <br>
                    Menjadi kafe pilihan utama yang menghadirkan kebahagiaan melalui kopi dan suasana yang menyenangkan<br>
                    Misi:<br>
                    Menyajikan produk berkualitas tinggi dengan bahan terbaik.<br>
                    Memberikan pelayanan ramah dan profesional kepada pelanggan. <br>
                    Menciptakan lingkungan yang nyaman untuk semua aktivitas, dari bersantai hingga bekerja.<br>
                    Mendukung komunitas lokal melalui kolaborasi dan keberlanjutan.<br>
                  </p>
                </div>
              </div>
            </div>
          </div>
    </div>
   
    <div class="containerr" style="margin-top:-100px">

            <div class="row">
              <div class="col">
                <h1>Alamat</h1>
                <p>Ruko Maggiore Square, Jalan Lausanne Boulevard No.50.</p>
                <p>Gading Serpong Sub-District</p>
                <p>Tangerang Regency</p>
                <p>Banten</p>
              </div>
            </div>
            <div class="jam">
            <h1 class="mb-3">Jam Operasional</h1>
              <table style="color:white" cellpadding="6">
                <tr>
                  <td>Senin</td>
                  <td>10:00 - 20.00</td>
                </tr>
                <tr>
                  <td>Selasa</td>
                  <td>10:00 - 20.00</td>
                </tr>
                <tr>
                  <td>Rabu</td>
                  <td>10:00 - 20.00</td>
                </tr>
                <tr>
                  <td>Kamis</td>
                  <td>10:00 - 20.00</td>
                </tr>
                <tr>
                  <td>Jumat</td>
                  <td>10:00 - 20.00</td>
                </tr>
                <tr>
                  <td>Sabtu</td>
                  <td>10:00 - 20.00</td>
                </tr>
                <tr>
                  <td>Minggu</td>
                  <td>10:00 - 20.00</td>
                </tr>
              </table>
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



    <!-- Bootstrap core JavaScript -->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>


    <!-- Additional Scripts -->
    <script src="../assets/js/custom.js"></script>
    <script src="../assets/js/owl.js"></script>
  </body>
</html>