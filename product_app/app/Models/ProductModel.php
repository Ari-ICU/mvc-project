<?php
class ProductModel {
    private $conn;
    private $table = "products";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readOne($id) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $price, $qty, $imageName) {
        
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (name, price, qty, img) VALUES (:name, :price, :qty, :image)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':qty', $qty);
        $stmt->bindParam(':image', $imageName);
        return $stmt->execute();
    }

    public function update($id, $name, $price, $qty, $imageName = null) {
        if ($imageName) {
            
            $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET name = :name, price = :price, qty = :qty, img = :image WHERE id = :id");
            $stmt->bindParam(':image', $imageName);
        } else {
            $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET name = :name, price = :price, qty = :qty WHERE id = :id");
        }
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':qty', $qty);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>