<div class="reviews-list">
    <?php
    require_once "../controllers/review.controller.php";
    $reviewController = new ReviewController();
    $reviews = $reviewController->getReviews();
    $reviewController->deleteReview();

    function getMovie($id)
    {
        $data = file_get_contents("../movies/movies.json");
        $movies = json_decode($data, true);
        $selectedMovie = ["poster" => "", "title" => "", "release_date" => ""];

        foreach ($movies["movies"] as $movie) {
            if ($movie["id"] === $id) {
                $selectedMovie = $movie;
                break;
            }
        }

        return $selectedMovie;
    }
    ?>
    <div>
        <ul>
            <?php foreach ($reviews as $review) {
                if ($review === false) {
                    echo "<h2>Você ainda não criou nenhuma review</h2>";
                    break;
                }

                $movieId = $review["movie_id"];
                echo "
                    <li>
                    <img src=' " .
                    getMovie($movieId)["poster"] .
                    "' class='movie-poster' />
                    <p> " .
                    getMovie($movieId)["title"] .
                    "</p>
                    <p> " .
                    getMovie($movieId)["release_date"] .
                    "</p>
                        <p>Nota: <span class='movie-rating'>$review[rating]</span></p>
                        <div class='review-box'>
                            <p>$review[review]</p>
                            <div class='review-options'>
                                <form method='post'>
                                    <input type='hidden' value='$review[id]' name='review_id' />
                                    <button type='submit' id='delete-review' name='delete-review'>
                                       <img src='../public/assets/delete.svg' />
                                    </button>
                                </form>
                                <div>
                                    <button class='update-review-button' value='$review[id]' onclick='openUpdateModal(this.value)'>
                                        <img src='../public/assets/edit.svg' />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </li>";
            } ?>

        </ul>

</div>
