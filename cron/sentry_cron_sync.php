<?php 
    // require_once __DIR__ . '/../init.php';
    // require_once __DIR__ . '/sentry_fetch_logs.php';

    // // DATABASE CONNECTION
    // $conn = $database->dbConnect();

    // // ERROR LOGGING FOR DEBUGGING
    // ini_set('display_errors', 1);
    // ini_set('log_errors', 1);
    // ini_set('error_log', __DIR__ . '/sentry_cron_error.log');
    // file_put_contents(__DIR__ . '/sentry_cron.log', date('Y-m-d H:i:s') . " TEST\n", FILE_APPEND);

    // // GET RECENT SYNC DETAILS
    // $lastSyncQuery = mysqli_query($conn, $attendance->getLastSyncDetails());
    // $lastSync = $lastSyncQuery->fetch_assoc()['last_sync_datetime'];
    // // $lastSync = '2025-01-01 00:00:00';

    // // SET START AND END DATE WITH BUFFER
    // $startDate = date("Y-m-d", strtotime($lastSync . ' -2 days'));
    // $endDateCandidate = date("Y-m-d", strtotime($lastSync . ' +7 days'));
    // $endDate = ($endDateCandidate > date("Y-m-d")) ? date("Y-m-d") : $endDateCandidate;

    // // FETCH EMPLOYEE ID (TBL_ATTENDANCE) / PERSONNEL NUMBER (SENTRY)
    // $employees = mysqli_query($conn, $attendance->getEmployeeID());

    // $newestLog = $lastSync;

    // while ($emp = $employees->fetch_assoc()) {
    //     $logs = $attendance->previewSentryLogs(
    //         $emp['employeeID'],
    //         $startDate,
    //         $endDate
    //     );
    //     // $logs = json_decode($logsJson, true);
    //     if (!is_array($logs) || empty($logs)) continue;

    //     // LATE AND UNDERTIME VARIABLES INITIALIZED
    //     $lateMins = 0;
    //     $undertimeMins = 0;

    //     // GET SHIFT SCHEDULE
    //     $shiftID = $emp['shiftID'];
    //     $startTime = "";
    //     $endTime = "";
    //     $shifts = mysqli_query($conn, $attendance->getShiftSchedule($shiftID));
    //     while ($shift = $shifts->fetch_assoc()) {
    //         $startTime = $shift['startTime'];
    //         $endTime = $shift['endTime'];
    //     }
    //     $startTimeModified = strtotime($startTime);
    //     $endTimeModified = strtotime($endTime);

        
    //     // LOOPING THROUGH LOGS
    //     foreach ($logs as $log) {

    //         // BUILD DATETIME & NORMALIZE TIMEZONE
    //         $logDateTime = date('Y-m-d H:i:s',strtotime($log['logdate'] . ' ' . $log['logtime']));

    //         // if ($logDateTime <= $lastSync) continue;

    //         $date = date("Y-m-d", strtotime(($log['logdate'])));
    //         $time = date("H:i:s", strtotime(($log['logtime'])));   
    //         $timeModified = strtotime($time);

    //         // $logTypeID = $log['logtype'] == 0 ? 1 : 4;
    //         if ($log['logtype'] == 0) {
    //             // Time In
    //             if ($time > $startTime) {
    //                 $logTypeID = 2; // Late
    //                 $late = $timeModified - $startTimeModified;
    //                 $lateMins = floor($late / 60); // Get late minutes

    //                 if ($lateMins < 0) {
    //                     $lateMins = 0; // Reset to 0 if negative
    //                 }
    //             } else {
    //                 $logTypeID = 1; // Time In
    //             }
    //         } else {
    //             // Time Out
    //             if ($time < $endTime) {
    //                 $logTypeID = 3; // Undertime
    //                 $undertime = $endTimeModified - $timeModified;
    //                 $undertimeMins = floor($undertime / 60); // Get undertime minutes

    //                 if ($undertimeMins < 0) {
    //                     $undertimeMins = 0; // Reset to 0 if negative
    //                 }
    //             } else {
    //                 $logTypeID = 4; // Time Out
    //             }
    //         }

    //         $attendanceSource = 'SENTRY';
    //         $stmt = $conn->prepare("INSERT IGNORE INTO tbl_attendance (empID, logTypeID, attendanceDate, attendanceTime, attendanceSource, lateMins, undertimeMins, shiftID) VALUES (?,?,?,?,?,?,?,?)");
    //         $stmt->bind_param(
    //             'iisssiii',
    //             $emp['id'],
    //             $logTypeID,
    //             $date, 
    //             $time, 
    //             $attendanceSource,
    //             $lateMins,
    //             $undertimeMins,
    //             $shiftID
    //         );

    //         $stmt->execute();

    //         if ($logDateTime > $newestLog) {
    //             $newestLog = $logDateTime;
    //         }
    //     }
    // }
    // // UPDATE SYNC TRACKER
    // if ($newestLog > $lastSync) {
    //     mysqli_query($conn, $attendance->syncLatestAttendance($newestLog));
    // }
?>

