<?php
if(isset($_POST['enviar'])){
    $id_cliente=$_POST['id_cliente'];
    $tipo_documento=$_POST['tipo_documento'];
    $nombres=$_POST['nombres'];
    $apellidos=$_POST['apellidos'];
    $direccion=$_POST['direccion'];
    $celular=$_POST['celular'];
    $email=$_POST['email'];
    $fecha_nacimiento=$_POST['fecha_nacimiento'];

    include("conexion.php");
    $con=conexion();
     $sql="INSERT INTO clientes (id_cliente, tipo_documento, nombres, apellidos, direccion, celular, email, fecha_nacimiento) VALUES( '$id_cliente','$tipo_documnto', '$nombres','$apellidos','$direccion','$celular','$email', '$fecha_nacimiento')";
     $resultado= mysqli_query($con,$sql);

     if($resultado){
        echo "La Información Ingresó correctamente a la Base de Datos";
        header("Location:clientescrud.php");
     }else{
        echo "La Información NO Ingresó  a la Base de Datos";
        header("Location:clientescrud.php");
     }
     
     
}



?>