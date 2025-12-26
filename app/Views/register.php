<!DOCTYPE html>
<html>
<head>
    <title>Form Register</title>
</head>
<body>

<h2>Register Akun Baru</h2>

<?php if (session()->getFlashdata('error')) : ?>
    <p style="color:red;"><?= session()->getFlashdata('error'); ?></p>
<?php endif; ?>

<?php if (session()->getFlashdata('success')) : ?>
    <p style="color:green;"><?= session()->getFlashdata('success'); ?></p>
<?php endif; ?>

<form method="post" action="/register/save">
    <input type="text" name="username" placeholder="Username"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>

    <button type="submit">Register</button>
</form>

<br>
<a href="/auth">Sudah punya akun? Login</a>

</body>
</html>
