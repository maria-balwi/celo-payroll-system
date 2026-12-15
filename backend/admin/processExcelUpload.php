
<?php
header("Content-Type: application/json");

include '../../init.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = $database->dbConnect();

$inserted = 0;
$totalRows = 0;
$errors = [];
$fileName = '';
$uploadedBy = isset($_SESSION['id']) ? (int) $_SESSION['id'] : 0;
$batchUploadStatus = 'Failed';
$batchLogged = false;

/*
|--------------------------------------------------------------------------
| HELPER FUNCTIONS
|--------------------------------------------------------------------------
*/

function csvResponse($error, $message, $status = 'Failed', $errorSummary = [])
{
    echo json_encode([
        'error' => $error,
        'em' => $message,
        'status' => $status,
        'errorSummary' => $errorSummary
    ]);
    exit;
}

function csvGroupErrors($errors)
{
    $grouped = [];

    foreach ($errors as $err) {
        $reason = $err['reason'] ?? 'Unknown error';
        $row = $err['row'] ?? 0;

        if (!isset($grouped[$reason])) {
            $grouped[$reason] = [];
        }

        $grouped[$reason][] = $row;
    }

    $summary = [];

    foreach ($grouped as $reason => $rows) {
        $summary[] = [
            'reason' => $reason,
            'rows' => $rows,
            'count' => count($rows)
        ];
    }

    return $summary;
}

function csvAddError(&$errors, $row, $reason)
{
    $errors[] = [
        'row' => $row,
        'reason' => $reason
    ];
}

function csvIsValidDate($date)
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return false;
    }

    $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

    return $dateObject !== false
        && $dateObject->format('Y-m-d') === $date;
}

function csvIsValidText($value)
{
    return is_string($value) && preg_match('//u', $value) === 1;
}

/*
|--------------------------------------------------------------------------
| EXPECTED CSV HEADERS
|--------------------------------------------------------------------------
*/

$columnMap = [
    'First Name'               => 'firstName',
    'Last Name'                => 'lastName',
    'Address'                  => 'address',
    'Date of Birth'            => 'dateOfBirth',
    'Place of Birth'           => 'placeOfBirth',
    'Gender'                   => 'gender',
    'Civil Status'             => 'civilStatus',
    'Mobile Number'            => 'mobileNumber',
    'Email Address'            => 'emailAddress',
    'Employee ID'              => 'employeeID',
    'Department'               => 'departmentID',
    'Designation'              => 'designationID',
    'SSS'                      => 'sss',
    'PAGIBIG'                  => 'pagIbig',
    'PhilHealth'               => 'philhealth',
    'TIN'                      => 'tin',
    'Employment Status'        => 'employmentStatus',
    'Date Hired'               => 'dateHired',
    'Basic Pay'                => 'basicPay',
    'Vacation Leave'           => 'availableVL',
    'Sick Leave'               => 'availableSL',
    'NBI (Y/N)'                => 'req_nbi',
    'Medical Exam (Y/N)'       => 'req_medicalExam',
    '2x2 Pic (Y/N)'            => 'req_2x2pic',
    'Vaccine Card (Y/N)'       => 'req_vaccineCard',
    'PSA (Y/N)'                => 'req_psa',
    'Valid ID (Y/N)'           => 'req_validID',
    'Hello Money (Y/N)'        => 'req_helloMoney'
];

$expectedHeaders = array_keys($columnMap);

/*
|--------------------------------------------------------------------------
| VALIDATE CSV ROW
|--------------------------------------------------------------------------
*/

