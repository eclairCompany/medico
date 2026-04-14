<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="preconnect" href="https://fonts.googleapis.com"  crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.gstatic.com"  crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"  crossorigin="anonymous">
    
    <link rel="stylesheet" href="../public/css/user/user.css">
    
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
        <?php include_once("../component/header.php"); ?>

            <form action="" method="post" class="mt-5">
                <h1 class="text-center">Connection</h1>
                
                <p style="font-size: 24px; text-decoration:none;" class="mb-3">Vous avez un compte ?<a href="" class="text-decoration-none"> incrivez-vous</a></p>

                <div class="div-input d-flex flex-row justify-content-around align-items-center">
                   <i class="bi bi-envelope-fill fs-3"></i>
                   <input type="text" placeholder="Email" id="email" name="email" />
                </div>

                <div class="div-input d-flex flex-row justify-content-around align-items-center mt-3 mb-3">
                   <i class="bi bi-lock-fill fs-3"></i>
                   <input type="text" placeholder="Mot de pass" id="password" name="password" />
                </div>

                <p><a href="" style="font-size: 20px; text-decoration:none;">Mot de pass oublie ?</a></p>

                <input type="submit"  id="submit" name="submit" value="Envoyer" style="color:white; padding:10px; border-radius:5px; border:none; background-color:green; font-familly:lora, sans-serif; font-size:24px" />
            </form>
    </main>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>