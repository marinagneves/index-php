<?php 
    $nome_usuario = "marina";
    $idade = 13;
?>
<?php
    $nome_usuario = "indefinido"
    ?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href = "style.css">
</head>

<body>
    <header>
        <img src="" alt ="">
        <span id = "nome_usuario" > <?php $nome_usuario ?></span>
        <imput type ="search" id = "pesquisa_usuario">
        <button id = "menu_usuario">X</button>
    </header>

    <div id="pai">
        <div id="filho">
            <form action="formulario.php" method ='post'>
                <input type = "text" name= "nome_usuario" placeholder = "insira um nome"><br>
                <input type = "password" name ="senha_usuario" placeholder = "digite sua senha"><br>
                <input type = "submit" value = "cadastrar">
            </form>
        </div>
    </div>
 

</body>
</html>