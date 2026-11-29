<?php
require_once "review.model.php";
require_once "user.model.php";

class ModelsFactory
{
    public static function create($method)
    {
        return match ($method) {
            "review_model" => new ReviewModel(),
            "user_model" => new UserModel(),
        };
    }
}
?>
