<?php

require_once __DIR__ . "/Database.php";

class Like extends Database
{
    public function addLike($userId, $reviewId)
    {
        $sql = "INSERT INTO likes (user_id, review_id)
                VALUES (:user_id, :review_id)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId,
            ':review_id' => $reviewId
        ]);
    }

    public function countLikes($reviewId)
    {
        $sql = "SELECT COUNT(*) as total
                FROM likes
                WHERE review_id = :review_id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':review_id' => $reviewId
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['total'];
    }
}