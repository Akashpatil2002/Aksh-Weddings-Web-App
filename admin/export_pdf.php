<?php
include("./includes/config.php");
require_once('tcpdf/tcpdf.php'); // ensure TCPDF is installed

$search = isset($_POST['search']) ? trim($_POST['search']) : '';
$where = "";
if (!empty($search)) {
  $searchTerm = $conn->real_escape_string($search);
  $where = "WHERE name LIKE '%$searchTerm%' OR email LIKE '%$searchTerm%'";
}

$sql = "SELECT * FROM contact_messages $where ORDER BY id DESC";
$result = $conn->query($sql);

// $pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 10);

$html = '<h3>Contact Messages Report</h3>
<table border="1" cellpadding="4">
<tr style="font-weight:bold;">
<th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th>
</tr>';

while ($row = $result->fetch_assoc()) {
  $html .= '<tr>
  <td>'.$row['id'].'</td>
  <td>'.htmlspecialchars($row['name']).'</td>
  <td>'.htmlspecialchars($row['email']).'</td>
  <td>'.htmlspecialchars($row['subject']).'</td>
  <td>'.htmlspecialchars($row['message']).'</td>
  <td>'.$row['created_at'].'</td>
  </tr>';
}
$html .= '</table>';

$pdf->writeHTML($html);
$pdf->Output('contact_messages.pdf', 'D');
?>
