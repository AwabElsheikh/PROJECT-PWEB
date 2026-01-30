    <style type="text/css">
      #home .jumbotron{
        background-image: url(<?= base_url("assets/images/cafenya.jpeg") ?>);
        background-size: cover;
        background-attachment: fixed;
        height: 580px;
        position: relative;
        z-index: 1;
      }
      #home .jumbotron .container{
        position: relative;
        z-index: 3;
      }
      #home .jumbotron::after{
        content:'';
        display: block;
        width: 100%;
        height: 100%;
        background-image: linear-gradient(to bottom, rgba(0,0,0,.5), rgba(0,0,0,0));
        position: absolute;
        bottom: 0;
        z-index: 2;
      }
      #favorit{
        background-image: url(<?=base_url('assets/images/2.jpg')?>);
        background-size: cover;
        padding-bottom: 90px;
      }
    </style>






    <!-- Juslap -->
      <div id="home">
        <div class="jumbotron jumbotron-fluid mb-0">
          <div class="container">
            <div id="text">
              <h1>JUSLAP</h1>
<p>Jus lah pokoknya</p>
              <p class="lead">This is a modified jumbotron that occupies the entire horizontal space of its parent.</p>
            </div>
          </div>
        </div>
      </div>
    <!-- END Juslap -->


    <!-- ABOUT -->
<div id="about">
  <div class="container">
    <div class="row">
      <div class="col">
        <div class="text-center title">
          <h2>About Us</h2>
          <hr>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-4">
        <p>
          <div class="" style="height: 350px; display: flex; align-items: center; justify-content: center;">
            <img src="<?=base_url('assets/images/juslapLogo.jpeg')?>" alt="Juslap Logo" style="max-width: 150%; max-height: 150%; object-fit: contain;">
          </div>
        </p>
      </div>
      <div class="col-lg-8">
        <div class="text-justify">
          JUSLAP adalah representasi dari kesegaran kreatif yang dibungkus dengan estetika modern. 
          Bentuk gelas berlapis warna melambangkan harmoni perpaduan berbagai buah pilihan yang 
          menyatu menjadi satu rasa istimewa. Penggunaan palet warna pastel yang cerah mencerminkan 
          karakter yang fresh, ceria, dan penuh energi, sementara tipografi yang santai menegaskan 
          posisi JUSLAP sebagai brand yang ramah dan dekat dengan gaya hidup anak muda. Secara 
          keseluruhan, logo ini membawa pesan bahwa hidup sehat bisa dinikmati dengan cara yang seru, 
          fleksibel, dan penuh warna karena bagi kami, yang penting "Jus Ajalah Pokoknya!"
        </div>
      </div>
    </div>
  </div>
</div>
<!-- END ABOUT -->

    <!-- Quality -->
      <div id="quality" class="bg-light mt-0 " >
        <div class="container">
          <div class="row">
            <div class="col"> 
              <div class="text-center title"> 
                <h2>KENAPA HARUS JUSLAP ?!</h2>
                <hr>
              </div>
            </div>
          </div>
            <div class="row justify-content-sm-center">
              <div class="col-lg-4">
                <img class="rounded-circle mx-auto d-block bg-secondary" src="<?=base_url('assets/images/buahaha.jpeg')?>" alt="Buah Segar" width="140" height="140">
                <h2 class="text-center">Buah Segar</h2>
                <p class="text-dark">Kami menggunakan buah segar pilihan berkualitas tinggi yang diproses setiap hari agar rasa, aroma, dan nutrisinya tetap terjaga. Tanpa bahan pengawet dan tanpa rasa buatan, setiap minuman dibuat dengan cita rasa alami yang segar, ringan, dan menyehatkan. Setiap tegukan memberi sensasi fresh yang bikin nagih dan cocok dinikmati kapan saja.</p>
        </div>
      </div>
    <!-- END QUALITY -->

    
    <!-- TESTiMONI -->
      <div id="favorit" >
        <div class="container">
          <div class="row">
            <div class="col">
              <div class="text-center text title">
                <h2>✮⋆Best Sellers✮⋆˙</h2>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col">
              <div class="card-group">
                <div class="card">
                  <img class="card-img-top" src="<?=base_url('assets/images/jussstroberi.jpeg')?>" alt="Jus Stroberi">
                </div>
                <div class="card">
                  <img class="card-img-top" src="<?=base_url('assets/images/download.jpg')?>" alt="Jus Download">
                </div>
                <div class="card">
                  <img class="card-img-top" src="<?=base_url('assets/images/jussalpukat.jpeg')?>" alt="Jus Alpukat" >
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col">
              <div class="card-group">
                <div class="card">
                  <img class="card-img-top" src="<?=base_url('assets/images/manggabuah.jpg')?>" alt="Mangga Buah">
                </div>
                <div class="card">
                  <img class="card-img-top" src="<?=base_url('assets/images/manggajus.jpeg')?>" alt="Mangga Jus">
                </div>
                <div class="card">
                  <img class="card-img-top" src="<?=base_url('assets/images/alpukatajalah.jpg')?>" alt="Alpukat Ajalah" >
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    <!-- END TESTIMONI -->




    <!-- FOUNDER -->
      <div id="founder">
        <div class="container">
          <div class="row">
            <div class="col ">
              <div class="">
                <img src="<?=base_url('assets/images/bertiga.png')?>" alt="Founders" class="rounded-circle img-thumbnail mx-auto d-block">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col">
              <div class="text-center founder">
                ACKC
              </div>
              <div class="text-center font-italic">
                "Awab Chelsia Kania Chika<br>
                KAMI OWNER YANG ADUHAY"
              </div>
            </div>
          </div>
        </div>
      </div>
    <!-- END FOUNDER -->