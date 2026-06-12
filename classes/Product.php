<?php

require_once __DIR__ . "/Database.php";
require_once __DIR__ . "/../interfaces/CrudInterface.php";

class Product extends Database implements CrudInterface
{
    public function create($data)
{
    $sql = "INSERT INTO products (name, description, category, image)
            VALUES (:name, :description, :category, :image)";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':name' => $data['name'],
        ':description' => $data['description'],
        ':category' => $data['category'],
        ':image' => $data['image']
    ]);
}

   public function read()
{
    $sql = "SELECT * FROM products ORDER BY id DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);

}

public function getById($id)
{
    $sql = "SELECT * FROM products WHERE id = :id";

    $stmt = $this->conn->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function update($id, $data)
{
    $sql = "UPDATE products
            SET name = :name,
                description = :description,
                category = :category
            WHERE id = :id";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':name' => $data['name'],
        ':description' => $data['description'],
        ':category' => $data['category'],
        ':id' => $id
    ]);
}

   public function delete($id)
{
    $sql = "DELETE FROM products WHERE id = :id";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':id' => $id
    ]);
}
}