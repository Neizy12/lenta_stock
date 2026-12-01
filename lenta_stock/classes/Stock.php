<?php
class Stock {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getStock($id_product) {
        $stmt = $this->conn->prepare(
            "SELECT IFNULL((SELECT SUM(r.quantity) FROM receipts r
                            WHERE r.id_product = p.id_product), 0) -
                    IFNULL((SELECT SUM(i.quantity) FROM issues i
                            WHERE i.id_product = p.id_product), 0) AS stock
             FROM products p
             WHERE p.id_product = ?");
        $stmt->bind_param("i", $id_product);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        return (int)($res['stock'] ?? 0);
    }

    public function readStockAll() {
        return mysqli_query($this->conn,
            "SELECT p.id_product, p.name, p.unit, p.min_stock,
                    IFNULL((SELECT SUM(r.quantity) FROM receipts r
                            WHERE r.id_product = p.id_product), 0) AS arrived,
                    IFNULL((SELECT SUM(i.quantity) FROM issues i
                            WHERE i.id_product = p.id_product), 0) AS issued,
                    IFNULL((SELECT SUM(r.quantity) FROM receipts r
                            WHERE r.id_product = p.id_product), 0) -
                    IFNULL((SELECT SUM(i.quantity) FROM issues i
                            WHERE i.id_product = p.id_product), 0) AS stock
             FROM products p
             ORDER BY p.name");
    }

    public function readDeficit() {
        return mysqli_query($this->conn,
            "SELECT p.name, p.min_stock,
                    IFNULL((SELECT SUM(r.quantity) FROM receipts r
                            WHERE r.id_product = p.id_product), 0) -
                    IFNULL((SELECT SUM(i.quantity) FROM issues i
                            WHERE i.id_product = p.id_product), 0) AS stock
             FROM products p
             HAVING stock < p.min_stock
             ORDER BY stock");
    }

    public function readMovement($date_from, $date_to) {
        $stmt = $this->conn->prepare(
            "SELECT p.name AS product,
                    (SELECT IFNULL(SUM(r.quantity), 0) FROM receipts r
                      WHERE r.id_product = p.id_product
                        AND r.receipt_date BETWEEN ? AND ?) AS arrived,
                    (SELECT IFNULL(SUM(i.quantity), 0) FROM issues i
                      WHERE i.id_product = p.id_product
                        AND i.issue_date BETWEEN ? AND ?) AS issued
             FROM products p
             HAVING arrived > 0 OR issued > 0
             ORDER BY p.name");
        $stmt->bind_param("ssss", $date_from, $date_to, $date_from, $date_to);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>