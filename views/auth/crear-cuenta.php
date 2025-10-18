<h1 class="nombre-pagina">Crear Cuenta</h1>
<p class="descripcion-pagina">Llena el siguiente formulario para crear una cuenta</p>

<?php include_once __DIR__ . "/../templates/alertas.php"; ?>
<form action="/crear-cuenta" method="POST" class="formulario">

    <div class="campo">
        <label for="nombre">Nombre: </label>
        <input type="text"
            id="nombre"
            name="nombre"
            placeholder="Ej. Maria Anonieta"
            value="<?php echo s($usuario->nombre); ?>">

    </div>

    <div class="campo">
        <label for="nombre">Apellido: </label>
        <input type="text"
            id="apellido"
            name="apellido"
            placeholder="Ej. Perez"
            value="<?php echo s($usuario->apellido); ?>">
    </div>

    <div class="campo">
        <label for="telefono">Teléfono: </label>
        <input type="tel"
            id="telefono"
            name="telefono"
            placeholder="Ej. 1185643258"
            value="<?php echo s($usuario->telefono); ?>">
        >
    </div>

    <div class="campo">
        <label for="email">Email: </label>
        <input type="email"
            id="email"
            name="email"
            placeholder="Ej. mariaantonietaperez22@gmail.com"
            value="<?php echo s($usuario->email); ?>">
    </div>

    <div class="campo">
        <label for="password">Password: </label>
        <input type="password"
            id="password"
            name="password"
            placeholder="Crea un password">
    </div>
    <input type="submit" value="Crear Cuenta" class="boton">
</form>

<div class="acciones">
    <a href="/">¿Ya tienes una cuenta? Inicia Sesión </a>
    <a href="/olvide">¿Olvidaste tu password?</a>
</div>