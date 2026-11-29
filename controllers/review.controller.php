<?php

require_once "../models/factory.model.php";

class ReviewController
{
    private $userId;

    private $reviewModel;

    public function __construct()
    {
        $this->reviewModel = ModelsFactory::create("review_model");
        $this->userId = $_COOKIE["ACQA_cookie"];
    }

    public function getReviews()
    {
        if ($_GET["page"] === "reviews") {
            $reviews = $this->reviewModel->read($this->userId);
            return $reviews;
        }
    }

    public function createReview()
    {
        if (isset($_POST["create-review"])) {
            $review = htmlspecialchars($_POST["review"]);
            $rating = htmlspecialchars($_POST["rating"]);
            $movieId = htmlspecialchars($_POST["movie_id"]);

            $this->reviewModel->create(
                $review,
                $rating,
                $movieId,
                $this->userId,
            );
            header("Location: reviews.php?page=reviews");
            exit();
        }
    }

    public function deleteReview()
    {
        if (isset($_POST["delete-review"])) {
            $reviewId = htmlspecialchars($_POST["review_id"]);
            $this->reviewModel->delete($reviewId);

            header("Location: reviews.php?page=reviews");
            exit();
        }
    }

    public function updateReview()
    {
        if (isset($_POST["update-review"])) {
            $reviewId = htmlspecialchars($_POST["review_id"]);
            $review = htmlspecialchars($_POST["review"]);
            $rating = htmlspecialchars($_POST["rating"]);

            $this->reviewModel->update($reviewId, $review, $rating);

            header("Location: reviews.php?page=reviews");
            exit();
        }
    }
}

?>
