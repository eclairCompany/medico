<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="preconnect" href="https://fonts.googleapis.com"  crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.gstatic.com"  crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"  crossorigin="anonymous">
    
    <link rel="stylesheet" href="./public/css/index.css">
    
    <!-- #region -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous">

   
    <title>Document</title>
</head>
<style>
    form .div-box, label, input{
        display: block;
    }

    form input {
        margin: 8px 0px;
        width:100%;
    }

</style>
<body>
    <main>
        <!-- header --> 
        <?php include_once("./component/header.php"); ?>

        <!-- Section welcome --> 
        <section class="welcome pt-5">
            <div class="container">
                <div class="text-align-left pt-3 div-text">
                    <h1 class="title">Un accès aux soins<br />pour tous, partout,<br />même pour les cas rares.</h1>
                    <p>Plateforme de téléconsultation et <br />recherche de médicaments difficiles à trouver, en toute sécurité.</p>


                    
                    <div class="CTA w-100 d-flex flex-row justify-content-between align-items-center mt-3">
                        <button class="btn btn-primary text-light"><a href="">Prendre RDV</a></button>
                        <button class="btn btn-primary text-light" style="background-color:green"><a href="">Médicaments</a></button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Search --> 
        <div class="container">
           <form action="" method="post" class="w-100 p-1 pt-1 mt-3 d-flex flex-row justify-content-around align-items-center">
            <button type="submit" class="btn text-dark p-0 border-0">
                <i class="bi bi-search fw-bold"></i>
            </button>

              <input type="text" name="Search" id="Search" placeholder="Rechercher un médicament, une pathologie"/>
           </form>
        </div>

        <!-- Pharmacie en ligne -->
        <a href=""><section class="Pharmacie">
            
        </section></a>

        <!-- Teleconsulation --> 
        <div class="teleconsultation container mt-4">
            <h2 class="text-center mb-3" style="font-family:lora">Téléconsultation 24/7</h2>

           <div class="row d-flex flex-row justify-content-between align-items-center">
               <div class="col-6 col-lg-6 col-md-6">
                   <a href="">
                       <img src="./public/images/md_consultation.webp" alt="reservation" srcset="">
                       Choisissez votre medecin.
                   </a>
               </div>
               <div class="col-5 col-lg-6 col-md-6">
                    <a href="">
                       <img src="./public/images/patient.webp" alt="reservation" srcset="">
                       <span style="font-size:16px">Reservez votre creneau.</span>
                    </a>
               </div>
           </div>

           <!-- button CTA -->
           <!--<div class="d-flex justify-content-center mt-3">
              <button class="btn btn-primary text-light p-2" style="outline:none; border-radius:8px; font-family:lora; font-size: 18px;">Voir toutes les spécialités</button>
           </div>-->
        </div>


        <!-- Specialites -->
        <div class="Specialites container mt-5">
           <h2 class="mb-3">Trouver par spécialistés</h2>

           <div class="divSpecialites d-flex flex-row justify-content-around align-items-center flex-grow-1" style="overflow-x:auto; white-space:nowrap;">
               
                <div class="div-cardiologie">
                    <a href="">
                        <img src="./public/images/coeur.webp" alt="reservation" srcset=""><br />
                        <span style="font-size:18px" class="text-center">Cardiologie</span>
                    </a>
                </div>

                <div class="div-gynecologie">
                    <a href="">
                        <img src="./public/images/gynecologie.webp" alt="reservation" srcset=""><br />
                        <span style="font-size:18px" class="text-center">Gynécologie</span>
                    </a>
                </div>

                
                <div class="div-dermatologie">
                    <a href="">
                        <img src="./public/images/dermatologie.webp" alt="reservation" srcset=""><br />
                        <span style="font-size:18px" class="text-center">Dermatologie</span>
                    </a>
                </div>

                <div class="div-cancerologie">
                    <a href="">
                        <img src="./public/images/cancer.webp" alt="reservation" srcset=""><br />
                        <span style="font-size:18px" class="text-center">Cancérologie</span>
                    </a>
                </div>

                 <div class="div-neurologie">
                    <a href="">
                        <img src="./public/images/neurologie.webp" alt="reservation" srcset=""><br />
                        <span style="font-size:18px" class="text-center">Neurologie</span>
                    </a>
                </div>

                <div class="div-rare">
                    <a href="">
                        <img src="./public/images/rare.webp" alt="reservation" srcset=""><br />
                        <span style="font-size:18px" class="text-center">Maladies rares</span>
                    </a>
                </div>
           </div>
           
            <!-- button CTA -->
            <div class="d-flex justify-content-center mt-4">
                <button class="btn btn-primary text-light p-2" style="outline:none; border-radius:8px; font-family:lora; font-size: 18px;">Voir toutes les spécialités</button>
            </div>
        </div> 

        <!-- Temoignages -->
        <div class="temoignage mt-4">
            <div class="container">
                <h2 class="mt-2 mb-3">Témoignages</h2>
                
                <div class="carousel carousel-slide">
                   <div class="carousel-item active">
                      <div class="card">
                           <h2 class="text-center mt-2" style="font-family: lora, sans-serif;">~ Mme Rokia Cisse ~</h2>
                           <p>J'ai trouvé un traitement introuvable localement grâce à cette plateforme, <br />merci à ses développeurs !</p>
                      </div>
                   </div>

                   <div class="carousel-item">
                        <h2 class="text-center mt-2" style="font-family: lora, sans-serif;">~ Alassane Sogore ~</h2>
                        <p>Super plateforme, sérieuse et fiable. J'étais méfiant au début, mais j'ai trouvé un médecin très professionnel. Je recommande </p>
                   </div>
                </div>
            </div>
        </div>

        
        <?php 
           include_once("./component/footer.php");
        ?>
    </main>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>