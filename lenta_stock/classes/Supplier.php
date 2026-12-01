<?php
class Supplier {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function readAll() {
        return mysqli_query($this->conn, "SELECT * FROM suppliers ORDER BY name");
    }

    public function readOne($id) {
        $stmt = $this->conn->prepare("SELECT * FROM suppliers WHERE id_supplier = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($name, $inn, $phone, $address) {
        $stmt = $this->conn->prepare("INSERT INTO suppliers (name, inn, phone, address) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $inn, $phone, $address);
        return $stmt->execute();
    }

    public function update($id, $name, $inn, $phone, $address) {
        $stmt = $this->conn->prepare("UPDATE suppliers SET name = ?, inn = ?, phone = ?, address = ? WHERE id_supplier = ?");
        $stmt->bind_param("ssssi", $name, $inn, $phone, $address, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM suppliers WHERE id_supplier = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>