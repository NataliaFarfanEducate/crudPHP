<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud</title>
</head>
<body>
    <?php
    //include_once("model/ConDB.php");
    //Instanciacion de objeto
    //$data_base = new ConDB();
    //var_dump($data_base->con);
        include ("entitys/User.php");
        include_once("model/UserRepository.php");

        $usuario = new User();
        $datos = $usuario->todosUsuarios();
        foreach($datos as $d){?>
        <p>
            <?php 
            print($d["correo"]. " " .$d['contrasena']);
            ?>
            </p>
        <?php
    }?>

</body>
</html>