<?php 
    include '../../init.php';
    $conn = $database->dbConnect();
    session_start();

    $changeshift_id = $_POST['id_changeshift'];
    $action = $_POST['action'];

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

    if ($action == "approve") {
        mysqli_query($conn, $employees->approveChangeShift($changeshift_id));

        // GET AFFECTED USER
        $getChangeshiftQuery = mysqli_query($conn, $employees->viewChangeShiftInfo($changeshift_id));
        $changeShiftResult = mysqli_fetch_array($getChangeshiftQuery);
        $id = $changeShiftResult['empID'];
        $requestedShift = $changeShiftResult['requestedShift'];
        
        if ($changeShiftResult['effectivityStartDate'] == '' && $changeShiftResult['effectivityEndDate'] == '') {
            mysqli_query($conn, $employees->updateShift($id, $requestedShift));
        }
        
        // AUDIT TRAIL
        $at_empID = $_SESSION['id'];
        $at_module = "Admin - Change Shift Request";
        $at_action = "Approved Request";
        mysqli_query($conn, $employees->auditTrail($at_empID, $at_module, $at_action, $id, $latitude, $longitude, $accuracy));

        // ERROR MESSAGE
        $em = "Change Shift Request Approved Successfully";
        // RESPONSE ARRAY
        $error = array('error' => 0, 'em' => $em);
    }

    else if ($action == "disapprove") {
        mysqli_query($conn, $employees->disapproveChangeShift($changeshift_id));

        // GET AFFECTED USER
        $getChangeshiftQuery = mysqli_query($conn, $employees->viewChangeShiftInfo($changeshift_id));
        $changeShiftResult = mysqli_fetch_array($getChangeshiftQuery);
        $id = $changeShiftResult['empID'];
        $requestedShift = $changeShiftResult['requestedShift'];
        mysqli_query($conn, $employees->updateShift($id, $requestedShift));
        
        // AUDIT TRAIL
        $at_empID = $_SESSION['id'];
        $at_module = "Admin - Change Shift Request";
        $at_action = "Disapproved Request";
        mysqli_query($conn, $employees->auditTrail($at_empID, $at_module, $at_action, $id, $latitude, $longitude, $accuracy));

        // ERROR MESSAGE
        $em = "Change Shift Request Disapproved Successfully";
        // RESPONSE ARRAY
        $error = array('error' => 0, 'em' => $em);
    }

    echo json_encode($error);
    exit();
?>