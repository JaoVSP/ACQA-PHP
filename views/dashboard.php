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

        <title>Dashboard</title>
        <link rel="stylesheet" href="style.css" />
    </head>

    <body>
        <?php include "./components/header.php"; ?>
        <main class="dashboard-content">
            <section>
                <article class="user-tasks-list">
                    <h1>Tarefas do usuário</h1>
                    <ul>
                        <li>Criar Review</li>
                        <li>Listar reviews feitas pelo usuário</li>
                        <li>Atualizar review</li>
                        <li>Deletar review</li>
                    </ul>
                </article>
            </section>
        </main>
    </body>
</html>
