<?php
class Warehouse {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function readAll() {
        return mysqli_query($this->conn, "SELECT * FROM warehouses ORDER BY name");
    }

    public function readOne($id) {
        $stmt = $this->conn->prepare("SELECT * FROM warehouses WHERE id_warehouse = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($name, $address, $storage_type) {
        $stmt = $this->conn->prepare("INSERT INTO warehouses (name, address, storage_type) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $address, $storage_type);
        return $stmt->execute();
    }

    public function update($id, $name, $address, $storage_type) {
        $stmt = $this->conn->prepare("UPDATE warehouses SET name = ?, address = ?, storage_type = ? WHERE id_warehouse = ?");
        $stmt->bind_param("sssi", $name, $address, $storage_type, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM warehouses WHERE id_warehouse = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>