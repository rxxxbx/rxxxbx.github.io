<?php require("register.class.php") ?>
<?php
   if(isset($_POST['submit'])){
      $user = new RegisterUser($_POST['username'], $_POST['password']);
   }
?>
<!DOCTYPE html>
<html>
    <body style="background: #161616;">
        <head>
            <link rel="stylesheet" href="estilos/trapstyle.css">
            <div>
                <div name="menucontainer" style="padding: 20px;">
                    <div class="menu">
<div class="sectorleft">
<a class="bottonshit " href="/index.html"><div style="display: flex; flex-direction: row; gap: 10px;"><img src="/iconos/collage.svg" class="imagesvg"><hl>Home</hl></div></a>
<a class="bottonshit "><div style="display: flex; flex-direction: row; gap: 10px;"><img src="/iconos/script.svg" class="imagesvg" ><hl>Scripts</hl></div></a>
<a class="bottonshit "><div style="display: flex; flex-direction: row; gap: 10px;"><img src="/iconos/cloud-upload.svg" class="imagesvg"><hl>Upload Script</hl></div></a>
<a class="bottonshit "><div style="display: flex; flex-direction: row; gap: 10px;"><img src="/iconos/chat-question.svg" class="imagesvg"><hl>Help</hl></div></a>
</div>
<div style="display: flex; flex-direction: row;"  class="sectorright">
    <a class="bottonshit "><div style="display: flex; flex-direction: row; gap: 10px;"><img src="/iconos/account.svg" class="imagesvg"><hl>My Account</hl></div></a>
<a class="bottonshit "><div style="display: flex; flex-direction: row; gap: 10px;"><img src="/iconos/login.svg" class="imagesvg"><hl>Login</hl></div></a>
<a class="bottonshit selected"><div style="display: flex; flex-direction: row; gap: 10px;"><img src="/iconos/pencil.svg" class="imagesvg"><hl>Register</hl></div></a>
</div>





                    </div>
                </div>
      
<div name="cotainer 2">
	 <div>
        

  <form action="" method="post" class="containertarget" enctype="multipart/form-data" autocomplete="off">
      <h2>Registrate</h2>
      <h4>Porfavor coloca tus datos</h4>
 
      <input type="text"  placeholder="Coloque su nombre"name="username">
 
      <input type="text" placeholder="Coloque su contraseña" name="password">
 
      <button class="bottonshit" type="submit" name="submit">Register</button>
 
      <p class="error"><?php echo @$user->error ?></p>
      <p class="success"><?php echo @$user->success ?></p>
   </form>

     </div>
</div>
            </div>
        </head>
    </body>
</html>