<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>GeradorDeCurriculo</title>
</head>

<body class="bg-dark text-white">

    <div class="container mt-5">

        <form action="processa.php" method="post" class="bg-black p-4 rounded">

            <h1 class="text-center mb-4">CVForge</h1>


              <div class="mb-3">
                <label for="nome" class="form-label">Nome:</label>
                <input type="text" id="nome" name="nome" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="idade" class="form-label">Idade:</label>
                <input type="number" id="idade" name="idade" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="cidade" class="form-label">Cidade:</label>
                <input type="text" id="cidade" name="cidade" class="form-control" required maxlength="100">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="seuemail@email.com">
            </div>

            <div class="mb-3">
                <label for="telefone" class="form-label">Telefone:</label>
                <input type="text" id="telefone" name="telefone" class="form-control" required maxlength="11" placeholder="(dd)9 xxxx-xxxx">
            </div>

            <div class="mb-3">
                <label for="sobremim" class="form-label">Sobre mim:</label>
                <textarea id="sobremim" name="sobremim" class="form-control" required maxlength="200" placeholder="Escreva brevemente sobre voce"></textarea>
            </div>

            <div class="mb-3">
                <label for="formacao" class="form-label">Formação:</label>

                <select name="formacao" id="formacao" class="form-select">

                    <option value="Historia">Historia</option>
                    <option value="Sociologia">Sociologia</option>
                    <option value="Letras">Letras</option>
                    <option value="Matematica">Matematica</option>

                </select>
            </div>

            <div class="mb-3">
                <label for="habilidades" class="form-label">Habilidades:</label>

                <textarea id="habilidades" name="habilidades" class="form-control" required maxlength="200" placeholder="Diga suas habilidades"></textarea>
            </div>

            <div class="mb-4">
                <label for="experiencia" class="form-label">Experiencia:</label>

                <textarea id="experiencia" name="experiencia" class="form-control" required maxlength="200" placeholder="Descreva suas experiencias"></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Gerar Curriculo
            </button>

        </form>

    </div>

</body>
</html>