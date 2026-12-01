<?php
class User {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function readAll() {
        return mysqli_query($this->conn,
            "SELECT id_user, login, full_name, role FROM users ORDER BY login");
    }

    public function readOne($id) {
        $stmt = $this->conn->prepare(
            "SELECT id_user, login, full_name, role FROM users WHERE id_user = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($login, $password, $full_name, $role) {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (login, password, full_name, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $login, $password, $full_name, $role);
        return $stmt->execute();
    }

    public function update($id, $login, $full_name, $role, $password = '') {
        if ($password !== '') {
            $stmt = $this->conn->prepare(
                "UPDATE users SET login = ?, full_name = ?, role = ?, password = ?
                 WHERE id_user = ?");
            $stmt->bind_param("ssssi", $login, $full_name, $role, $password, $id);
        } else {
            $stmt = $this->conn->prepare(
                "UPDATE users SET login = ?, full_name = ?, role = ? WHERE id_user = ?");
            $stmt->bind_param("sssi", $login, $full_name, $role, $id);
        }
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id_user = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>