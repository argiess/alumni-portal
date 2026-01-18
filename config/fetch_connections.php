<?php
session_start();
include("db.php");

$acc_id = $_SESSION['acc_id'];

$stmt = $conn->prepare("
    SELECT a.acc_id, a.first_name, a.last_name
    FROM alumni_acc a
    JOIN connections c ON (
        (c.sender_id = a.acc_id AND c.receiver_id = ?) OR 
        (c.receiver_id = a.acc_id AND c.sender_id = ?)
    )
    WHERE c.status = 'accepted'
");
$stmt->bind_param("ii", $acc_id, $acc_id);
$stmt->execute();
$result = $stmt->get_result();

$connections = [];
while ($row = $result->fetch_assoc()) {
    $connections[] = $row;
}
echo json_encode($connections);
?>
