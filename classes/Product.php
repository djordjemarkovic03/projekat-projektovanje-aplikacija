<?php

require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/../interfaces/CrudInterface.php";

class Product extends Database implements CrudInterface
{
    public function create($data)
    {
        $sql = "INSERT INTO products (name, description, category, image)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssss",
            $data['name'],
            $data['description'],
            $data['category'],
            $data['image']
        );

        return $stmt->execute();
    }

    public function read()
    {
        $sql = "SELECT * FROM products ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM products WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE products
                SET name = ?,
                    description = ?,
                    category = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "sssi",
            $data['name'],
            $data['description'],
            $data['category'],
            $id
        );

        return $stmt->execute();
    }

    public function delete($id)
    {
        $sql = "DELETE FROM products WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}