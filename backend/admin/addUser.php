<?php
    include '../../init.php';
    $conn = $database->dbConnect();
    session_start();

    $employeeID = $_POST['employeeID'];
    $password = $_POST['password'];
    $retypePassword = $_POST['retypePassword'];

    $employeeQuery = mysqli_query($conn, $employees->viewEmployee($employeeID));
    $employeeResult = mysqli_fetch_array($employeeQuery);
    $departmentID = $employeeResult['departmentID'];
    $designationID = $employeeResult['designationID'];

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

    // LEVEL ID - GUIDE
    /*
        LEVEL 1 = USER ACCESS
                = AGENTS
        LEVEL 2 = TEAM ACCESS
                = TEAM LEADS, MANAGER, IT SUPERVISOR
        LEVEL 3 = SUPER ADMIN ACCESS
                = PAYROLL OFFICER, SPECIFIC EMPLOYEES, DEVELOPER
        LEVEL 4 = HR DTR ACCESS
                = SPECIFIC HR EMPLOYEES
        LEVEL 5 = HR ADMIN ACCESS
                = SPECIFIC HR EMPLOYEES
    */

    if (($departmentID == 4 && $designationID == 11) || ($departmentID == 1 && ($designationID == 4 || $designationID == 5)))
    {
        $levelID = 2; // TEAM LEAD & IT SUPERVISOR & MANAGER LEVEL
    }
    // else if (($departmentID == 3 || $departmentID == 5) && ($designationID == 8 || $designationID == 9 || $designationID == 12 || $designationID == 18))
    // {
    //     $levelID = 3; // ADMIN LEVEL - FULL ADMIN ACCESS
    // }
    // else if ($departmentID == 3 && $designationID == 7)
    // {
    //     $levelID = 4; // HR & ADMIN STAFF LEVEL
    // }
    // else if ($departmentID == 3 && $designationID == 15) {
    //     $levelID = 5; // HR GENERALIST LEVEL
    // }
    // else if ($departmentID == 4 && ($designationID == 10 || $designationID == 13 || $designationID == 19)) {
    //     $levelID = 6; // IT LEVEL
    // }
    else  
    {
        $levelID = 1; // USER LEVEL
    }
    
    // DEFAULT VALUES
    $activated = 0;
    $status = "Active";

    if ($password == $retypePassword) 
    {
        // PASSWORD RESTRICTIONS
        if (preg_match('/^(?=.*[!@#$%^&*])(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $password))
        {
            $password = md5($password);
            $lastID = $users->addUser($conn, $employeeID, $levelID, $password, $activated, $status);

            // AUDIT TRAIL
            $at_empID = $_SESSION['id'];
            $at_module = "Admin - User List";
            $at_action = "Added User";
            mysqli_query($conn, $employees->auditTrail($at_empID, $at_module, $at_action, $lastID, $latitude, $longitude, $accuracy));

            $em = "User Added Successfully";
            $error = array('error' => 0, 'id' => $lastID, 'em' => $em);
            echo json_encode($error);
            exit();
        }
        // PASSWORD RESTRICTIONS
        else 
        {
            $em = "Password must be at least 8 characters long and contain at least one special character, one number, one uppercase and one lowercase letter!";
            $error = array('error' => 2, 'em' => $em);
            echo json_encode($error);
            exit();
        }
    }
    // PASSWORDS DO NOT MATCH
    else 
    {
        $em = "Passwords do not match!";
        $error = array('error' => 1, 'em' => $em);
        echo json_encode($error);
        exit();
    }
?>