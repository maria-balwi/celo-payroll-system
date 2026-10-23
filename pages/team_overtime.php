<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- HEADER -->
        <?php include('../includes/header.php'); ?>
    </head>
    <body>
        <!-- SIDEBAR -->
        <?php include('../includes/sidebar.php'); ?>	
 
        <!-- MAIN CONTENT -->
        <main class="flex-1 p-3">
            <div class="flex flex-1 p-2 text-2xl font-bold justify-between items-center">
                <div class="mr-4">
                    Overtime
                </div>  

                <!-- FILE OVERTIME BUTTON -->
                <div class="static inline-block text-right">
                    <button class="inline-flex justify-center w-full rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-blue-500 text-sm font-medium text-white hover:bg-blue-800 focus:outline-none" data-bs-toggle="modal" data-bs-target="#fileOTmodal">
                    File Overtime
                    </button>
                </div>
            </div>
            
            <!-- CONTENT -->
            <div class="p-4 m-1 bg-white border border-gray-200 rounded-md shadow dark:bg-gray-800 dark:border-gray-700">
                
                <!-- DATATABLE -->
                <div class="mx-auto overflow-auto">
                    <table id="overtimeTable" class="table table-bordered table-striped min-w-full divide-y divide-gray-200 text-center pt-3">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Date Filed</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">OT Date</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">From</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">To</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee Name</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Purpose / Reason</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php
                                function formatDate($date) {
                                    // Create a DateTime object from the string
                                    $dateTime = new DateTime($date);
                                
                                    // Format the date
                                    return $dateTime->format('M d, Y');
                                }

                                if ($_SESSION['departmentID'] == 1) 
                                {
                                    if ($_SESSION['designationID'] == 5) {
                                        $filedOTquery = mysqli_query($conn, $employees->viewTeamOperationsFiledOTManager());
                                        while ($otDetails = mysqli_fetch_array($filedOTquery)) {

                                            $OT_id = $otDetails['requestID'];
                                            $OT_dateFiled = $otDetails['dateFiled'];
                                            $OT_otDate = $otDetails['otDate'];
                                            $OT_otType = $otDetails['otType'];
                                            $OT_fromTime = $otDetails['fromTime'];
                                            $OT_toTime = $otDetails['toTime'];
                                            $OT_employeeName = $otDetails['employeeName'];
                                            $OT_reason = $otDetails['reason'];
                                            $OT_status = $otDetails['status'];

                                            $OT_dateFiled = formatDate($OT_dateFiled);
                                            $OT_otDate = formatDate($OT_otDate);

                                            echo "<tr data-id='" . $OT_id . "' class='filedOTview cursor-pointer'>";
                                            echo "<td class = ' whitespace-nowrap'>" . $OT_dateFiled . "</td>";
                                            echo "<td class = ' whitespace-nowrap'>" . $OT_otDate . "</td>";
                                            echo "<td class = ' whitespace-nowrap'>" . $OT_otType . "</td>";
                                            echo "<td class = ' whitespace-nowrap'>" . $OT_fromTime . "</td>";
                                            echo "<td class = ' whitespace-nowrap'>" . $OT_toTime . "</td>";
                                            echo "<td class = ' whitespace-nowrap'>" . $OT_employeeName . "</td>";
                                            echo "<td class = ' whitespace-nowrap'>" . $OT_reason . "</td>";
                                            if ($OT_status == null) {
                                                echo "<td><p class='inline-block bg-yellow-500 text-white px-3 py-1 my-auto rounded-full text-sm'>Pending</p></td>";
                                            }
                                            else if ($OT_status == 1) {
                                                echo "<td><p class='inline-block bg-green-500 text-white px-3 py-1 my-auto rounded-full text-sm'>Approved</p></td>";
                                            }
                                            else if ($OT_status == 0) {
                                                echo "<td><p class='inline-block bg-red-500 text-white px-3 py-1 my-auto rounded-full text-sm'>Disapproved</p></td>";
                                            }
                                            echo "</tr>";
                                        }
                                    }
                                    else if ($_SESSION['designationID'] == 4) {
                                        $filedOTquery = mysqli_query($conn, $employees->viewTeamOperationsFiledOTTL($_SESSION['teamID']));
                                        while ($otDetails = mysqli_fetch_array($filedOTquery)) {

                                            $OT_id = $otDetails['requestID'];
                                            $OT_dateFiled = $otDetails['dateFiled'];
                                            $OT_otDate = $otDetails['otDate'];
                                            $OT_otType = $otDetails['otType'];
                                            $OT_fromTime = $otDetails['fromTime'];
                                            $OT_toTime = $otDetails['toTime'];
                                            $OT_employeeName = $otDetails['employeeName'];
                                            $OT_reason = $otDetails['reason'];
                                            $OT_status = $otDetails['status'];

                                            $OT_dateFiled = formatDate($OT_dateFiled);
                                            $OT_otDate = formatDate($OT_otDate);

                                            echo "<tr data-id='" . $OT_id . "' class='filedOTview cursor-pointer'>";
                                            echo "<td class = ' whitespace-nowrap'>" . $OT_dateFiled . "</td>";
                                            echo "<td class = ' whitespace-nowrap'>" . $OT_otDate . "</td>";
                                            echo "<td class = ' whitespace-nowrap'>" . $OT_otType . "</td>";
                                            echo "<td class = ' whitespace-nowrap'>" . $OT_fromTime . "</td>";
                                            echo "<td class = ' whitespace-nowrap'>" . $OT_toTime . "</td>";
                                            echo "<td class = ' whitespace-nowrap'>" . $OT_employeeName . "</td>";
                                            echo "<td class = ' whitespace-nowrap'>" . $OT_reason . "</td>";

                                            if ($OT_status == null) {
                                                echo "<td><p class='inline-block bg-yellow-500 text-white px-3 py-1 my-auto rounded-full text-sm'>Pending</p></td>";
                                            }
                                            else if ($OT_status == 1) {
                                                echo "<td><p class='inline-block bg-green-500 text-white px-3 py-1 my-auto rounded-full text-sm'>Approved</p></td>";
                                            }
                                            else if ($OT_status == 0) {
                                                echo "<td><p class='inline-block bg-red-500 text-white px-3 py-1 my-auto rounded-full text-sm'>Disapproved</p></td>";
                                            }
                                            echo "</tr>";
                                        }
                                    }
                                }
                                else 
                                {
                                    $filedOTquery = mysqli_query($conn, $employees->viewTeamITFiledOT());
                                    while ($otDetails = mysqli_fetch_array($filedOTquery)) {

                                       $OT_id = $otDetails['requestID'];
                                        $OT_dateFiled = $otDetails['dateFiled'];
                                        $OT_otDate = $otDetails['otDate'];
                                        $OT_otType = $otDetails['otType'];
                                        $OT_fromTime = $otDetails['fromTime'];
                                        $OT_toTime = $otDetails['toTime'];
                                        $OT_employeeName = $otDetails['employeeName'];
                                        $OT_reason = $otDetails['reason'];
                                        $OT_status = $otDetails['status'];

                                        $OT_dateFiled = formatDate($OT_dateFiled);
                                        $OT_otDate = formatDate($OT_otDate);

                                        echo "<tr data-id='" . $OT_id . "' class='filedOTview cursor-pointer'>";
                                        echo "<td class = ' whitespace-nowrap'>" . $OT_dateFiled . "</td>";
                                        echo "<td class = ' whitespace-nowrap'>" . $OT_otDate . "</td>";
                                        echo "<td class = ' whitespace-nowrap'>" . $OT_otType . "</td>";
                                        echo "<td class = ' whitespace-nowrap'>" . $OT_fromTime . "</td>";
                                        echo "<td class = ' whitespace-nowrap'>" . $OT_toTime . "</td>";
                                        echo "<td class = ' whitespace-nowrap'>" . $OT_employeeName . "</td>";
                                        echo "<td class = ' whitespace-nowrap'>" . $OT_reason . "</td>";

                                        if ($OT_status == null) {
                                            echo "<td><p class='inline-block bg-yellow-500 text-white px-3 py-1 my-auto rounded-full text-sm'>Pending</p></td>";
                                        }
                                        else if ($OT_status == 1) {
                                            echo "<td><p class='inline-block bg-green-500 text-white px-3 py-1 my-auto rounded-full text-sm'>Approved</p></td>";
                                        }
                                        else if ($OT_status == 0) {
                                            echo "<td><p class='inline-block bg-red-500 text-white px-3 py-1 my-auto rounded-full text-sm'>Disapproved</p></td>";
                                        }
                                        echo "</tr>";
                                    }
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- ======================================================================================================================================= -->
            <!-- ================================================================= MODAL =============================================================== -->
            <!-- ======================================================================================================================================= -->

            <!--------------------------------------------------------------------------------------------------------------------------------------------->
            <!--------------------------------------------------------------- VIEW FILED OT --------------------------------------------------------------->
            <div class="modal fade" id="viewFiledOTModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="userFormLabel" aria-hidden="true">
                <div class="modal-dialog modal-none modal-dialog-centered">
                    <div class="modal-content" id="viewFiledOTModal">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="userFormLabel">View Filed OT</h1>
                            <input type="hidden" id="viewFiledOTID">
                            <input type="hidden" id="viewerDesignationID" value="<?php echo $_SESSION['designationID']; ?>">
                        </div>
                        <div class="modal-body">
                            <div class="row g-3 mb-1">
                                <div class="col-6">
                                    <label for="viewDateFiled">Date Filed:</label>
                                </div>
                                <div class="col-6">
                                    <label for="viewStatus">Status:</label>
                                </div>
                            </div>

                            <div class="row g-3 mb-2">
                                <div class="col-6">
                                    <input type="text" class="form-control" id="viewDateFiled" disabled readonly>
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control" id="viewStatus" name="viewStatus" disabled readonly>
                                </div>
                            </div>   

                            <div class="row g-3 mb-1">
                                <div class="col-6">
                                    <label for="viewOTDate">OT Date:</label>
                                </div>
                                <div class="col-6">
                                    <label for="viewName">Employee Name:</label>
                                </div>
                            </div>

                            <div class="row g-3 mb-2">
                                <div class="col-6">
                                    <input type="text" class="form-control" id="viewOTDate" name="viewOTDate" disabled readonly>
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control" id="viewName" name="viewName" disabled readonly>
                                </div>
                            </div>   
                                
                            <div class="row g-3 mb-1">
                                <div class="col-6">
                                    <label for="viewFromTime">From:</label>
                                </div>
                                <div class="col-6">
                                    <label for="viewToTime">To:</label>
                                </div>
                            </div>
                
                            <div class="row g-3 mb-2">
                                <div class="col-6">
                                    <input type="text" class="form-control" id="viewFromTime" name="viewFromTime" disabled readonly>
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control" id="viewToTime" name="viewToTime" disabled readonly>
                                </div>  
                            </div>

                            <div class="row g-3 mb-1">
                                <div class="col-6">
                                    <label for="viewOTType">Type:</label>
                                </div>
                            </div>
                
                            <div class="row g-3 mb-2">
                                <div class="col-6">
                                    <input type="text" class="form-control" id="viewOTType" name="viewOTType" disabled readonly>
                                </div>
                            </div>
                            
                            <div class="row g-3 mb-1">
                                <div class="col-12">
                                    <label for="viewPurpose">Purpose / Reason:</label>
                                </div>
                            </div>

                            <div class="row g-3 mb-2">
                                <div class="col-12">
                                    <textarea type="text" id="viewPurpose" name="viewPurpose" placeholder="Purpose" rows="3" class="form-control" disabled readonly></textarea>
                                </div>
                            </div>

                            <div class="row g-2 mb-2 reviewerSection">
                                <div class="col-6">
                                    <label for="viewReviewedBy">Reviewed By:</label>
                                </div>
                                <div class="col-6">
                                    <label for="viewReviewedAt">Reviewed At:</label>
                                </div>
                            </div>

                            <div class="row g-2 mb-2 reviewerSection">
                                <div class="col-6">
                                    <input type="text" class="form-control" id="viewReviewedBy" disabled>
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control" id="viewReviewedAt" disabled>
                                </div>
                            </div>

                            <div class="row g-2 mb-1 reviewerSection">
                                <div class="col-12">
                                    <label for="viewRemarks">Remarks:</label>
                                </div>
                            </div>

                            <div class="row g-2 mb-2 reviewerSection">
                                <div class="col-12">
                                    <input type="text" class="form-control" id="viewRemarks" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-success approveOT" id="approveOT">Approve</button>
                            <button type="button" class="btn btn-danger disapproveOT" id="disapproveOT">Disapprove</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="btnClose">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!--------------------------------------------------------------------------------------------------------------------------------------------->
            <!---------------------------------------------------------------- FILE OVERTIME -------------------------------------------------------------->
            <form id="fileOTform">
                <div class="modal fade" id="fileOTmodal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="userFormLabel" aria-hidden="true">
                    <div class="modal-dialog modal-none modal-dialog-centered">
                        <div class="modal-content" id="fileOTmodal">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="userFormLabel">File Overtime</h1>
                                <input type="hidden" id="userDeptFileOT" value="<?php echo $_SESSION['departmentID']; ?>">
                            </div>
                            <div class="modal-body">
                                <div class="row g-3 mb-2">
                                    <div class="col-4">
                                        <label for="dateFiled">Date Filed:</label>
                                    </div>
                                    <div class="col-8">
                                        <label for="optionAffected">User:</label>
                                    </div>
                                </div>

                                <div class="row g-3 mb-2">
                                    <div class="col-4">
                                        <input type="text" class="form-control" id="dateFiled" value="<?php echo date("M d, Y") ?>" disabled readonly>
                                    </div>
                                    <div class="col-8">
                                        <select class="form-select border border-1" id="user" name="user" data-live-search="true" required>
                                            <option selected disabled>Choose User</option>
                                            <?php
                                                if ($_SESSION['departmentID'] == 1) {
                                                    if ($_SESSION['designationID'] == 5) {
                                                        $allEmployee = mysqli_query($conn, $employees->viewAllOperations());
                                                    }
                                                    else {
                                                        $allEmployee = mysqli_query($conn, $employees->viewOperationsTLTeam($_SESSION['teamID']));
                                                    }
                                                } else {
                                                    $allEmployee = mysqli_query($conn, $employees->viewAllIT());
                                                }
                                                while ($allEmployeeResult = mysqli_fetch_array($allEmployee)) {
                                                ?>
                                                <option class="user" value="<?php echo $allEmployeeResult['id']; ?>">
                                                    <?php echo $allEmployeeResult['lastName'] . ', ' . $allEmployeeResult['firstName']; ?>
                                                </option>
                                            <?php        
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>    
                                
                                <div class="row g-3 mb-2">
                                    <div class="col-6">
                                        <label for="otDate">OT Date:</label>
                                    </div>
                                    <div class="col-6">
                                        <label for="otType">Type:</label>
                                    </div>
                                </div>

                                <div class="row g-3 mb-2">
                                    <div class="col-6">
                                        <input type="date" class="form-control" id="otDate" name="otDate">
                                    </div>
                                    <div class="col-6">
                                        <select name="otType" id="otType" class="form-select">
                                            <option disabled selected>Choose</option>
                                            <option value="Regular">Regular</option>
                                            <option value="Rest Day">Rest Day</option>
                                        </select>
                                    </div>
                                </div>   
                                
                                <div class="row g-3 mb-2">
                                    <div class="col-6">
                                        <label for="fromTime">From:</label>
                                    </div>
                                    <div class="col-6">
                                        <label for="toTime">To:</label>
                                    </div>
                                </div>

                                <div class="row g-3 mb-2">
                                    <div class="col-6">
                                        <input type="time" class="form-control" id="fromTime" name="fromTime">
                                    </div>
                                    <div class="col-6">
                                        <input type="time" class="form-control" id="toTime" name="toTime">
                                    </div>  
                                </div>
                                
                                <div class="row g-3 mb-2">
                                    <div class="col-12">
                                        <label for="purpose">Purpose / Reason:</label>
                                    </div>
                                </div>

                                <div class="row g-3 mb-2">
                                    <div class="col-12">
                                        <textarea type="text" id="purpose" name="purpose" placeholder="Purpose / Reason" rows="3" class="form-control" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Add</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="btnClose">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>  
        </main>
    
        <script src="../assets/js/team_overtime.js?v=<?php echo $version; ?>"></script>

        <!-- FOOTER -->
        <?php include('../includes/footer.php'); ?>
    </body>
</html>