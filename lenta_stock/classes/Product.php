<?php
class Product {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function readAll() {
        return mysqli_query($this->conn,
            "SELECT p.*, c.name AS category_name
             FROM products p
             JOIN categories c ON p.id_category = c.id_category
             ORDER BY p.name");
    }

    public function readOne($id) {
        $stmt = $this->conn->prepare(
            "SELECT p.*, c.name AS category_name
             FROM products p
             JOIN categories c ON p.id_category = c.id_category
             WHERE p.id_product = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($name, $article, $unit, $price, $min_stock, $id_category) {
        $stmt = $this->conn->prepare(
            "INSERT INTO products (name, article, unit, price, min_stock, id_category)
             VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdii", $name, $article, $unit, $price, $min_stock, $id_category);
        return $stmt->execute();
    }

    public function update($id, $name, $article, $unit, $price, $min_stock, $id_category) {
        $stmt = $this->conn->prepare(
            "UPDATE products
             SET name = ?, article = ?, unit = ?, price = ?, min_stock = ?, id_category = ?
             WHERE id_product = ?");
        $stmt->bind_param("sssdiii", $name, $article, $unit, $price, $min_stock, $id_category, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id_product = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>