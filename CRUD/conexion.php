<?php
function conexion(){
//se definen las variables de conexion de la BD
$dbhost="localhost";
$dbuser="root";
$dbpass="";
$dbname="lociones";

//función de conexión a la BD
$con=mysqli_connect($dbhost, $dbuser, $dbpass);

//función de selección de la BD
mysqli_select_db($con, $dbname);

    if(mysqli_connect_errno()){
        echo "Error al conectarse a la BD " .$dbname;
    }else{
        echo "";
    }
//retornar o devolver el resultado de la conexión
return $con;
}

?>