<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"] ?? "";
    $idade = $_POST["idade"] ?? "";
    $cidade = $_POST["cidade"] ?? "";
    $email = $_POST["email"] ?? "";
    $telefone = $_POST["telefone"] ?? "";
    $sobre_mim = $_POST["sobremim"] ?? "";
    $formacao = $_POST["formacao"] ?? "";
    $habilidades = $_POST["habilidades"] ?? "";
    $experiencia = $_POST["experiencia"] ?? "";

} else {

    echo "Envie por um metodo valido";
    exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Curriculo</title>
</head>

<body class="bg-dark text-white">

    <div class="container mt-5">

        <div class="bg-black p-4 rounded">

            <h1 class="text-center"><?php echo " ". $nome;?></h1>

            <hr>

            <h3>Informações</h3>

            <p>Idade:<?php echo " ". $idade;?></p>
            <p>Cidade:<?php echo " ". $cidade;?></p>
            <p>Email:<?php echo " ". $email;?></p>
            <p>Telefone:<?php echo " ". $telefone;?></p>

            <hr>

            <h3>Sobre Mim</h3>

            <p><?php echo " ". $sobre_mim;?></p>

            <hr>

            <h3>Formação</h3>

            <p><?php echo " ". $formacao;?></p>

            <hr>

            <h3>Habilidades</h3>

            <p><?php echo " ". $habilidades;?></p>

            <hr>

            <h3>Experiência</h3>

            <p><?php echo " ". $experiencia;?></p>

        </div>

    </div>

</body>
</html>