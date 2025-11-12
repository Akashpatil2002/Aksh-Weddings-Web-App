<?php
include('./includes/config.php');

// Get search filter (if any)
$search = isset($_POST['search']) ? trim($_POST['search']) : '';
$where = '';

if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $where = "WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR message LIKE '%$search%'";
}

// Fetch data from bookings table
$sql = "SELECT id, name, email, guests, message, created_at FROM bookings $where ORDER BY id DESC";
$result = $conn->query($sql);

// Set headers for Excel download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=bookings_data_" . date('Y-m-d_H-i-s') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Output table structure for Excel
echo "<table border='1'>";
echo "<tr style='background-color:#D6EAF8; font-weight:bold;'>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Guests</th>
        <th>Message</th>
        <th>Date & Time</th>
      </tr>";

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>" . htmlspecialchars($row['name']) . "</td>
                <td>" . htmlspecialchars($row['email']) . "</td>
                <td>" . htmlspecialchars($row['guests']) . "</td>
                <td>" . htmlspecialchars($row['message']) . "</td>
                <td>{$row['created_at']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='6' style='text-align:center;'>No data found</td></tr>";
}

echo "</table>";

$conn->close();
exit;
