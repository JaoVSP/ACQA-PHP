CREATE TABLE reviews (
    id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    movie_id CHAR(36) NOT NULL,
    review VARCHAR(255),
    rating INT NOT NULL,
    user_id CHAR(36) NOT NULL,

    CONSTRAINT fkey_user_id FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)
