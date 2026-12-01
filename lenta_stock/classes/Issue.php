<?php
class Issue {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function readAll() {
        return mysqli_query($this->conn,
            "SELECT i.*, p.name AS product_name, w.name AS warehouse_name,
                    u.full_name AS user_name
             FROM issues i
             JOIN products p   ON i.id_product   = p.id_product
             JOIN warehouses w ON i.id_warehouse = w.id_warehouse
             JOIN users u      ON i.id_user      = u.id_user
             ORDER BY i.issue_date DESC, i.id_issue DESC");
    }

    public function readOne($id) {
        $stmt = $this->conn->prepare(
            "SELECT i.*, p.name AS product_name, w.name AS warehouse_name,
                    u.full_name AS user_name
             FROM issues i
             JOIN products p   ON i.id_product   = p.id_product
             JOIN warehouses w ON i.id_warehouse = w.id_warehouse
             JOIN users u      ON i.id_user      = u.id_user
             WHERE i.id_issue = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($doc_number, $issue_date, $quantity, $reason,
                           $id_product, $id_warehouse, $id_user) {
        $stmt = $this->conn->prepare(
            "INSERT INTO issues (doc_number, issue_date, quantity, reason,
                                 id_product, id_warehouse, id_user)
             VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisiii", $doc_number, $issue_date, $quantity, $reason,
                          $id_product, $id_warehouse, $id_user);
        return $stmt->execute();
    }

    public function update($id, $doc_number, $issue_date, $quantity, $reason,
                           $id_product, $id_warehouse, $id_user) {
        $stmt = $this->conn->prepare(
            "UPDATE issues
             SET doc_number = ?, issue_date = ?, quantity = ?, reason = ?,
                 id_product = ?, id_warehouse = ?, id_user = ?
             WHERE id_issue = ?");
        $stmt->bind_param("ssisiiii", $doc_number, $issue_date, $quantity, $reason,
                          $id_product, $id_warehouse, $id_user, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM issues WHERE id_issue = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>