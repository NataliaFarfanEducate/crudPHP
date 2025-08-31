<?php
require_once('./util/config.php');
class ConDB{
    //Propiedad
    public $con = null;
    //Constructor
    public function __construct(){
        try{
            $this->con = mysqli_connect(DB_HOST,DB_USER, DB_PASSWORD, DB_NAME);
            if(mysqli_connect_error()){
                echo "error de conexion". mysqli_connect_error();
            }else{
                echo "Conectado: *****";
            }

        }catch(Exception $e){
        var_dump($e);
        echo "error en conexion". mysqli_connect_error();
    }
    }

}

?>