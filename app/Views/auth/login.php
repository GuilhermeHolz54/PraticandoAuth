<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h1>Login</h1>

<?php if(session()->getFlashdata('error')): ?>
    <p><?= session()->getFlashdata('error') ?></p>
<?php endif; ?>

<form action="/autenticar" method="post">

    <input type="email" name="email" placeholder="Email">
    <br><br>

    <input type="password" name="senha" placeholder="Senha">
    <br><br>

    <button type="submit">Entrar</button>

</form>
<br>

<a href="/register">Criar conta</a>

</body>
</html>