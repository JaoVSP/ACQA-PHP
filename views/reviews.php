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

        <title>Reviews</title>
        <link rel="stylesheet" href="style.css" />

        <script src="./components/open-review-modal.js" defer></script>
        <script src="./components/close-review-modal.js" defer></script>
        <script src="./components/update-review.js" defer></script>
    </head>
    <body>
        <?php include "./components/header.php"; ?>
        <?php include "./components/create-review-modal.php"; ?>
        <?php include "./components/update-review-modal.php"; ?>
        <main class="reviews-content">
            <section>
                <article>
                    <h2>Escolha um filme e crie sua review:</h2>
                    <button class="create-review-button" onclick="openReviewModal('create-review-modal')">Criar review</button>
                    <h1>Suas reviews:</h1>
                    <div>
                        <?php include "./components/reviews.php"; ?>
                    </div>
                </article>
            </section>
        </main>
    </body>
</html>
