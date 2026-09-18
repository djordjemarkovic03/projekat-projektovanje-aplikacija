<?php

require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/../interfaces/CrudInterface.php";

class Review extends Database implements CrudInterface
{
    public function create($data)
    {
        $sql = "INSERT INTO reviews
                (user_id, product_id, rating, comment)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "iiis",
            $data['user_id'],
            $data['product_id'],
            $data['rating'],
            $data['comment']
        );

        return $stmt->execute();
    }

    public function read()
    {
        $sql = "SELECT * FROM reviews";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getProducts()
    {
        $sql = "SELECT * FROM products";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllReviews()
    {
        $sql = "SELECT
                    reviews.*,
                    users.username,
                    products.name AS product_name
                FROM reviews
                INNER JOIN users ON reviews.user_id = users.id
                INNER JOIN products ON reviews.product_id = products.id
                ORDER BY reviews.created_at DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function update($id, $data)
    {
    }

    public function delete($id)
    {
    }
}