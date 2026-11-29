<!doctype html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Fontes -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900"
            rel="stylesheet"
        />

        <title>main</title>
        <link rel="stylesheet" href="style.css" />
        <?php require_once "../controllers/auth.controller.php"; ?>
    </head>

    <?php
    $auth = new AuthController();

    $auth->signUp();
    ?>

    <body id="body">
        <main class="auth-content">
            <form class="login" method="post">
                <label for="name">Nome</label>
                <input type="text" name="name" id="name" required />
                <label for="email">Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    pattern="^[\w.+-]+@[\w-]+\.[a-zA-Z]{2,}$"
                    required
                />
                <label for="password">Senha</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    required
                    minlength="6"
                    maxlength="35"
                />
                <button type="submit" name="signup" class="login-button">
                    Cadastrar
                </button>
            </form>
            <div class="form-link">
                <p>voltar para tela de login</p>
                <a href="./"> Clique aqui</a>
            </div>
        </main>
    </body>
</html>
