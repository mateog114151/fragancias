<?php
    include("conexion.php");
    $con=conexion();

    $id_cliente=$_POST['id_cliente'];
    $tipo_documento=$_POST['tipo_documento'];
    $nombres=$_POST['nombres'];
    $apellidos=$_POST['apellidos'];
    $direccion=$_POST['direccion'];
    $celular=$_POST['celular'];
    $email=$_POST['email'];
    $fecha_nacimiento=$_POST['fecha_nacimiento'];

     
    $sql="UPDATE clientes SET id_cliente='$id_cliente',nombres='$nombres', apellidos='$apellidos', direccion='$direccion', celular='$celular', email='$email', fecha_nacimiento= '$fecha_nacimiento' WHERE id_cliente='$id_cliente'";
    
    $query=mysqli_query($con,$sql);

    if($query){
          Header("Location: clientescrud.php");
        }
    ?>