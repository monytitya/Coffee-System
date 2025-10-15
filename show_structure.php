// Test php
<?php
$host = "localhost";
$username = "root";
$password = ""; // Replace with your real MySQL root password
$database = "invoicemgsys";
$port = 3307;

$conn = new mysqli($host, $username, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get all tables
$tables = $conn->query("SHOW TABLES");

if ($tables->num_rows > 0) {
    while ($row = $tables->fetch_array()) {
        $tableName = $row[0];
        echo "📄 Table: <strong>$tableName</strong><br>";

        // Get columns and primary keys
        $columns = $conn->query("SHOW COLUMNS FROM `$tableName`");
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Name</th><th>Type</th><th>Collation</th><th>Attributes</th><th>Null</th><th>Key</th><th>Extra</th></tr>";
        while ($col = $columns->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$col['Field']}</td>";
            echo "<td>{$col['Type']}</td>";
            echo "<td>" . ($col['Collation'] ?? '-') . "</td>";
            echo "<td>-</td>";
            echo "<td>{$col['Null']}</td>";
            echo "<td>{$col['Key']}</td>";
            echo "<td>{$col['Extra']}</td>";
            echo "</tr>";
        }
        echo "</table><br><br>";
    }
} else {
    echo "No tables found in the database.";
}

$conn->close();
