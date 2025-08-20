<?php
require_once "db.php";

try {
    $stmt = $pdo->query("SELECT version()");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "PostgreSQL version: " . $row['version'];
} catch (PDOException $e) {
    echo "Query failed: " . $e->getMessage();
}
?>
