<!DOCTYPE html>
<html>
<head>
    <title>Cadastro</title>
</head>
<body>

<h1>Criar Conta</h1>

<form action="/salvarCadastro" method="post">

    <input type="text" name="nome" placeholder="Nome">
    <br><br>

    <input type="email" name="email" placeholder="Email">
    <br><br>

    <input type="password" name="senha" placeholder="Senha">
    <br><br>

    <input type="password" name="confirmar_senha" placeholder="Confirmar senha">
    <br><br>

    <button type="submit">Cadastrar</button>

</form>
<br>
<a href="/login">Voltar login</a>

</body>
</html>