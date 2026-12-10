<?php 

    include '../../init.php';
    $conn = $database->dbConnect();
    session_start();

    $userID = $_POST['id_user'];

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

    mysqli_query($conn, $employees->deactivateUser($userID));

    // GET AFFECTED USER
    $query = mysqli_query($conn, $employees->viewUser($userID));
    $queryDetails = mysqli_fetch_array($query);
    $at_affectedEmpID = $queryDetails['empID'];

    // AUDIT TRAIL
    $at_empID = $_SESSION['id'];
    $at_module = "Admin - User List";
    $at_action = "Deactivated User";
    mysqli_query($conn, $employees->auditTrail($at_empID, $at_module, $at_action, $at_affectedEmpID, $latitude, $longitude, $accuracy));
    
    // ERROR MESSAGE
    $em = "User Account Deactivated Successfully";
    // RESPONSE ARRAY
    $error = array('error' => 0, 'em' => $em);
    echo json_encode($error);
    exit();
?>