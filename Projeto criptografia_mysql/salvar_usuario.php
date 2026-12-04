<?php
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome  = $_POST["nome"];
    $senha = $_POST["senha"];

    $sql = "INSERT INTO usuario (nome, senha)
            VALUES ('$nome', AES_ENCRYPT('$senha', 'prof'))";

    $resultado = $conexao->exec($sql);

    // ABRE O HTML ANTES DA MENSAGEM
    echo "<html><body style='background:#000; color:#fff; font-family:Arial; padding:40px;'>";

    if ($resultado !== false) {
        echo "<h2 style='text-align:center;'>✔ Os dados foram enviados com sucesso!</h2>";
    } else {
        echo "<h2 style='color:red; text-align:center;'>Erro ao cadastrar.</h2>";
    }

    echo "<p style='text-align:center; margin-top:20px;'>
            <a href='cadastro_usuario.html' style='color:#0af;'>Voltar ao formulário</a>
          </p>";

    echo "</body></html>";
}
?>
