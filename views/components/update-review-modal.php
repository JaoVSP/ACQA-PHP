<div id="update-review-modal" class="review-modal">
    <?php
    require_once "../controllers/review.controller.php";
    $reviewController = new ReviewController();
    $reviewController->updateReview();
    ?>

    <div class="modal-content">

        <button id="close-update-review-button" class='close-review-button' onclick='closeReviewModal("update-review-modal")'>
               <img src='../public/assets/close.svg' />
        </button>

        <form class="review-form" method="post">
            <input type='hidden' id='update-review-input' name='review_id' />
            <label>Nota:</label>
            <select name="rating">
                <?php for ($i = 0; $i <= 10; $i++) {
                    echo "<option value='$i'>$i</option>";
                } ?>
            </select>
            <textarea id='review-textarea' maxlength="255" name="review"></textarea>

            <button type="submit" name="update-review" class="review-submit">update</button>
        </form>
    </div>
</div>