function csvValidateRow($row, $expectedColumnCount)
{
    if (count($row) !== $expectedColumnCount) {
        throw new Exception('Incorrect number of columns.');
    }

    $data = [];

    foreach ($row as $value) {
        $value = (string) ($value ?? '');

        if (!csvIsValidText($value)) {
            throw new Exception('Invalid UTF-8 characters found.');
        }

        if (strpos($value, "\0") !== false) {
            throw new Exception('Invalid null character found.');
        }

        $data[] = trim($value);
    }

    global $expectedHeaders, $columnMap;

    $record = array_combine($expectedHeaders, $data);

    if ($record === false) {
        throw new Exception('Unable to read CSV row.');
    }

    $mapped = [];

    foreach ($columnMap as $header => $field) {
        $mapped[$field] = $record[$header];
    }

    // Required fields
    $requiredFields = [
        'firstName',
        'lastName',
        'employeeID',
        'departmentID',
        'designationID',
        'dateHired',
        'basicPay'
    ];

    foreach ($requiredFields as $field) {
        if (trim($mapped[$field]) === '') {
            throw new Exception("Missing required field: {$field}");
        }
    }

    // Email validation
    if (
        $mapped['emailAddress'] !== ''
        && !filter_var($mapped['emailAddress'], FILTER_VALIDATE_EMAIL)
    ) {
        throw new Exception('Invalid email address.');
    }

    // Date of birth
    if (
        $mapped['dateOfBirth'] !== ''
        && !csvIsValidDate($mapped['dateOfBirth'])
    ) {
        throw new Exception('Invalid date of birth. Use YYYY-MM-DD.');
    }

    // Date hired
    if (!csvIsValidDate($mapped['dateHired'])) {
        throw new Exception('Invalid date hired. Use YYYY-MM-DD.');
    }

    // Prevent future date of birth
    if ($mapped['dateOfBirth'] !== '' && $mapped['dateOfBirth'] > date('Y-m-d')) {
        throw new Exception('Date of birth cannot be in the future.');
    }

    // Basic pay
    if (
        !is_numeric($mapped['basicPay'])
        || !is_finite((float) $mapped['basicPay'])
        || (float) $mapped['basicPay'] < 0
    ) {
        throw new Exception('Basic pay must be a valid non-negative number.');
    }

    // Leave balances
    foreach (['availableVL', 'availableSL'] as $field) {
        if ($mapped[$field] === '') {
            $mapped[$field] = 0;
        }

        if (
            !preg_match('/^\d+$/', $mapped[$field])
            || (int) $mapped[$field] < 0
        ) {
            throw new Exception("Invalid value for {$field}. Use a whole number.");
        }

        $mapped[$field] = (int) $mapped[$field];
    }

    // Validate Y/N fields
    $yesNoFields = [
        'req_nbi',
        'req_medicalExam',
        'req_2x2pic',
        'req_vaccineCard',
        'req_psa',
        'req_validID',
        'req_helloMoney'
    ];

    foreach ($yesNoFields as $field) {
        $mapped[$field] = strtoupper($mapped[$field]);

        if (!in_array($mapped[$field], ['Y', 'N'], true)) {
            throw new Exception("Invalid value for {$field}. Use Y or N.");
        }
    }

    // Normalize optional government ID fields
    foreach (['sss', 'pagIbig', 'philhealth', 'tin'] as $field) {
        if ($mapped[$field] === '') {
            $mapped[$field] = null;
        }
    }

    $mapped['basicPay'] = (float) $mapped['basicPay'];

    return $mapped;
}

/*
|--------------------------------------------------------------------------
| OPEN AND VALIDATE UPLOADED CSV
|--------------------------------------------------------------------------
*/

