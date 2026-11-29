<div id="create-review-modal" class="review-modal">
    <?php
    $data = file_get_contents("../movies/movies.json");
    $movies = json_decode($data, true);

    require_once "../controllers/review.controller.php";
    $reviewController = new ReviewController();
    $reviewController->createReview();
    ?>

    <div class="modal-content">

        <button id="close-create-review-button" class='close-review-button' onclick='closeReviewModal("create-review-modal")'>
               <img src='../public/assets/close.svg' />
        </button>

        <form class="review-form" method="post">
            <label>Escolha um filme: </label>
            <select name="movie_id">
                <?php foreach ($movies["movies"] as $movie) {
                    echo "<option value='$movie[id]'>$movie[title]</option>";
                } ?>

            </select>
            <label>Nota:</label>
            <select name="rating">
                <?php for ($i = 0; $i <= 10; $i++) {
                    echo "<option value='$i'>$i</option>";
                } ?>
            </select>
            <textarea maxlength="255" name="review"></textarea>

            <button type="submit" name="create-review" class="review-submit">criar</button>
        </form>
    </div>
</div>
