<?php
if(isset($_POST['enviar'])){
    $id_proveedor=$_POST['id_proveedor'];
    $tipo_documento=$_POST['tipo_documento'];
    $nombres=$_POST['nombres'];
    $apellidos=$_POST['apellidos'];
    $direccion=$_POST['direccion'];
    $celular=$_POST['celular'];
    $email=$_POST['email'];

    include("conexion.php");
    $con=conexion();
     $sql="INSERT INTO proveedores (id_proveedor, tipo_documento, nombres, apellidos, direccion, celular, email ) VALUES( '$id_proveedor', '$tipo_documnto', '$nombres','$apellidos','$direccion','$celular','$email')";
     $resultado= mysqli_query($con,$sql);

     if($resultado){
        echo "La Información Ingresó correctamente a la Base de Datos";
        header("Location:proveedorescrud.php");
     }else{
        echo "La Información NO Ingresó  a la Base de Datos";
        header("Location:proveedorescrud.php");
     }
     
     
}



?>