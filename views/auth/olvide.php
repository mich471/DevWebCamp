<main class="auth">
    <h2 class="auth__heading"><?php echo $titulo; ?></h2>
    <p class="auth__texto">Recupera tu acceso a DevWebcamp</p>

    <?php
        include_once __DIR__ . "/../templates/alertas.php";
    ?>

    <form action="/olvide" class="formulario" method="POST">
        <div class="formulario__campo">
            <label for="email" class="formulario__label">Email</label>
            <input 
            type="email"
            class="formulario__input"
            placeholder="Tu Email"
            id="email"
            name="email"
            >
        </div>
        

        <input type="submit" class="formulario__submit" value="Enviar las Instruciones">
    </form>

    <div class="acciones">
            <a href="/login" class="acciones__enlace">¿Ya tienes cuenta? Iniciar Sesion</a>
            <a href="/registro" class="acciones__enlace">¿Aun no tines una cuenta? Obtener una</a>

        </div>
</main>