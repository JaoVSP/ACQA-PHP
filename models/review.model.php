<?php

require_once "database.php";

class ReviewModel
{
    private $conn;

    public function __construct()
    {
        $this->conn = new DatabaseSingleton()::getInstance()->getConnection();
    }

    public function create($review, $rating, $movieId, $userId)
    {
        try {
            $sql =
                "INSERT INTO reviews (review, rating, movie_id, user_id ) VALUES (:review, :rating, :movie_id, :user_id)";
            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                ":review" => $review,
                ":rating" => $rating,
                ":movie_id" => $movieId,
                ":user_id" => $userId,
            ]);
        } catch (PDOException $error) {
            die($error->getMessage());
        }
    }

    public function read($user_id)
    {
        try {
            $sql = "SELECT * FROM reviews WHERE user_id = '$user_id'";
            $result = $this->conn->query($sql);
            return $result->fetchAll();
        } catch (PDOException $error) {
            die($error->getMessage());
        }
    }

    public function update($reviewId, $review, $rating)
    {
        try {
            $sql = "UPDATE reviews SET review = '$review', rating = $rating WHERE id = '$reviewId'";
            $this->conn->query($sql);
        } catch (PDOException $error) {
            die($error->getMessage());
        }
    }
    public function delete($reviewId)
    {
        try {
            $sql = "DELETE FROM reviews WHERE id = '$reviewId'";
            $this->conn->query($sql);
        } catch (PDOException $error) {
            die($error->getMessage());
        }
    }
}

?>
