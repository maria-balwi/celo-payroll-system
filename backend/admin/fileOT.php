<?php 
    include '../../init.php';
    $conn = $database->dbConnect();
    session_start();

    $employeeID = $_SESSION['id'];
    $user = $_POST['user'];
    $otDate = $_POST['otDate'];
    $otType = $_POST['otType'];
    $fromTime = $_POST['fromTime'];
    $toTime = $_POST['toTime'];
    $purpose = $_POST['purpose'];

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

    // INSERT TO tbl_filedot
    mysqli_query($conn, $employees->fileOT($user, $otDate, $otType, $fromTime, $toTime, $purpose));

    // GET LAST ID
    $lastIDQuery = mysqli_query($conn, $employees->viewLastOT());
    $lastIDResult = mysqli_fetch_array($lastIDQuery);
    $lastID = $lastIDResult['requestID'];

    // AUDIT TRAIL
    $at_empID = $_SESSION['id'];
    $at_module = "Admin - OT Form";
    $at_action = "Filed Overtime";
    mysqli_query($conn, $employees->auditTrail($at_empID, $at_module, $at_action, $user, $latitude, $longitude, $accuracy));

    $em = "Overtime Filed Successfully";
    $error = array('error' => 0, 'id' => $lastID, 'em' => $em);
    echo json_encode($error);
    exit();
?>