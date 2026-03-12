<main class="auth">
    <h2 class="auth__heading"><?php echo $titulo; ?></h2>
    <p class="auth__texto">Olvide mi contraseña</p>

    <?php
        require_once __DIR__ . '/../templates/alertas.php';
    ?>

    <form method="POST"action="/olvide" class="formulario">
        <div class="formulario__campo">
            <label for="email" class="formulario__label">Email</label>
            <input type="email" class="formulario__input" placeholder="Tu email" id="email" name="email">
        </div>
        <input type="submit" class="formulario__submit" value="iniciar sesion">
    </form>

    <div class="acciones">
    <a class="acciones__enlace" href="/login">¿Ya tienes cuenta? iniciar sesion</a>
    <a class="acciones__enlace" href="/registro">¿Aun no tienes cuenta? Crea una</a>
    </div>
</main>