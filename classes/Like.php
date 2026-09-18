<?php

require_once __DIR__ . "/Database.php";

class Like extends Database
{
    public function addLike($userId, $reviewId)
    {
        $sql = "INSERT INTO likes (user_id, review_id)
                VALUES (?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ii",
            $userId,
            $reviewId
        );

        return $stmt->execute();
    }

    public function countLikes($reviewId)
    {
        $sql = "SELECT COUNT(*) as total
                FROM likes
                WHERE review_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "i",
            $reviewId
        );

        $stmt->execute();

        $result = $stmt->get_result();

        $row = $result->fetch_assoc();

        return $row['total'];
    }
}