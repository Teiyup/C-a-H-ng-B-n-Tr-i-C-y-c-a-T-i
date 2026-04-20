<?php
// Kết nối database
try {
    $pdo = new PDO('mysql:host=localhost;dbname=banbuon;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>📋 Kiểm tra Schema Database</h2>";
    echo "<hr>";
    
    // Kiểm tra bảng vouchers
    echo "<h3>Bảng: vouchers</h3>";
    try {
        $result = $pdo->query("DESCRIBE vouchers")->fetchAll(PDO::FETCH_ASSOC);
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
        echo "<tr style='background: #4caf50; color: white;'>";
        echo "<th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th>";
        echo "</tr>";
        foreach ($result as $col) {
            echo "<tr>";
            echo "<td><strong>{$col['Field']}</strong></td>";
            echo "<td>{$col['Type']}</td>";
            echo "<td>{$col['Null']}</td>";
            echo "<td>{$col['Key']}</td>";
            echo "<td>{$col['Default']}</td>";
            echo "<td>{$col['Extra']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<p style='color: green; margin-top: 10px;'>✅ Bảng tồn tại</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Bảng không tồn tại: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
    
    // Kiểm tra bảng users
    echo "<h3>Bảng: users</h3>";
    try {
        $result = $pdo->query("DESCRIBE users")->fetchAll(PDO::FETCH_ASSOC);
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
        echo "<tr style='background: #2196f3; color: white;'>";
        echo "<th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th>";
        echo "</tr>";
        foreach ($result as $col) {
            echo "<tr>";
            echo "<td><strong>{$col['Field']}</strong></td>";
            echo "<td>{$col['Type']}</td>";
            echo "<td>{$col['Null']}</td>";
            echo "<td>{$col['Key']}</td>";
            echo "<td>{$col['Default']}</td>";
            echo "<td>{$col['Extra']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<p style='color: green; margin-top: 10px;'>✅ Bảng tồn tại</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Bảng không tồn tại: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
    
    // Kiểm tra bảng customers
    echo "<h3>Bảng: customers</h3>";
    try {
        $result = $pdo->query("DESCRIBE customers")->fetchAll(PDO::FETCH_ASSOC);
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
        echo "<tr style='background: #ff9800; color: white;'>";
        echo "<th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th>";
        echo "</tr>";
        foreach ($result as $col) {
            echo "<tr>";
            echo "<td><strong>{$col['Field']}</strong></td>";
            echo "<td>{$col['Type']}</td>";
            echo "<td>{$col['Null']}</td>";
            echo "<td>{$col['Key']}</td>";
            echo "<td>{$col['Default']}</td>";
            echo "<td>{$col['Extra']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<p style='color: green; margin-top: 10px;'>✅ Bảng tồn tại</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Bảng không tồn tại: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
    echo "<p><a href='setup_database.php' style='background: #4caf50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 3px;'>Chạy Setup Database</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'><strong>Lỗi kết nối:</strong> " . $e->getMessage() . "</p>";
}
?>
