<?php
class Receipt {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function readAll() {
        return mysqli_query($this->conn,
            "SELECT r.*, p.name AS product_name, s.name AS supplier_name,
                    w.name AS warehouse_name, u.full_name AS user_name
             FROM receipts r
             JOIN products p   ON r.id_product   = p.id_product
             JOIN suppliers s  ON r.id_supplier  = s.id_supplier
             JOIN warehouses w ON r.id_warehouse = w.id_warehouse
             JOIN users u      ON r.id_user      = u.id_user
             ORDER BY r.receipt_date DESC, r.id_receipt DESC");
    }

    public function readOne($id) {
        $stmt = $this->conn->prepare(
            "SELECT r.*, p.name AS product_name, s.name AS supplier_name,
                    w.name AS warehouse_name, u.full_name AS user_name
             FROM receipts r
             JOIN products p   ON r.id_product   = p.id_product
             JOIN suppliers s  ON r.id_supplier  = s.id_supplier
             JOIN warehouses w ON r.id_warehouse = w.id_warehouse
             JOIN users u      ON r.id_user      = u.id_user
             WHERE r.id_receipt = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($doc_number, $receipt_date, $quantity, $purchase_price,
                           $id_product, $id_supplier, $id_warehouse, $id_user) {
        $stmt = $this->conn->prepare(
            "INSERT INTO receipts (doc_number, receipt_date, quantity, purchase_price,
                                   id_product, id_supplier, id_warehouse, id_user)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssidiiii", $doc_number, $receipt_date, $quantity, $purchase_price,
                          $id_product, $id_supplier, $id_warehouse, $id_user);
        return $stmt->execute();
    }

    public function update($id, $doc_number, $receipt_date, $quantity, $purchase_price,
                           $id_product, $id_supplier, $id_warehouse, $id_user) {
        $stmt = $this->conn->prepare(
            "UPDATE receipts
             SET doc_number = ?, receipt_date = ?, quantity = ?, purchase_price = ?,
                 id_product = ?, id_supplier = ?, id_warehouse = ?, id_user = ?
             WHERE id_receipt = ?");
        $stmt->bind_param("ssidiiiii", $doc_number, $receipt_date, $quantity, $purchase_price,
                          $id_product, $id_supplier, $id_warehouse, $id_user, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM receipts WHERE id_receipt = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>