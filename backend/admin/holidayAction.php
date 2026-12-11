<?php
    include '../../init.php';
    $conn = $database->dbConnect();
    session_start();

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
    
    if (isset($_POST['action'])  && $_POST['action']  == 'add') {
        $holidayName = $_POST['holidayName'];
        $holidayDateFrom = $_POST['dateFrom'];
        $holidayType= $_POST['holidayType'];

        mysqli_query($conn, $payroll->addHoliday($holidayName, $holidayDateFrom, $holidayType));

        $lastIDQuery = mysqli_query($conn, $payroll->viewLastHoliday());
        $lastIDResult = mysqli_fetch_array($lastIDQuery);
        $lastID = $lastIDResult['holidayID'];

        // AUDIT TRAIL
        $at_empID = $_SESSION['id'];
        $at_module = "Admin - Holidays";
        $at_action = "Added Holiday";
        mysqli_query($conn, $employees->auditTrailPayroll($at_empID, $at_module, $at_action, $latitude, $longitude, $accuracy));

        $em = "Holiday Added Successfully";
        $error = array('error' => 0, 'id' => $lastID, 'em' => $em);
    }
    else if (isset($_POST['action'])  && $_POST['action']  == 'update') {
        $updateHolidayID = $_POST['updateHolidayID'];
        $updateHolidayName = $_POST['updateHolidayName'];
        $updateDateFrom = $_POST['updateDateFrom'];
        $updateHolidayType = $_POST['updateHolidayType'];

        mysqli_query($conn, $payroll->updateHoliday($updateHolidayID, $updateHolidayName, $updateDateFrom, $updateHolidayType));
        
        // AUDIT TRAIL
        $at_empID = $_SESSION['id'];
        $at_module = "Admin - Holidays";
        $at_action = "Updated Holiday";
        mysqli_query($conn, $employees->auditTrailPayroll($at_empID, $at_module, $at_action, $latitude, $longitude, $accuracy));

        // ERROR MESSAGE
        $em = "Holiday Information Updated Successfully";
        // RESPONSE ARRAY
        $error = array('error' => 0, 'em' => $em);
    }
    else if (isset($_POST['action'])  && $_POST['action']  == 'delete') {
        $id_holiday = $_POST['id_holiday'];

        mysqli_query($conn, $payroll->deleteHoliday($id_holiday));
        
        // AUDIT TRAIL
        $at_empID = $_SESSION['id'];
        $at_module = "Admin - Holidays";
        $at_action = "Deleted Holiday";
        mysqli_query($conn, $employees->auditTrailPayroll($at_empID, $at_module, $at_action, $latitude, $longitude, $accuracy));
        
        // ERROR MESSAGE
        $em = "Holiday Delete Successfully";
        // RESPONSE ARRAY
        $error = array('error' => 0, 'em' => $em);
    }

    echo json_encode($error);
    exit();
?>