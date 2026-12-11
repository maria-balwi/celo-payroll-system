<?php 

    include '../../init.php';
    $conn = $database->dbConnect();
    session_start();

    $leave_id = $_POST['id_leave'];
    $action = $_POST['action'];
    $isPaid = $_POST['isPaid'];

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

    if ($action == "approve" && $isPaid == 1) {
        $remarks = "Approved by " . $_SESSION['employeeName'];
        $reviewedBy = $_SESSION['id'];
        mysqli_query($conn, $employees->approvePaidLeave($leave_id, $reviewedBy, $remarks));
        
        // GET AFFECTED USER
        $query = mysqli_query($conn, $employees->viewLeaveInfo($leave_id));
        $queryDetails = mysqli_fetch_array($query);
        $at_affectedEmpID = $queryDetails['empID'];
        
        $leaveTypeID = $queryDetails['leaveTypeID'];
        if ($leaveTypeID == 1) {
            mysqli_query($conn, $employees->deductSickLeave($at_affectedEmpID));
        }
        else if ($leaveTypeID == 2 || $leaveTypeID == 6) {
            mysqli_query($conn, $employees->deductVacationLeave($at_affectedEmpID));
        }
        
        // AUDIT TRAIL
        $at_empID = $_SESSION['id'];
        $at_module = "Admin - Leave Application";
        $at_action = "Approved Request";
        mysqli_query($conn, $employees->auditTrail($at_empID, $at_module, $at_action, $at_affectedEmpID, $latitude, $longitude, $accuracy));

        // ERROR MESSAGE
        $em = "Leave Application Approved Successfully";
        // RESPONSE ARRAY
        $error = array('error' => 0, 'em' => $em);
    }

    else if ($action == "approve" && $isPaid == 0) {
        $remarks = "Approved by " . $_SESSION['employeeName'];
        $reviewedBy = $_SESSION['id'];
        mysqli_query($conn, $employees->approveUnpaidLeave($leave_id, $reviewedBy, $remarks));
        
        // GET AFFECTED USER
        $query = mysqli_query($conn, $employees->viewLeaveInfo($leave_id));
        $queryDetails = mysqli_fetch_array($query);
        $at_affectedEmpID = $queryDetails['empID'];
        
        // AUDIT TRAIL
        $at_empID = $_SESSION['id'];
        $at_module = "Admin - Leave Application";
        $at_action = "Approved Request";
        mysqli_query($conn, $employees->auditTrail($at_empID, $at_module, $at_action, $at_affectedEmpID, $latitude, $longitude, $accuracy));

        // ERROR MESSAGE
        $em = "Leave Application Approved Successfully";
        // RESPONSE ARRAY
        $error = array('error' => 0, 'em' => $em);
    }

    else if ($action == "disapprove") {
        $remarks = "Disapproved by " . $_SESSION['employeeName'];
        $reviewedBy = $_SESSION['id'];
        mysqli_query($conn, $employees->disapproveLeave($leave_id, $reviewedBy, $remarks));
        
        // GET AFFECTED USER
        $query = mysqli_query($conn, $employees->viewLeaveInfo($leave_id));
        $queryDetails = mysqli_fetch_array($query);
        $at_affectedEmpID = $queryDetails['empID'];

        // AUDIT TRAIL
        $at_empID = $_SESSION['id'];
        $at_module = "Admin - Leave Application";
        $at_action = "Disapproved Request";
        mysqli_query($conn, $employees->auditTrail($at_empID, $at_module, $at_action, $at_affectedEmpID, $latitude, $longitude, $accuracy));
        
        // ERROR MESSAGE
        $em = "Leave Application Disapproved Successfully";
        // RESPONSE ARRAY
        $error = array('error' => 0, 'em' => $em);
    }
    
    echo json_encode($error);
    exit();

?>