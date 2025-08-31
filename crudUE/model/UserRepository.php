<?php
include_once("./model/ConDB.php");
// tarea Operaciones CRUD
Class UserRepository {
private $_con;
public function __construct( $_con){
    $con_db = new ConDB;
    $this->_con = $con_db->con;
}
public function registrarUsuario(string $correo,string $contrasena){
    $this->email = $correo;
    $this->password = $contrasena;
    $query = "INSERT INTO users VALUES('$this->email', '$this->password';)";
    echo $query;
    if(mysqli_query($this->_con,$query)){
        echo "Usuario registrado";
    }else{
        echo "Error al registrar usuario";
    }
}

public function todosUsuarios(){
    $query = "SELECT * FROM users";
    $resultado = mysqli_query($this->_con,$query);
    $data = array();
    while($row = mysqli_fetch_assoc($resultado)){
        $arr = array();
        $arr["correo"] = ($row["use_mail"]);
        $arr["contrasena"] = ($row["use_password"]);
        $data[] = $arr;
    }
    mysqli_free_result($resultado);
    mysqli_close($this->_con);
    return $data;
}
}
?>