function csvOpenAndValidate($file, $expectedHeaders, &$safeFileName)
{
    if (!isset($file['error']) || is_array($file['error'])) {
        throw new Exception('Invalid file upload.');
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('File upload failed. Upload error code: ' . $file['error']);
    }

    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        throw new Exception('Invalid uploaded file.');
    }

    if (!isset($file['size']) || $file['size'] <= 0) {
        throw new Exception('The uploaded file is empty.');
    }

    // Maximum upload size: 5 MB
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('CSV file must not exceed 5 MB.');
    }

    // Check extension
    $originalName = basename($file['name'] ?? '');

    if (strtolower(pathinfo($originalName, PATHINFO_EXTENSION)) !== 'csv') {
        throw new Exception('Only CSV files are allowed.');
    }

    // Filename is metadata only. Never use it as a filesystem path.
    $safeFileName = preg_replace('/[\x00-\x1F\x7F]/u', '', $originalName);
    $safeFileName = substr($safeFileName, 0, 255);

    $handle = fopen($file['tmp_name'], 'rb');

    if ($handle === false) {
        throw new Exception('Unable to open CSV file.');
    }

    // Read header
    $headers = fgetcsv($handle, 0, ',', '"', '');
    // DEBUG: CSV header validation
    error_log('CSV filename: ' . $safeFileName);

    error_log('Expected header count: ' . count($expectedHeaders));

    error_log('Actual header count: ' . (
        is_array($headers) ? count($headers) : 0
    ));

    error_log('Expected headers: ' . json_encode($expectedHeaders));

    error_log('Actual headers: ' . json_encode($headers));


    if ($headers === false || count($headers) !== count($expectedHeaders)) {
        fclose($handle);
        throw new Exception('Invalid CSV header.');
    }

    // Remove UTF-8 BOM from first header
    $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headers[0]);

    $headers = array_map(function ($header) {
        return trim((string) $header);
    }, $headers);

    // Reject duplicate headers
    if (count($headers) !== count(array_unique($headers))) {
        fclose($handle);
        throw new Exception('Duplicate CSV headers are not allowed.');
    }

    // Require exact approved headers and order
    if ($headers !== $expectedHeaders) {
        fclose($handle);
        throw new Exception('CSV headers do not match the required employee template or are in the wrong order.');
    }

    return $handle;
}

/*
|--------------------------------------------------------------------------
| MAIN PROCESS
|--------------------------------------------------------------------------
*/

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

