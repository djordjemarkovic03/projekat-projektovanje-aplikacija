<?php

require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/../interfaces/CrudInterface.php";

class Review extends Database implements CrudInterface
{
    public function create($data)
    {
        $sql = "INSERT INTO reviews
                (user_id, product_id, rating, comment)
                VALUES
                (:user_id, :product_id, :rating, :comment)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':user_id' => $data['user_id'],
            ':product_id' => $data['product_id'],
            ':rating' => $data['rating'],
            ':comment' => $data['comment']
        ]);
    }

    public function read()
    {
        $sql = "SELECT * FROM reviews";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProducts()
{
    $sql = "SELECT * FROM products";

    $stmt = $this->conn->prepare($sql);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function update($id, $data)
    {

    }

    public function delete($id)
    {

    }
}