<?php
include("./includes/config.php");

// Set headers for Excel download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=contact_messages_" . date('Y-m-d_H-i-s') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Optional search filter
$search = isset($_POST['search']) ? trim($_POST['search']) : '';
$where = "";
if (!empty($search)) {
    $searchTerm = $conn->real_escape_string($search);
    $where = "WHERE name LIKE '%$searchTerm%' OR email LIKE '%$searchTerm%' OR subject LIKE '%$searchTerm%' OR message LIKE '%$searchTerm%'";
}

// Fetch data
$sql = "SELECT * FROM contact_messages $where ORDER BY id DESC";
$result = $conn->query($sql);

// Output table structure for Excel
echo "<table border='1'>";

// Header row (light blue style from sample)
echo "<tr style='background-color:#D6EAF8; font-weight:bold;'>
        <th style='padding:6px;'>ID</th>
        <th style='padding:6px;'>Name</th>
        <th style='padding:6px;'>Email</th>
        <th style='padding:6px;'>Subject</th>
        <th style='padding:6px;'>Message</th>
        <th style='padding:6px;'>Created At</th>
      </tr>";

if ($result && $result->num_rows > 0) {
    $rowIndex = 0;
    while ($row = $result->fetch_assoc()) {
        // Alternate row colors (zebra effect)
        $bgColor = ($rowIndex % 2 == 0) ? "#F8F9F9" : "#FFFFFF";
        echo "<tr style='background-color:$bgColor;'>
                <td style='padding:5px;'>{$row['id']}</td>
                <td style='padding:5px;'>" . htmlspecialchars($row['name']) . "</td>
                <td style='padding:5px;'>" . htmlspecialchars($row['email']) . "</td>
                <td style='padding:5px;'>" . htmlspecialchars($row['subject']) . "</td>
                <td style='padding:5px;'>" . htmlspecialchars($row['message']) . "</td>
                <td style='padding:5px; text-align:center;'>{$row['created_at']}</td>
              </tr>";
        $rowIndex++;
    }
} else {
    echo "<tr><td colspan='6' style='text-align:center; padding:8px;'>No data found</td></tr>";
}

echo "</table>";

$conn->close();
exit;