try {

    // Require an authenticated session
    if ($uploadedBy <= 0) {
        throw new Exception('Your session has expired. Please log in again.');
    }

    // Validate password fields
    $userPassword = $_POST['userPassword'] ?? '';
    $userRetypePassword = $_POST['userRetypePassword'] ?? '';

    if ($userPassword === '' || $userRetypePassword === '') {
        throw new Exception('Please provide and confirm the initial password.');
    }

    if ($userPassword !== $userRetypePassword) {
        throw new Exception('Passwords do not match.');
    }

    if (!preg_match('/^(?=.*[!@#$%^&*])(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $userPassword)) {
        throw new Exception(
            'Password must be at least 8 characters long and contain at least one special character, one number, one uppercase and one lowercase letter.'
        );
    }

    // Hash password securely
    $passwordHash = password_hash($userPassword, PASSWORD_DEFAULT);

    if ($passwordHash === false) {
        throw new Exception('Unable to secure the initial password.');
    }

    // Validate and open CSV
    $fileName = '';
    $handle = csvOpenAndValidate(
        $_FILES['csvFile'] ?? [],
        $expectedHeaders,
        $fileName
    );

    /*
    |--------------------------------------------------------------------------
    | READ AND VALIDATE ALL ROWS BEFORE DATABASE INSERTS
    |--------------------------------------------------------------------------
    */

    $validRecords = [];
    $seenEmployeeIDs = [];
    $csvRowNumber = 1;

    while (($row = fgetcsv($handle, 0, ',', '"', '')) !== false) {

        $csvRowNumber++;

        // Ignore completely empty rows
        $nonEmpty = array_filter($row, function ($value) {
            return trim((string) $value) !== '';
        });

        if (count($nonEmpty) === 0) {
            continue;
        }

        $totalRows++;

        // Limit number of employee records
        if ($totalRows > 500) {
            throw new Exception('CSV file cannot contain more than 500 employee records.');
        }

        try {
            $record = csvValidateRow($row, count($expectedHeaders));

            $employeeNumber = $record['employeeID'];

            // Check duplicate employee IDs within the uploaded CSV
            if (isset($seenEmployeeIDs[$employeeNumber])) {
                throw new Exception('Duplicate employee ID found in the CSV file.');
            }

            $seenEmployeeIDs[$employeeNumber] = true;

            $validRecords[] = [
                'row' => $csvRowNumber,
                'data' => $record
            ];

        } catch (Throwable $e) {
            csvAddError($errors, $csvRowNumber, $e->getMessage());
        }
    }

    fclose($handle);
    $handle = null;

    if ($totalRows === 0) {
        throw new Exception('The CSV file contains no employee records.');
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD DEPARTMENT AND DESIGNATION MAPPINGS
    |--------------------------------------------------------------------------
    */

    $departmentMap = [];
    $designationMap = [];

    $deptQuery = mysqli_query($conn, $employees->viewDepartment());

    while ($row = mysqli_fetch_assoc($deptQuery)) {
        $departmentMap[strtolower(trim($row['departmentName']))] =
            (int) $row['departmentID'];
    }

    $designationQuery = mysqli_query($conn, $employees->viewDesignation());

    while ($row = mysqli_fetch_assoc($designationQuery)) {
        $designationMap[strtolower(trim($row['position']))] =
            (int) $row['designationID'];
    }

    /*
    |--------------------------------------------------------------------------
    | PROCESS EACH EMPLOYEE
    |--------------------------------------------------------------------------
    */

    foreach ($validRecords as $validRecord) {

        $rowNumber = $validRecord['row'];
        $rowData = $validRecord['data'];

        try {

            mysqli_begin_transaction($conn);

            /*
            |--------------------------------------------------------------------------
            | CHECK EXISTING EMPLOYEE ID
            |--------------------------------------------------------------------------
            */

            $employeeNumber = $rowData['employeeID'];

            $checkStmt = $conn->prepare(
                "SELECT employeeID
                 FROM tbl_employee
                 WHERE employeeID = ?
                 LIMIT 1"
            );

            $checkStmt->bind_param('s', $employeeNumber);
            $checkStmt->execute();
            $checkStmt->store_result();

            if ($checkStmt->num_rows > 0) {
                $checkStmt->close();
                throw new Exception('Employee ID already exists.');
            }

            $checkStmt->close();

            /*
            |--------------------------------------------------------------------------
            | RESOLVE DEPARTMENT
            |--------------------------------------------------------------------------
            */

            $deptKey = strtolower(trim($rowData['departmentID']));

            if (!isset($departmentMap[$deptKey])) {
                throw new Exception('Department not found: ' . $rowData['departmentID']);
            }

            $departmentID = $departmentMap[$deptKey];

            /*
            |--------------------------------------------------------------------------
            | RESOLVE DESIGNATION
            |--------------------------------------------------------------------------
            */

            $designationKey = strtolower(trim($rowData['designationID']));

            if (!isset($designationMap[$designationKey])) {
                throw new Exception('Designation not found: ' . $rowData['designationID']);
            }

            $designationID = $designationMap[$designationKey];

            /*
            |--------------------------------------------------------------------------
            | GOVERNMENT ID REQUIREMENTS
            |--------------------------------------------------------------------------
            */

            $sss = $rowData['sss'];
            $pagIbig = $rowData['pagIbig'];
            $philhealth = $rowData['philhealth'];
            $tin = $rowData['tin'];

            $req_sss = ($sss !== null) ? 1 : 0;
            $req_pagIbig = ($pagIbig !== null) ? 1 : 0;
            $req_philhealth = ($philhealth !== null) ? 1 : 0;
            $req_tin = ($tin !== null) ? 1 : 0;

            $req_nbi = ($rowData['req_nbi'] === 'Y') ? 1 : 0;
            $req_medicalExam = ($rowData['req_medicalExam'] === 'Y') ? 1 : 0;
            $req_2x2pic = ($rowData['req_2x2pic'] === 'Y') ? 1 : 0;
            $req_vaccineCard = ($rowData['req_vaccineCard'] === 'Y') ? 1 : 0;
            $req_psa = ($rowData['req_psa'] === 'Y') ? 1 : 0;
            $req_validID = ($rowData['req_validID'] === 'Y') ? 1 : 0;
            $req_helloMoney = ($rowData['req_helloMoney'] === 'Y') ? 1 : 0;

            /*
            |--------------------------------------------------------------------------
            | COMPUTE REGULARIZATION DATE
            |--------------------------------------------------------------------------
            */

            $date = new DateTime($rowData['dateHired']);
            $date->modify('+6 months');

            $dateRegularized = $date->format('Y-m-d');

            /*
            |--------------------------------------------------------------------------
            | COMPUTE DAILY AND HOURLY RATE
            |--------------------------------------------------------------------------
            */

            $basicPay = (float) $rowData['basicPay'];

            $dailyRate = round(($basicPay * 12) / 261, 2);
            $hourlyRate = round($dailyRate / 8, 2);

            /*
            |--------------------------------------------------------------------------
            | DEFAULT WEEK OFF
            |--------------------------------------------------------------------------
            */

            $wo_mon = 0;
            $wo_tue = 0;
            $wo_wed = 0;
            $wo_thu = 0;
            $wo_fri = 0;
            $wo_sat = 1;
            $wo_sun = 1;

            /*
            |--------------------------------------------------------------------------
            | DEFAULT SHIFT AND EMPLOYMENT STATUS
            |--------------------------------------------------------------------------
            */

            $shiftID = 10;
            $e_status = 'Active';

            /*
            |--------------------------------------------------------------------------
            | INSERT EMPLOYEE
            |--------------------------------------------------------------------------
            */

            $dateOfBirth = ($rowData['dateOfBirth'] !== '')
                ? $rowData['dateOfBirth']
                : null;

            $firstName = $rowData['firstName'];
            $lastName = $rowData['lastName'];
            $address = $rowData['address'];
            $placeOfBirth = $rowData['placeOfBirth'];
            $gender = $rowData['gender'];
            $civilStatus = $rowData['civilStatus'];
            $mobileNumber = $rowData['mobileNumber'];
            $emailAddress = $rowData['emailAddress'];
            $employmentStatus = $rowData['employmentStatus'];
            $dateHired = $rowData['dateHired'];
            $availableVL = $rowData['availableVL'];
            $availableSL = $rowData['availableSL'];

            $stmt = $conn->prepare("
                INSERT INTO tbl_employee (
                    firstName,
                    lastName,
                    address,
                    dateOfBirth,
                    placeOfBirth,
                    gender,
                    civilStatus,
                    mobileNumber,
                    emailAddress,
                    employeeID,
                    departmentID,
                    designationID,
                    sss,
                    pagIbig,
                    philhealth,
                    tin,
                    shiftID,
                    employmentStatus,
                    dateHired,
                    dateRegularized,
                    basicPay,
                    dailyRate,
                    hourlyRate,
                    availableVL,
                    availableSL,
                    e_status
                )
                VALUES (
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                )
            ");

            $stmt->bind_param(
                "ssssssssssiissssisssdddiis",
                $firstName,
                $lastName,
                $address,
                $dateOfBirth,
                $placeOfBirth,
                $gender,
                $civilStatus,
                $mobileNumber,
                $emailAddress,
                $employeeNumber,
                $departmentID,
                $designationID,
                $sss,
                $pagIbig,
                $philhealth,
                $tin,
                $shiftID,
                $employmentStatus,
                $dateHired,
                $dateRegularized,
                $basicPay,
                $dailyRate,
                $hourlyRate,
                $availableVL,
                $availableSL,
                $e_status
            );

            $stmt->execute();
            $stmt->close();

            // Get the ID of the employee just inserted.
            // Do not use SELECT id ORDER BY id DESC.
            $lastID = (int) $conn->insert_id;

            if ($lastID <= 0) {
                throw new Exception('Unable to retrieve the newly created employee ID.');
            }

            /*
            |--------------------------------------------------------------------------
            | INSERT EMPLOYEE REQUIREMENTS
            |--------------------------------------------------------------------------
            */

            $stmt = $conn->prepare("
                INSERT INTO tbl_requirements (
                    empID,
                    req_sss,
                    req_pagIbig,
                    req_philhealth,
                    req_tin,
                    req_nbi,
                    req_medicalExam,
                    req_2x2pic,
                    req_vaccineCard,
                    req_psa,
                    req_validID,
                    req_helloMoney
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "iiiiiiiiiiii",
                $lastID,
                $req_sss,
                $req_pagIbig,
                $req_philhealth,
                $req_tin,
                $req_nbi,
                $req_medicalExam,
                $req_2x2pic,
                $req_vaccineCard,
                $req_psa,
                $req_validID,
                $req_helloMoney
            );

            $stmt->execute();
            $stmt->close();

            /*
            |--------------------------------------------------------------------------
            | INSERT EMPLOYEE WEEK OFF
            |--------------------------------------------------------------------------
            */

            $stmt = $conn->prepare("
                INSERT INTO tbl_empweekoff (
                    empID,
                    wo_mon,
                    wo_tue,
                    wo_wed,
                    wo_thu,
                    wo_fri,
                    wo_sat,
                    wo_sun
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "iiiiiiii",
                $lastID,
                $wo_mon,
                $wo_tue,
                $wo_wed,
                $wo_thu,
                $wo_fri,
                $wo_sat,
                $wo_sun
            );

            $stmt->execute();
            $stmt->close();

            // AUDIT TRAIL
            $at_empID = $_SESSION['id'];
            $at_module = "Admin - Employee List";
            $at_action = "Added New Employee through Batch Upload";
            mysqli_query($conn, $employees->auditTrail($at_empID, $at_module, $at_action, $lastID, $latitude, $longitude, $accuracy));

            /*
            |--------------------------------------------------------------------------
            | DETERMINE USER ACCESS LEVEL
            |--------------------------------------------------------------------------
            */

            if (
                ($departmentID == 4 && $designationID == 11)
                || ($departmentID == 1 && $designationID == 4)
            ) {
                $levelID = 2;
            } elseif (
                ($departmentID == 3 || $departmentID == 5)
                && in_array($designationID, [8, 9, 12, 18], true)
            ) {
                $levelID = 3;
            } elseif ($departmentID == 3 && $designationID == 7) {
                $levelID = 4;
            } elseif ($departmentID == 3 && $designationID == 15) {
                $levelID = 5;
            } elseif (
                $departmentID == 4
                && in_array($designationID, [10, 13, 19], true)
            ) {
                $levelID = 6;
            } else {
                $levelID = 1;
            }

            /*
            |--------------------------------------------------------------------------
            | CREATE USER ACCOUNT
            |--------------------------------------------------------------------------
            */

            $activated = 0;
            $status = 'Active';

            // Use the database employee primary key, not the CSV employee number.
            $userInsertID = $users->addUser(
                $conn,
                $lastID,
                $levelID,
                $passwordHash,
                $activated,
                $status
            );

            if ($userInsertID === false) {
                throw new Exception('Unable to create employee user account.');
            }

            // AUDIT TRAIL
            $at_empID = $_SESSION['id'];
            $at_module = "Admin - User List";
            $at_action = "Added User through Batch Upload";
            mysqli_query($conn, $employees->auditTrail($at_empID, $at_module, $at_action, $lastID, $latitude, $longitude, $accuracy));

            /*
            |--------------------------------------------------------------------------
            | COMMIT THIS EMPLOYEE
            |--------------------------------------------------------------------------
            */

            mysqli_commit($conn);

            $inserted++;

        } catch (Throwable $e) {

            // Roll back all inserts for this employee.
            try {
                mysqli_rollback($conn);
            } catch (Throwable $rollbackError) {
                error_log('CSV import rollback error: ' . $rollbackError->getMessage());
            }

            // Keep detailed error in server log, not in the response.
            error_log(
                'Employee CSV import failed on row '
                . $rowNumber . ': ' . $e->getMessage()
            );

            csvAddError(
                $errors,
                $rowNumber,
                'Employee could not be saved. Check the employee data and database requirements.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DETERMINE BATCH STATUS
    |--------------------------------------------------------------------------
    */

    $errorCount = count($errors);

    if ($errorCount === 0) {
        $batchUploadStatus = 'Completed';
    } elseif ($inserted > 0) {
        $batchUploadStatus = 'Completed with errors';
    } else {
        $batchUploadStatus = 'Failed';
    }

    /*
    |--------------------------------------------------------------------------
    | LOG BATCH UPLOAD
    |--------------------------------------------------------------------------
    */

    try {

        $batchUpload_lastID = $payroll->logBatchUpload(
            $conn,
            $fileName,
            $uploadedBy,
            $inserted,
            $errorCount,
            $totalRows,
            $batchUploadStatus
        );

        $batchLogged = true;

    } catch (Throwable $e) {

        error_log('Batch upload logging failed: ' . $e->getMessage());
    }

    /*
    |--------------------------------------------------------------------------
    | AUDIT TRAIL
    |--------------------------------------------------------------------------
    */

    try {

        $at_empID = $uploadedBy;
        $at_module = 'Admin - Employees Module';

        $at_action = 'Batch Employee Upload: '
            . $batchUploadStatus
            . ' - Inserted: ' . $inserted
            . ', Errors: ' . $errorCount
            . ', Total: ' . $totalRows;

        // Retains your existing audit helper.
        // Ensure auditTrailPayroll() uses prepared SQL internally
        // or only uses validated numeric IDs and fixed text values.
        mysqli_query(
            $conn,
            $employees->auditTrailPayroll(
                $at_empID,
                $at_module,
                $at_action, 
                $latitude, 
                $longitude, 
                $accuracy
            )
        );

    } catch (Throwable $e) {

        error_log('Employee batch audit logging failed: ' . $e->getMessage());
    }

    /*
    |--------------------------------------------------------------------------
    | FINAL JSON RESPONSE
    |--------------------------------------------------------------------------
    */

    $errorSummary = csvGroupErrors($errors);

    $message = "Inserted {$inserted} of {$totalRows} rows";

    if (!$batchLogged) {
        $message .= '. Warning: batch upload log could not be saved.';
    }

    csvResponse(
        $errorCount > 0 ? 1 : 0,
        $message,
        $batchUploadStatus,
        $errorSummary
    );

} catch (Throwable $e) {

    if (isset($handle) && is_resource($handle)) {
        fclose($handle);
    }

    // Log the actual error privately.
    error_log('Employee CSV upload error: ' . $e->getMessage());

    /*
     * If an error occurs before row processing, no employee rows
     * should have been inserted. If it occurs later, previously
     * committed employees remain saved because transactions are
     * per employee.
     */

    $errorSummary = csvGroupErrors($errors);

    if (empty($errors)) {
        $errorSummary[] = [
            'reason' => $e->getMessage(),
            'rows' => [],
            'count' => 1
        ];
    }

    // Attempt to record the failed batch.
    if ($uploadedBy > 0 && $fileName !== '') {
        try {
            $payroll->logBatchUpload(
                $conn,
                $fileName,
                $uploadedBy,
                $inserted,
                max(count($errors), 1),
                $totalRows,
                $inserted > 0 ? 'Completed with errors' : 'Failed'
            );
        } catch (Throwable $logError) {
            error_log('Failed batch log could not be saved: ' . $logError->getMessage());
        }
    }

    csvResponse(
        1,
        $inserted > 0
            ? "Upload stopped. {$inserted} employees were already saved. Please check the error summary."
            : 'Upload failed: ' . $e->getMessage(),
        $inserted > 0 ? 'Completed with errors' : 'Failed',
        $errorSummary
    );
}