<?php
    // BLOCK WEB ACCESS: CLI / CRON ONLY
    if (php_sapi_name() !== 'cli') {
        http_response_code(403);
        exit('Forbidden');
    }

    // LOG DIRECTORY (OUTSIDE WEB ROOT)
    // Set CELO_LOG_DIR in your environment, or change the default path below.
    $logDir = getenv('CELO_LOG_DIR') ?: '/var/log/celo';
    if (!is_dir($logDir) && !@mkdir($logDir, 0750, true)) {
        $logDir = sys_get_temp_dir(); // fallback if the folder can't be created
    }

    // ERROR LOGGING (NO ERRORS SHOWN IN OUTPUT)
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', $logDir . '/sentry_cron_error.log');

    // PREVENT OVERLAPPING RUNS
    $lock = fopen($logDir . '/sentry_cron.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
        error_log('Sentry cron: previous run still in progress, exiting.');
        exit(0);
    }

    require_once __DIR__ . '/../init.php';
    require_once __DIR__ . '/sentry_fetch_logs.php';

    // DATABASE CONNECTION
    $conn = $database->dbConnect();

    // GET RECENT SYNC DETAILS
    $lastSyncQuery = mysqli_query($conn, $attendance->getLastSyncDetails());
    $lastSync = $lastSyncQuery->fetch_assoc()['last_sync_datetime'];
    // $lastSync = '2025-01-01 00:00:00';

    // SET START AND END DATE WITH BUFFER
    $startDate = date("Y-m-d", strtotime($lastSync . ' -2 days'));
    $endDateCandidate = date("Y-m-d", strtotime($lastSync . ' +7 days'));
    $endDate = ($endDateCandidate > date("Y-m-d")) ? date("Y-m-d") : $endDateCandidate;

    // FETCH EMPLOYEE ID (TBL_ATTENDANCE) / PERSONNEL NUMBER (SENTRY)
    $employees = mysqli_query($conn, $attendance->getEmployeeID());

    $newestLog = $lastSync;

    // PREPARE INSERT ONCE, REUSE FOR EVERY LOG
    $attendanceSource = 'SENTRY';
    $stmt = $conn->prepare("INSERT IGNORE INTO tbl_attendance (empID, logTypeID, attendanceDate, attendanceTime, attendanceSource, lateMins, undertimeMins, shiftID) VALUES (?,?,?,?,?,?,?,?)");
    if (!$stmt) {
        error_log('Prepare failed: ' . $conn->error);
        exit(1);
    }

    $empID = 0;
    $logTypeID = 0;
    $date = '';
    $time = '';
    $lateMins = 0;
    $undertimeMins = 0;
    $shiftID = 0;

    $stmt->bind_param(
        'iisssiii',
        $empID,
        $logTypeID,
        $date,
        $time,
        $attendanceSource,
        $lateMins,
        $undertimeMins,
        $shiftID
    );

    while ($emp = $employees->fetch_assoc()) {
        $logs = $attendance->previewSentryLogs(
            $emp['employeeID'],
            $startDate,
            $endDate
        );
        // $logs = json_decode($logsJson, true);
        if (!is_array($logs) || empty($logs)) continue;

        // GET SHIFT SCHEDULE
        $shiftID = (int) $emp['shiftID'];
        $empID = (int) $emp['id'];
        $startTime = "";
        $endTime = "";
        $shifts = mysqli_query($conn, $attendance->getShiftSchedule($shiftID));
        while ($shift = $shifts->fetch_assoc()) {
            $startTime = $shift['startTime'];
            $endTime = $shift['endTime'];
        }
        $startTimeModified = strtotime($startTime);
        $endTimeModified = strtotime($endTime);

        // LOOPING THROUGH LOGS
        foreach ($logs as $log) {

            // SKIP MALFORMED LOGS
            if (!isset($log['logdate'], $log['logtime'], $log['logtype'])) continue;

            // RESET PER LOG SO VALUES DON'T CARRY OVER TO OTHER ROWS
            $lateMins = 0;
            $undertimeMins = 0;

            // BUILD DATETIME & NORMALIZE TIMEZONE
            $logDateTime = date('Y-m-d H:i:s', strtotime($log['logdate'] . ' ' . $log['logtime']));

            // if ($logDateTime <= $lastSync) continue;

            $date = date("Y-m-d", strtotime($log['logdate']));
            $time = date("H:i:s", strtotime($log['logtime']));
            $timeModified = strtotime($time);

            if ($log['logtype'] == 0) {
                // Time In
                if ($time > $startTime) {
                    $logTypeID = 2; // Late
                    $lateMins = max(0, (int) floor(($timeModified - $startTimeModified) / 60));
                } else {
                    $logTypeID = 1; // Time In
                }
            } else {
                // Time Out
                if ($time < $endTime) {
                    $logTypeID = 3; // Undertime
                    $undertimeMins = max(0, (int) floor(($endTimeModified - $timeModified) / 60));
                } else {
                    $logTypeID = 4; // Time Out
                }
            }

            if (!$stmt->execute()) {
                error_log("Insert failed (emp {$empID}, {$date} {$time}): " . $stmt->error);
                continue; // don't advance the sync marker past a failed insert
            }

            if ($logDateTime > $newestLog) {
                $newestLog = $logDateTime;
            }
        }
    }

    $stmt->close();

    // UPDATE SYNC TRACKER
    if ($newestLog > $lastSync) {
        mysqli_query($conn, $attendance->syncLatestAttendance($newestLog));
    }

    flock($lock, LOCK_UN);
    fclose($lock);
?>