<?php

    class Employees extends Database
    {
        private $employees = 'tbl_employee';
        private $users = 'tbl_users';
        private $department = 'tbl_department';
        private $designation = 'tbl_designation';
        private $attendance = 'tbl_attendance';
        private $logtype = 'tbl_logtype';
        private $shift = 'tbl_shiftschedule';
        private $changeShift = 'tbl_changeshiftrequests';
        private $leaves = 'tbl_leaveapplications';
        private $leaveType = 'tbl_leavetype';
        private $filedOT = 'tbl_filedot';
        private $shifts = 'tbl_shiftschedule';
        private $requirements = 'tbl_requirements';
        private $cashAdvance = 'tbl_cashadvance';
        private $caPaymentHistory = 'tbl_caPaymentHistory';
        private $weekOff = 'tbl_empweekoff';
        private $allowances = 'tbl_allowances';
        private $deductions = 'tbl_deductions';
        private $referral = "tbl_referral";
        private $notifications = "tbl_notifications";
        private $notificationRead = "tbl_notification_reads";
        private $salaryAdj = "tbl_salaryadj";
        private $auditTrail = 'tbl_audittrail';
        private $employeeAudit = 'tbl_auditTrailEmployee';
        private $dbConnect = false;
        private $disputes = "tbl_disputes";
        private $updateEmpInfo = "tbl_updateempinfo";
        private $transition = "tbl_shiftadjustments";
        private $operationsTeam = "tbl_operationsteam";
        private $resignedEmployees = "tbl_resignedemployees";
        public function __construct() {
            $this->dbConnect = $this->dbConnect();
        }

        public function viewActiveEmployees() {
            $team = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->department." AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN ".$this->shifts." AS shifts
                ON employees.shiftID = shifts.shiftID
                WHERE designationID != 12 AND 
                employees.e_status = 'Active'";
            return $team;
        }

        public function viewAllEmployees() {
            $team = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->department." AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN ".$this->shifts." AS shifts
                ON employees.shiftID = shifts.shiftID
                WHERE designationID != 12 AND 
                employees.e_status = 'Active'
                ORDER BY employees.lastName ASC";
            return $team;
        }

        public function viewAllOperations() {
            $team = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->department." AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN ".$this->shifts." AS shifts
                ON employees.shiftID = shifts.shiftID
                WHERE designationID != 12 AND 
                department.departmentID = 1 AND
                employees.e_status = 'Active'
                ORDER BY employees.lastName ASC";
            return $team;
        }

        public function viewAllIT() {
            $team = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->department." AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN ".$this->shifts." AS shifts
                ON employees.shiftID = shifts.shiftID
                WHERE designationID != 12 AND 
                department.departmentID = 4 AND
                employees.e_status = 'Active'
                ORDER BY employees.lastName ASC";
            return $team;
        }
        
        public function viewResignedEmployees() {
            $team = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->department." AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN ".$this->shifts." AS shifts
                ON employees.shiftID = shifts.shiftID
                WHERE designationID != 12 AND
                employees.e_status = 'Inactive'";
            return $team;
        }

        public function recentlyAddedEmployees() {
            $team = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->department." AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN ".$this->shifts." AS shifts
                ON employees.shiftID = shifts.shiftID
                WHERE designationID != 12
                ORDER BY employees.id DESC
                LIMIT 5";
            return $team;
        }

        public function viewRecentEmployees() {
            $team = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->department." AS department
                ON employees.departmentID = department.departmentID
                ORDER BY employees.id DESC 
                LIMIT 5";
            return $team;
        }

        public function viewTeamIT() {
            $team = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->department." AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN ".$this->shifts." AS shifts
                ON employees.shiftID = shifts.shiftID
                WHERE employees.departmentID = 4
                AND employees.e_status = 'Active'
                ORDER BY lastName";
            return $team;
        }

        public function viewTeamOperations() {
            $team = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->department." AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN ".$this->shifts." AS shifts
                ON employees.shiftID = shifts.shiftID
                WHERE employees.departmentID = 1
                AND employees.e_status = 'Active'
                ORDER BY lastName";
            return $team;
        }

        public function viewOperationsTLTeam($teamID) {
            $team = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->department." AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN ".$this->operationsTeam." AS operationsTeam
                ON employees.teamID = operationsTeam.operationsTeamID
                INNER JOIN ".$this->shifts." AS shifts
                ON employees.shiftID = shifts.shiftID
                WHERE employees.departmentID = 1
                AND designationID IN (1,2,3,14,30)
                AND teamID  = '$teamID'
                AND employees.e_status = 'Active'
                ORDER BY lastName";
            return $team;
        }

        public function searchEmail($email) {
            $email = "
                SELECT userID, empID, reset_otp_hash, 
                reset_otp_expires, reset_otp_attempts, 
                reset_otp_used, reset_otp_last_sent
                FROM ".$this->employees." AS employees
                INNER JOIN {$this->users} AS users
                ON employees.id = users.empID
                WHERE employees.emailAddress = '$email'";
            return $email;
        }

        public function sendOTP($userID, $hashedOTP, $otpExpiry) {
            $otp = "
                UPDATE {$this->users} 
                SET 
                    reset_otp_hash = '$hashedOTP',
                    reset_otp_expires = '$otpExpiry'
                WHERE userID = '$userID'";
            return $otp;
        }

        public function updateResetOTPAttempts($userID, $attempts) {
            $otp = "
                UPDATE {$this->users} 
                SET 
                    reset_otp_attempts = $attempts
                WHERE userID = '$userID'";
            return $otp;
        }

        // TESTING NEW CODE
        public function viewDTR($id, $yearMonth) {
            $dtr = "
                SELECT 
                    DATE_FORMAT(all_dates.attendanceDate, '%m/%d/%Y') AS attendanceDate,
                    DATE_FORMAT(all_dates.attendanceDate, '%Y.%m.%d') AS filterDate,
                    DATE_FORMAT(all_dates.attendanceDate, '%a') AS dayOfWeek,
                    CONCAT(DATE_FORMAT(shift.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift.endTime, '%h:%i %p')) AS shift,
                    COALESCE(id, '-') AS id, 
                    COALESCE(attendance.logTypeID, '-') AS logTypeID, 
                    COALESCE(attendance.attendanceSource, '-') AS attendanceSource,
                    COALESCE(logtype.logType, '-') AS logType, 
                    COALESCE(attendance.lateMins, '-') AS lateMins, 
                    COALESCE(attendance.undertimeMins, '-') AS undertimeMins, 
                    COALESCE(DATE_FORMAT(attendance.attendanceTime, '%h:%i %p'), '-') AS attendanceTime,
                    COALESCE(DATE_FORMAT(attendance.attendanceTime, '%h:%i %p'), '-') AS attendanceTime,
                    attendance.latitude,
                    attendance.longitude,
                    weekoff.wo_mon,
                    weekoff.wo_tue,
                    weekoff.wo_wed,
                    weekoff.wo_thu,
                    weekoff.wo_fri,
                    weekoff.wo_sat,
                    weekoff.wo_sun, 
                    transition.type
                FROM 
                    (
                        SELECT DATE('$yearMonth-01') + INTERVAL (a.a + (10 * b.a)) DAY AS attendanceDate
                        FROM 
                            (SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL 
                                    SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL 
                                    SELECT 8 UNION ALL SELECT 9) AS a
                        CROSS JOIN 
                            (SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3) AS b
                        WHERE 
                            DATE('$yearMonth-01') + INTERVAL (a.a + (10 * b.a)) DAY 
                            <= LAST_DAY('$yearMonth-01')
                    ) AS all_dates
                LEFT JOIN 
                    {$this->employees} AS employees ON employees.id = '$id'
                LEFT JOIN 
                    {$this->shift} AS shift ON employees.shiftID = shift.shiftID
                LEFT JOIN 
                    {$this->attendance} AS attendance 
                    ON all_dates.attendanceDate = attendance.attendanceDate 
                    AND attendance.empID = '$id'
                LEFT JOIN 
                    {$this->logtype} AS logtype ON attendance.logTypeID = logtype.logTypeID 
                LEFT JOIN 
                    {$this->weekOff} AS weekoff ON weekoff.empID = employees.id
                LEFT JOIN 
                    {$this->transition} AS transition ON transition.empID = employees.id AND transition.transitionDate = all_dates.attendanceDate
                ORDER BY 
                    all_dates.attendanceDate, attendance.attendanceTime
            ";
            return $dtr;
        }

        public function viewOT($id) {
            $request = "
                SELECT requestID, dateFiled, otDate,
                actualOThours, actualOTmins,
                approvedOThours, approvedOTmins,
                remarks, status
                FROM ".$this->filedOT." AS filedOT
                INNER JOIN ".$this->employees." AS employees
                ON filedOT.empID = employees.id
                WHERE requestID='$id'";
            return $request;
        }

        public function viewFiledOT($id) {
            $request = "
                SELECT requestID, dateFiled, otDate, otType,
                DATE_FORMAT(fromTime, '%h:%i %p') AS fromTime,
                DATE_FORMAT(toTime, '%h:%i %p') AS toTime,
                remarks, status, reason
                FROM ".$this->filedOT." AS filedOT
                INNER JOIN ".$this->employees." AS employees
                ON filedOT.empID = employees.id
                WHERE empID='$id'
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewAllFiledOT() {
            $request = "
                SELECT requestID, dateFiled, otDate, employeeID, otType,
                CONCAT(firstName , ' ', lastName) AS employeeName,
                DATE_FORMAT(fromTime, '%h:%i %p') AS fromTime,
                DATE_FORMAT(toTime, '%h:%i %p') AS toTime,
                remarks, status, reason
                FROM ".$this->filedOT." AS filedOT
                INNER JOIN ".$this->employees." AS employees
                ON filedOT.empID = employees.id
                WHERE e_status = 'Active'";
            return $request;
        }

        public function viewDirectorFiledOT() {
            $request = "
                SELECT requestID, dateFiled, otDate, employeeID, otType,
                CONCAT(firstName , ' ', lastName) AS employeeName,
                DATE_FORMAT(fromTime, '%h:%i %p') AS fromTime,
                DATE_FORMAT(toTime, '%h:%i %p') AS toTime,
                remarks, status
                FROM ".$this->filedOT." AS filedOT
                INNER JOIN ".$this->employees." AS employees
                ON filedOT.empID = employees.id
                WHERE employees.designationID IN (5,8,9)
                AND e_status = 'Active'";
            return $request;
        }

        public function viewAdminFiledOT() {
            $request = "
                SELECT requestID, dateFiled, otDate, employeeID, otType,
                CONCAT(firstName , ' ', lastName) AS employeeName,
                DATE_FORMAT(fromTime, '%h:%i %p') AS fromTime,
                DATE_FORMAT(toTime, '%h:%i %p') AS toTime,
                remarks, status, reason
                FROM ".$this->filedOT." AS filedOT
                INNER JOIN ".$this->employees." AS employees
                ON filedOT.empID = employees.id
                WHERE employees.designationID NOT IN (8,9)
                AND e_status = 'Active'
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewTeamITFiledOT() {
            $request = "
                SELECT requestID, dateFiled, otDate, employeeID, otType,
                CONCAT(firstName , ' ', lastName) AS employeeName,
                DATE_FORMAT(fromTime, '%h:%i %p') AS fromTime,
                DATE_FORMAT(toTime, '%h:%i %p') AS toTime,
                remarks, status, reason
                FROM ".$this->filedOT." AS filedOT
                INNER JOIN ".$this->employees." AS employees
                ON filedOT.empID = employees.id
                INNER JOIN ".$this->department." AS department
                ON department.departmentID = employees.departmentID
                WHERE employees.departmentID = 4 AND employees.designationID IN (10, 13, 19)
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewTeamOperationsFiledOTManager() {
            $request = "
                SELECT requestID, dateFiled, otDate, employeeID, otType,
                CONCAT(firstName , ' ', lastName) AS employeeName,
                DATE_FORMAT(fromTime, '%h:%i %p') AS fromTime,
                DATE_FORMAT(toTime, '%h:%i %p') AS toTime,
                remarks, status, reason
                FROM ".$this->filedOT." AS filedOT
                INNER JOIN ".$this->employees." AS employees
                ON filedOT.empID = employees.id
                INNER JOIN ".$this->department." AS department
                ON department.departmentID = employees.departmentID
                WHERE employees.departmentID = 1
                AND employees.designationID != 5
                AND e_status = 'Active'
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewTeamOperationsFiledOTTL($teamID) {
            $request = "
                SELECT requestID, dateFiled, otDate, employeeID, otType,
                CONCAT(firstName , ' ', lastName) AS employeeName,
                DATE_FORMAT(fromTime, '%h:%i %p') AS fromTime,
                DATE_FORMAT(toTime, '%h:%i %p') AS toTime,
                remarks, status, reason
                FROM ".$this->filedOT." AS filedOT
                INNER JOIN ".$this->employees." AS employees
                ON filedOT.empID = employees.id
                INNER JOIN ".$this->department." AS department
                ON department.departmentID = employees.departmentID
                INNER JOIN ".$this->operationsTeam." AS operationsTeam
                ON employees.teamID = operationsTeam.operationsTeamID
                WHERE employees.departmentID = 1 
                AND employees.designationID IN (1,2,3,14,30)
                AND teamID = '$teamID'
                AND e_status = 'Active'
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function approveFiledOT($requestID, $isPaid, $remarks, $reviewedBy) {
            $request = "
                UPDATE ".$this->filedOT." SET 
                status = 1, 
                isPaid = $isPaid, 
                reviewedBy = '$reviewedBy',
                reviewedAt = CURRENT_TIMESTAMP,
                remarks = '$remarks'
                WHERE requestID = '$requestID'";
            return $request;
        }

        public function disapproveFiledOT($requestID, $remarks, $reviewedBy) {
            $request = "
                UPDATE ".$this->filedOT." SET 
                status = 0, 
                reviewedBy = '$reviewedBy',
                reviewedAt = CURRENT_TIMESTAMP,
                remarks = '$remarks'
                WHERE requestID = '$requestID'";
            return $request;
        }

        public function viewChangeShift($id) {
            $request = "
                SELECT requestID, dateFiled, remarks, status, 
                effectivityStartDate, effectivityEndDate,
                DATE_FORMAT(shift.startTime, '%h:%i %p') AS startTime,
                DATE_FORMAT(shift.endTime, '%h:%i %p') AS endTime
                FROM ".$this->changeShift." AS changeShift
                INNER JOIN ".$this->employees." AS employees
                ON changeShift.empID = employees.id
                INNER JOIN ".$this->shift." AS shift
                ON shift.shiftID = changeShift.requestedShift
                WHERE empID='$id'
                ORDER BY dateFiled DESC";
            return $request;
        }
        
        public function viewAllChangeShiftRequest() {
            $request = "
                SELECT requestID, dateFiled, lastName, firstName, effectivityStartDate, 
                effectivityEndDate, remarks, status, designationID,
                CONCAT(DATE_FORMAT(shift_1.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_1.endTime, '%h:%i %p')) AS currentShift, 
                CONCAT(DATE_FORMAT(shift_2.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_2.endTime, '%h:%i %p')) AS requestedShift
                FROM ".$this->changeShift." AS changeShift
                INNER JOIN ".$this->employees." AS employees
                ON changeShift.empID = employees.id
                INNER JOIN ".$this->shift." AS shift_1
                ON shift_1.shiftID = employees.shiftID
                INNER JOIN ".$this->shift." AS shift_2
                ON shift_2.shiftID = changeShift.requestedShift
                WHERE e_status = 'Active'
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewDirectorChangeShiftRequest() {
            $request = "
                SELECT requestID, dateFiled, lastName, firstName, effectivityStartDate, 
                effectivityEndDate, remarks, status, designationID,
                CONCAT(DATE_FORMAT(shift_1.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_1.endTime, '%h:%i %p')) AS currentShift, 
                CONCAT(DATE_FORMAT(shift_2.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_2.endTime, '%h:%i %p')) AS requestedShift
                FROM ".$this->changeShift." AS changeShift
                INNER JOIN ".$this->employees." AS employees
                ON changeShift.empID = employees.id
                INNER JOIN ".$this->shift." AS shift_1
                ON shift_1.shiftID = employees.shiftID
                INNER JOIN ".$this->shift." AS shift_2
                ON shift_2.shiftID = changeShift.requestedShift
                WHERE employees.designationID IN (5,8,9)
                AND e_status = 'Active'
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewAdminChangeShiftRequest() {
            $request = "
                SELECT requestID, dateFiled, lastName, firstName, effectivityStartDate, 
                effectivityEndDate, remarks, status, designationID,
                CONCAT(DATE_FORMAT(shift_1.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_1.endTime, '%h:%i %p')) AS currentShift, 
                CONCAT(DATE_FORMAT(shift_2.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_2.endTime, '%h:%i %p')) AS requestedShift
                FROM ".$this->changeShift." AS changeShift
                INNER JOIN ".$this->employees." AS employees
                ON changeShift.empID = employees.id
                INNER JOIN ".$this->shift." AS shift_1
                ON shift_1.shiftID = employees.shiftID
                INNER JOIN ".$this->shift." AS shift_2
                ON shift_2.shiftID = changeShift.requestedShift
                WHERE employees.designationID NOT IN (8,9)
                AND e_status = 'Active'
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewChangeShiftRequest() {
            $request = "
                SELECT requestID, dateFiled, lastName, firstName, effectivityStartDate, remarks, status, effectivityEndDate, 
                CONCAT(DATE_FORMAT(shift_1.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_1.endTime, '%h:%i %p')) AS currentShift, 
                CONCAT(DATE_FORMAT(shift_2.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_2.endTime, '%h:%i %p')) AS requestedShift
                FROM ".$this->changeShift." AS changeShift
                INNER JOIN ".$this->employees." AS employees
                ON changeShift.empID = employees.id
                INNER JOIN ".$this->shift." AS shift_1
                ON shift_1.shiftID = employees.shiftID
                INNER JOIN ".$this->shift." AS shift_2
                ON shift_2.shiftID = changeShift.requestedShift";
            return $request;
        }

        public function viewChangeShiftRequestIT() {
            $request = "
                SELECT requestID, dateFiled, lastName, firstName, effectivityStartDate, remarks, status, effectivityEndDate, 
                CONCAT(DATE_FORMAT(shift_1.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_1.endTime, '%h:%i %p')) AS currentShift, 
                CONCAT(DATE_FORMAT(shift_2.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_2.endTime, '%h:%i %p')) AS requestedShift
                FROM ".$this->changeShift." AS changeShift
                INNER JOIN ".$this->employees." AS employees
                ON changeShift.empID = employees.id
                INNER JOIN ".$this->department." AS department
                ON department.departmentID = employees.departmentID
                INNER JOIN ".$this->shift." AS shift_1
                ON shift_1.shiftID = employees.shiftID
                INNER JOIN ".$this->shift." AS shift_2
                ON shift_2.shiftID = changeShift.requestedShift
                WHERE employees.departmentID = 4 AND employees.designationID IN (10, 13, 19)
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewChangeShiftRequestOperationsManager() {
            $request = "
                SELECT requestID, dateFiled, lastName, firstName, effectivityStartDate, remarks, status, effectivityEndDate, 
                CONCAT(DATE_FORMAT(shift_1.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_1.endTime, '%h:%i %p')) AS currentShift, 
                CONCAT(DATE_FORMAT(shift_2.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_2.endTime, '%h:%i %p')) AS requestedShift
                FROM ".$this->changeShift." AS changeShift
                INNER JOIN ".$this->employees." AS employees
                ON changeShift.empID = employees.id
                INNER JOIN ".$this->department." AS department
                ON department.departmentID = employees.departmentID
                INNER JOIN ".$this->shift." AS shift_1
                ON shift_1.shiftID = employees.shiftID
                INNER JOIN ".$this->shift." AS shift_2
                ON shift_2.shiftID = changeShift.requestedShift
                WHERE employees.departmentID = 1
                AND employees.designationID != 5
                AND e_status = 'Active'
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewChangeShiftRequestOperationsTL($teamID) {
            $request = "
                SELECT requestID, dateFiled, lastName, firstName, effectivityStartDate, remarks, status, effectivityEndDate, 
                CONCAT(DATE_FORMAT(shift_1.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_1.endTime, '%h:%i %p')) AS currentShift, 
                CONCAT(DATE_FORMAT(shift_2.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_2.endTime, '%h:%i %p')) AS requestedShift
                FROM ".$this->changeShift." AS changeShift
                INNER JOIN ".$this->employees." AS employees
                ON changeShift.empID = employees.id
                INNER JOIN ".$this->department." AS department
                ON department.departmentID = employees.departmentID
                INNER JOIN ".$this->operationsTeam." AS operationsTeam
                ON employees.teamID = operationsTeam.operationsTeamID
                INNER JOIN ".$this->shift." AS shift_1
                ON shift_1.shiftID = employees.shiftID
                INNER JOIN ".$this->shift." AS shift_2
                ON shift_2.shiftID = changeShift.requestedShift
                WHERE employees.departmentID = 1 
                AND employees.designationID IN (1,2,3,14,30)
                AND teamID = '$teamID'
                AND e_status = 'Active'
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewLeaves($id) {
            $request = "
                SELECT * FROM ".$this->leaves." AS leaves
                INNER JOIN ".$this->employees." AS employees
                ON leaves.empID = employees.id
                INNER JOIN ".$this->leaveType." AS leaveType
                ON leaveType.leaveTypeID = leaves.leaveTypeID
                WHERE empID='$id'
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewAdminLeaveRequests() {
            $request = "
                SELECT * FROM ".$this->leaves." AS leaves
                INNER JOIN ".$this->employees." AS employees
                ON leaves.empID = employees.id
                INNER JOIN ".$this->leaveType." AS leaveType
                ON leaveType.leaveTypeID = leaves.leaveTypeID
                WHERE employees.designationID NOT IN (8,9)
                AND e_status = 'Active'
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewDirectorLeaveRequests() {
            $request = "
                SELECT * FROM ".$this->leaves." AS leaves
                INNER JOIN ".$this->employees." AS employees
                ON leaves.empID = employees.id
                INNER JOIN ".$this->leaveType." AS leaveType
                ON leaveType.leaveTypeID = leaves.leaveTypeID
                WHERE employees.designationID IN (5,8,9)
                AND e_status = 'Active'
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewAllLeaveRequests() {
            $request = "
                SELECT * FROM ".$this->leaves." AS leaves
                INNER JOIN ".$this->employees." AS employees
                ON leaves.empID = employees.id
                INNER JOIN ".$this->leaveType." AS leaveType
                ON leaveType.leaveTypeID = leaves.leaveTypeID
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewLeaveRequests() {
            $request = "
                SELECT * FROM ".$this->leaves." AS leaves
                INNER JOIN ".$this->employees." AS employees
                ON leaves.empID = employees.id
                INNER JOIN ".$this->leaveType." AS leaveType
                ON leaveType.leaveTypeID = leaves.leaveTypeID";
            return $request;
        }

        public function viewLeaveRequestsIT() {
            $request = "
                SELECT * FROM ".$this->leaves." AS leaves
                INNER JOIN ".$this->employees." AS employees
                ON leaves.empID = employees.id
                INNER JOIN ".$this->department." AS department
                ON department.departmentID = employees.departmentID
                INNER JOIN ".$this->leaveType." AS leaveType
                ON leaveType.leaveTypeID = leaves.leaveTypeID
                WHERE employees.departmentID = 4 AND employees.designationID IN (10, 13, 19)
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewLeaveRequestsOperationsTL($teamID) {
            $request = "
                SELECT * FROM ".$this->leaves." AS leaves
                INNER JOIN ".$this->employees." AS employees
                ON leaves.empID = employees.id
                INNER JOIN ".$this->department." AS department
                ON department.departmentID = employees.departmentID
                INNER JOIN ".$this->operationsTeam." AS operationsTeam
                ON employees.teamID = operationsTeam.operationsTeamID
                INNER JOIN ".$this->leaveType." AS leaveType
                ON leaveType.leaveTypeID = leaves.leaveTypeID
                WHERE employees.departmentID = 1
                AND employees.designationID IN (1,2,3,14,30)
                AND teamID = '$teamID'
                AND e_status = 'Active'
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewLeaveRequestsOperationsManager() {
            $request = "
                SELECT * FROM ".$this->leaves." AS leaves
                INNER JOIN ".$this->employees." AS employees
                ON leaves.empID = employees.id
                INNER JOIN ".$this->department." AS department
                ON department.departmentID = employees.departmentID
                INNER JOIN ".$this->leaveType." AS leaveType
                ON leaveType.leaveTypeID = leaves.leaveTypeID
                WHERE employees.departmentID = 1
                AND employees.designationID != 5
                AND e_status = 'Active'
                ORDER BY dateFiled DESC";
            return $request;
        }

        public function viewCashAdvanceApplicationsHR() {
            $cashAdvance = "
                SELECT * FROM {$this->cashAdvance} AS cashAdvance
                INNER JOIN {$this->employees} AS employees
                ON cashAdvance.empID = employees.id
                WHERE e_status = 'Active'";
            return $cashAdvance;
        }

        public function viewCashAdvanceApplicationsOperationsManager() {
            $cashAdvance = "
                SELECT * FROM {$this->cashAdvance} AS cashAdvance
                INNER JOIN {$this->employees} AS employees
                ON cashAdvance.empID = employees.id
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                WHERE employees.departmentID = 1
                AND employees.designationID != 5
                AND e_status = 'Active'";
            return $cashAdvance;
        }

        public function viewCashAdvanceApplicationsOperationsTL($teamID) {
            $cashAdvance = "
                SELECT * FROM {$this->cashAdvance} AS cashAdvance
                INNER JOIN {$this->employees} AS employees
                ON cashAdvance.empID = employees.id
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN ".$this->operationsTeam." AS operationsTeam
                ON employees.teamID = operationsTeam.operationsTeamID
                WHERE employees.departmentID = 1 
                AND employees.designationID IN (1,2,3,14,30)
                AND teamID = '$teamID'
                AND e_status = 'Active'";
            return $cashAdvance;
        }

        public function viewCashAdvanceApplicationsIT() {
            $cashAdvance = "
                SELECT * FROM {$this->cashAdvance} AS cashAdvance
                INNER JOIN {$this->employees} AS employees
                ON cashAdvance.empID = employees.id
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                WHERE employees.departmentID = 4 AND employees.designationID IN (10, 13, 19)";
            return $cashAdvance;
        }

        public function viewCashAdvanceApplications($id) {
            $cashAdvance = "
                SELECT * FROM {$this->cashAdvance} AS cashAdvance
                INNER JOIN {$this->employees} AS employees
                ON cashAdvance.empID = employees.id
                WHERE empID = $id";
            return $cashAdvance;
        }

        public function searchEmployeeID($employeeID) {
            $searchEmployeeID = "
                SELECT * FROM {$this->employees} AS employees 
                WHERE employeeID = '$employeeID'";
            return $searchEmployeeID;
        }

        public function viewNotifications() {
            $notifications = "
                SELECT * FROM {$this->notifications} AS notification
                INNER JOIN {$this->employees} AS employee
                ON notification.created_by = employee.id
                WHERE target_empID IS NULL
                ";
            return $notifications;
        }

        public function viewReadNotifications($notificationID) {
            $read = "
                SELECT * FROM {$this->notificationRead} AS notificationRead
                INNER JOIN {$this->notifications} AS notifications
                ON notificationRead.notificationID = notifications.notificationID
                WHERE notifications.notificationID = $notificationID";
            return $read;
        }

        public function viewUnreadNotifications($notificationID) {
            $unread = "
                SELECT * FROM {$this->employees} AS employees
                WHERE employees.id NOT IN (
                SELECT empID FROM {$this->notificationRead} AS notificationRead
                INNER JOIN {$this->notifications} AS notifications
                ON notificationRead.notificationID = notifications.notificationID
                WHERE notifications.notificationID = $notificationID)
                AND e_status = 'Active'";
            return $unread;
        }

        public function viewEmployees_Notifications($notificationID) {
            $employees = "
                SELECT * FROM {$this->employees} AS employees
                LEFT JOIN {$this->notificationRead} AS notificationRead
                ON employees.id = notificationRead.empID
                AND notificationRead.notificationID = $notificationID
                WHERE e_status = 'Active'";
            return $employees;
        }
 
        public function addNotification($conn, $title, $photoPath, $createdBy) {
            $stmt = $conn->prepare("
                INSERT INTO tbl_notifications (title, photo_path, created_by, created_at)
                VALUES (?, ?, ?, CURRENT_TIMESTAMP)
            ");

            if (!$stmt) {
                throw new Exception("Failed to prepare statement: " . $conn->error);
            }

            $stmt->bind_param(
                "ssi", 
                $title,
                $photoPath,
                $createdBy
            );

            if (!$stmt->execute()) {
                throw new Exception("Failed to execute statement: " . $stmt->error);
            }

            return $stmt->insert_id;
        }

        public function saveNotificationImage($file, $uploadDir) {
            $maxSize = 5 * 1024 * 1024; // 5MB
            $maxWidth = 3000;
            $maxHeight = 3000;

            if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("Image upload failed: " . $file['error']);
            }

            if ($file['size'] <= 0 || $file['size'] > $maxSize) {
                throw new Exception("Invalid image size: " . $file['size']);
            }

            if (!is_uploaded_file($file['tmp_name'])) {
                throw new Exception("Invalid uploaded file.");
            }

            // INSPECT ACTUAL FILE CONTENTS
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            $allowedMime = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png'
            ];

            if (!in_array($mime, array_keys($allowedMime))) {
                throw new Exception("Only JPEG and PNG images are allowed");
            }

            // VERIFY IMAGE STRUCTURE
            $imageInfo = getimagesize($file['tmp_name']);

            if ($imageInfo === false) {
                throw new Exception("Uploaded file is not a valid image.");
            }

            $width = $imageInfo[0];
            $height = $imageInfo[1];

            if ($width <= 0 || $height <= 0 || $width > $maxWidth || $height > $maxHeight) {
                throw new Exception("Invalid image dimensions: {$width}x{$height}");
            }

            // DECODE THE IMAGE
            $image = imagecreatefromstring(file_get_contents($file['tmp_name']));

            if ($image === false) {
                throw new Exception("Unable to process image.");
            }

            // CREATE THE UPLOAD DIRECTORY IF NECESSARY
            if (!is_dir($uploadDir)) {
                if (!mkdir($uploadDir, 0750, true)) {
                    imagedestroy($image);
                    throw new Exception("Unable to create upload directory.");
                }
            }

            // NEVER USE THE SUBMITTED TITLE OR ORIGINAL FILENAME
            $newFileName = bin2hex(random_bytes(16)) . '.png';
            $destination = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $newFileName;

            // SAVE A NEWLY ENCODED PNG
            $saved = imagepng($image, $destination, 6);

            imagedestroy($image);

            if (!$saved) {
                throw new Exception("Failed to save the image.");
            }

            return $newFileName;
        }

            public function saveProfileImage($file, $uploadDir, $employeeID) {
                $maxSize   = 5 * 1024 * 1024; // 5MB
                $maxWidth  = 3000;
                $maxHeight = 3000;

                if (!isset($file['error']) || is_array($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
                    $code = (isset($file['error']) && !is_array($file['error'])) ? $file['error'] : 'invalid';
                    error_log("saveProfileImage upload error code: " . $code);
                    throw new Exception("Image upload failed.");
                }

                if ($file['size'] <= 0 || $file['size'] > $maxSize) {
                    throw new Exception("Image must be 5 MB or smaller.");
                }

                if (!is_uploaded_file($file['tmp_name'])) {
                    throw new Exception("Invalid uploaded file.");
                }

                // INSPECT ACTUAL FILE CONTENTS, NOT THE CLIENT-SENT TYPE
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime  = $finfo->file($file['tmp_name']);

                if (!in_array($mime, ['image/jpeg', 'image/png'], true)) {
                    throw new Exception("Only JPEG and PNG images are allowed.");
                }

                // VERIFY IMAGE STRUCTURE
                $imageInfo = getimagesize($file['tmp_name']);
                if ($imageInfo === false) {
                    throw new Exception("Uploaded file is not a valid image.");
                }

                $width  = $imageInfo[0];
                $height = $imageInfo[1];
                if ($width <= 0 || $height <= 0 || $width > $maxWidth || $height > $maxHeight) {
                    throw new Exception("Image dimensions are too large.");
                }

                // DECODE USING THE VALIDATED TYPE
                $image = ($mime === 'image/png')
                    ? @imagecreatefrompng($file['tmp_name'])
                    : @imagecreatefromjpeg($file['tmp_name']);

                if ($image === false) {
                    throw new Exception("Unable to process image.");
                }

                imagealphablending($image, false);
                imagesavealpha($image, true);

                // SAFE FILENAME: LETTERS AND NUMBERS ONLY
                $safeID = preg_replace('/[^A-Za-z0-9]/', '', (string)$employeeID);
                if ($safeID === '') {
                    imagedestroy($image);
                    throw new Exception("Invalid employee ID.");
                }
                $newFileName = $safeID . '.png';

                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
                    imagedestroy($image);
                    throw new Exception("Unable to create upload directory.");
                }

                $destination = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $newFileName;

                // SAVE A NEWLY ENCODED PNG (strips embedded code and metadata)
                $saved = imagepng($image, $destination, 6);
                imagedestroy($image);

                if (!$saved) {
                    if (is_file($destination)) unlink($destination);
                    throw new Exception("Failed to save the image.");
                }

                return $newFileName;
            }
        
        public function getNotificationInfo($notificationID) {
            $notification = "
                SELECT * FROM {$this->notifications} AS notification
                INNER JOIN {$this->employees} AS employee
                ON notification.created_by = employee.id
                WHERE notificationID = $notificationID";
            return $notification;
        }

        public function updateNotification ($conn, $notificationID, $title, $photoPath) {
            $stmt = $conn->prepare("
                UPDATE {$this->notifications} 
                SET title = ?, photo_path = ?, updated_at = CURRENT_TIMESTAMP
                WHERE notificationID = ?
            ");

            if (!$stmt) {
                throw new Exception("Failed to prepare statement: " . $conn->error);
            }

            $stmt->bind_param(
                "ssi", 
                $title,
                $photoPath,
                $notificationID
            );

            if (!$stmt->execute()) {
                throw new Exception("Failed to execute statement: " . $stmt->error);
            }

            return $stmt->affected_rows;
        }

        public function deleteNotification ($conn, $notificationID) {
            $stmt = $conn->prepare("
                DELETE FROM {$this->notifications} 
                WHERE notificationID = ?
            ");

            if (!$stmt) {
                throw new Exception("Failed to prepare statement: " . $conn->error);
            }

            $stmt->bind_param("i", $notificationID);

            if (!$stmt->execute()) {
                throw new Exception("Failed to execute statement: " . $stmt->error);
            }

            return $stmt->affected_rows;
        }

        public function viewPersonnel() {
            $allPersonnel = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND designationID = 1";
            return $allPersonnel;
        }

        public function viewInactivePersonnel() {
            $inactivePersonnel = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND designationID = 1";
            return $inactivePersonnel;
        }

        public function viewTrainer() {
            $allPersonnel = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND designationID = 14";
            return $allPersonnel;
        }

        public function viewInactiveTrainer() {
            $inactivePersonnel = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND designationID = 14";
            return $inactivePersonnel;
        }

        public function viewSME() {
            $allPersonnel = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND designationID = 3";
            return $allPersonnel;
        }

        public function viewInactiveSME() {
            $inactivePersonnel = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND designationID = 3";
            return $inactivePersonnel;
        }

        public function viewQA() {
            $allPersonnel = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND designationID = 2";
            return $allPersonnel;
        }

        public function viewInactiveQA() {
            $inactivePersonnel = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND designationID = 2";
            return $inactivePersonnel;
        }

        public function viewWorkforce() {
            $allPersonnel = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND designationID = 30";
            return $allPersonnel;
        }

        public function viewInactiveWorkforce() {
            $inactivePersonnel = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND designationID = 30";
            return $inactivePersonnel;
        }

        public function viewTLMan() {
            $allTLQA = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND designationID IN (4,5) ";
            return $allTLQA;
        }

        public function viewInactiveTLMan() {
            $allTLQA = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND designationID IN (4,5)";
            return $allTLQA;
        }

        public function viewRecruitment() {
            $allHR = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND designationID IN (6, 16, 17)";
            return $allHR;
        }

        public function viewInactiveRecruitment() {
            $allHR = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND designationID IN (6, 16, 17)";
            return $allHR;
        }

        public function viewHR() {
            $allHR = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND designationID IN (7,18,31,32,33)";
            return $allHR;
        }

        public function viewInactiveHR() {
            $inactiveHR = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND designationID IN (7,18,31,32,33)";
            return $inactiveHR;
        }

        public function viewAdmin() {
            $allAdmin = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND designationID IN (9,34,35)";
            return $allAdmin;
        }

        public function viewInactiveAdmin() {
            $inactiveAdmin = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND designationID IN (9,34,35)";
            return $inactiveAdmin;
        }

        public function viewFinance() {
            $allFinance = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND designationID IN (8,36,37)";
            return $allFinance;
        }

        public function viewInactiveFinance() {
            $inactiveFinance = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND designationID IN (8,36,37)";
            return $inactiveFinance;
        }

        public function viewBusinessDev() {
            $allFinance = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND designationID IN (20,25)";
            return $allFinance;
        }

        public function viewInactiveBusinessDev() {
            $inactiveFinance = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND designationID IN (20,25)";
            return $inactiveFinance;
        }

        public function viewFacilities() {
            $allFinance = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND designationID IN (21,22,38,39)";
            return $allFinance;
        }

        public function viewInactiveFacilities() {
            $inactiveFinance = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND designationID IN (21,22,38,39)";
            return $inactiveFinance;
        }

        public function viewLogistics() {
            $allFinance = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND designationID = 24";
            return $allFinance;
        }

        public function viewInactiveLogistics() {
            $inactiveFinance = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND designationID = 24";
            return $inactiveFinance;
        }

        public function viewIT() {
            $allAdmin = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND departmentID = 4";
            return $allAdmin;
        }

        public function viewInactiveIT() {
            $inactiveAdmin = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND departmentID = 4";
            return $inactiveAdmin;
        }

        public function viewDirectors() {
            $allAdmin = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Active' AND designationID = 12";
            return $allAdmin;
        }

        public function viewInactiveDirectors() {
            $inactiveAdmin = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->users." AS users
                ON employees.id = users.empID
                WHERE users.status = 'Inactive' AND designationID = 12";
            return $inactiveAdmin;
        }

        public function deactivateUser($id) {
            $deactivate = "
                UPDATE ".$this->users." SET status = 'Inactive' WHERE userID = '$id'";
            return $deactivate;
        }

        public function deactivateUserbyID($id) {
            $deactivate = "
                UPDATE {$this->users} SET 
                status = 'Inactive', 
                activated = 0 
                WHERE empID = {$id}";
            return $deactivate;
        }

        public function reactivateUser($id) {
            $reactivate = "
                UPDATE ".$this->users." SET status = 'Active' WHERE userID = '$id'";
            return $reactivate;
        }

        public function viewUser($id) {
            $user = "
                SELECT * FROM ".$this->users." WHERE userID = '$id'";
            return $user;
        }

        public function viewOperationsTeam() {
            $allTeams = "
                SELECT * FROM ".$this->operationsTeam."";
            return $allTeams;
        }

        public function viewShifts() {
            $allShifts = "
                SELECT shiftID, 
                DATE_FORMAT(startTime, '%h:%i %p') AS startTime, 
                DATE_FORMAT(endTime, '%h:%i %p') AS endTime 
                FROM ".$this->shifts;
            return $allShifts;
        }

        public function viewCurrentShift($id) {
            $currentShift = "
                SELECT * FROM ".$this->employees." AS employees
                INNER JOIN ".$this->shifts." AS shifts
                ON employees.shiftID = shifts.shiftID
                WHERE employees.id = '$id'";
            return $currentShift;
        } 

        public function viewAllEmployee() {
            $allEmployee = "
                SELECT * FROM ".$this->employees."
                WHERE id NOT IN 
                    (SELECT empID FROM ".$this->users.")";
            return $allEmployee;
        }

        public function viewDepartment() {
            $department = "
                SELECT * FROM ".$this->department."";
            return $department;
        }

        public function viewDesignation() {
            $designation = "
                SELECT * FROM ".$this->designation."";
            return $designation;
        }

        public function viewAllShifts() {
            $allShifts = "
                SELECT shiftID, CONCAT(DATE_FORMAT(startTime, '%h:%i %p'), ' - ', DATE_FORMAT(endTime, '%h:%i %p')) AS shift 
                FROM ".$this->shifts;
            return $allShifts;
        }

        public function checkEmail($emailAddress) {
            $checkEmail = "
                SELECT * FROM ".$this->employees." 
                WHERE emailAddress = '".$emailAddress."'";
            return $checkEmail;
        }

        public function checkEmployeeID($employeeID) {
            $checkEmployeeID = "
                SELECT * FROM ".$this->employees." 
                WHERE employeeID = '".$employeeID."'";
            return $checkEmployeeID;
        }

        public function addNewEmployee_prob($conn, $lastName, $firstName, $middleName, $gender, $civilStatus, $address, $dateOfBirth, $placeOfBirth, 
            $sss, $pagIbig, $philhealth, $tin, $emailAddress, $employeeID, $mobileNumber, $departmentID, $designationID, $shiftID, $teamID,
            $basicPay, $dailyRate, $hourlyRate, $vacationLeaves, $sickLeaves, $employmentStatus, $dateHired) {
            $teamIDValue = ($teamID === NULL || $teamID === '') ? "NULL" : "'" . (int)$teamID . "'";
            $e_status = "Active";
            // $addEmployee = "
            //     INSERT INTO ".$this->employees." (lastName, firstName, middleName, gender, civilStatus, address, dateOfBirth, placeOfBirth, 
            //     sss, pagIbig, philhealth, tin, emailAddress, employeeID, mobileNumber, departmentID, designationID, shiftID, teamID, basicPay, dailyRate, hourlyRate, availableVL, availableSL, employmentStatus, dateHired, e_status)
            //     VALUES ('".$lastName."', '".$firstName."', '".$middleName."', '".$gender."', '".$civilStatus."', '".$address."', '".$dateOfBirth."', '".$placeOfBirth."',
            //     '".$sss."', '".$pagIbig."', '".$philhealth."', '".$tin."', '".$emailAddress."', '".$employeeID."', '".$mobileNumber."', 
            //     '".$departmentID."', '".$designationID."', '".$shiftID."', ".$teamIDValue.", '".$basicPay."', '".$dailyRate."', '".$hourlyRate."', '".$vacationLeaves."', '".$sickLeaves."', '".$employmentStatus."', '".$dateHired."', 'Active')";

            $stmt = $conn->prepare("
                INSERT INTO ".$this->employees."
                (
                    lastName, firstName, middleName, gender, 
                    civilStatus, address, dateOfBirth, placeOfBirth, 
                    sss, pagIbig, philhealth, tin, emailAddress, 
                    employeeID, mobileNumber, departmentID, designationID, 
                    shiftID, teamID, basicPay, dailyRate, hourlyRate, 
                    availableVL, availableSL, employmentStatus, dateHired, e_status
                )
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
                ");

                if (!$stmt) {
                    throw new Exception("Failed to prepare statement: " . $conn->error);
                }

                $stmt->bind_param(
                    "sssssssssssssssiiiidddiisss",
                    $lastName, $firstName, $middleName, $gender,
                    $civilStatus, $address, $dateOfBirth, $placeOfBirth,
                    $sss, $pagIbig, $philhealth, $tin, $emailAddress,
                    $employeeID, $mobileNumber, $departmentID, $designationID, 
                    $shiftID, $teamIDValue, $basicPay, $dailyRate, $hourlyRate,
                    $vacationLeaves, $sickLeaves, $employmentStatus, $dateHired, $e_status
                );

                if (!$stmt->execute()) {
                    throw new Exception("Failed to execute statement: " . $stmt->error);
                }

            return $stmt->insert_id;
        }

        public function addNewEmployee_reg($conn, $lastName, $firstName, $middleName, $gender, $civilStatus, $address, $dateOfBirth, $placeOfBirth, 
            $sss, $pagIbig, $philhealth, $tin, $emailAddress, $employeeID, $mobileNumber, $departmentID, $designationID, $shiftID, $teamID,
            $basicPay, $dailyRate, $hourlyRate, $vacationLeaves, $sickLeaves, $employmentStatus, $dateHired, $dateRegularized) {
            $teamIDValue = ($teamID === NULL || $teamID === '') ? "NULL" : "'" . (int)$teamID . "'";
            $e_status = "Active";
            // $addEmployee = "
            //     INSERT INTO ".$this->employees." (lastName, firstName, middleName, gender, civilStatus, address, dateOfBirth, placeOfBirth, 
            //     sss, pagIbig, philhealth, tin, emailAddress, employeeID, mobileNumber, departmentID, designationID, shiftID, teamID, basicPay, dailyRate, hourlyRate, availableVL, availableSL, employmentStatus, dateHired, dateRegularized, e_status)
            //     VALUES ('".$lastName."', '".$firstName."', '".$middleName."', '".$gender."', '".$civilStatus."', '".$address."', '".$dateOfBirth."', '".$placeOfBirth."',
            //     '".$sss."', '".$pagIbig."', '".$philhealth."', '".$tin."', '".$emailAddress."', '".$employeeID."', '".$mobileNumber."', 
            //     '".$departmentID."', '".$designationID."', '".$shiftID."', ".$teamIDValue.", '".$basicPay."', '".$dailyRate."', '".$hourlyRate."', '".$vacationLeaves."', '".$sickLeaves."', '".$employmentStatus."', '".$dateHired."', '".$dateRegularized."', 'Active')";

            $stmt = $conn->prepare("
                INSERT INTO " . $this->employees . "
                (
                    lastName, firstName, middleName, gender,
                    civilStatus, address, dateOfBirth, placeOfBirth,
                    sss, pagIbig, philhealth, tin, emailAddress, employeeID,
                    mobileNumber, departmentID, designationID, shiftID, teamID,
                    basicPay, dailyRate, hourlyRate, availableVL, availableSL,
                    employmentStatus, dateHired, dateRegularized, e_status
                )
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
                ");

                if (!$stmt) {
                    throw new Exception("Failed to prepare statement: " . $conn->error);
                }

                $stmt->bind_param(
                    "sssssssssssssssiiiidddiissss",
                    $lastName, $firstName, $middleName, $gender,
                    $civilStatus, $address, $dateOfBirth, $placeOfBirth,
                    $sss, $pagIbig, $philhealth, $tin, $emailAddress, $employeeID,
                    $mobileNumber, $departmentID, $designationID, $shiftID, $teamIDValue,
                    $basicPay, $dailyRate, $hourlyRate, $vacationLeaves, $sickLeaves,
                    $employmentStatus, $dateHired, $dateRegularized, $e_status
                );

                if (!$stmt->execute()) {
                    throw new Exception("Failed to execute statement: " . $stmt->error);
                }

            return $stmt->insert_id;
        }

        public function addEmployeeRequirements($conn, $employeeID, $req_sss, $req_pagIbig, $req_philhealth, $req_tin, $req_nbi, $req_medicalExam, $req_2x2pic, $req_vaccineCard, $req_psa, $req_validID, $req_helloMoney) {
            // $addRequirement = "
            //     INSERT INTO ".$this->requirements." (empID, req_sss, req_pagIbig, req_philhealth, req_tin, req_nbi, req_medicalExam, req_2x2pic, req_vaccineCard, req_psa, req_validID, req_helloMoney)
            //     VALUES ('".$employeeID."', '".$req_sss."', '".$req_pagIbig."', '".$req_philhealth."', '".$req_tin."', '".$req_nbi."', '".$req_medicalExam."', '".$req_2x2pic."', '".$req_vaccineCard."', '".$req_psa."', '".$req_validID."', '".$req_helloMoney."')";

            $stmt = $conn->prepare("
            INSERT INTO ".$this->requirements."
            (
                empID, req_sss, req_pagIbig, req_philhealth, 
                req_tin, req_nbi, req_medicalExam, req_2x2pic, 
                req_vaccineCard, req_psa, req_validID, req_helloMoney
            )
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
            ");

            if (!$stmt) {
                throw new Exception("Failed to prepare statement: " . $conn->error);
            }

            $stmt->bind_param(
                "iiiiiiiiiiii",
                $employeeID, $req_sss, $req_pagIbig, $req_philhealth, 
                $req_tin, $req_nbi, $req_medicalExam, $req_2x2pic, 
                $req_vaccineCard, $req_psa, $req_validID, $req_helloMoney
            );

            if (!$stmt->execute()) {
                throw new Exception("Failed to execute statement: " . $stmt->error);
            }
            return true;
        }

        public function addEmployeeWeekOff($conn, $employeeID, $wo_mon, $wo_tue, $wo_wed, $wo_thu, $wo_fri, $wo_sat, $wo_sun) {
            // $addWeekOff = "
            //     INSERT INTO ".$this->weekOff." (empID, wo_mon, wo_tue, wo_wed, wo_thu, wo_fri, wo_sat, wo_sun)
            //     VALUES ('".$employeeID."', '".$wo_mon."', '".$wo_tue."', '".$wo_wed."', '".$wo_thu."', '".$wo_fri."', '".$wo_sat."', '".$wo_sun."')";

            $stmt = $conn->prepare("
                INSERT INTO ".$this->weekOff."
                (
                    empID, wo_mon, wo_tue, wo_wed, 
                    wo_thu, wo_fri, wo_sat, wo_sun
                )
                    VALUES (?,?,?,?,?,?,?,?)
                ");

                if (!$stmt) {
                    throw new Exception("Failed to prepare statement: " . $conn->error);
                }

                $stmt->bind_param(
                    "iiiiiiii",
                    $employeeID, $wo_mon, $wo_tue, $wo_wed, 
                    $wo_thu, $wo_fri, $wo_sat, $wo_sun, 
                );

                if (!$stmt->execute()) {
                    throw new Exception("Failed to execute statement: " . $stmt->error);
                }
            return true;
        }

        public function updateEmployeeInfo_reg($updateUserID, $updateLastName, $updateFirstName, $updateMiddleName, $updateGender, $updateCivilStatus, $updateAddress, 
            $updateDateOfBirth, $updatePlaceOfBirth, $updateSSS, $updatePagIbig, $updatePhilhealth, $updateTIN, $updateEmailAddress, 
            $updateEmployeeID, $updateMobileNumber, $updateDepartmentID, $updateDesignationID, $updateShiftID, $updateTeamID, $updateBasicPay, $updateDailyRate, $updateHourlyRate, 
            $updateVacationLeaves, $updateSickLeaves, $updateEmploymentStatus, $updateDateHired, $updateDateRegularized) {
            
            $teamIDValue = ($updateTeamID === NULL || $updateTeamID === '') ? "NULL" : "'" . (int)$updateTeamID . "'";
            
            $updateEmployee = "
                UPDATE ".$this->employees." AS employees 
                SET lastName = '$updateLastName',
                firstName = '$updateFirstName',
                middleName = '$updateMiddleName',
                gender = '$updateGender',
                civilStatus = '$updateCivilStatus',
                address = '$updateAddress',
                dateOfBirth = '$updateDateOfBirth',
                placeOfBirth = '$updatePlaceOfBirth',
                sss = '$updateSSS',
                pagIbig = '$updatePagIbig',
                philhealth = '$updatePhilhealth',
                tin = '$updateTIN',
                emailAddress = '$updateEmailAddress',
                employeeID = '$updateEmployeeID',
                mobileNumber = '$updateMobileNumber',
                departmentID = '$updateDepartmentID',
                designationID = '$updateDesignationID',
                shiftID = '$updateShiftID', 
                teamID = $teamIDValue,
                basicPay = '$updateBasicPay',
                dailyRate = '$updateDailyRate',
                hourlyRate = '$updateHourlyRate',
                availableVL = '$updateVacationLeaves',
                availableSL = '$updateSickLeaves', 
                employmentStatus = '$updateEmploymentStatus',
                dateHired = '$updateDateHired',
                dateRegularized = '$updateDateRegularized'
                WHERE id = '$updateUserID'";
            return $updateEmployee;
        }

        public function updateEmployeeInfo_prob($updateUserID, $updateLastName, $updateFirstName, $updateMiddleName, $updateGender, $updateCivilStatus, $updateAddress, 
            $updateDateOfBirth, $updatePlaceOfBirth, $updateSSS, $updatePagIbig, $updatePhilhealth, $updateTIN, $updateEmailAddress, 
            $updateEmployeeID, $updateMobileNumber, $updateDepartmentID, $updateDesignationID, $updateShiftID, $updateTeamID, $updateBasicPay, $updateDailyRate, $updateHourlyRate, 
            $updateVacationLeaves, $updateSickLeaves, $updateEmploymentStatus, $updateDateHired) {
            
            $teamIDValue = ($updateTeamID === NULL || $updateTeamID === '') ? "NULL" : "'" . (int)$updateTeamID . "'";

            $updateEmployee = "
                UPDATE ".$this->employees." AS employees 
                SET lastName = '$updateLastName',
                firstName = '$updateFirstName',
                middleName = '$updateMiddleName',
                gender = '$updateGender',
                civilStatus = '$updateCivilStatus',
                address = '$updateAddress',
                dateOfBirth = '$updateDateOfBirth',
                placeOfBirth = '$updatePlaceOfBirth',
                sss = '$updateSSS',
                pagIbig = '$updatePagIbig',
                philhealth = '$updatePhilhealth',
                tin = '$updateTIN',
                emailAddress = '$updateEmailAddress',
                employeeID = '$updateEmployeeID',
                mobileNumber = '$updateMobileNumber',
                departmentID = '$updateDepartmentID',
                designationID = '$updateDesignationID',
                shiftID = '$updateShiftID', 
                teamID = $teamIDValue, 
                basicPay = '$updateBasicPay',
                dailyRate = '$updateDailyRate',
                hourlyRate = '$updateHourlyRate',
                availableVL = '$updateVacationLeaves',
                availableSL = '$updateSickLeaves', 
                employmentStatus = '$updateEmploymentStatus',
                dateHired = '$updateDateHired'
                WHERE id = '$updateUserID'";
            return $updateEmployee;
        }

        public function updateEmployeeRequirements($empID, $updateSSS, $updatePagIbig, $updatePhilhealth, $updateTIN, $updateNBI, $updateMedicalExam, $update2x2pic, $updateVaccineCard, $updatePSA, $updateValidID, $updateHelloMoney) {
            $updateRequirement = "
                UPDATE ".$this->requirements." AS requirements SET
                req_sss = '$updateSSS',
                req_pagIbig = '$updatePagIbig',
                req_philhealth = '$updatePhilhealth',
                req_tin = '$updateTIN',
                req_nbi = '$updateNBI', 
                req_medicalExam = '$updateMedicalExam',
                req_2x2pic = '$update2x2pic',
                req_vaccineCard = '$updateVaccineCard',
                req_psa = '$updatePSA',
                req_validID = '$updateValidID',
                req_helloMoney = '$updateHelloMoney'
                WHERE empID = '$empID'";
            return $updateRequirement;
        }

        public function updateEmployeeWeekOff($empID, $wo_mon, $wo_tue, $wo_wed, $wo_thu, $wo_fri, $wo_sat, $wo_sun) {
            $updateWeekOff = "
                UPDATE ".$this->weekOff." AS weekOff SET
                wo_mon = '$wo_mon',
                wo_tue = '$wo_tue',
                wo_wed = '$wo_wed',
                wo_thu = '$wo_thu',
                wo_fri = '$wo_fri',
                wo_sat = '$wo_sat',
                wo_sun = '$wo_sun'
                WHERE empID = '$empID'";
            return $updateWeekOff;
        }

        public function getEmployeeInfo($id) {
            $employeeInfo = "
                SELECT id, lastName, firstName, middleName, gender, civilStatus, address,
                placeOfBirth, sss, pagIbig, philhealth, tin, emailAddress, employeeID, 
                mobileNumber, departmentName, position, basicPay, dailyRate, hourlyRate,
                availableVL, availableSL, req_sss, req_pagIbig, req_philhealth, req_tin, req_nbi,
                req_medicalExam, req_2x2pic, req_vaccineCard, req_psa, req_validID, req_helloMoney,
                employmentStatus, dateRegularized, leavePoints, clearanceForm, resignationStatus,
                wo_mon, wo_tue, wo_wed, wo_thu, wo_fri, wo_sat, wo_sun, 
                renderedDays, teamName, operationsTeamID, teamName, dateOfBirth, dateHired,
                DATE_FORMAT(shifts.startTime, '%h:%i %p') AS startTime, 
                DATE_FORMAT(shifts.endTime, '%h:%i %p') AS endTime,
                DATE_FORMAT(dateOfBirth, '%b %e, %Y') AS birthDate, 
                DATE_FORMAT(dateHired, '%b %e, %Y') AS hiredDate
                FROM ".$this->employees." AS employees
                INNER JOIN ".$this->shifts." AS shifts
                ON shifts.shiftID = employees.shiftID
                INNER JOIN ".$this->department." AS department
                ON department.departmentID = employees.departmentID
                INNER JOIN ".$this->designation." AS designation
                ON designation.designationID = employees.designationID
                INNER JOIN ".$this->requirements." AS requirements
                ON requirements.empID = employees.id
                INNER JOIN ".$this->weekOff." AS weekOff
                ON weekOff.empID = employees.id
                LEFT JOIN ".$this->operationsTeam." AS operationsTeam
                ON employees.teamID = operationsTeam.operationsTeamID
                WHERE employees.id = '$id'";
            return $employeeInfo;
        }

        public function viewAttendance(){
            $attendance = "
                SELECT id, firstName, lastName, emailAddress, 
                mobileNumber, employeeID, 
                DATE_FORMAT(startTime, '%h:%i %p') AS startTime, 
                DATE_FORMAT(endTime, '%h:%i %p') AS endTime
                FROM ".$this->attendance." AS attendance
                INNER JOIN ".$this->employees." AS employees
                ON attendance.empID = employees.id
                INNER JOIN ".$this->logtype." AS logtype
                ON attendance.logTypeID = logtype.logTypeID
                INNER JOIN ".$this->shift." AS shift
                ON employees.shiftID = shift.shiftID";
            return $attendance;
        }

        public function getLeaveInfo($leaveID) {
            $request = "
                SELECT requestID, employees.employeeID, leaves.leaveTypeID,
                leaveType, remarks, status, attachment, employees.designationID,
                CONCAT(employees.firstName, ' ', employees.lastName) AS employeeName, isPaid,
                DATE_FORMAT(dateFiled, '%M %d, %Y') AS dateFiled,
                DATE_FORMAT(effectivityStartDate, '%M %d, %Y') AS effectivityStartDate,
                DATE_FORMAT(effectivityEndDate, '%M %d, %Y') AS effectivityEndDate, 
                reason, CONCAT(reviewer.firstName, ' ', reviewer.lastName) AS reviewedBy,
                DATE_FORMAT(reviewedAt, '%b %d, %Y %h:%i %p') AS reviewedAt
                FROM ".$this->leaves." AS leaves
                INNER JOIN ".$this->employees." AS employees
                ON leaves.empID = employees.id
                INNER JOIN ".$this->leaveType." AS leaveType
                ON leaveType.leaveTypeID = leaves.leaveTypeID
                LEFT JOIN ".$this->employees." AS reviewer
                ON reviewer.id = leaves.reviewedBy
                WHERE requestID = '$leaveID'";
            return $request;
        }

        public function getChangeShiftInfo($changeShiftID) {
            $request = "
                SELECT requestID, employeeID, remarks, status,
                CONCAT(firstName, ' ', lastName) AS employeeName, designationID,
                CONCAT(DATE_FORMAT(shift_1.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_1.endTime, '%h:%i %p')) AS currentShift,
                CONCAT(DATE_FORMAT(shift_2.startTime, '%h:%i %p'), ' - ', DATE_FORMAT(shift_2.endTime, '%h:%i %p')) AS requestedShift,
                DATE_FORMAT(dateFiled, '%M %d, %Y') AS dateFiled,
                DATE_FORMAT(effectivityStartDate, '%M %d, %Y') AS effectivityStartDate, 
                DATE_FORMAT(effectivityEndDate, '%M %d, %Y') AS effectivityEndDate
                FROM ".$this->changeShift." AS changeShift
                INNER JOIN ".$this->employees." AS employees
                ON changeShift.empID = employees.id
                INNER JOIN ".$this->shift." AS shift_1
                ON shift_1.shiftID = employees.shiftID
                INNER JOIN ".$this->shift." AS shift_2
                ON shift_2.shiftID = changeShift.requestedShift
                WHERE requestID = '$changeShiftID'";
            return $request;
        }

        public function getOTInfo($otID) {
            $request = "
                SELECT requestID, employees.employeeID, remarks, status, otType, employees.designationID,
                DATE_FORMAT(fromTime, '%h:%i %p') AS fromTime,
                DATE_FORMAT(toTime, '%h:%i %p') AS toTime, isPaid,
                CONCAT(employees.firstName, ' ', employees.lastName) AS employeeName,
                DATE_FORMAT(dateFiled, '%M %d, %Y') AS dateFiled, 
                DATE_FORMAT(otDate, '%M %d, %Y') AS otDate,
                reason, CONCAT(reviewer.firstName, ' ', reviewer.lastName) AS reviewedBy,
                DATE_FORMAT(reviewedAt, '%b %d, %Y %h:%i %p') AS reviewedAt
                FROM ".$this->filedOT." AS filedOT
                INNER JOIN ".$this->employees." AS employees
                ON filedOT.empID = employees.id
                LEFT JOIN ".$this->employees." AS reviewer
                ON reviewer.id = filedOT.reviewedBy
                WHERE requestID = '$otID'";
            return $request;
        }

        public function viewAllLeaveType() {
            $leaveType = "SELECT * FROM ".$this->leaveType;
            return $leaveType;
        }

        public function fileOT($employeeID, $otDate, $otType, $fromTime, $toTime, $reason) {
            $fileOT = "
                INSERT INTO ".$this->filedOT." (empID, dateFiled, otDate, otType, fromTime, toTime, reason)
                VALUES ('$employeeID', CURRENT_TIMESTAMP, '$otDate', '$otType', '$fromTime', '$toTime', '$reason')";
            return $fileOT;
        }

        public function viewLastOT() {
            $request = "
                SELECT requestID
                FROM ".$this->filedOT."
                ORDER BY requestID DESC
                LIMIT 1";
            return $request;
        }

        public function fileLeave($employeeID, $leaveTypeID, $effectivityStartDate, $effectivityEndDate, $reason, $status) {
            $fileLeave = "
                INSERT INTO ".$this->leaves." (empID, dateFiled, leaveTypeID, effectivityStartDate, effectivityEndDate, reason, status, attachment)
                VALUES ('$employeeID', CURRENT_TIMESTAMP, '$leaveTypeID', '$effectivityStartDate', '$effectivityEndDate', '$reason', '$status', NULL)";
            return $fileLeave;
        }

        public function fileLeaveWithAttachment($employeeID, $leaveTypeID, $effectivityStartDate, $effectivityEndDate, $reason, $status, $attachment) {
            $fileLeave = "
                INSERT INTO ".$this->leaves." (empID, dateFiled, leaveTypeID, effectivityStartDate, effectivityEndDate, reason, status, attachment)
                VALUES ('$employeeID', CURRENT_TIMESTAMP, '$leaveTypeID', '$effectivityStartDate', '$effectivityEndDate', '$reason', '$status', '$attachment')";
            return $fileLeave;
        }

        public function fileLeaveWithPhoto($employeeID, $leaveTypeID, $effectivityStartDate, $effectivityEndDate, $remarks, $status, $photoUpload) {
            $fileLeave = "
                INSERT INTO ".$this->leaves." (empID, dateFiled, leaveTypeID, effectivityStartDate, effectivityEndDate, remarks, status, photoUpload)
                VALUES ('$employeeID', CURRENT_TIMESTAMP, '$leaveTypeID', '$effectivityStartDate', '$effectivityEndDate', '$remarks', '$status', '$photoUpload')";
            return $fileLeave;
        }

        public function viewLastLeave() {
            $request = "
                SELECT requestID
                FROM ".$this->leaves."
                ORDER BY requestID DESC
                LIMIT 1";
            return $request;
        }

        public function fileRequestWithDate($employeeID, $newshift, $startDate, $endDate, $remarks, $status) {
            $fileRequest = "
                INSERT INTO ".$this->changeShift." (empID, dateFiled, requestedShift, effectivityStartDate, effectivityEndDate, remarks, status)
                VALUES ('$employeeID', CURRENT_TIMESTAMP, '$newshift', '$startDate', '$endDate', '$remarks', '$status')";
            return $fileRequest;
        }

        public function fileRequest($employeeID, $newshift, $remarks, $status) {
            $fileRequest = "
                INSERT INTO ".$this->changeShift." (empID, dateFiled, requestedShift, remarks, status)
                VALUES ('$employeeID', CURRENT_TIMESTAMP, '$newshift', '$remarks', '$status')";
            return $fileRequest;
        }

        public function viewLastRequest() {
            $request = "
                SELECT requestID
                FROM ".$this->changeShift."
                ORDER BY requestID DESC
                LIMIT 1";
            return $request;
        }

        public function approvePaidLeave($requestID, $reviewedBy, $remarks) {
            $approveRequest = "
                UPDATE ".$this->leaves." SET 
                status = 'Approved', 
                isPaid = 1, 
                reviewedBy = '$reviewedBy',
                reviewedAt = CURRENT_TIMESTAMP, 
                remarks = '$remarks'
                WHERE requestID = '$requestID'";
            return $approveRequest;
        }

        public function approveUnpaidLeave($requestID, $reviewedBy, $remarks) {
            $approveRequest = "
                UPDATE ".$this->leaves." SET 
                status = 'Approved',
                reviewedBy = '$reviewedBy', 
                reviewedAt = CURRENT_TIMESTAMP,
                remarks = '$remarks'
                WHERE requestID = '$requestID'";
            return $approveRequest;
        }

        public function deductSickLeave($id) {
            $deductLeave = "
                UPDATE {$this->employees} SET
                availableSL = availableSL - 1
                WHERE id = $id";
            return $deductLeave;
        }

        public function deductVacationLeave($id) {
            $deductLeave = "
                UPDATE {$this->employees} SET
                availableVL = availableVL - 1, 
                leavePoints = leavePoints - 1
                WHERE id = $id";
            return $deductLeave;
        }

        public function approveChangeShift($requestID) {
            $approveRequest = "
                UPDATE ".$this->changeShift." SET status = 'Approved'
                WHERE requestID = '$requestID'";
            return $approveRequest;
        }

        public function approveCashAdvance($requestID) {
            $approveRequest = "
                UPDATE ".$this->cashAdvance." SET request_status = 'Approved'
                WHERE requestID = '$requestID'";
            return $approveRequest;
        }

        public function disapproveCashAdvance($requestID) {
            $disapproveRequest = "
                UPDATE ".$this->cashAdvance." SET request_status = 'Disapproved'
                WHERE requestID = '$requestID'";
            return $disapproveRequest;
        }

        public function disapproveLeave($requestID, $reviewedBy, $remarks) {
            $disapproveRequest = "
                UPDATE ".$this->leaves." SET 
                status = 'Disapproved',
                reviewedBy = '$reviewedBy',
                reviewedAt = CURRENT_TIMESTAMP,
                remarks = '$remarks'
                WHERE requestID = '$requestID'";
            return $disapproveRequest;
        }

        public function viewLeaveInfo($requestID) {
            $request = "
                SELECT empID, leaves.leaveTypeID
                FROM ".$this->leaves." AS leaves
                INNER JOIN ".$this->employees." AS employees
                ON leaves.empID = employees.id
                INNER JOIN ".$this->leaveType." AS leaveType
                ON leaveType.leaveTypeID = leaves.leaveTypeID
                WHERE requestID = '$requestID'";
            return $request;
        }

        public function viewChangeShiftInfo($requestID) {
            $request = "
                SELECT requestID, empID, requestedShift, 
                effectivityStartDate, effectivityEndDate, dateFiled
                FROM ".$this->changeShift." AS changeShift
                INNER JOIN ".$this->employees." AS employees
                ON changeShift.empID = employees.id
                INNER JOIN ".$this->shift." AS shift_1
                ON shift_1.shiftID = employees.shiftID
                INNER JOIN ".$this->shift." AS shift_2
                ON shift_2.shiftID = changeShift.requestedShift
                WHERE requestID = '$requestID'";
            return $request;
        }

        public function viewCashAdvanceInfo($requestID) {
            $request = "
                SELECT requestID, empID
                FROM ".$this->cashAdvance." AS cashAdvance
                INNER JOIN ".$this->employees." AS employees
                ON cashAdvance.empID = employees.id
                WHERE requestID = '$requestID'";
            return $request;
        }

        public function viewOTInfo($requestID) {
            $request = "
                SELECT empID
                FROM ".$this->filedOT." AS filedOT
                INNER JOIN ".$this->employees." AS employees
                ON filedOT.empID = employees.id
                WHERE requestID = '$requestID'";
            return $request;
        }

        public function viewSalaryAdjInfo($salaryAdjID) {
            $request = "
                SELECT empID, basicPay, suggestedSalary
                FROM ".$this->salaryAdj." AS salaryAdj
                INNER JOIN ".$this->employees." AS employees
                ON salaryAdj.empID = employees.id
                WHERE salaryAdjID = '$salaryAdjID'";
            return $request;
        }

        public function updateEmployeeSalary($id, $newSalary, $newDailyRate, $newHourlyRate) {
            $updateEmployeeSalary = "
                UPDATE {$this->employees} SET
                basicPay = '$newSalary',
                dailyRate = '$newDailyRate',
                hourlyRate = '$newHourlyRate'
                WHERE id = '$id'";
            return $updateEmployeeSalary;
        }

        public function fileCashAdvance($id, $amount, $monthsToPay, $monthlyAmmortization, $remainingAmount, $cutoffStart, $payrollcutoffStart, $payrollcutoffEnd, $ca_status, $requestorID, $request_status) {
            $fileCashAdvance = "
                INSERT INTO ".$this->cashAdvance." (empID, dateFiled, amount, monthsToPay, monthlyAmmortization, remainingAmount, cutoffStart, payrollCutoffStart, payrollCutoffEnd, ca_status, requestorID, request_status)
                VALUES ('$id', CURRENT_TIMESTAMP, '$amount', '$monthsToPay', '$monthlyAmmortization', '$remainingAmount', '$cutoffStart', '$payrollcutoffStart', '$payrollcutoffEnd', '$ca_status', '$requestorID', '$request_status')";
            return $fileCashAdvance;
        }

        public function viewLastCashAdvance() {
            $request = "
                SELECT requestID
                FROM ".$this->cashAdvance."
                ORDER BY requestID DESC
                LIMIT 1";
            return $request;
        }

        public function updateShift($empID, $shiftID) {
            $updateShift = "
                UPDATE ".$this->employees." SET shiftID = '$shiftID'
                WHERE id = '$empID'";
            return $updateShift;
        }

        public function insertTransitionDay($empID, $transitionDate) {
            $insertTransitionDay = "
                INSERT INTO ".$this->transition." (empID, transitionDate, type)
                VALUES ('$empID', '$transitionDate', 'ADJ')";
            return $insertTransitionDay;
        }

        public function disapproveChangeShift($requestID) {
            $disapproveRequest = "
                UPDATE ".$this->changeShift." SET status = 'Disapproved'
                WHERE requestID = '$requestID'";
            return $disapproveRequest;
        }

        public function viewEmployeeAttendance() {
            $employeeAttendance = "
                SELECT id, firstName, lastName, mobileNumber, employeeID, 
                emailAddress, availableVL, availableSL,
                DATE_FORMAT(startTime, '%h:%i %p') AS startTime, 
                DATE_FORMAT(endTime, '%h:%i %p') AS endTime 
                FROM ".$this->employees." AS employees
                INNER JOIN ".$this->department." AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN ".$this->shifts." AS shifts
                ON employees.shiftID = shifts.shiftID
                WHERE designationID != 12
                AND e_status = 'Active'
                ORDER BY employeeID ASC";
            return $employeeAttendance;
        }
        
        public function viewEmployee($id) {
            $employee = "
                SELECT * FROM ".$this->employees."
                WHERE id = '$id'";
            return $employee;
        }

        public function viewApprovedSickLeaves($id) {
            $approvedSickLeaves = "
                SELECT * FROM ".$this->leaves." AS leaves
                INNER JOIN ".$this->employees." AS employees
                ON leaves.empID = employees.id
                INNER JOIN ".$this->leaveType." AS leaveType
                ON leaveType.leaveTypeID = leaves.leaveTypeID
                WHERE empID = '$id' AND 
                (leaves.leaveTypeID = 1 AND leaves.status = 'Approved')";
            return $approvedSickLeaves;
        }

        public function viewLeavePoints($id) {
            $leavePoints = "
                SELECT leavePoints, carryOverVLPoints
                FROM ".$this->employees."
                WHERE id = '$id'";
            return $leavePoints;
        }
        public function addReferral($referrer_empID, $referee_empID) {
            $addReferral = "
                INSERT INTO ".$this->referral." (referrer_empID, referee_empID)
                VALUES ('$referrer_empID', '$referee_empID')";
            return $addReferral;
        }

        public function getAllReferral($id) {
            $getAllReferral = "
                SELECT referral.referralID, referral.referrer_empID, 
                referral.referee_empID, employees.firstName, employees.lastName, 
                employees.employeeID, employees.dateHired, employees.employmentStatus,
                referral.threeMonths_status, referral.sixMonths_status
                FROM ".$this->referral." AS referral
                INNER JOIN ".$this->employees." AS employees
                ON referral.referee_empID = employees.id
                WHERE referral.referrer_empID = '$id'";
            return $getAllReferral;
        }

        public function resignEmployee($id, $resignationStatus, $clearanceForm) {
            $resignEmployee = "
                UPDATE ".$this->employees." SET 
                employmentStatus = 'Resigned',
                resignationStatus = '$resignationStatus',
                e_status = 'Inactive',
                clearanceForm = '$clearanceForm'
                WHERE id = '$id'";    
            return $resignEmployee;
        }

        public function resignIncompleteEmployee($id, $resignationStatus, $clearanceForm, $renderedDays) {
            $resignEmployee = "
                UPDATE ".$this->employees." SET 
                employmentStatus = 'Resigned',
                resignationStatus = '$resignationStatus',
                e_status = 'Inactive',
                clearanceForm = '$clearanceForm',
                renderedDays = '$renderedDays'
                WHERE id = '$id'";
            return $resignEmployee;
        }

        public function resignEmployeeCashSalary($id) {
            $resignEmployee = "
                UPDATE ".$this->requirements." SET 
                req_helloMoney = 0
                WHERE empID = '$id'";    
            return $resignEmployee;
        }

        public function addResignedEmployee($id, $resignationDate, $lastDayofWork, $payrollCycleID) {
            $addResignedEmployee = "
                INSERT INTO ".$this->resignedEmployees." (empID, resignationDate, lastDayofWork, status)
                VALUES ('$id', '$resignationDate', '$lastDayofWork', 'Hold Salary')";
            return $addResignedEmployee;
        }

        public function rehireEmployee($id) {
            $employee = "
                UPDATE ".$this->employees." SET 
                employmentStatus = 'Probationary',
                e_status = 'Active', 
                resignationStatus = NULL, 
                clearanceForm = NULL,
                renderedDays = NULL
                WHERE id = '$id'";    
            return $employee;
        }

        public function viewApprovedBereavementLeaves($id) {
            $approvedBereavementLeaves = "
                SELECT * FROM {$this->leaves}
                WHERE empID = '{$id}' AND leaveTypeID = '3' AND status = 'Approved'";
            return $approvedBereavementLeaves;
        }

        public function viewApprovedPaternityLeaves($id) {
            $approvedPaternityLeaves = "
                SELECT * FROM {$this->leaves}
                WHERE empID = '{$id}' AND leaveTypeID = '5' AND status = 'Approved'";
            return $approvedPaternityLeaves;
        }

        public function viewActiveAgents() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                WHERE designationID != 12 AND 
                department.departmentID = 1 AND 
                designationID = 1 AND
                employees.e_status = 'Active'";
            return $activeAgents;
        }

        public function viewResignedAgents() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                WHERE designationID != 12 AND 
                department.departmentID = 1 AND 
                designationID = 1 AND
                employees.e_status = 'Inactive'";
            return $activeAgents;
        }

        public function viewActiveTrainer() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                WHERE designationID != 12 AND 
                department.departmentID = 1 AND 
                designationID = 14 AND
                employees.e_status = 'Active'";
            return $activeAgents;
        }

        public function viewResignedTrainer() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                WHERE designationID != 12 AND 
                department.departmentID = 1 AND 
                designationID = 14 AND
                employees.e_status = 'Inactive'";
            return $activeAgents;
        }

        public function viewActiveSME() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                WHERE designationID != 12 AND 
                department.departmentID = 1 AND 
                designationID = 3 AND
                employees.e_status = 'Active'";
            return $activeAgents;
        }

        public function viewResignedSME() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                WHERE designationID != 12 AND 
                department.departmentID = 1 AND 
                designationID = 3 AND
                employees.e_status = 'Inactive'";
            return $activeAgents;
        }

        public function viewActiveQA() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                WHERE designationID != 12 AND 
                department.departmentID = 1 AND 
                designationID = 2 AND
                employees.e_status = 'Active'";
            return $activeAgents;
        }

        public function viewResignedQA() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                WHERE designationID != 12 AND 
                department.departmentID = 1 AND 
                designationID = 2 AND
                employees.e_status = 'Inactive'";
            return $activeAgents;
        }

        public function viewActiveWorkforce() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                WHERE designationID != 12 AND 
                department.departmentID = 1 AND 
                designationID = 30 AND
                employees.e_status = 'Active'";
            return $activeAgents;
        }

        public function viewResignedWorkforce() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                WHERE designationID != 12 AND 
                department.departmentID = 1 AND 
                designationID = 30 AND
                employees.e_status = 'Inactive'";
            return $activeAgents;
        }

        public function viewActiveTLMan() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                WHERE designationID != 12 AND 
                department.departmentID = 1 AND 
                designationID IN (4,5) AND
                employees.e_status = 'Active'";
            return $activeAgents;
        }

        public function viewResignedTLMan() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                WHERE designationID != 12 AND 
                department.departmentID = 1 AND 
                designationID IN (4,5) AND
                employees.e_status = 'Inactive'";
            return $activeAgents;
        }

        public function viewActiveRecruitment() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 2 AND 
                employees.designationID IN (6,16,17) AND
                employees.e_status = 'Active'";
            return $activeAgents;
        }

        public function viewResignedRecruitment() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 2 AND 
                employees.designationID IN (6,16,17) AND
                employees.e_status = 'Inactive'";
            return $activeAgents;
        }

        public function viewActiveBusinessDev() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 6 AND 
                employees.designationID IN (20,25) AND
                employees.e_status = 'Active'";
            return $activeAgents;
        }

        public function viewResignedBusinessDev() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 6 AND 
                employees.designationID IN (20,25) AND
                employees.e_status = 'Inactive'";
            return $activeAgents;
        }

        public function viewActiveFacilities() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 7 AND 
                employees.designationID IN (21,22,38,39) AND
                employees.e_status = 'Active'";
            return $activeAgents;
        }

        public function viewResignedFacilities() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 7 AND 
                employees.designationID IN (21,22,38,39) AND
                employees.e_status = 'Inactive'";
            return $activeAgents;
        }

         public function viewActiveLogistics() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 8 AND 
                employees.designationID = 24 AND
                employees.e_status = 'Active'";
            return $activeAgents;
        }

        public function viewResignedLogistics() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 8 AND 
                employees.designationID = 24 AND
                employees.e_status = 'Inactive'";
            return $activeAgents;
        }

        public function viewActiveIT() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 4 AND 
                employees.designationID IN (10,11,13,19) AND
                employees.e_status = 'Active'";
            return $activeAgents;
        }

        public function viewResignedIT() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 4 AND 
                employees.designationID IN (10,11,13,19) AND
                employees.e_status = 'Inactive'";
            return $activeAgents;
        }

        public function viewActiveFinance() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 3 AND 
                employees.designationID IN (8,36,37) AND
                employees.e_status = 'Active'";
            return $activeAgents;
        }

        public function viewResignedFinance() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 3 AND 
                employees.designationID IN (8,36,37) AND
                employees.e_status = 'Inactive'";
            return $activeAgents;
        }

        public function viewActiveHR() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 3 AND 
                employees.designationID IN (7,18,31,32,33) AND
                employees.e_status = 'Active'";
            return $activeAgents;
        }

        public function viewResignedHR() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 3 AND 
                employees.designationID IN (7,18,31,32,33) AND
                employees.e_status = 'Inactive'";
            return $activeAgents;
        }

        public function viewActiveAdmin() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 3 AND 
                employees.designationID IN (9,34,35) AND
                employees.e_status = 'Active'";
            return $activeAgents;
        }

        public function viewResignedAdmin() {
            $activeAgents = "
                SELECT * FROM {$this->employees} AS employees
                INNER JOIN {$this->department} AS department
                ON employees.departmentID = department.departmentID
                INNER JOIN {$this->designation} AS designation
                ON employees.designationID = designation.designationID
                WHERE employees.designationID != 12 AND 
                department.departmentID = 3 AND 
                employees.designationID IN (9,34,35) AND
                employees.e_status = 'Inactive'";
            return $activeAgents;
        }

        public function updateMarriedEmpInfo($id, $firstName, $lastName, $civilStatus, $mobileNumber, $address) {
            $updateEmpInfo = "
                UPDATE ".$this->employees." SET 
                firstName = '$firstName', 
                lastName = '$lastName', 
                civilStatus = '$civilStatus', 
                mobileNumber = '$mobileNumber', 
                address = '$address' 
                WHERE id = '$id'";
            return $updateEmpInfo;
        }

        public function updateEmpInfo($id, $civilStatus, $mobileNumber, $address) {
            $updateEmpInfo = "
                UPDATE ".$this->employees." SET 
                civilStatus = '$civilStatus', 
                mobileNumber = '$mobileNumber', 
                address = '$address' 
                WHERE id = '$id'";
            return $updateEmpInfo;
        }

        public function getScheduledChange($id) {
            $scheduledChange = "
                SELECT * FROM ".$this->updateEmpInfo." WHERE empID = '$id'";
            return $scheduledChange;
        }

        public function updateEmpInfoSchedule($id, $status, $nextChangeDate) {
            $updateEmpInfoSchedule = "
                UPDATE ".$this->updateEmpInfo." SET 
                status = '$status',
                nextChangeDate = DATE_ADD('$nextChangeDate', INTERVAL 3 MONTH),
                lastUpdateDate = CURDATE()
                WHERE empID = '$id'";
            return $updateEmpInfoSchedule;
        }

        public function getAllResignedEmployeesForThisCutOff($payrollCycleID) {
            $resignedEmployees = "
                SELECT * FROM ".$this->resignedEmployees." AS resignedEmployees
                INNER JOIN ".$this->employees." AS employees
                ON resignedEmployees.empID = employees.id
                WHERE resignedEmployees.payrollCycleID = '$payrollCycleID'";
            return $resignedEmployees;
        }

        // NEW CODE
        public function viewAuditTrail() {
            $auditTrail = "
                SELECT auditTrailID, date, employees.firstName, employees.lastName, 
                module, action, affected_empID 
                FROM ".$this->auditTrail ." AS auditTrail
                INNER JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                ORDER BY auditTrail.auditTrailID DESC";
            return $auditTrail;
        }

        public function viewAuditTrailEmployee() {
            $auditTrail = "
                SELECT auditTrailID, date, 
                employees.firstName AS employeesFirstName, 
                employees.lastName AS employeesLastName, 
                affected.firstName AS affectedFirstName, 
                affected.lastName AS affectedLastName,
                module, action, affected_empID
                FROM ".$this->auditTrail ." AS auditTrail
                LEFT JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                LEFT JOIN ".$this->employees." AS affected
                ON auditTrail.affected_empID = affected.id
                WHERE module LIKE '%Employee%'
                AND action NOT LIKE '%Inserted%'
                ORDER BY auditTrail.auditTrailID DESC";
            return $auditTrail;
        }

        public function viewAuditTrailBatchUpload() {
            $auditTrail = "
                SELECT auditTrailID, date, employees.firstName, 
                employees.lastName, module, action
                FROM ".$this->auditTrail." AS auditTrail
                INNER JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                WHERE action LIKE '%Batch Employee Upload%'
                ORDER BY auditTrail.auditTrailID DESC";
            return $auditTrail;
        }

        public function viewAffectedUser($empID) {
            $affectedUser = "
                SELECT firstName AS affectedFirstName, lastName AS affectedLastName
                FROM ".$this->employees." AS employees
                WHERE id = '$empID'";
            return $affectedUser;
        }

        public function viewAuditTrailPayroll() {
            $payroll = "
                SELECT auditTrailID, date, employees.firstName, employees.lastName, module, action, affected_empID 
                FROM ".$this->auditTrail." AS auditTrail
                INNER JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                WHERE module LIKE '%Payroll%'
                ORDER BY auditTrail.auditTrailID DESC";
            return $payroll;
        }

        public function viewAuditTrailLeave() {
            $leave = "
                SELECT auditTrailID, date, employees.firstName, employees.lastName, module, action, affected_empID 
                FROM ".$this->auditTrail." AS auditTrail
                INNER JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                WHERE module LIKE '%Leave%'
                ORDER BY auditTrail.auditTrailID DESC";
            return $leave;
        }

        public function viewAuditTrailChangeShift() {
            $changeShift = "
                SELECT auditTrailID, date, employees.firstName, employees.lastName, module, action, affected_empID 
                FROM ".$this->auditTrail." AS auditTrail
                INNER JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                WHERE module LIKE '%Change Shift%'
                ORDER BY auditTrail.auditTrailID DESC";
            return $changeShift;
        }

        public function viewAuditTrailOvertime() {
            $overtime = "
                SELECT auditTrailID, date, employees.firstName, employees.lastName, module, action, affected_empID 
                FROM ".$this->auditTrail." AS auditTrail
                INNER JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                WHERE module LIKE '%OT%' OR module LIKE '%Overtime%'
                ORDER BY auditTrail.auditTrailID DESC";
            return $overtime;
        }

        public function viewAuditTrailSalaryAdjustments() {
            $adjustments = "
                SELECT auditTrailID, date, employees.firstName, 
                employees.lastName, module, action, affected_empID 
                FROM ".$this->auditTrail." AS auditTrail
                INNER JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                INNER JOIN ".$this->employees." AS emp
                ON auditTrail.affected_empID = emp.id
                WHERE module LIKE '%Salary%'
                ORDER BY auditTrail.auditTrailID DESC";
            return $adjustments;
        }

        public function viewAuditTrailDisputes() {
            $disputes = "
                SELECT auditTrailID, date, employees.firstName, 
                employees.lastName, module, action, affected_empID 
                FROM ".$this->auditTrail." AS auditTrail
                INNER JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                INNER JOIN ".$this->employees." AS emp
                ON auditTrail.affected_empID = emp.id
                WHERE module LIKE '%Dispute%'
                ORDER BY auditTrail.auditTrailID DESC";
            return $disputes;
        }

        public function viewAuditTrailUsers() {
            $users = "
                SELECT auditTrailID, date, employees.firstName, 
                employees.lastName, module, action, affected_empID 
                FROM ".$this->auditTrail." AS auditTrail
                LEFT JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                WHERE module LIKE '%User%' AND action NOT LIKE '%Payslip%'
                ORDER BY auditTrail.auditTrailID DESC";
            return $users;
        }

        public function viewAuditTraiLPayslip() {
            $users = "
                SELECT auditTrailID, date, employees.firstName, 
                employees.lastName, module, action, affected_empID 
                FROM ".$this->auditTrail." AS auditTrail
                INNER JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                WHERE action LIKE '%Payslip%'
                ORDER BY auditTrail.auditTrailID DESC";
            return $users;
        }

        public function viewAuditTrailMemo() {
            $notification = "
                SELECT auditTrailID, date, employees.firstName, employees.lastName, module, action, title FROM ".$this->auditTrail." AS auditTrail
                INNER JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                INNER JOIN ".$this->notifications." AS notifications
                ON notifications.notificationID = auditTrail.notificationID
                WHERE module LIKE '%Memo%'
                ORDER BY auditTrail.auditTrailID DESC";
            return $notification;
        }

        public function viewAuditTrailForgotPassword() {
            $passwordReset = "
                SELECT auditTrailID, date, employees.firstName, 
                employees.lastName, module, action 
                FROM ".$this->auditTrail." AS auditTrail
                INNER JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                WHERE action LIKE '%OTP%'
                ORDER BY auditTrail.auditTrailID DESC";
            return $passwordReset;
        }

        public function viewAuditTrailChangePassword() {
            $passwordReset = "
                SELECT auditTrailID, date, employees.firstName, 
                employees.lastName, module, action 
                FROM ".$this->auditTrail." AS auditTrail
                INNER JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                WHERE action LIKE '%Changed Password%'
                ORDER BY auditTrail.auditTrailID DESC";
            return $passwordReset;
        }

        public function viewAuditTrailLoginLogout() {
            $passwordReset = "
                SELECT auditTrailID, date, employees.firstName, 
                employees.lastName, module, action 
                FROM ".$this->auditTrail." AS auditTrail
                INNER JOIN ".$this->employees." AS employees
                ON auditTrail.empID = employees.id
                WHERE action LIKE '%logged%'
                ORDER BY auditTrail.auditTrailID DESC";
            return $passwordReset;
        }
        
        public function auditTrail($empID, $module, $action, $affected_empID, $latitude, $longitude, $accuracy) {
            $auditTrail = "
                INSERT INTO ".$this->auditTrail." (date, empID, module, action, affected_empID, latitude, longitude, accuracy)
                VALUES (CURRENT_TIMESTAMP, '$empID', '$module', '$action', '$affected_empID', '$latitude', '$longitude', '$accuracy')";
            return $auditTrail;
        }
        
        public function auditTrailChangePassword($empID, $module, $action) {
            $auditTrail = "
                INSERT INTO ".$this->auditTrail." (date, empID, module, action)
                VALUES (CURRENT_TIMESTAMP, '$empID', '$module', '$action')";
            return $auditTrail;
        }

        public function auditTrailSalaryAdj($empID, $module, $salaryAdjID, $action, $affected_empID) {
            $auditTrail = "
                INSERT INTO ".$this->auditTrail." (date, empID, module, salaryAdjID, action, affected_empID)
                VALUES (CURRENT_TIMESTAMP, '$empID', '$module', '$salaryAdjID', '$action', '$affected_empID')";
            return $auditTrail;
        }

        public function auditTrailPayroll($empID, $module, $action, $latitude, $longitude, $accuracy) {
            $auditTrail = "
                INSERT INTO ".$this->auditTrail." (date, empID, module, action, latitude, longitude, accuracy)
                VALUES (CURRENT_TIMESTAMP, '$empID', '$module', '$action', '$latitude', '$longitude', '$accuracy')";
            return $auditTrail;
        }

        public function auditTrailMemo($conn, $empID, $module, $action, $notificationID) {
            $stmt = $conn->prepare("
                INSERT INTO ".$this->auditTrail."
                (date, empID, module, action, notificationID)
                VALUES (CURRENT_TIMESTAMP, ?, ?, ?, ?)
            ");

            if (!$stmt) {
                throw new Exception("Failed to prepare statement: " . $conn->error);
            }

            $stmt->bind_param(
                "issi", 
                $empID, 
                $module, 
                $action, 
                $notificationID
            );

            if (!$stmt->execute()) {
                throw new Exception("Failed to execute statement: " . $stmt->error);
            }

            return true;
        }

        public function auditTrailPasswordReset($empID, $module, $action) {
            $auditTrail = "
                INSERT INTO ".$this->auditTrail." (date, empID, module, action)
                VALUES (CURRENT_TIMESTAMP, '$empID', '$module', '$action')";
            return $auditTrail;
        }

        public function auditTrailLoginLogout($empID, $module, $action) {
            $auditTrail = "
                INSERT INTO ".$this->auditTrail." (date, empID, module, action)
                VALUES (CURRENT_TIMESTAMP, '$empID', '$module', '$action')";
            return $auditTrail;
        }

        // ===================== EMPLOYEE AUDIT TRAIL DETAILS =====================
        private function employeeAuditFields() {
            return [
                1  => ['Last Name',          'lastname',         'text'],
                2  => ['First Name',         'firstname',        'text'],
                3  => ['Middle Name',        'middlename',       'text'],
                4  => ['Gender',             'gender',           'text'],
                5  => ['Civil Status',       'civilstatus',      'text'],
                6  => ['Address',            'address',          'text'],
                7  => ['Date of Birth',      'dateofbirth',      'text'],
                8  => ['Place of Birth',     'placeofbirth',     'text'],
                9  => ['SSS',                'sss',              'text'],
                10 => ['Pag-IBIG',           'pagibig',          'text'],
                11 => ['PhilHealth',         'philhealth',       'text'],
                12 => ['TIN',                'tin',              'text'],
                13 => ['Email Address',      'emailaddress',     'text'],
                14 => ['Employee ID',        'employeeid',       'text'],
                15 => ['Mobile Number',      'mobilenumber',     'text'],
                16 => ['Department',         'departmentid',     'dept'],
                17 => ['Designation',        'designationid',    'desig'],
                18 => ['Shift',              'shiftid',          'shift'],
                19 => ['Team',               'teamid',           'team'],
                20 => ['Basic Pay',          'basicpay',         'num'],
                23 => ['Vacation Leaves',    'availablevl',      'num'],
                24 => ['Sick Leaves',        'availablesl',      'num'],
                25 => ['Employment Status',  'employmentstatus', 'text'],
                26 => ['Date Hired',         'datehired',        'text'],
                30 => ['Requirement: SSS',          'req_sss',         'req'],
                31 => ['Requirement: Pag-IBIG',     'req_pagibig',     'req'],
                32 => ['Requirement: PhilHealth',   'req_philhealth',  'req'],
                33 => ['Requirement: TIN',          'req_tin',         'req'],
                34 => ['Requirement: NBI',          'req_nbi',         'req'],
                35 => ['Requirement: Medical Exam', 'req_medicalexam', 'req'],
                36 => ['Requirement: 2x2 Picture',  'req_2x2pic',      'req'],
                37 => ['Requirement: Vaccine Card', 'req_vaccinecard', 'req'],
                38 => ['Requirement: PSA',          'req_psa',         'req'],
                39 => ['Requirement: Valid ID',     'req_validid',     'req'],
                40 => ['Requirement: HelloMoney',   'req_hellomoney',  'req'],
                60 => ['Week Off: Monday',    'wo_mon', 'wo'],
                61 => ['Week Off: Tuesday',   'wo_tue', 'wo'],
                62 => ['Week Off: Wednesday', 'wo_wed', 'wo'],
                63 => ['Week Off: Thursday',  'wo_thu', 'wo'],
                64 => ['Week Off: Friday',    'wo_fri', 'wo'],
                65 => ['Week Off: Saturday',  'wo_sat', 'wo'],
                66 => ['Week Off: Sunday',    'wo_sun', 'wo'],
            ];
        }

        // category => label (use this when displaying the audit trail)
        public function employeeAuditLabels() {
            $labels = [];
            foreach ($this->employeeAuditFields() as $category => $f) {
                $labels[$category] = $f[0];
            }
            return $labels;
        }

        // current values from employee + requirements + week-off tables, keys in lowercase
        private function getEmployeeAuditSnapshot($conn, $id) {
            $sources = [
                [$this->employees,    'id'],
                [$this->requirements, 'empID'],
                [$this->weekOff,      'empID'],
            ];
            $snapshot = [];
            foreach ($sources as $src) {
                $stmt = $conn->prepare("SELECT * FROM {$src[0]} WHERE {$src[1]} = ?");
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $row = $stmt->get_result()->fetch_assoc() ?: [];
                $snapshot = array_merge($snapshot, array_change_key_case($row, CASE_LOWER));
            }
            if (!isset($snapshot['pagibig']) && isset($snapshot['pagIbig'])) $snapshot['pagibig'] = $snapshot['pagIbig'];
            return $snapshot;
        }

        // id => name lookup
        private function auditLookup($conn, $sql, $idCol, $nameCol) {
            $map = [];
            $res = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($res)) {
                $map[$row[$idCol]] = $row[$nameCol];
            }
            return $map;
        }

        // returns ['category','old','new'] if changed, otherwise null
        private function auditCompare($category, $oldRaw, $newRaw, $map = null, $numeric = false) {
            $old = trim((string)($oldRaw ?? ''));
            $new = trim((string)($newRaw ?? ''));

            if ($numeric && is_numeric($old) && is_numeric($new)) {
                if (abs((float)$old - (float)$new) < 0.00001) return null;   // 15000 vs 15000.00
            } elseif ($old === $new) {
                return null;
            }

            if ($map) {
                $old = $map[$old] ?? $old;
                $new = $map[$new] ?? $new;
            }

            return ['category' => $category, 'old' => mb_substr($old, 0, 255), 'new' => mb_substr($new, 0, 255)];
        }

        // compares the employee's current DB values against the new values. Call BEFORE updating
        public function getEmployeeChanges($conn, $id, array $new) {
            $old = $this->getEmployeeAuditSnapshot($conn, $id);

            $maps = [
                'dept'  => $this->auditLookup($conn, $this->viewDepartment(),     'departmentID',     'departmentName'),
                'desig' => $this->auditLookup($conn, $this->viewDesignation(),    'designationID',    'position'),
                'shift' => $this->auditLookup($conn, $this->viewAllShifts(),      'shiftID',          'shift'),
                'team'  => $this->auditLookup($conn, $this->viewOperationsTeam(), 'operationsTeamID', 'teamName'),
            ];

            $changes = [];
            foreach ($this->employeeAuditFields() as $category => $f) {
                $key  = $f[1];
                $type = $f[2];
                if (!array_key_exists($key, $new)) continue;

                if ($type === 'req' || $type === 'wo') {
                    $o = empty($old[$key]) ? 0 : 1;
                    $n = empty($new[$key]) ? 0 : 1;
                    if ($o === $n) continue;
                    $yes = ($type === 'req') ? 'Submitted'     : 'Week off';
                    $no  = ($type === 'req') ? 'Not submitted' : 'Working day';
                    $changes[] = ['category' => $category, 'old' => $o ? $yes : $no, 'new' => $n ? $yes : $no];
                    continue;
                }

                if (!array_key_exists($key, $old)) {
                    error_log("Employee audit: column '$key' not found");
                    continue;
                }

                $c = $this->auditCompare($category, $old[$key], $new[$key], $maps[$type] ?? null, $type === 'num');
                if ($c) $changes[] = $c;
            }
            return $changes;
        }

        // one row in tbl_auditTrailEmployee per changed field
        public function logEmployeeChanges($conn, $auditTrailID, $editorID, $affectedID, array $changes) {
            if (!$auditTrailID || !$changes) return;

            $stmt = $conn->prepare("
                INSERT INTO tbl_auditTrailEmployee (auditTrailID, empID, affected_empID, category, oldData, newData)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            foreach ($changes as $c) {
                $category = $c['category'];
                $old = $c['old'];
                $new = $c['new'];
                $stmt->bind_param('iiisss', $auditTrailID, $editorID, $affectedID, $category, $old, $new);
                $stmt->execute();
            }
        }

        public function getEmployeeAuditTrail($auditTrailID) {
            $auditTrail = "
                SELECT * FROM " . $this->employeeAudit . " AS employeeAudit 
                INNER JOIN " . $this->auditTrail . " AS auditTrail
                ON auditTrail.auditTrailID = employeeAudit.auditTrailID
                WHERE employeeAudit.auditTrailID = '$auditTrailID'";
            return $auditTrail;
        }
    }

?>