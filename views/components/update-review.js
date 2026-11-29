function openUpdateModal(value) {
  openReviewModal("update-review-modal");

  const reviewId = value;
  document.getElementById("update-review-input").value = reviewId;
}
