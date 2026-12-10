<?php
    include '../../init.php';
    $conn = $database->dbConnect();
    session_start();

    $userID = $_POST['updateUserID'];
    $levelID = $_POST['updateLevelID'];
    $activated = $_POST['updateStatus'] == 'Activated' ? 1 : 0;

    // LOCATION
    $latitude  = (isset($_POST['latitude'])  && $_POST['latitude']  !== '') ? (float)$_POST['latitude']  : null;
    $longitude = (isset($_POST['longitude']) && $_POST['longitude'] !== '') ? (float)$_POST['longitude'] : null;
    $accuracy  = (isset($_POST['accuracy'])  && $_POST['accuracy']  !== '') ? (float)$_POST['accuracy']  : null;

    if ($latitude === null || $longitude === null
        || $latitude < -90 || $latitude > 90
        || $longitude < -180 || $longitude > 180) {
        http_response_code(400);
        echo 'Invalid location.';
        exit();
    }

    $employeeQuery = mysqli_query($conn, $users->updateUser($userID, $levelID, $activated));
    $affected_empIDQuery = mysqli_query($conn, $users->getUserInfo($userID));
    $details = mysqli_fetch_assoc($affected_empIDQuery);
    $affected_empID = $details['empID'];

    // AUDIT TRAIL
    $at_empID = $_SESSION['id'];
    $at_module = "Admin - User List";
    $at_action = "Updated User";
    mysqli_query($conn, $employees->auditTrail($at_empID, $at_module, $at_action, $affected_empID, $latitude, $longitude, $accuracy));

    $em = "User Update Successfully!";
    $error = array('error' => 0, 'em' => $em);
    echo json_encode($error);
    exit();
?>