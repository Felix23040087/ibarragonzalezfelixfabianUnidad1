<?php include 'includes/header.php'; ?>

<h2>Registro</h2>

<form action="procesarRegistro.php"
method="POST"
id="registroForm">

<label>Usuario</label><br>
<input type="text"
name="usuario"
required
minlength="5">

<br><br>

<label>Correo</label><br>
<input type="email"
name="correo"
required>

<br><br>

<label>Contraseña</label><br>
<input type="password"
name="password"
required
minlength="8">

<br><br>

<label>¿Cuánto es 4 + 5?</label><br>
<input type="number"
name="captcha"
required>

<br><br>

<button type="submit">
Registrar
</button>

</form>

<script src="js/validaciones.js"></script>

<?php include 'includes/footer.php'; ?>