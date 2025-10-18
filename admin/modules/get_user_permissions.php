<?php
include '../../config.php';

if (isset($_GET['user_id'])) {
    $user_id = intval($_GET['user_id']);
    $query = "SELECT permission_id FROM user_permissions WHERE user_id = $user_id";
    $result = $conn->query($query);

    $permissions = [];
    while ($row = $result->fetch_assoc()) {
        $permissions[] = $row['permission_id'];
    }

    echo json_encode($permissions);
}
?>
