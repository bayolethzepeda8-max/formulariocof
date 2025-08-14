<?php
 $servidor="localhost";
  $usuario="root";
   $clave="";
    $baseDeDatos="ejemplo";

    $enlace= mysqli_connect($servidor, $usuario, $clave, $baseDeDatos);

?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>formulario</title>
        <link rel="stylesheet" href="estilo.css">
    </head>
    <body>
      <header>
    <div class="header-container">
        <h1>Gracias por comprar en nuestra tienda</h1>

        <!-- Botón de menú (tres puntitos) -->
        <div class="menu-btn" onclick="document.querySelector('.menu').classList.toggle('active')">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <!-- Menú desplegable -->
        <nav class="menu">
            <a href="Tiendacafe.html">Volver a la tienda</a>
        </nav>
    </div>
</header>
<br/>
<br/>
<br/>
<br/>
          <form action="#" name="ejemplo" method="post">
            <h1> Formulario de compra </h1>
            <label for="nombre"> Ingrese su Nombre:</label>
            <input type="text" name="nombre" placeholder="nombre">
            <label for="nombre"> Ingrese su pedido:</label>
             <input type="text" name="pedido" placeholder="pedido">
             <label for="nombre"> Ingrese su costo:</label>
              <input type="text" name="costo" placeholder="costo">
              <label for="nombre"> Ingrese su Tarjeta de Pago:</label>
               <input type="text" name="tarjeta de pago" placeholder="tarjeta de pago">

            <input type="submit" name="pagar" >
            <input type="reset" >
    </body>

    <?php
      if(isset($_POST['pagar'])){

        $nombre=$_POST['nombre'];
        $pedido=$_POST['pedido'];
        $costo=$_POST['costo'];
        $tarjeta=$_POST['tarjeta de pago'];

        $insertarDatos="INSERT INTO datos VALUES('$nombre','$pedido','$costo','$tarjeta','')";
         
        $ejecutarInsertar=mysqli_query($enlace,$insertarDatos);

      }

   ?>

