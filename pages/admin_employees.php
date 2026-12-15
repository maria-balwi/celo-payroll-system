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
                <div>
                    Employees
                </div>  
                <input type="hidden" id="adminID" name="adminID" value="<?php echo $_SESSION['designationID']; ?>">  
                <input type="hidden" id="levelID" name="levelID" value="<?php echo $_SESSION['levelID']; ?>">  
            </div>
            
            <!-- CONTENT -->
            <div class="bg-white border border-gray-200 rounded-md shadow dark:bg-gray-800 dark:border-gray-700">
                <div class="card shadow-sm bInfo">
                    <div class="card-header">
                        <ul class="nav nav-pills" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <!--OPERATIONS BUTTON-->
                                <button class="nav-link active uncheck" id="pills-operations-tab" data-bs-toggle="pill" data-bs-target="#pills-operations" type="button" role="tab" aria-controls="pills-operations" aria-selected="true">Operations</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <!--RECRUITMENT BUTTON-->
                                <button class="nav-link uncheck" id="pills-recruitment-tab" data-bs-toggle="pill" data-bs-target="#pills-recruitment" type="button" role="tab" aria-controls="pills-recruitment" aria-selected="false">Recruitment</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <!--BUSINESS DEV BUTTON-->
                                <button class="nav-link uncheck" id="pills-business-tab" data-bs-toggle="pill" data-bs-target="#pills-business" type="button" role="tab" aria-controls="pills-business" aria-selected="false">Business Development</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <!--FACILITIES BUTTON-->
                                <button class="nav-link uncheck" id="pills-facilities-tab" data-bs-toggle="pill" data-bs-target="#pills-facilities" type="button" role="tab" aria-controls="pills-facilities" aria-selected="false">Facilities</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <!--LOGISTICS BUTTON-->
                                <button class="nav-link uncheck" id="pills-logistics-tab" data-bs-toggle="pill" data-bs-target="#pills-logistics" type="button" role="tab" aria-controls="pills-logistics" aria-selected="false">Logistics</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <!--IT BUTTON-->
                                <button class="nav-link uncheck" id="pills-it-tab" data-bs-toggle="pill" data-bs-target="#pills-it" type="button" role="tab" aria-controls="pills-it" aria-selected="false">IT</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <!--FINANCE BUTTON-->
                                <button class="nav-link uncheck" id="pills-finance-tab" data-bs-toggle="pill" data-bs-target="#pills-finance" type="button" role="tab" aria-controls="pills-finance" aria-selected="false">Finance</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <!--HR BUTTON-->
                                <button class="nav-link uncheck" id="pills-hr-tab" data-bs-toggle="pill" data-bs-target="#pills-hr" type="button" role="tab" aria-controls="pills-hr" aria-selected="false">HR</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <!--ADMIN BUTTON-->
                                <button class="nav-link uncheck" id="pills-admin-tab" data-bs-toggle="pill" data-bs-target="#pills-admin" type="button" role="tab" aria-controls="pills-admin" aria-selected="false">Admin</button>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body">
                        <div class="tab-content" id="pills-tabContent">

                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <!-- ---------------------------------------- OPERATIONS TAB ----------------------------------------- -->
                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <div class="tab-pane fade show active" id="pills-operations" role="tabpanel" aria-labelledby="pills-operations-tab">
                                <div class="card-header">
                                    <ul class="nav nav-pills card-header-pills" id="operations-role-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <!--AGENTS BUTTON-->
                                            <button class="nav-link active" id="operations-agents-tab" data-bs-toggle="pill" data-bs-target="#operations-agents" type="button" role="tab" aria-controls="operations-agents" aria-selected="true">Agents</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <!--TRAINER BUTTON-->
                                            <button class="nav-link" id="operations-trainer-tab" data-bs-toggle="pill" data-bs-target="#operations-trainer" type="button" role="tab" aria-controls="operations-trainer" aria-selected="false">Trainer</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <!--SME BUTTON-->
                                            <button class="nav-link" id="operations-sme-tab" data-bs-toggle="pill" data-bs-target="#operations-sme" type="button" role="tab" aria-controls="operations-sme" aria-selected="false">SME</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <!--QA BUTTON-->
                                            <button class="nav-link" id="operations-qa-tab" data-bs-toggle="pill" data-bs-target="#operations-qa" type="button" role="tab" aria-controls="operations-qa" aria-selected="false">QA</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <!--WORKFORCE BUTTON-->
                                            <button class="nav-link" id="operations-workforce-tab" data-bs-toggle="pill" data-bs-target="#operations-workforce" type="button" role="tab" aria-controls="operations-workforce" aria-selected="false">Workforce Supervisor</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <!--TL/MANAGER BUTTON-->
                                            <button class="nav-link" id="operations-tlman-tab" data-bs-toggle="pill" data-bs-target="#operations-tlman" type="button" role="tab" aria-controls="operations-tlman" aria-selected="false">TL/Manager</button>
                                        </li>
                                    </ul>
                                </div>

                                <div class="tab-content mt-3" id="pills-tabContent">
                                    <!-- --------------- AGENTS --------------- -->
                                    <div class="tab-pane fade show active" id="operations-agents" role="tabpanel" aria-labelledby="operations-operations-tab">
                                        <div class="card border-0">
                                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <!--ACTIVE BUTTON-->
                                                    <button class="nav-link active" id="agents-active-tab" data-bs-toggle="pill" data-bs-target="#agents-active" type="button" role="tab" aria-controls="agents-active" aria-selected="true">Active</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <!--INACTIVE BUTTON-->
                                                    <button class="nav-link" id="agents-inactive-tab" data-bs-toggle="pill" data-bs-target="#agents-inactive" type="button" role="tab" aria-controls="agents-inactive" aria-selected="false">Inactive</button>
                                                </li>
                                            </ul>

                                            <div class="tab-content mt-2" id="pills-tabContent">
                                                <!-- ACTIVE AGENTS TABLE  -->
                                                <div class="tab-pane fade show active" id="agents-active" role="tabpanel" aria-labelledby="agents-active-tab">
                                                    <table id="activeAgentsTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                        <thead class="bg-gray-50">
                                                            <tr>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="bg-white divide-y divide-gray-200">
                                                            <?php
                                                                $employeeQuery = mysqli_query($conn, $employees->viewActiveAgents());
                                                                while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                                    $employee_id = $employeeDetails['id'];
                                                                    $employee_employeeID = $employeeDetails['employeeID'];
                                                                    $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                                    $employee_emailAddress = $employeeDetails['emailAddress'];
                                                                    $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                                    $employee_department = $employeeDetails['departmentName'];


                                                                    echo "<tr data-id='" . $employee_id . "' class='employeeView cursor-pointer'>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                                    echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                                    echo "</td>";
                                                                }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <!-- INACTIVE AGENTS TABLE  -->
                                                <div class="tab-pane fade" id="agents-inactive" role="tabpanel" aria-labelledby="agents-inactive-tab">
                                                    <table id="inactiveAgentsTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                        <thead class="bg-gray-50">
                                                            <tr>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="bg-white divide-y divide-gray-200">
                                                            <?php
                                                                $employeeQuery = mysqli_query($conn, $employees->viewResignedAgents());
                                                                while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                                    $employee_id = $employeeDetails['id'];
                                                                    $employee_employeeID = $employeeDetails['employeeID'];
                                                                    $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                                    $employee_emailAddress = $employeeDetails['emailAddress'];
                                                                    $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                                    $employee_department = $employeeDetails['departmentName'];


                                                                    echo "<tr data-id='" . $employee_id . "' class='resignedView cursor-pointer'>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                                    echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                                    echo "</td>";
                                                                }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- -------------- TRAINER --------------- -->
                                    <div class="tab-pane fade" id="operations-trainer" role="tabpanel" aria-labelledby="operations-trainer-tab">
                                        <div class="card border-0">
                                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <!--ACTIVE BUTTON-->
                                                    <button class="nav-link active" id="trainer-active-tab" data-bs-toggle="pill" data-bs-target="#trainer-active" type="button" role="tab" aria-controls="trainer-active" aria-selected="true">Active</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <!--RESIGNED BUTTON-->
                                                    <button class="nav-link" id="trainer-inactive-tab" data-bs-toggle="pill" data-bs-target="#trainer-inactive" type="button" role="tab" aria-controls="trainer-inactive" aria-selected="false">Inactive</button>
                                                </li>
                                            </ul>

                                            <div class="tab-content mt-2" id="pills-tabContent">
                                                <!-- ACTIVE TRAINER TABLE  -->
                                                <div class="tab-pane fade show active" id="trainer-active" role="tabpanel" aria-labelledby="trainer-active-tab">
                                                    <table id="activeTrainerTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                        <thead class="bg-gray-50">
                                                            <tr>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="bg-white divide-y divide-gray-200">
                                                            <?php
                                                                $employeeQuery = mysqli_query($conn, $employees->viewActiveTrainer());
                                                                while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                                    $employee_id = $employeeDetails['id'];
                                                                    $employee_employeeID = $employeeDetails['employeeID'];
                                                                    $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                                    $employee_emailAddress = $employeeDetails['emailAddress'];
                                                                    $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                                    $employee_department = $employeeDetails['departmentName'];


                                                                    echo "<tr data-id='" . $employee_id . "' class='employeeView cursor-pointer'>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                                    echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                                    echo "</td>";
                                                                }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <!-- RESIGNED TRAINER TABLE  -->
                                                <div class="tab-pane fade" id="trainer-inactive" role="tabpanel" aria-labelledby="trainer-inactive-tab">
                                                    <table id="inactiveTrainerTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                        <thead class="bg-gray-50">
                                                            <tr>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="bg-white divide-y divide-gray-200">
                                                            <?php
                                                                $employeeQuery = mysqli_query($conn, $employees->viewResignedTrainer());
                                                                while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                                    $employee_id = $employeeDetails['id'];
                                                                    $employee_employeeID = $employeeDetails['employeeID'];
                                                                    $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                                    $employee_emailAddress = $employeeDetails['emailAddress'];
                                                                    $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                                    $employee_department = $employeeDetails['departmentName'];


                                                                    echo "<tr data-id='" . $employee_id . "' class='resignedView cursor-pointer'>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                                    echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                                    echo "</td>";
                                                                }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ---------------- SME ----------------- -->
                                    <div class="tab-pane fade" id="operations-sme" role="tabpanel" aria-labelledby="operations-sme-tab">
                                        <div class="card border-0">
                                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <!--ACTIVE BUTTON-->
                                                    <button class="nav-link active" id="sme-active-tab" data-bs-toggle="pill" data-bs-target="#sme-active" type="button" role="tab" aria-controls="sme-active" aria-selected="true">Active</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <!--INACTIVE BUTTON-->
                                                    <button class="nav-link" id="sme-inactive-tab" data-bs-toggle="pill" data-bs-target="#sme-inactive" type="button" role="tab" aria-controls="sme-inactive" aria-selected="false">Inactive</button>
                                                </li>
                                            </ul>

                                            <div class="tab-content mt-2" id="pills-tabContent">
                                                <!-- ACTIVE SME TABLE  -->
                                                <div class="tab-pane fade show active" id="sme-active" role="tabpanel" aria-labelledby="sme-active-tab">
                                                    <table id="activesSMETable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                        <thead class="bg-gray-50">
                                                            <tr>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="bg-white divide-y divide-gray-200">
                                                            <?php
                                                                $employeeQuery = mysqli_query($conn, $employees->viewActiveSME());
                                                                while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                                    $employee_id = $employeeDetails['id'];
                                                                    $employee_employeeID = $employeeDetails['employeeID'];
                                                                    $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                                    $employee_emailAddress = $employeeDetails['emailAddress'];
                                                                    $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                                    $employee_department = $employeeDetails['departmentName'];


                                                                    echo "<tr data-id='" . $employee_id . "' class='employeeView cursor-pointer'>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                                    echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                                    echo "</td>";
                                                                }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <!-- INACTIVE SME TABLE  -->
                                                <div class="tab-pane fade" id="sme-inactive" role="tabpanel" aria-labelledby="sme-inactive-tab">
                                                    <table id="inactiveSMETable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                        <thead class="bg-gray-50">
                                                            <tr>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="bg-white divide-y divide-gray-200">
                                                            <?php
                                                                $employeeQuery = mysqli_query($conn, $employees->viewResignedSME());
                                                                while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                                    $employee_id = $employeeDetails['id'];
                                                                    $employee_employeeID = $employeeDetails['employeeID'];
                                                                    $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                                    $employee_emailAddress = $employeeDetails['emailAddress'];
                                                                    $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                                    $employee_department = $employeeDetails['departmentName'];


                                                                    echo "<tr data-id='" . $employee_id . "' class='resignedView cursor-pointer'>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                                    echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                                    echo "</td>";
                                                                }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- -------------- QA --------------- -->
                                    <div class="tab-pane fade" id="operations-qa" role="tabpanel" aria-labelledby="operations-qa-tab">
                                        <div class="card border-0">
                                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <!--ACTIVE BUTTON-->
                                                    <button class="nav-link active" id="qa-active-tab" data-bs-toggle="pill" data-bs-target="#qa-active" type="button" role="tab" aria-controls="qa-active" aria-selected="true">Active</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <!--INACTIVE BUTTON-->
                                                    <button class="nav-link" id="qa-inactive-tab" data-bs-toggle="pill" data-bs-target="#qa-inactive" type="button" role="tab" aria-controls="qa-inactive" aria-selected="false">Inactive</button>
                                                </li>
                                            </ul>

                                            <div class="tab-content mt-2" id="pills-tabContent">
                                                <!-- ACTIVE QA TABLE  -->
                                                <div class="tab-pane fade show active" id="qa-active" role="tabpanel" aria-labelledby="qa-active-tab">
                                                    <table id="activeQATable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                        <thead class="bg-gray-50">
                                                            <tr>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="bg-white divide-y divide-gray-200">
                                                            <?php
                                                                $employeeQuery = mysqli_query($conn, $employees->viewActiveQA());
                                                                while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                                    $employee_id = $employeeDetails['id'];
                                                                    $employee_employeeID = $employeeDetails['employeeID'];
                                                                    $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                                    $employee_emailAddress = $employeeDetails['emailAddress'];
                                                                    $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                                    $employee_department = $employeeDetails['departmentName'];


                                                                    echo "<tr data-id='" . $employee_id . "' class='employeeView cursor-pointer'>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                                    echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                                    echo "</td>";
                                                                }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <!-- INACTIVE QA TABLE  -->
                                                <div class="tab-pane fade" id="qa-inactive" role="tabpanel" aria-labelledby="qa-inactive-tab">
                                                    <table id="inactiveQATable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                        <thead class="bg-gray-50">
                                                            <tr>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="bg-white divide-y divide-gray-200">
                                                            <?php
                                                                $employeeQuery = mysqli_query($conn, $employees->viewResignedQA());
                                                                while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                                    $employee_id = $employeeDetails['id'];
                                                                    $employee_employeeID = $employeeDetails['employeeID'];
                                                                    $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                                    $employee_emailAddress = $employeeDetails['emailAddress'];
                                                                    $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                                    $employee_department = $employeeDetails['departmentName'];


                                                                    echo "<tr data-id='" . $employee_id . "' class='resignedView cursor-pointer'>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                                    echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                                    echo "</td>";
                                                                }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- -------------- WORKFORCE --------------- -->
                                    <div class="tab-pane fade" id="operations-workforce" role="tabpanel" aria-labelledby="operations-qa-tab">
                                        <div class="card border-0">
                                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <!--ACTIVE BUTTON-->
                                                    <button class="nav-link active" id="workforce-active-tab" data-bs-toggle="pill" data-bs-target="#workforce-active" type="button" role="tab" aria-controls="workforce-active" aria-selected="true">Active</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <!--INACTIVE BUTTON-->
                                                    <button class="nav-link" id="workforce-inactive-tab" data-bs-toggle="pill" data-bs-target="#workforce-inactive" type="button" role="tab" aria-controls="workforce-inactive" aria-selected="false">Inactive</button>
                                                </li>
                                            </ul>

                                            <div class="tab-content mt-2" id="pills-tabContent">
                                                <!-- ACTIVE WORKFORCE TABLE  -->
                                                <div class="tab-pane fade show active" id="workforce-active" role="tabpanel" aria-labelledby="workforce-active-tab">
                                                    <table id="activeWorkforceTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                        <thead class="bg-gray-50">
                                                            <tr>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="bg-white divide-y divide-gray-200">
                                                            <?php
                                                                $employeeQuery = mysqli_query($conn, $employees->viewActiveWorkforce());
                                                                while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                                    $employee_id = $employeeDetails['id'];
                                                                    $employee_employeeID = $employeeDetails['employeeID'];
                                                                    $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                                    $employee_emailAddress = $employeeDetails['emailAddress'];
                                                                    $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                                    $employee_department = $employeeDetails['departmentName'];


                                                                    echo "<tr data-id='" . $employee_id . "' class='employeeView cursor-pointer'>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                                    echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                                    echo "</td>";
                                                                }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <!-- INACTIVE WORKFORCE TABLE  -->
                                                <div class="tab-pane fade" id="workforce-inactive" role="tabpanel" aria-labelledby="workforce-inactive-tab">
                                                    <table id="inactiveWorkforceTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                        <thead class="bg-gray-50">
                                                            <tr>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="bg-white divide-y divide-gray-200">
                                                            <?php
                                                                $employeeQuery = mysqli_query($conn, $employees->viewResignedWorkforce());
                                                                while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                                    $employee_id = $employeeDetails['id'];
                                                                    $employee_employeeID = $employeeDetails['employeeID'];
                                                                    $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                                    $employee_emailAddress = $employeeDetails['emailAddress'];
                                                                    $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                                    $employee_department = $employeeDetails['departmentName'];


                                                                    echo "<tr data-id='" . $employee_id . "' class='resignedView cursor-pointer'>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                                    echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                                    echo "</td>";
                                                                }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ----------- TL/MANAGER ---------- -->
                                    <div class="tab-pane fade" id="operations-tlman" role="tabpanel" aria-labelledby="operations-tlman-tab">
                                        <div class="card border-0">
                                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <!--ACTIVE BUTTON-->
                                                    <button class="nav-link active" id="tlman-active-tab" data-bs-toggle="pill" data-bs-target="#tlman-active" type="button" role="tab" aria-controls="tlman-active" aria-selected="true">Active</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <!--INACTIVE BUTTON-->
                                                    <button class="nav-link" id="tlman-inactive-tab" data-bs-toggle="pill" data-bs-target="#tlman-inactive" type="button" role="tab" aria-controls="tlman-inactive" aria-selected="false">Inactive</button>
                                                </li>
                                            </ul>

                                            <div class="tab-content mt-2" id="pills-tabContent">
                                                <!-- ACTIVE QA TABLE  -->
                                                <div class="tab-pane fade show active" id="tlman-active" role="tabpanel" aria-labelledby="tlman-active-tab">
                                                    <table id="activeTLManTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                        <thead class="bg-gray-50">
                                                            <tr>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="bg-white divide-y divide-gray-200">
                                                            <?php
                                                                $employeeQuery = mysqli_query($conn, $employees->viewActiveTLMan());
                                                                while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                                    $employee_id = $employeeDetails['id'];
                                                                    $employee_employeeID = $employeeDetails['employeeID'];
                                                                    $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                                    $employee_emailAddress = $employeeDetails['emailAddress'];
                                                                    $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                                    $employee_department = $employeeDetails['departmentName'];


                                                                    echo "<tr data-id='" . $employee_id . "' class='employeeView cursor-pointer'>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                                    echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                                    echo "</td>";
                                                                }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <!-- INACTIVE QA TABLE  -->
                                                <div class="tab-pane fade" id="tlman-inactive" role="tabpanel" aria-labelledby="tlman-inactive-tab">
                                                    <table id="inactiveTLManTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                        <thead class="bg-gray-50">
                                                            <tr>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="bg-white divide-y divide-gray-200">
                                                            <?php
                                                                $employeeQuery = mysqli_query($conn, $employees->viewResignedTLMan());
                                                                while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                                    $employee_id = $employeeDetails['id'];
                                                                    $employee_employeeID = $employeeDetails['employeeID'];
                                                                    $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                                    $employee_emailAddress = $employeeDetails['emailAddress'];
                                                                    $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                                    $employee_department = $employeeDetails['departmentName'];


                                                                    echo "<tr data-id='" . $employee_id . "' class='resignedView cursor-pointer'>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                                    echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                                    echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                                    echo "</td>";
                                                                }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <!-- ------------------------------------------ RECRUITMENT TAB -------------------------------------- -->
                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <div class="tab-pane fade" id="pills-recruitment" role="tabpanel" aria-labelledby="pills-recruitment-tab">
                                <div class="card border-0">
                                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <!--ACTIVE BUTTON-->
                                            <button class="nav-link active" id="recruitment-active-tab" data-bs-toggle="pill" data-bs-target="#recruitment-active" type="button" role="tab" aria-controls="recruitment-active" aria-selected="true">Active</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <!--RESIGNED BUTTON-->
                                            <button class="nav-link" id="recruitment-inactive-tab" data-bs-toggle="pill" data-bs-target="#recruitment-inactive" type="button" role="tab" aria-controls="recruitment-inactive" aria-selected="false">Resigned</button>
                                        </li>
                                    </ul>

                                    <div class="tab-content mt-2" id="pills-tabContent">
                                        <!-- ACTIVE RECRUITMENT TABLE  -->
                                        <div class="tab-pane fade show active" id="recruitment-active" role="tabpanel" aria-labelledby="recruitment-active-tab">
                                            <table id="activeRecruitmentTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewActiveRecruitment());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='employeeView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- ACTIVE RECRUITMENT TABLE  -->
                                        <div class="tab-pane fade" id="recruitment-inactive" role="tabpanel" aria-labelledby="recruitment-inactive-tab">
                                            <table id="inactiveRecruitmentTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewResignedRecruitment());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='resignedView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <!-- ----------------------------------------- BUSINESS DEV TAB -------------------------------------- -->
                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <div class="tab-pane fade" id="pills-business" role="tabpanel" aria-labelledby="pills-business-tab">
                                <div class="card border-0">
                                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <!--ACTIVE BUTTON-->
                                            <button class="nav-link active" id="business-active-tab" data-bs-toggle="pill" data-bs-target="#business-active" type="button" role="tab" aria-controls="business-active" aria-selected="true">Active</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <!--RESIGNED BUTTON-->
                                            <button class="nav-link" id="business-inactive-tab" data-bs-toggle="pill" data-bs-target="#business-inactive" type="button" role="tab" aria-controls="business-inactive" aria-selected="false">Resigned</button>
                                        </li>
                                    </ul>

                                    <div class="tab-content mt-2" id="pills-tabContent">
                                        <!-- ACTIVE BUSINESS DEV TABLE  -->
                                        <div class="tab-pane fade show active" id="business-active" role="tabpanel" aria-labelledby="business-active-tab">
                                            <table id="activeBusinessDevTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewActiveBusinessDev());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='employeeView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- INACTIVE BUSINESS DEV TABLE  -->
                                        <div class="tab-pane fade" id="business-inactive" role="tabpanel" aria-labelledby="business-inactive-tab">
                                            <table id="inactiveBusinessDevTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewResignedBusinessDev());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='resignedView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <!-- ------------------------------------------ FACILITIES TAB --------------------------------------- -->
                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <div class="tab-pane fade" id="pills-facilities" role="tabpanel" aria-labelledby="pills-facilities-tab">
                                <div class="card border-0">
                                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <!--ACTIVE BUTTON-->
                                            <button class="nav-link active" id="facilities-active-tab" data-bs-toggle="pill" data-bs-target="#facilities-active" type="button" role="tab" aria-controls="facilities-active" aria-selected="true">Active</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <!--RESIGNED BUTTON-->
                                            <button class="nav-link" id="facilities-inactive-tab" data-bs-toggle="pill" data-bs-target="#facilities-inactive" type="button" role="tab" aria-controls="facilities-inactive" aria-selected="false">Resigned</button>
                                        </li>
                                    </ul>

                                    <div class="tab-content mt-2" id="pills-tabContent">
                                        <!-- ACTIVE FACILITIES TABLE  -->
                                        <div class="tab-pane fade show active" id="facilities-active" role="tabpanel" aria-labelledby="facilities-active-tab">
                                            <table id="activeFacilitiesTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewActiveFacilities());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='employeeView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- INACTIVE FACILITIES TABLE  -->
                                        <div class="tab-pane fade" id="facilities-inactive" role="tabpanel" aria-labelledby="facilities-inactive-tab">
                                            <table id="inactiveFacilitiesTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewResignedFacilities());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='resignedView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <!-- ------------------------------------------ LOGISTICS TAB --------------------------------------- -->
                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <div class="tab-pane fade" id="pills-logistics" role="tabpanel" aria-labelledby="pills-logistics-tab">
                                <div class="card border-0">
                                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <!--ACTIVE BUTTON-->
                                            <button class="nav-link active" id="logistics-active-tab" data-bs-toggle="pill" data-bs-target="#logistics-active" type="button" role="tab" aria-controls="logistics-active" aria-selected="true">Active</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <!--RESIGNED BUTTON-->
                                            <button class="nav-link" id="logistics-inactive-tab" data-bs-toggle="pill" data-bs-target="#logistics-inactive" type="button" role="tab" aria-controls="logistics-inactive" aria-selected="false">Resigned</button>
                                        </li>
                                    </ul>

                                    <div class="tab-content mt-2" id="pills-tabContent">
                                        <!-- ACTIVE LOGISTICS TABLE  -->
                                        <div class="tab-pane fade show active" id="logistics-active" role="tabpanel" aria-labelledby="logistics-active-tab">
                                            <table id="activeLogisticsTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewActiveLogistics());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='employeeView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- INACTIVE LOGISTICS TABLE  -->
                                        <div class="tab-pane fade" id="logistics-inactive" role="tabpanel" aria-labelledby="logistics-inactive-tab">
                                            <table id="inactiveLogisticsTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewResignedLogistics());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='resignedView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <!-- ---------------------------------------------- IT TAB ------------------------------------------- -->
                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <div class="tab-pane fade" id="pills-it" role="tabpanel" aria-labelledby="pills-it-tab">
                                <div class="card border-0">
                                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <!--ACTIVE BUTTON-->
                                            <button class="nav-link active" id="it-active-tab" data-bs-toggle="pill" data-bs-target="#it-active" type="button" role="tab" aria-controls="it-active" aria-selected="true">Active</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <!--RESIGNED BUTTON-->
                                            <button class="nav-link" id="it-inactive-tab" data-bs-toggle="pill" data-bs-target="#it-inactive" type="button" role="tab" aria-controls="it-inactive" aria-selected="false">Resigned</button>
                                        </li>
                                    </ul>

                                    <div class="tab-content mt-2" id="pills-tabContent">
                                        <!-- ACTIVE IT TABLE  -->
                                        <div class="tab-pane fade show active" id="it-active" role="tabpanel" aria-labelledby="it-active-tab">
                                            <table id="activeITTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewActiveIT());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='employeeView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- ACTIVE IT TABLE  -->
                                        <div class="tab-pane fade" id="it-inactive" role="tabpanel" aria-labelledby="it-inactive-tab">
                                            <table id="inactiveITTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewResignedIT());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='resignedView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <!-- --------------------------------------------- FINANCE TAB --------------------------------------- -->
                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <div class="tab-pane fade" id="pills-finance" role="tabpanel" aria-labelledby="pills-finance-tab">
                                <div class="card border-0">
                                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <!--ACTIVE BUTTON-->
                                            <button class="nav-link active" id="finance-active-tab" data-bs-toggle="pill" data-bs-target="#finance-active" type="button" role="tab" aria-controls="finance-active" aria-selected="true">Active</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <!--RESIGNED BUTTON-->
                                            <button class="nav-link" id="finance-inactive-tab" data-bs-toggle="pill" data-bs-target="#finance-inactive" type="button" role="tab" aria-controls="finance-inactive" aria-selected="false">Resigned</button>
                                        </li>
                                    </ul>

                                    <div class="tab-content mt-2" id="pills-tabContent">
                                        <!-- ACTIVE FINANCE TABLE  -->
                                        <div class="tab-pane fade show active" id="finance-active" role="tabpanel" aria-labelledby="finance-active-tab">
                                            <table id="activeFinanceTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewActiveFinance());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='employeeView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- ACTIVE FINANCE TABLE  -->
                                        <div class="tab-pane fade" id="finance-inactive" role="tabpanel" aria-labelledby="finance-inactive-tab">
                                            <table id="inactiveFinanceTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewResignedFinance());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='resignedView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <!-- ---------------------------------------------- HR TAB ------------------------------------------- -->
                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <div class="tab-pane fade" id="pills-hr" role="tabpanel" aria-labelledby="pills-hr-tab">
                                <div class="card border-0">
                                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <!--ACTIVE BUTTON-->
                                            <button class="nav-link active" id="hr-active-tab" data-bs-toggle="pill" data-bs-target="#hr-active" type="button" role="tab" aria-controls="hr-active" aria-selected="true">Active</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <!--RESIGNED BUTTON-->
                                            <button class="nav-link" id="hr-inactive-tab" data-bs-toggle="pill" data-bs-target="#hr-inactive" type="button" role="tab" aria-controls="hr-inactive" aria-selected="false">Resigned</button>
                                        </li>
                                    </ul>

                                    <div class="tab-content mt-2" id="pills-tabContent">
                                        <!-- ACTIVE HR TABLE  -->
                                        <div class="tab-pane fade show active" id="hr-active" role="tabpanel" aria-labelledby="hr-active-tab">
                                            <table id="activeHRTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewActiveHR());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='employeeView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- ACTIVE HR TABLE  -->
                                        <div class="tab-pane fade" id="hr-inactive" role="tabpanel" aria-labelledby="hr-inactive-tab">
                                            <table id="inactiveHRTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewResignedHR());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='resignedView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <!-- ------------------------------------------- ADMIN TAB ------------------------------------------- -->
                            <!-- ------------------------------------------------------------------------------------------------- -->
                            <div class="tab-pane fade" id="pills-admin" role="tabpanel" aria-labelledby="pills-admin-tab">
                                <div class="card border-0">
                                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <!--ACTIVE BUTTON-->
                                            <button class="nav-link active" id="admin-active-tab" data-bs-toggle="pill" data-bs-target="#admin-active" type="button" role="tab" aria-controls="admin-active" aria-selected="true">Active</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <!--RESIGNED BUTTON-->
                                            <button class="nav-link" id="admin-inactive-tab" data-bs-toggle="pill" data-bs-target="#admin-inactive" type="button" role="tab" aria-controls="admin-inactive" aria-selected="false">Resigned</button>
                                        </li>
                                    </ul>

                                    <div class="tab-content mt-2" id="pills-tabContent">
                                        <!-- ACTIVE ADMIN TABLE  -->
                                        <div class="tab-pane fade show active" id="admin-active" role="tabpanel" aria-labelledby="admin-active-tab">
                                            <table id="activeAdminTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewActiveAdmin());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='employeeView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- ACTIVE ADMIN TABLE  -->
                                        <div class="tab-pane fade" id="admin-inactive" role="tabpanel" aria-labelledby="admin-inactive-tab">
                                            <table id="inactiveAdminTable" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3 mt-2">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    <?php
                                                        $employeeQuery = mysqli_query($conn, $employees->viewResignedAdmin());
                                                        while ($employeeDetails = mysqli_fetch_array($employeeQuery)) {

                                                            $employee_id = $employeeDetails['id'];
                                                            $employee_employeeID = $employeeDetails['employeeID'];
                                                            $employee_employeeName = $employeeDetails['firstName'] . " " . $employeeDetails['lastName'];
                                                            $employee_emailAddress = $employeeDetails['emailAddress'];
                                                            $employee_mobileNumber = $employeeDetails['mobileNumber'];
                                                            $employee_department = $employeeDetails['departmentName'];


                                                            echo "<tr data-id='" . $employee_id . "' class='resignedView cursor-pointer'>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_employeeID . "</td>";
                                                            echo "<td class =' text-left whitespace-nowrap'>" . $employee_employeeName . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_emailAddress . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_mobileNumber . "</td>";
                                                            echo "<td class ='whitespace-nowrap'>" . $employee_department . "</td>";
                                                            echo "</td>";
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>

                    <!-- CARD FOOTER DATA ENTRY BUTTON -->
                    <div class="card-footer d-grid d-md-flex justify-content-md-end">
                        <button class="btn btn-success me-md-2" type="type" id="btnNotifyMissingRequirements">Notify Missing Requirements</button>
                        <a href="../assets/import_employee_template.csv" download class="btn btn-info me-md-2" id="exportTemplate">Export Template</a>
                        <button class="btn btn-warning me-md-2" type="button" data-bs-toggle="modal" data-bs-target="#importEmployeeModal" id="btnImportEmployee">Import Employees</button>
                        <button class="btn btn-primary me-md-2" type="button" data-bs-toggle="modal" data-bs-target="#addEmployeeModal" id="btnAddEmployee">Add Employee</button>
                    </div>
                </div>
            </div>

            <!-- ======================================================================================================================================= -->
            <!-- ================================================================= MODAL =============================================================== -->
            <!-- ======================================================================================================================================= -->

            <!--------------------------------------------------------------------------------------------------------------------------------------------->
            <!------------------------------------------------------------------- ADD EMPLOYEE FORM ------------------------------------------------------->
            <form id="addEmployeeForm" enctype="multipart/form-data">
                <div class="modal fade" id="addEmployeeModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="userFormLabel" aria-hidden="true">
                    <div class="modal-dialog modal-none modal-xl modal-dialog-centered">
                        <div class="modal-content position-relative" id="addEmployeeModal">
                            <!-- MODAL SPINNER OVERLAY -->
                            <div id="addEmployeeSpinner"
                                class="position-absolute top-0 start-0 w-100 h-100 d-none
                                        d-flex align-items-center justify-content-center
                                        bg-white bg-opacity-75"
                                style="z-index: 1056;">

                                <!-- YOUR EXISTING SPINNER -->
                                <div class="flex flex-col items-center gap-3">
                                    <svg class="animate-spin h-12 w-12 text-gray-500"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>

                                    <p class="text-sm text-gray-500">
                                        Adding employee…
                                    </p>
                                </div>
                            </div>

                            <!-- ACTUAL MODAL -->
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="userFormLabel">New Employee</h1>
                            </div>
                            <div class="modal-body">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <h2 class="text-xl font-bold">Personal Information</h2>
                                    </div>
                                </div>

                                <div class="row g-2 mb-2 align-items-end">
                                    <div class="col-2 d-flex justify-content-center align-items-end">
                                        <div id="photoContainer" class="position-relative w-100" style="height: 150px;">
                                            <!-- Profile photo -->
                                            <img id="previewPhoto"
                                                alt="Profile Photo"
                                                src=""
                                                class="rounded position-absolute top-0 start-0 w-100 h-100"
                                                style="object-fit: cover; display: none; z-index: 2;">

                                            <!-- Placeholder -->
                                            <div id="photoPlaceholder"
                                                class="d-flex align-items-center justify-content-center border rounded bg-light text-muted position-absolute top-0 start-0 w-100 h-100"
                                                style="z-index: 1;">
                                            Photo
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right side content (name, gender, civil status, etc.) -->
                                    <div class="col-10">
                                        <!-- Row 1 -->
                                        <div class="row g-2 mb-2">
                                            <div class="col-3">
                                                <label for="lastName">Last Name:</label>
                                                <input type="text" class="form-control" id="lastName" name="lastName">
                                            </div>
                                            <div class="col-3">
                                                <label for="firstName">First Name:</label>
                                                <input type="text" class="form-control" id="firstName" name="firstName">
                                            </div>
                                            <div class="col-2">
                                                <label for="middleName">Middle Name:</label>
                                                <input type="text" class="form-control" id="middleName" name="middleName">
                                            </div>
                                            <div class="col-2">
                                                <label for="gender">Gender:</label>
                                                <select id="gender" name="gender" class="form-select">
                                                    <option value="" selected disabled>Choose</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                </select>
                                            </div>
                                            <div class="col-2">
                                                <label for="civilStatus">Civil Status:</label>
                                                <select id="civilStatus" name="civilStatus" class="form-select">
                                                    <option selected disabled>Choose</option>
                                                    <option value="Single">Single</option>
                                                    <option value="Common Law">Common Law</option>
                                                    <option value="Married">Married</option>
                                                    <option value="Separated">Separated</option>
                                                    <option value="Divorced">Divorced</option>
                                                    <option value="Widowed">Widowed</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <!-- Row 2 -->
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <label for="address">Address:</label>
                                                <input type="text" class="form-control" id="address" name="address">
                                            </div>
                                            <div class="col-2">
                                                <label for="dateOfBirth">Date of Birth:</label>
                                                <input type="date" class="form-control" id="dateOfBirth" name="dateOfBirth">
                                            </div>
                                            <div class="col-4">
                                                <label for="placeOfBirth">Place of Birth:</label>
                                                <input type="text" class="form-control" id="placeOfBirth" name="placeOfBirth">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-4">
                                        <label for="photo">Upload Photo:</label>
                                        <input type="file" class="form-control" id="photo" name="photo" accept="image/png, image/jpeg, image/jpg">
                                    </div>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-3">
                                        <label for="sss">SSS:</label>
                                        <input type="text" class="form-control" id="sss" name="sss">
                                    </div>
                                    <div class="col-3">
                                        <label for="pagIbig">Pag-Ibig:</label>
                                        <input type="text" class="form-control" id="pagIbig" name="pagIbig">
                                    </div>
                                    <div class="col-3">
                                        <label for="philhealth">PhilHealth:</label>
                                        <input type="text" class="form-control" id="philhealth" name="philhealth">
                                    </div>
                                    <div class="col-3">
                                        <label for="tin">TIN:</label>
                                        <input type="text" class="form-control" id="tin" name="tin">
                                    </div>
                                </div>

                                <hr>

                                <div class="row g-2">
                                    <div class="col-6">
                                        <h2 class="text-xl font-bold">Work Information</h2>
                                    </div>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label for="emailAddress">Email Address:</label>
                                        <input type="email" class="form-control" id="emailAddress" name="emailAddress">
                                    </div>
                                    <div class="col-3">
                                        <label for="employeeID">Employee ID:</label>
                                        <input type="text" class="form-control" id="employeeID" name="employeeID">
                                    </div>
                                    <div class="col-3">
                                        <label for="mobileNumber">Mobile Number:</label>
                                        <input type="text" class="form-control" id="mobileNumber" name="mobileNumber">
                                    </div>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-3">
                                        <label for="department">Department:</label>
                                        <select class="form-select" id="department" name="department">
                                            <option value="" selected disabled>Choose</option>
                                            <?php
                                                $department = mysqli_query($conn, $employees->viewDepartment());
                                                while ($departmentResult = mysqli_fetch_array($department)) {
                                                ?>
                                                <option value="<?php echo $departmentResult['departmentID']; ?>">
                                                    <?php echo $departmentResult['departmentName']; ?>
                                                </option>
                                                
                                            <?php        
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label for="designation">Designation:</label>
                                        <select class="form-select" id="designation" name="designation">
                                            <option selected disabled>Choose Department First</option>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label for="teamID">Team:</label>
                                        <select type="dropdown" id="teamID" name="teamID" class="form-select" disabled>
                                            <option value="" selected disabled>Choose</option>
                                            <?php
                                                $team = mysqli_query($conn, $employees->viewOperationsTeam());
                                                while ($teamsResult = mysqli_fetch_array($team)) {
                                                ?>
                                                <option value="<?php echo $teamsResult['operationsTeamID']; ?>">
                                                    <?php echo $teamsResult['teamName']; ?>
                                                </option>
                                                
                                            <?php        
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label for="shiftID">Shift:</label>
                                        <select type="dropdown" id="shiftID" name="shiftID" class="form-select">
                                            <option value="" selected disabled>Choose</option>
                                            <?php
                                                $shift = mysqli_query($conn, $employees->viewShifts());
                                                while ($shiftResult = mysqli_fetch_array($shift)) {
                                                ?>
                                                <option value="<?php echo $shiftResult['shiftID']; ?>">
                                                    <?php echo $shiftResult['startTime'] . " - " . $shiftResult['endTime']; ?>
                                                </option>
                                                
                                            <?php        
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-2 mb-2 employeeSalaryRow">
                                    <div class="col-4">
                                        <label for="basicPay">Basic Pay:</label>
                                        <input type="number" class="form-control" id="basicPay" name="basicPay" step="0.01">
                                    </div>
                                    <div class="col-4">
                                        <label for="dailyRate">Daily Rate:</label>
                                        <input type="number" class="form-control" id="dailyRate" name="dailyRate" placeholder="1.0" step="0.01" readonly>

                                    </div>
                                    <div class="col-4">
                                        <label for="hourlyRate">Hourly Rate:</label>
                                        <input type="number" class="form-control" id="hourlyRate" name="hourlyRate" placeholder="1.0" step="0.01" readonly>
                                    </div>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-4">
                                        <label for="employmentStatus">Employment Status:</label>
                                        <select id="employmentStatus" name="employmentStatus" class="form-select">
                                            <option value="" selected disabled>Choose</option>
                                            <option value="Probationary">Probationary</option>
                                            <option value="Regular">Regular</option>
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <label for="dateHired">Date Hired:</label>
                                        <input type="date" class="form-control" id="dateHired" name="dateHired">
                                    </div>
                                    <div class="col-4 dateRegularizedLabel">
                                        <label for="dateRegularized">Date Regularized:</label>
                                        <input type="date" class="form-control" id="dateRegularized" name="dateRegularized" disabled>
                                    </div>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-2">
                                        <label for="vacationLeaves">Vacation Leaves:</label>
                                        <input type="number" class="form-control" id="vacationLeaves" name="vacationLeaves">
                                    </div>
                                    <div class="col-2">
                                        <label for="sickLeaves">Sick Leaves:</label>
                                        <input type="number" class="form-control" id="sickLeaves" name="sickLeaves">
                                    </div>
                                    <div class="col-2">
                                        
                                    </div>
                                    <div class="col-6">
                                        <label for="weekOff">Week Off:</label>
                                        <div class="col-12">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input wo_day" type="checkbox" id="wo_mon" name="wo_mon">
                                                <label class="form-check-label" for="wo_mon">Mon</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input wo_day" type="checkbox" id="wo_tue" name="wo_tue">
                                                <label class="form-check-label" for="wo_tue">Tue</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input wo_day" type="checkbox" id="wo_wed" name="wo_wed">
                                                <label class="form-check-label" for="wo_wed">Wed</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input wo_day" type="checkbox" id="wo_thu" name="wo_thu">
                                                <label class="form-check-label" for="wo_thu">Thu</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input wo_day" type="checkbox" id="wo_fri" name="wo_fri">
                                                <label class="form-check-label" for="wo_fri">Fri</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input wo_day" type="checkbox" id="wo_sat" name="wo_sat">
                                                <label class="form-check-label" for="wo_sat">Sat</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input wo_day" type="checkbox" id="wo_sun" name="wo_sun">
                                                <label class="form-check-label" for="wo_sun">Sun</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h2 class="text-lg font-semibold mb-0">Requirements:</h2>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <!-- SSS -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="req_sss" name="req_sss" disabled>
                                            <label class="form-check-label" for="req_sss">
                                                SSS
                                            </label>
                                        </div>
                                        <!-- PAG-IBIG -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="req_pagIbig" name="req_pagIbig" disabled>
                                            <label class="form-check-label" for="req_pagIbig">
                                                Pag-Ibig
                                            </label>
                                        </div>
                                        <!-- PHILHEALTH -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="req_philhealth" name="req_philhealth" disabled>
                                            <label class="form-check-label" for="req_philhealth">
                                                PhilHealth
                                            </label>
                                        </div>
                                        <!-- TIN -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="req_tin" name="req_tin" disabled>
                                            <label class="form-check-label" for="req_tin">
                                                TIN
                                            </label>
                                        </div>
                                        <!-- NBI CLEARANCE -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="req_nbi" name="req_nbi">
                                            <label class="form-check-label" for="req_nbi">
                                                NBI Clearance
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <!-- MEDICAL EXAM -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="req_medicalExam" name="req_medicalExam">
                                            <label class="form-check-label" for="req_medicalExam">
                                                Medical Exam
                                            </label>
                                        </div>
                                        <!-- 2x2 PICTURE -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="req_2x2pic" name="req_2x2pic">
                                            <label class="form-check-label" for="req_2x2pic">
                                                2x2 Picture
                                            </label>
                                        </div>
                                        <!-- VACCINE CARD -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="req_vaccineCard" name="req_vaccineCard">
                                            <label class="form-check-label" for="req_vaccineCard">
                                                Vaccine Card
                                            </label>
                                        </div>
                                        <!-- PSA - BIRTH CERTIFICATE -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="req_psa" name="req_psa">
                                            <label class="form-check-label" for="req_psa">
                                                PSA - Birth Certificate
                                            </label>
                                        </div>
                                        <!-- VALID IDs -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="req_validID" name="req_validID">
                                            <label class="form-check-label" for="req_validID">
                                                2 Valid IDs
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <!-- HELLO MONEY AUB ACC NUM -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="req_helloMoney" name="req_helloMoney">
                                            <label class="form-check-label" for="req_helloMoney">
                                                Account Number in Hello Money (AUB)
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Add</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!--------------------------------------------------------------------------------------------------------------------------------------------->
            <!----------------------------------------------------------- VIEW ACTIVE EMPLOYEE FORM ------------------------------------------------------->
            <div class="modal fade" id="viewEmployeeModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="userFormLabel" aria-hidden="true">
                <div class="modal-dialog modal-none modal-xl modal-dialog-centered modal-scrollable">
                    <div class="modal-content" id="viewEmployeModal">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="userFormLabel">View Employee</h1>
                        </div>
                        <div class="modal-body">
                            <div class="row g-2">
                                <div class="col-6">
                                    <h2 class="text-xl font-bold">Personal Information</h2>
                                </div>
                            </div>
                            
                            <div class="row g-2 mb-2 align-items-end">
                                <div class="col-2 d-flex justify-content-center align-items-end">
                                    <div id="photoContainer" class="position-relative w-100" style="height: 150px;">
                                        <!-- Profile photo -->
                                        <img id="viewProfilePhoto" 
                                        src="" 
                                        alt="Profile Photo" 
                                        class="img-thumbnail rounded" 
                                        style="width: 100%; height: 150px; object-fit: cover;">
                                    </div>
                                </div>

                                <!-- Right side content (name, gender, civil status, etc.) -->
                                <div class="col-10">
                                    <!-- Row 1 -->
                                    <div class="row g-2 mb-2">
                                        <div class="col-3">
                                            <label for="viewLastName" class="form-label">Last Name:</label>
                                            <input type="text" class="form-control" id="viewLastName" disabled readonly>
                                        </div>
                                        <div class="col-3">
                                            <label for="viewFirstName" class="form-label">First Name:</label>
                                            <input type="text" class="form-control" id="viewFirstName" disabled readonly>
                                        </div>
                                        <div class="col-2">
                                            <label for="viewMiddleName" class="form-label">Middle Name:</label>
                                            <input type="text" class="form-control" id="viewMiddleName" disabled readonly>
                                        </div>
                                        <div class="col-2">
                                            <label for="viewGender" class="form-label">Gender:</label>
                                            <input type="text" class="form-control" id="viewGender" disabled readonly>
                                        </div>
                                        <div class="col-2">
                                            <label for="viewCivilStatus" class="form-label">Civil Status:</label>
                                            <input type="text" class="form-control" id="viewCivilStatus" disabled readonly>
                                        </div>
                                    </div>

                                    <!-- Row 2 -->
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label for="viewAddress" class="form-label">Address:</label>
                                            <input type="text" class="form-control" id="viewAddress" disabled readonly>
                                        </div>
                                        <div class="col-2">
                                            <label for="viewDateOfBirth" class="form-label">Date of Birth:</label>
                                            <input type="date" class="form-control" id="viewDateOfBirth" disabled readonly>
                                        </div>
                                        <div class="col-4">
                                            <label for="viewPlaceOfBirth" class="form-label">Place of Birth:</label>
                                            <input type="text" class="form-control" id="viewPlaceOfBirth" disabled readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-3">
                                    <label for="viewsss">SSS:</label>
                                    <input type="text" class="form-control" id="viewsss" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <label for="viewpagIbig">Pag-Ibig:</label>
                                    <input type="text" class="form-control" id="viewpagIbig" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <label for="viewphilhealth">PhilHealth:</label>
                                    <input type="text" class="form-control" id="viewphilhealth" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <label for="viewtin">TIN:</label>
                                    <input type="text" class="form-control" id="viewtin" disabled readonly>
                                </div>
                            </div>

                            <hr>

                            <div class="row g-2">
                                <div class="col-6">
                                    <h2 class="text-xl font-bold">Work Information</h2>
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label for="viewEmailAddress">Email Address:</label>
                                    <input type="email" class="form-control" id="viewEmailAddress" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <label for="viewEmployeeID">Employee ID:</label>
                                    <input type="text" class="form-control" id="viewEmployeeID" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <label for="viewMobileNumber">Mobile Number:</label>
                                    <input type="text" class="form-control" id="viewMobileNumber" disabled readonly>
                                </div>
                            </div>

                            <div class="row g-2 mb-2 defaultRow">
                                <div class="col-4">
                                    <label for="viewDept">Department:</label>
                                    <input type="text" class="form-control" id="viewDept" disabled readonly>
                                </div>
                                <div class="col-4">
                                    <label for="viewDesig">Designation:</label>
                                    <input type="text" class="form-control" id="viewDesig" disabled readonly>
                                </div>
                                <div class="col-4">
                                    <label for="viewShift">Shift:</label>
                                    <input type="text" class="form-control" id="viewShift" disabled readonly>
                                </div>
                            </div>
                            <div class="row g-2 mb-2 operationsRow">
                                <div class="col-3">
                                    <label for="viewDepartment">Department:</label>
                                    <input type="text" class="form-control" id="viewDepartment" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <label for="viewDesignation">Designation:</label>
                                    <input type="text" class="form-control" id="viewDesignation" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <label for="viewOperationsTeam">Team:</label>
                                    <input type="text" class="form-control" id="viewOperationsTeam" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <label for="viewShiftID">Shift:</label>
                                    <input type="text" class="form-control" id="viewShiftID" disabled readonly>
                                </div>
                            </div>

                            <div class="row g-2 mb-2 employeeSalaryRow">
                                <div class="col-4">
                                    <label for="viewBasicPay">Basic Pay:</label>
                                    <input type="number" class="form-control" id="viewBasicPay" name="viewBasicPay" disabled readonly>
                                </div>
                                <div class="col-4">
                                    <label for="viewDailyRate">Daily Rate:</label>
                                    <input type="number" class="form-control" id="viewDailyRate" name="viewDailyRate" disabled readonly>
                                </div>
                                <div class="col-4">
                                    <label for="viewHourlyRate">Hourly Rate:</label>
                                    <input type="number" class="form-control" id="viewHourlyRate" name="viewHourlyRate" disabled readonly>
                                </div>
                            </div>

                            <div class="row g-2 mb-1">
                                <div class="col-4">
                                    <label for="viewEmploymentStatus">Employment Status:</label>
                                    <input type="text" class="form-control" id="viewEmploymentStatus" name="viewEmploymentStatus" disabled readonly>
                                </div>
                                <div class="col-4">
                                    <label for="viewDateHired">Date Hired:</label>
                                    <input type="text" class="form-control" id="viewDateHired" name="viewDateHired" disabled readonly>
                                </div>
                                <div class="col-4 viewDateRegularizedLabel">
                                    <label for="viewDateRegularized">Date Regularized:</label>
                                    <input type="text" class="form-control" id="viewDateRegularized" name="viewDateRegularized" disabled readonly>
                                </div>
                            </div>

                            <div class="row g-2 mb-1">
                                <div class="col-2">
                                    <label for="viewVacationLeaves">Vacation Leaves:</label>
                                    <input type="number" class="form-control " id="viewVacationLeaves" name="viewVacationLeaves" disabled readonly>
                                </div>
                                <div class="col-2">
                                    <label for="viewSickLeaves">Sick Leaves:</label>
                                    <input type="number" class="form-control" id="viewSickLeaves" name="viewSickLeaves" disabled readonly>
                                </div>
                                <div class="col-2">
                                    <label for="viewLeavePoints">Leave Points:</label>
                                    <input type="number" class="form-control" id="viewLeavePoints" name="viewLeavePoints" disabled readonly>
                                </div>
                                <div class="col-6">
                                    <label for="viewWeekOff">Week Off:</label>
                                    <div class="col-12">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="view_wo_monday" name="view_wo_monday" value="view_wo_monday" disabled readonly>
                                            <label class="form-check-label" for="view_wo_monday">Mon</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="view_wo_tuesday" name="view_wo_tuesday" value="view_wo_tuesday" disabled readonly>
                                            <label class="form-check-label" for="view_wo_tuesday">Tue</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="view_wo_wednesday" name="view_wo_wednesday" value="view_wo_wednesday" disabled readonly>
                                            <label class="form-check-label" for="view_wo_wednesday">Wed</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="view_wo_thursday" name="view_wo_thursday" value="view_wo_thursday" disabled readonly>
                                            <label class="form-check-label" for="view_wo_thursday">Thu</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="view_wo_friday" name="view_wo_friday" value="view_wo_friday" disabled readonly>
                                            <label class="form-check-label" for="view_wo_friday">Fri</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="view_wo_saturday" name="view_wo_saturday" value="view_wo_saturday" disabled readonly>
                                            <label class="form-check-label" for="view_wo_saturday">Sat</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="view_wo_sunday" name="view_wo_sunday" value="view_wo_sunday" disabled readonly>
                                            <label class="form-check-label" for="view_wo_sunday">Sun</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <h2 class="text-lg font-semibold mt-2 mb-0">Requirements:</h2>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <!-- SSS -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="view_req_sss" name="view_req_sss" value="view_req_sss" disabled readonly>
                                        <label class="form-check-label" for="view_req_sss">
                                            SSS
                                        </label>
                                    </div>
                                    <!-- PAG-IBIG -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="view_req_pagIbig" name="view_req_pagIbig" value="view_req_pagIbig" disabled readonly>
                                        <label class="form-check-label" for="view_req_pagIbig">
                                            Pag-Ibig
                                        </label>
                                    </div>
                                    <!-- PHILHEALTH -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="view_req_philhealth" name="view_req_philhealth" value="view_req_philhealth" disabled readonly>
                                        <label class="form-check-label" for="view_req_philhealth">
                                            PhilHealth
                                        </label>
                                    </div>
                                    <!-- TIN -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="view_req_tin" name="view_req_tin" value="view_req_tin" disabled readonly>
                                        <label class="form-check-label" for="view_req_tin">
                                            TIN
                                        </label>
                                    </div>
                                    <!-- NBI CLEARANCE -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="view_req_nbi" name="view_req_nbi" value="view_req_nbi" disabled readonly>
                                        <label class="form-check-label" for="view_req_nbi">
                                            NBI Clearance
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <!-- MEDICAL EXAM -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="view_req_medicalExam" name="view_req_medicalExam" value="view_req_medicalExam" disabled readonly>
                                        <label class="form-check-label" for="view_req_medicalExam">
                                            Medical Exam
                                        </label>
                                    </div>
                                    <!-- 2x2 PICTURE -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="view_req_2x2pic" name="view_req_2x2pic" value="view_req_2x2pic" disabled readonly>
                                        <label class="form-check-label" for="view_req_2x2pic">
                                            2x2 Picture
                                        </label>
                                    </div>
                                    <!-- VACCINE CARD -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="view_req_vaccineCard" name="view_req_vaccineCard" value="view_req_vaccineCard" disabled readonly>
                                        <label class="form-check-label" for="view_req_vaccineCard">
                                            Vaccine Card
                                        </label>
                                    </div>
                                    <!-- PSA BIRT CERTIFICATE -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="view_req_psa" name="view_req_psa" value="view_req_psa" disabled readonly>
                                        <label class="form-check-label" for="view_req_psa">
                                            PSA - Birth Certificate
                                        </label>
                                    </div>
                                    <!-- 2 VALID IDs -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="view_req_validID" name="view_req_validID" value="view_req_validID" disabled readonly>
                                        <label class="form-check-label" for="view_req_validID">
                                            2 Valid IDs
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <!-- HELLO MONEY AUB ACC NUM -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="view_req_helloMoney" name="view_req_helloMoney" value="view_req_helloMoney" disabled readonly>
                                        <label class="form-check-label" for="view_req_helloMoney">
                                            Account Number in Hello Money (AUB)
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <hr class="allAdjustmentsSection">
                            
                            <input type="hidden" id="viewID" name="viewID">
                            <div class="row g-2 mb-2 allAdjustmentsSection">
                                <div class="flex space-x-4">
                                    <!-- ALLOWANCES -->
                                    <div class="flex-1 bg-lightblue p-2 border border-gray-300">
                                        <div class="mb-4">
                                            <div class="flex justify-between items-center mb-2 px-1">
                                                <h2 class="text-lg font-semibold">Allowances</h2>
                                                <button class="bg-blue-500 p-2 rounded" data-bs-toggle="modal" data-bs-target="#allowanceModal">
                                                    <svg class="h-5 w-5 text-gray-100"  fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="space-y-2" id="allowancesSection">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- DEDUCTIONS -->
                                    <div class="flex-1 bg-lightblue p-2 border border-gray-300">
                                        <div class="mb-4">
                                            <div class="flex justify-between items-center mb-2 px-1">
                                                <h2 class="text-lg font-semibold">Deductions</h2>
                                                <button class="bg-blue-500 p-2 rounded" data-bs-toggle="modal" data-bs-target="#deductionModal">
                                                    <svg class="h-5 w-5 text-gray-100"  fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="space-y-2" id="deductionsSection">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-2 allReferralSection">
                                <div class="flex space-x-4 allAdjustmentsSection">
                                    <!-- REIMBURSEMENTS -->
                                    <div class="flex-1 bg-lightblue p-2 border border-gray-300">
                                        <div class="mb-4">
                                            <div class="flex justify-between items-center mb-2 px-1">
                                                <h2 class="text-lg font-semibold">Reimbursements</h2>
                                                <button class="bg-blue-500 p-2 rounded" data-bs-toggle="modal" data-bs-target="#reimbursementModal">
                                                    <svg class="h-5 w-5 text-gray-100"  fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="space-y-2" id="reimbursementsSection">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ADJUSTMENT/S +,- -->
                                    <div class="flex-1 bg-lightblue p-2 border border-gray-300">
                                        <div class="mb-4">
                                            <div class="flex justify-between items-center mb-2 px-1">
                                                <h2 class="text-lg font-semibold">Adjustment/s +,- </h2>
                                                <button class="bg-blue-500 p-2 rounded" data-bs-toggle="modal" data-bs-target="#adjustmentModal">
                                                    <svg class="h-5 w-5 text-gray-100"  fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="space-y-2" id="adjustmentsSection">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="referralSection">
                            <div class="row g-2 mb-2 allReferralSection">
                                <div class="flex space-x-4">
                                    <!-- REFERRAL -->
                                    <div class="flex-1 bg-lightblue p-2 border border-gray-300">
                                        <div class="mb-4">
                                            <div class="flex justify-between items-center mb-2 px-1">
                                                <h2 class="text-lg font-semibold">Referral/s</h2>
                                                <button class="bg-blue-500 p-2 rounded" data-bs-toggle="modal" data-bs-target="#referralModal">
                                                    <svg class="h-5 w-5 text-gray-100"  fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="space-y-2" id="referralSection">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex-1 bg-lightblue p-">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary employeeUpdate" id="btnUpdateEmployee">Update</button>
                            <button type="button" class="btn btn-danger employeeResign" id="btnResignEmployee">Resign</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="btnClose">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!--------------------------------------------------------------------------------------------------------------------------------------------->
            <!----------------------------------------------------------- VIEW RESIGNED EMPLOYEE FORM ----------------------------------------------------->
            <div class="modal fade" id="viewResignedModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="userFormLabel" aria-hidden="true">
                <div class="modal-dialog modal-none modal-lg modal-dialog-centered modal-scrollable">
                    <div class="modal-content" id="viewResignedModal">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="userFormLabel">View Resigned Employee</h1>
                        </div>
                        <div class="modal-body">
                            <div class="row g-2">
                                <div class="col-6">
                                    <h2 class="text-xl font-bold">Personal Information</h2>
                                </div>
                            </div>

                            <div class="row g-2 mb-1">
                                <div class="col-4">
                                    <label for="res_viewLastName">Last Name:</label>
                                </div>
                                <div class="col-4">
                                    <label for="res_viewFirstName">First Name:</label>
                                </div>
                                <div class="col-2">
                                    <label for="res_viewGender">Gender:</label>
                                </div>
                                <div class="col-2">
                                    <label for="res_viewCivilStatus">Civil Status:</label>
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-4">
                                    <input type="text" class="form-control" id="res_viewLastName" disabled readonly>
                                </div>
                                <div class="col-4">
                                    <input type="text" class="form-control" id="res_viewFirstName" disabled readonly>
                                </div>
                                <div class="col-2">
                                    <input type="text" class="form-control" id="res_viewGender" disabled readonly>
                                </div>
                                <div class="col-2">
                                    <input type="text" class="form-control" id="res_viewCivilStatus" disabled readonly>
                                </div>
                            </div>     
                            
                            <div class="row g-2 mb-1">
                                <div class="col-6">
                                    <label for="res_viewAddress">Address:</label>
                                </div>
                                <div class="col-3">
                                    <label for="res_viewDateOfBirth">Date of Birth:</label>
                                </div>
                                <div class="col-3">
                                    <label for="res_viewPlaceOfBirth">Place of Birth:</label>
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <input type="text" class="form-control" id="res_viewAddress" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <input type="date" class="form-control" id="res_viewDateOfBirth" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <input type="text" class="form-control" id="res_viewPlaceOfBirth" disabled readonly>
                                </div>
                            </div>

                            <div class="row g-2 mb-1">
                                <div class="col-3">
                                    <label for="res_viewsss">SSS:</label>
                                </div>
                                <div class="col-3">
                                    <label for="res_viewpagIbig">Pag-Ibig:</label>
                                </div>
                                <div class="col-3">
                                    <label for="res_viewphilhealth">PhilHealth:</label>
                                </div>
                                <div class="col-3">
                                    <label for="res_viewtin">TIN:</label>
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-3">
                                    <input type="text" class="form-control" id="res_viewsss" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <input type="text" class="form-control" id="res_viewpagIbig" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <input type="text" class="form-control" id="res_viewphilhealth" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <input type="text" class="form-control" id="res_viewtin" disabled readonly>
                                </div>
                            </div>

                            <hr>

                            <div class="row g-2">
                                <div class="col-6">
                                    <h2 class="text-xl font-bold">Work Information</h2>
                                </div>
                            </div>

                            <div class="row g-2 mb-1">
                                <div class="col-6">
                                    <label for="res_viewEmailAddress">Email Address:</label>
                                </div>
                                <div class="col-3">
                                    <label for="res_viewEmployeeID">Employee ID:</label>
                                </div>
                                <div class="col-3">
                                    <label for="res_viewMobileNumber">Mobile Number:</label>
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <input type="email" class="form-control" id="res_viewEmailAddress" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <input type="text" class="form-control" id="res_viewEmployeeID" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <input type="text" class="form-control" id="res_viewMobileNumber" disabled readonly>
                                </div>
                            </div>

                            <div class="row g-2 mb-1">
                                <div class="col-3">
                                    <label for="res_viewDepartment">Department:</label>
                                </div>
                                <div class="col-3">
                                    <label for="res_viewDesignation">Designation:</label>
                                </div>
                                <div class="col-6">
                                    <label for="res_viewEmploymentStatus">Employment Status:</label>
                                </div>
                            </div>
                        
                            <div class="row g-2 mb-2">
                                <div class="col-3">
                                    <input type="text" class="form-control" id="res_viewDepartment" disabled readonly>
                                </div>
                                <div class="col-3">
                                    <input type="text" class="form-control" id="res_viewDesignation" disabled readonly>
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control" id="res_viewEmploymentStatus" name="res_viewEmploymentStatus" disabled readonly>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-12">
                                    <button id="withClearanceForm" class="text-blue-500" disabled>With Clearance Form</button>
                                </div>
                                <div class="col-12">
                                    <button id="withoutClearanceForm" class="text-blue-500" disabled>Without Clearance Form</button>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary employeeRehire" id="btnRehireEmployee">Rehire</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="btnResClose">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!--------------------------------------------------------------------------------------------------------------------------------------------->
            <!---------------------------------------------------------------- UPDATE EMPLOYEE FORM ------------------------------------------------------->
            <form id="updateEmployeeForm" enctype="multipart/form-data">
                <div class="modal fade" id="updateEmployeeModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="employeeFormLabel" aria-hidden="true">
                    <div class="modal-dialog modal-none modal-xl modal-dialog-centered modal-scrollable">
                        <div class="modal-content position-relative" id="updateEmployeeModal">
                            <!-- MODAL SPINNER OVERLAY -->
                            <div id="updateEmployeeSpinner"
                                class="position-absolute top-0 start-0 w-100 h-100 d-none
                                        d-flex align-items-center justify-content-center
                                        bg-white bg-opacity-75"
                                style="z-index: 1056;">

                                <!-- YOUR EXISTING SPINNER -->
                                <div class="flex flex-col items-center gap-3">
                                    <svg class="animate-spin h-12 w-12 text-gray-500"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>

                                    <p class="text-sm text-gray-500">
                                        Updating employee data…
                                    </p>
                                </div>
                            </div>

                            <!-- ACTUAL MODAL -->
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="employeeFormLabel">Update Employee</h1>
                                <input type="hidden" id="updateID" name="updateID">
                                <input type="hidden" id="oldEmailAddress" name="oldEmailAddress">
                                <input type="hidden" id="oldEmployeeID" name="oldEmployeeID">
                            </div>
                            <div class="modal-body">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <h2 class="text-xl font-bold">Personal Information</h2>
                                    </div>
                                </div>

                                <div class="row g-2 mb-2 align-items-end">
                                    <div class="col-2 d-flex justify-content-center align-items-end">
                                        <div id="photoContainer" class="position-relative w-100" style="height: 150px;">
                                            <!-- Profile photo -->
                                            <img id="updatePreviewPhoto"
                                                alt="Profile Photo"
                                                src=""
                                                class="rounded position-absolute top-0 start-0 w-100 h-100"
                                                style="object-fit: cover; display: none; z-index: 2;">

                                            <!-- Placeholder -->
                                            <div id="updatePhotoPlaceholder"
                                                class="d-flex align-items-center justify-content-center border rounded bg-light text-muted position-absolute top-0 start-0 w-100 h-100"
                                                style="z-index: 1;">
                                            Photo
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-10">
                                        <!-- Row 1 -->
                                         <div class="row g-2 mb-2">
                                            <div class="col-3">
                                                <label for="updateLastName">Last Name:</label>
                                                <input type="text" class="form-control" id="updateLastName" name="updateLastName">
                                            </div>
                                            <div class="col-3">
                                                <label for="updateFirstName">First Name:</label>
                                                <input type="text" class="form-control" id="updateFirstName" name="updateFirstName">
                                            </div>
                                            <div class="col-2">
                                                <label for="updateMiddleName">Middle Name:</label>
                                                <input type="text" class="form-control" id="updateMiddleName" name="updateMiddleName">
                                            </div>
                                            <div class="col-2">
                                                <label for="updateGender">Gender:</label>
                                                <select id="updateGender" name="updateGender" class="form-select">
                                                    <option value="" selected disabled>Choose</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                </select>
                                            </div>
                                            <div class="col-2">
                                                <label for="updateCivilStatus">Civil Status:</label>
                                                <select id="updateCivilStatus" name="updateCivilStatus" class="form-select">
                                                    <option selected disabled>Choose</option>
                                                    <option value="Single">Single</option>
                                                    <option value="Common Law">Common Law</option>
                                                    <option value="Married">Married</option>
                                                    <option value="Separated">Separated</option>
                                                    <option value="Divorced">Divorced</option>
                                                    <option value="Widowed">Widowed</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Row 2 -->
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <label for="updateAddress">Address:</label>
                                                <input type="text" class="form-control" id="updateAddress" name="updateAddress">
                                            </div>
                                            <div class="col-2">
                                                <label for="updateDateOfBirth">Date of Birth:</label>
                                                <input type="date" class="form-control" id="updateDateOfBirth" name="updateDateOfBirth">
                                            </div>
                                            <div class="col-4">
                                                <label for="updatePlaceOfBirth">Place of Birth:</label>
                                                <input type="text" class="form-control" id="updatePlaceOfBirth" name="updatePlaceOfBirth">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-4">
                                        <label for="updateProfilePhoto">Upload Photo:</label>
                                        <input type="file" id="updateProfilePhoto" name="updateProfilePhoto" class="form-control" accept="image/jpeg, image/png, image/jpg">
                                    </div>
                                </div>

                                <div class="row g-2 mb-1">
                                    <div class="col-3">
                                        <label for="updateSSS">SSS:</label>
                                        <input type="text" class="form-control" id="updateSSS" name="updateSSS">
                                    </div>
                                    <div class="col-3">
                                        <label for="updatePagIbig">Pag-Ibig:</label>
                                        <input type="text" class="form-control" id="updatePagIbig" name="updatePagIbig">
                                    </div>
                                    <div class="col-3">
                                        <label for="updatePhilhealth">PhilHealth:</label>
                                        <input type="text" class="form-control" id="updatePhilhealth" name="updatePhilhealth">
                                    </div>
                                    <div class="col-3">
                                        <label for="updateTIN">TIN:</label>
                                        <input type="text" class="form-control" id="updateTIN" name="updateTIN">
                                    </div>
                                </div>

                                <hr>

                                <div class="row g-2">
                                    <div class="col-6">
                                        <h2 class="text-xl font-bold">Work Information</h2>
                                    </div>
                                </div>

                                <div class="row g-2 mb-1">
                                    <div class="col-6">
                                        <label for="updateEmailAddress">Email Address:</label>
                                        <input type="email" class="form-control" id="updateEmailAddress" name="updateEmailAddress">
                                    </div>
                                    <div class="col-3">
                                        <label for="updateEmployeeID">Employee ID:</label>
                                        <input type="text" class="form-control" id="updateEmployeeID" name="updateEmployeeID">
                                    </div>
                                    <div class="col-3">
                                        <label for="updateMobileNumber">Mobile Number:</label>
                                        <input type="text" class="form-control" id="updateMobileNumber" name="updateMobileNumber">
                                    </div>
                                </div>

                                <div class="row g-2 mb-1">
                                    <div class="col-3">
                                        <label for="updateDepartment">Department:</label>
                                        <select class="form-select" id="updateDepartment" name="updateDepartment">
                                            <option value="" selected disabled>Choose</option>
                                            <?php
                                                $department = mysqli_query($conn, $employees->viewDepartment());
                                                while ($departmentResult = mysqli_fetch_array($department)) {
                                                ?>
                                                <option value="<?php echo $departmentResult['departmentName']; ?>">
                                                    <?php echo $departmentResult['departmentName']; ?>
                                                </option>
                                                
                                            <?php        
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label for="updateDesignation">Designation:</label>
                                        <select class="form-select" id="updateDesignation" name="updateDesignation">
                                            <option disabled selected>Choose</option>
                                            <?php
                                                $designation = mysqli_query($conn, $employees->viewDesignation());
                                                while ($designationResult = mysqli_fetch_array($designation)) {
                                                ?>
                                                <option value="<?php echo $designationResult['position']; ?>">
                                                    <?php echo $designationResult['position']; ?>
                                                </option>
                                                
                                            <?php        
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label for="updateTeamID">Team:</label>
                                        <select class="form-select" id="updateTeamID" name="updateTeamID" disabled>
                                            <option value="" selected disabled>Choose</option>
                                            <?php
                                                $team = mysqli_query($conn, $employees->viewOperationsTeam());
                                                while ($teamsResult = mysqli_fetch_array($team)) {
                                                ?>
                                                <option value="<?php echo $teamsResult['teamName']; ?>">
                                                    <?php echo $teamsResult['teamName']; ?>
                                                </option>
                                                
                                            <?php        
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <label for="updateShiftID">Shift:</label>
                                        <select type="dropdown" id="updateShiftID" name="updateShiftID" class="form-select">
                                            <option value="" selected disabled>Choose</option>
                                            <?php
                                                $shift = mysqli_query($conn, $employees->viewShifts());
                                                while ($shiftResult = mysqli_fetch_array($shift)) {
                                                ?>
                                                <option value="<?php echo $shiftResult['startTime'] . " - " . $shiftResult['endTime']; ?>">
                                                    <?php echo $shiftResult['startTime'] . " - " . $shiftResult['endTime']; ?>
                                                </option>
                                                
                                            <?php        
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-2 mb-1 employeeSalaryRow">
                                    <div class="col-4">
                                        <label for="updateBasicPay">Basic Pay:</label>
                                        <input type="number" class="form-control" id="updateBasicPay" name="updateBasicPay" step="0.01">

                                    </div>
                                    <div class="col-4">
                                        <label for="updateDailyRate">Daily Rate:</label>
                                        <input type="number" class="form-control" id="updateDailyRate" name="updateDailyRate" placeholder="1.0" step="0.01" readonly>
                                    </div>
                                    <div class="col-4">
                                        <label for="updateHourlyRate">Hourly Rate:</label>
                                        <input type="number" class="form-control" id="updateHourlyRate" name="updateHourlyRate" placeholder="1.0" step="0.01" readonly>
                                    </div>
                                </div>

                                <div class="row g-2 mb-1">
                                    <div class="col-4">
                                        <label for="updateEmploymentStatus">Employment Status:</label>
                                        <select id="updateEmploymentStatus" name="updateEmploymentStatus" class="form-select">
                                            <option value="" selected disabled>Choose</option>
                                            <option value="Probationary">Probationary</option>
                                            <option value="Regular">Regular</option>
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <label for="updateDateHired">Date Hired:</label>
                                        <input type="date" class="form-control" id="updateDateHired" name="updateDateHired">
                                    </div>
                                    <div class="col-4" id="updateDateRegularizedLabel">
                                        <label for="updateDateRegularized">Date Regularized:</label>
                                        <input type="date" class="form-control" id="updateDateRegularized" name="updateDateRegularized" disabled readonly>
                                    </div>
                                </div>

                                <div class="row g-2 mb-1">
                                    <div class="col-2">
                                        <label for="updateVacationLeaves">Vacation Leaves:</label>
                                        <input type="number" class="form-control" id="updateVacationLeaves" name="updateVacationLeaves">
                                    </div>
                                    <div class="col-2">
                                        <label for="updateSickLeaves">Sick Leaves:</label>
                                        <input type="number" class="form-control" id="updateSickLeaves" name="updateSickLeaves">
                                    </div>
                                    <div class="col-6">
                                        <label for="updateWeekOff">Week Off:</label>
                                        <div class="col-12">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input update_wo_day" type="checkbox" id="update_wo_mon" name="update_wo_mon" value="update_wo_mon">
                                                <label class="form-check-label" for="update_wo_mon">Mon</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input update_wo_day" type="checkbox" id="update_wo_tue" name="update_wo_tue" value="update_wo_tue">
                                                <label class="form-check-label" for="update_wo_tue">Tue</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input update_wo_day" type="checkbox" id="update_wo_wed" name="update_wo_wed" value="update_wo_wed">
                                                <label class="form-check-label" for="update_wo_wed">Wed</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input update_wo_day" type="checkbox" id="update_wo_thu" name="update_wo_thu" value="update_wo_thu">
                                                <label class="form-check-label" for="update_wo_thu">Thu</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input update_wo_day" type="checkbox" id="update_wo_fri" name="update_wo_fri" value="update_wo_fri">
                                                <label class="form-check-label" for="update_wo_fri">Fri</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input update_wo_day" type="checkbox" id="update_wo_sat" name="update_wo_sat" value="update_wo_sat">
                                                <label class="form-check-label" for="update_wo_sat">Sat</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input update_wo_day" type="checkbox" id="update_wo_sun" name="update_wo_sun" value="update_wo_sun">
                                                <label class="form-check-label" for="update_wo_sun">Sun</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h2 class="text-lg font-semibold mb-0">Requirements:</h2>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <!-- SSS -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="update_req_sss" name="update_req_sss" value="update_req_sss" disabled>
                                            <label class="form-check-label" for="update_req_sss">
                                                SSS
                                            </label>
                                        </div>
                                        <!-- PAG-IBIG -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="update_req_pagIbig" name="update_req_pagIbig" value="update_req_pagIbig" disabled>
                                            <label class="form-check-label" for="update_req_pagIbig">
                                                Pag-Ibig
                                            </label>
                                        </div>
                                        <!-- PHILHEALTH -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="update_req_philhealth" name="update_req_philhealth" value="update_req_philhealth" disabled>
                                            <label class="form-check-label" for="update_req_philhealth">
                                                PhilHealth
                                            </label>
                                        </div>
                                        <!-- TIN -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="update_req_tin" name="update_req_tin" value="update_req_tin" disabled>
                                            <label class="form-check-label" for="update_req_tin">
                                                TIN
                                            </label>
                                        </div>
                                        <!-- NBI CLEARANCE -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="update_req_nbi" name="update_req_nbi" value="update_req_nbi">
                                            <label class="form-check-label" for="update_req_nbi">
                                                NBI Clearance
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <!-- MEDICAL EXAM -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="update_req_medicalExam" name="update_req_medicalExam" value="update_req_medicalExam">
                                            <label class="form-check-label" for="update_req_medicalExam">
                                                Medical Exam
                                            </label>
                                        </div>
                                        <!-- 2x2 PICTURE -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="update_req_2x2pic" name="update_req_2x2pic" value="update_req_2x2pic">
                                            <label class="form-check-label" for="update_req_2x2pic">
                                                2x2 Picture
                                            </label>
                                        </div>
                                        <!-- VACCINE CARD -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="update_req_vaccineCard" name="update_req_vaccineCard" value="update_req_vaccineCard">
                                            <label class="form-check-label" for="update_req_vaccineCard">
                                                Vaccine Card
                                            </label>
                                        </div>
                                        <!-- PSA BIRT CERTIFICATE -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="update_req_psa" name="update_req_psa" value="update_req_psa">
                                            <label class="form-check-label" for="update_req_psa">
                                                PSA - Birth Certificate
                                            </label>
                                        </div>
                                        <!-- 2 VALID IDs -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="update_req_validID" name="update_req_validID" value="update_req_validID">
                                            <label class="form-check-label" for="update_req_validID">
                                                2 Valid IDs
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <!-- HELLO MONEY AUB ACC NUM -->
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="update_req_helloMoney" name="update_req_helloMoney" value="update_req_helloMoney">
                                            <label class="form-check-label" for="update_req_helloMoney">
                                                Account Number in Hello Money (AUB)
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Save Changes</button>
                                <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#viewEmployeeModal">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!--------------------------------------------------------------------------------------------------------------------------------------------->
            <!---------------------------------------------------------------- RESIGN EMPLOYEE - CLEARANCE FORM ------------------------------------------------------->
            <form id="resignClearanceForm" enctype="multipart/form-data">
                <div class="modal fade" id="resignEmployeeModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="employeeFormLabel" aria-hidden="true">
                    <div class="modal-dialog modal-none modal-sm modal-dialog-centered modal-scrollable">
                        <div class="modal-content" id="resignEmployeeModal">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="employeeFormLabel">Resignation Information</h1>
                                <input type="hidden" id="resignEmpID" name="resignEmpID">
                                <input type="hidden" id="resignEmployeeID" name="resignEmployeeID">
                            </div>
                            <div class="modal-body">
                                <div class="row g-2 mb-2">
                                    <div class="col-12">
                                        <label for="resignee">Employee Name:</label>
                                        <input type="text" class="form-control" id="resignee" name="resignee" disabled readonly>
                                    </div>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-12">
                                        <label for="resignationStatus">Resignation Status:</label>
                                        <select id="resignationStatus" name="resignationStatus" class="form-select" required>
                                            <option value="" selected disabled>Choose</option>
                                            <option value="Immediate">Immediate</option>
                                            <option value="Terminated">Terminated</option>
                                            <option value="Incomplete">Incomplete</option>
                                            <option value="Rendered">Rendered</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-2 mb-2 renderedDaysDiv">
                                    <div class="col-12">
                                        <label for="renderedDays">Rendered Days:</label>
                                        <input type="number" class="form-control" id="renderedDays" name="renderedDays">
                                    </div>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-12">
                                        <label for="resignationDate">Resignation Date:</label>
                                        <input type="date" class="form-control" id="resignationDate" name="resignationDate" required>
                                    </div>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-12">
                                        <label for="lastDayofWork">Last Day of Work:</label>
                                        <input type="date" class="form-control" id="lastDayofWork" name="lastDayofWork" disabled>
                                    </div>
                                </div>

                                <!-- <div class="row g-2 mb-2">
                                    <div class="col-11">
                                        <label for="clearanceForm">Upload Clearance Form:</label>
                                        <input type="file" class="form-control" id="clearanceForm" name="clearanceForm" accept="application/pdf">
                                    </div>

                                    <div class="col-1 pt-2 text-left d-flex">
                                        <button class="mt-3" id="viewClearanceForm" type="button">
                                            <svg class="h-5 w-5 text-gray-500"  fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div> -->

                                <div class="row g-3 mb-1">
                                    <div class="col-12">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input attachment" type="checkbox" id="withAttachment" name="withAttachment">
                                            <label class="form-check-label" for="withAttachment">With Clearance Form</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input attachment" type="checkbox" id="withoutAttachment" name="withoutAttachment">
                                            <label class="form-check-label" for="withoutAttachment">Without Clearance Form</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Submit</button>
                                <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#viewEmployeeModal">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!--------------------------------------------------------------------------------------------------------------------------------------------->
            <!---------------------------------------------------------------- ADD ALLOWANCE MODAL -------------------------------------------------------->
            <div class="modal fade" id="allowanceModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="userFormLabel" aria-hidden="true">
                <div class="modal-dialog modal-none modal-dialog-centered">
                    <div class="modal-content" id="allowanceModal">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="userFormLabel">Allowances</h1>
                        </div> 
                        
                        <div class="modal-body">
                            <div class="row g-2 mb-2">
                                <form id="allowanceForm">
                                    <div class="row g-2 mb-1">
                                        <div class="col-6">
                                            <label for="allowanceName">Name:</label>
                                        </div>
                                        <div class="col-6">
                                            <label for="allowanceAmount">Amount:</label>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-2">
                                        <div class="col-6">
                                            <select name="allowanceName" id="allowanceName" class="form-select">
                                                <option selected disabled>Choose</option>
                                                <?php
                                                    $allAllowances = mysqli_query($conn, $payroll->viewAllAllowances());
                                                    while ($allAllowancesResult = mysqli_fetch_array($allAllowances)) {
                                                ?>
                                                    <option value="<?php echo $allAllowancesResult['allowanceID']; ?>">
                                                        <?php echo $allAllowancesResult['allowanceName']; ?>
                                                    </option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="0.001" class="form-control" id="allowanceAmount" name="allowanceAmount">
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-1">
                                        <div class="col-6">
                                            <label for="allowanceType">Type:</label>
                                        </div>
                                        <div class="col-6">
                                            <label for="effectivityDate_allowance" id="effectivityDate_allowanceLabel">Effectivity Date:</label>
                                        </div>
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <select name="allowanceType" id="allowanceType" class="form-select">
                                                <option selected disabled>Choose</option>
                                                <option value="1">Monthly</option>
                                                <option value="2">Semi-Monthly</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <input type="date" class="form-control" id="effectivityDate_allowance" name="effectivityDate_allowance">
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-2">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-success w-50 justify-center" id="allowanceAdd" disabled>Add</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="row g-2 mb-2">
                                <table id="allowanceTable" class="table table-bordered table-striped text-center">
                                    <thead>
                                        <tr>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-success allowanceSave">Save</button>
                            <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#viewEmployeeModal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>

            <!--------------------------------------------------------------------------------------------------------------------------------------------->
            <!---------------------------------------------------------------- ADD REIMBURSEMENT MODAL ---------------------------------------------------->
            <div class="modal fade" id="reimbursementModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="userFormLabel" aria-hidden="true">
                <div class="modal-dialog modal-none modal-dialog-centered">
                    <div class="modal-content" id="reimbursementModal">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="userFormLabel">Reimbursements</h1>
                        </div> 
                        
                        <div class="modal-body">
                            <div class="row g-2 mb-2">
                                <form id="reimbursementForm">
                                    <div class="row g-2 mb-1">
                                        <div class="col-6">
                                            <label for="reimbursementName">Name:</label>
                                        </div>
                                        <div class="col-6">
                                            <label for="reimbursementAmount">Amount:</label>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-2">
                                        <div class="col-6">
                                            <select name="reimbursementName" id="reimbursementName" class="form-select">
                                                <option selected disabled>Choose</option>
                                                <?php
                                                    $allReimbursements = mysqli_query($conn, $payroll->viewAllReimbursements());
                                                    while ($allReimbursementsResult = mysqli_fetch_array($allReimbursements)) {
                                                ?>
                                                    <option value="<?php echo $allReimbursementsResult['reimbursementID']; ?>">
                                                        <?php echo $allReimbursementsResult['reimbursementName']; ?>
                                                    </option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="0.001" class="form-control" id="reimbursementAmount" name="reimbursementAmount">
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-1">
                                        <div class="col-6">
                                            <label for="reimbursementType">Type:</label>
                                        </div>
                                        <div class="col-6">
                                            <label for="reimbursement_oncePayrollCycleID" id="reimbursement_oncePayrollCycleIDLabel">Payroll Cycle:</label>
                                        </div>
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <select name="reimbursementType" id="reimbursementType" class="form-select">
                                                <option selected disabled>Choose</option>
                                                <!-- <option value="1">Monthly</option> -->
                                                <option value="2">Semi-Monthly</option>
                                                <option value="3">Once</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <select name="reimbursement_oncePayrollCycleID" id="reimbursement_oncePayrollCycleID" class="form-select">
                                                <option disabled selected>Select Payroll Cycle</option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="1">Dec 26, <?php echo date('Y') - 1; ?> to Jan 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="2">Jan 11, <?php echo date('Y'); ?> to Jan 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="3">Jan 26, <?php echo date('Y'); ?> to Feb 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="4">Feb 11, <?php echo date('Y'); ?> to Feb 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="5">Feb 26, <?php echo date('Y'); ?> to Mar 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="6">Mar 11, <?php echo date('Y'); ?> to Mar 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="7">Mar 26, <?php echo date('Y'); ?> to Apr 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="8">Apr 11, <?php echo date('Y'); ?> to Apr 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="9">Apr 26, <?php echo date('Y'); ?> to May 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="10">May 11, <?php echo date('Y'); ?> to May 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="11">May 26, <?php echo date('Y'); ?> to Jun 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="12">Jun 11, <?php echo date('Y'); ?> to Jun 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="13">Jun 26, <?php echo date('Y'); ?> to Jul 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="14">Jul 11, <?php echo date('Y'); ?> to Jul 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="15">Jul 26, <?php echo date('Y'); ?> to Aug 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="16">Aug 11, <?php echo date('Y'); ?> to Aug 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="17">Aug 26, <?php echo date('Y'); ?> to Sep 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="18">Sep 11, <?php echo date('Y'); ?> to Sep 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="19">Sep 26, <?php echo date('Y'); ?> to Oct 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="20">Oct 11, <?php echo date('Y'); ?> to Oct 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="21">Oct 26, <?php echo date('Y'); ?> to Nov 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="22">Nov 11, <?php echo date('Y'); ?> to Nov 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="23">Nov 26, <?php echo date('Y'); ?> to Dec 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="24">Dec 11, <?php echo date('Y'); ?> to Dec 25, <?php echo date('Y'); ?></option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-2">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-success w-50 justify-center" id="reimbursementAdd" disabled>Add</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="row g-2 mb-2">
                                <table id="reimbursementTable" class="table table-bordered table-striped text-center">
                                    <thead>
                                        <tr>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-success reimbursementSave">Save</button>
                            <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#viewEmployeeModal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>

            <!--------------------------------------------------------------------------------------------------------------------------------------------->
            <!---------------------------------------------------------------- ADD DEDUCTION MODAL -------------------------------------------------------->
            <div class="modal fade" id="deductionModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="userFormLabel" aria-hidden="true">
                <div class="modal-dialog modal-none modal-dialog-centered">
                    <div class="modal-content" id="deductionModal">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="userFormLabel">Deductions</h1>
                        </div>

                        <div class="modal-body">
                            <div class="row g-2 mb-2">
                                <form id="deductionForm">
                                    <div class="row g-2 mb-1">
                                        <div class="col-6">
                                            <label for="deductionName">Name:</label>
                                        </div>
                                        <div class="col-6">
                                            <label for="deductionAmount">Amount:</label>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-2">
                                        <div class="col-6">
                                            <select name="deductionName" id="deductionName" class="form-select">
                                                <option selected disabled>Choose</option>
                                                <?php
                                                    $allDeductions = mysqli_query($conn, $payroll->viewAllDeductions());
                                                    while ($allDeductionsResult = mysqli_fetch_array($allDeductions)) {
                                                        if ($allDeductionsResult['deductionID'] == 8) {

                                                        }
                                                        else {  
                                                ?>
                                                    <option value="<?php echo $allDeductionsResult['deductionID']; ?>">
                                                        <?php echo $allDeductionsResult['deductionName']; ?>
                                                    </option>
                                                <?php
                                                        }
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="0.001" class="form-control" id="deductionAmount" name="deductionAmount">
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-1">
                                        <div class="col-6">
                                            <label for="deductionType">Type:</label>
                                        </div>
                                        <div class="col-6">
                                            <label for="deduction_oncePayrollCycleID" id="deduction_oncePayrollCycleIDLabel">Payroll Cycle:</label>
                                        </div>
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <select name="deductionType" id="deductionType" class="form-select">
                                                <option selected disabled>Choose</option>
                                                <!-- <option value="1">Monthly</option> -->
                                                <option value="2">Semi-Monthly</option>
                                                <option value="3">Once</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <select name="deduction_oncePayrollCycleID" id="deduction_oncePayrollCycleID" class="form-select">
                                                <option disabled selected>Select Payroll Cycle</option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="1">Dec 26, <?php echo date('Y') - 1; ?> to Jan 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="2">Jan 11, <?php echo date('Y'); ?> to Jan 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="3">Jan 26, <?php echo date('Y'); ?> to Feb 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="4">Feb 11, <?php echo date('Y'); ?> to Feb 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="5">Feb 26, <?php echo date('Y'); ?> to Mar 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="6">Mar 11, <?php echo date('Y'); ?> to Mar 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="7">Mar 26, <?php echo date('Y'); ?> to Apr 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="8">Apr 11, <?php echo date('Y'); ?> to Apr 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="9">Apr 26, <?php echo date('Y'); ?> to May 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="10">May 11, <?php echo date('Y'); ?> to May 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="11">May 26, <?php echo date('Y'); ?> to Jun 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="12">Jun 11, <?php echo date('Y'); ?> to Jun 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="13">Jun 26, <?php echo date('Y'); ?> to Jul 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="14">Jul 11, <?php echo date('Y'); ?> to Jul 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="15">Jul 26, <?php echo date('Y'); ?> to Aug 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="16">Aug 11, <?php echo date('Y'); ?> to Aug 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="17">Aug 26, <?php echo date('Y'); ?> to Sep 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="18">Sep 11, <?php echo date('Y'); ?> to Sep 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="19">Sep 26, <?php echo date('Y'); ?> to Oct 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="20">Oct 11, <?php echo date('Y'); ?> to Oct 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="21">Oct 26, <?php echo date('Y'); ?> to Nov 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="22">Nov 11, <?php echo date('Y'); ?> to Nov 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="23">Nov 26, <?php echo date('Y'); ?> to Dec 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="24">Dec 11, <?php echo date('Y'); ?> to Dec 25, <?php echo date('Y'); ?></option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-2">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-success w-50 justify-center" id="deductionAdd" disabled>Add</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="row g-2 mb-2">
                                <table id="deductionTable" class="table table-bordered table-striped text-center">
                                    <thead>
                                        <tr>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-success deductionSave">Save</button>
                            <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#viewEmployeeModal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>

            <!--------------------------------------------------------------------------------------------------------------------------------------------->
            <!---------------------------------------------------------------- ADD ADJUSTMENT MODAL ------------------------------------------------------->
            <div class="modal fade" id="adjustmentModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="userFormLabel" aria-hidden="true">
                <div class="modal-dialog modal-none modal-dialog-centered">
                    <div class="modal-content" id="adjustmentModal">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="userFormLabel">Adjustment/s</h1>
                        </div>

                        <div class="modal-body">
                            <div class="row g-2 mb-2">
                                <form id="adjustmentForm">
                                    <div class="row g-2 mb-1">
                                        <div class="col-6">
                                            <label for="adjustmentName">Name:</label>
                                        </div>
                                        <div class="col-6">
                                            <label for="adjustmentAmount">Amount:</label>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-2">
                                        <div class="col-6">
                                            <select name="adjustmentName" id="adjustmentName" class="form-select">
                                                <option selected disabled>Choose</option>
                                                <?php
                                                    $allAdjustments = mysqli_query($conn, $payroll->viewAllAdjustments());
                                                    while ($allAdjustmentsResult = mysqli_fetch_array($allAdjustments)) {
                                                ?>
                                                    <option value="<?php echo $allAdjustmentsResult['adjustmentID']; ?>">
                                                        <?php echo $allAdjustmentsResult['adjustmentName']; ?>
                                                    </option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="0.001" class="form-control" id="adjustmentAmount" name="adjustmentAmount">
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-1">
                                        <div class="col-6">
                                            <label for="adjustmentType">Type:</label>
                                        </div>
                                        <div class="col-6">
                                            <label for="adjustment_oncePayrollCycleID" id="adjustment_oncePayrollCycleIDLabel">Payroll:</label>
                                        </div>
                                    </div>
                                    
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <select name="adjustmentType" id="adjustmentType" class="form-select">
                                                <option selected disabled>Choose</option>
                                                <!-- <option value="1">Monthly</option> -->
                                                <option value="2">Semi-Monthly</option>
                                                <option value="3">Once</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <select name="adjustment_oncePayrollCycleID" id="adjustment_oncePayrollCycleID" class="form-select">
                                                <option disabled selected>Select Payroll Cycle</option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="1">Dec 26, <?php echo date('Y') - 1; ?> to Jan 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="2">Jan 11, <?php echo date('Y'); ?> to Jan 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="3">Jan 26, <?php echo date('Y'); ?> to Feb 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="4">Feb 11, <?php echo date('Y'); ?> to Feb 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="5">Feb 26, <?php echo date('Y'); ?> to Mar 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="6">Mar 11, <?php echo date('Y'); ?> to Mar 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="7">Mar 26, <?php echo date('Y'); ?> to Apr 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="8">Apr 11, <?php echo date('Y'); ?> to Apr 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="9">Apr 26, <?php echo date('Y'); ?> to May 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="10">May 11, <?php echo date('Y'); ?> to May 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="11">May 26, <?php echo date('Y'); ?> to Jun 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="12">Jun 11, <?php echo date('Y'); ?> to Jun 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="13">Jun 26, <?php echo date('Y'); ?> to Jul 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="14">Jul 11, <?php echo date('Y'); ?> to Jul 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="15">Jul 26, <?php echo date('Y'); ?> to Aug 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="16">Aug 11, <?php echo date('Y'); ?> to Aug 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="17">Aug 26, <?php echo date('Y'); ?> to Sep 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="18">Sep 11, <?php echo date('Y'); ?> to Sep 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="19">Sep 26, <?php echo date('Y'); ?> to Oct 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="20">Oct 11, <?php echo date('Y'); ?> to Oct 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="21">Oct 26, <?php echo date('Y'); ?> to Nov 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="22">Nov 11, <?php echo date('Y'); ?> to Nov 25, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="23">Nov 26, <?php echo date('Y'); ?> to Dec 10, <?php echo date('Y'); ?></option>
                                                <option class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" value="24">Dec 11, <?php echo date('Y'); ?> to Dec 25, <?php echo date('Y'); ?></option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-2">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-success w-50 justify-center" id="adjustmentAdd" disabled>Add</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="row g-2 mb-2">
                                <table id="adjustmentTable" class="table table-bordered table-striped text-center">
                                    <thead>
                                        <tr>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                            <th class="text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-success adjustmentSave">Save</button>
                            <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#viewEmployeeModal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>

            <!--------------------------------------------------------------------------------------------------------------------------------------------->
            <!---------------------------------------------------------------- ADD REFERRAL MODAL ------------------------------------------------------->
            <div class="modal fade" id="referralModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="userFormLabel" aria-hidden="true">
                <div class="modal-dialog modal-none modal-dialog-centered">
                    <div class="modal-content" id="referralModal">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="userFormLabel">Referral Form/s</h1>
                        </div>

                        <div class="modal-body">
                            <div class="row g-2 mb-2">
                                <form id="referralForm">
                                    <div class="row g-2 mb-1">
                                        <div class="col-6">
                                            <label for="referral_employeeID">Employee ID:</label>
                                        </div>
                                        <div class="col-6">
                                            <label for="referral_employeeName">Employee Name:</label>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-2">
                                        <input type="hidden" id="referee_empID" name="referee_empID">
                                        <input type="hidden" id="referrer_empID" name="referrer_empID">

                                        <div class="col-6">
                                            <input type="text" class="form-control" id="referral_employeeID" name="referral_employeeID">
                                        </div>
                                        <div class="col-6">
                                            <input type="text" class="form-control" id="referral_employeeName" name="referral_employeeName" disabled readonly>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-1">
                                        <div class="col-6">
                                            <label for="referral_dateHired">Date Hired:</label>
                                        </div>
                                        <div class="col-6">
                                            <label for="referral_employmentStatus">Employment Status:</label>
                                        </div>
                                    </div>
                                    
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <input type="text" class="form-control" id="referral_dateHired" name="referral_dateHired" disabled readonly>
                                        </div>
                                        <div class="col-6">
                                            <input type="text" class="form-control" id="referral_employmentStatus" name="referral_employmentStatus" disabled readonly>
                                        </div>
                                    </div>

                                    <div class="row g-2">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-success w-50 justify-center" id="referralAdd">Add</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <!-- <button type="button" class="btn btn-success adjustmentSave">Save</button> -->
                            <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#viewEmployeeModal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>

            <!--------------------------------------------------------------------------------------------------------------------------------------------->
            <!------------------------------------------------------ IMPORT BULK EMPLOYEE DATA FORM ------------------------------------------------------->
            <form id="importBulkEmployeeForm" enctype="multipart/form-data">
                <div class="modal fade" id="importEmployeeModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="employeeFormLabel" aria-hidden="true">
                    <div class="modal-dialog modal-none modal-dialog-centered modal-scrollable">
                        <div class="modal-content" id="importEmployeeModal">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="employeeFormLabel">Import Bulk Employee Data</h1>
                            </div>
                            <div class="modal-body">
                                <div class="row g-2 mb-2">
                                    <div class="col-12">
                                        <label for="csvFile">CSV File:</label>
                                        <input type="file" class="form-control" id="csvFile" name="csvFile" accept=".csv">
                                    </div>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-12">
                                        <label for="userPassword">Password:</label>
                                        <input type="password" class="form-control" id="userPassword" name="userPassword">
                                    </div>
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-12">
                                        <label for="userRetypePassword">Retype Password:</label>
                                        <input type="password" class="form-control" id="userRetypePassword" name="userRetypePassword">
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Submit</button>
                                <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </main>

        <!--------------------------------------------------------------------------------------------------------------------------------------------->
        <!-------------------------------------------------------- BATCH UPLOAD HISTORY SECTION ------------------------------------------------------->
        <div class="flex-1 p-3">
            <div class="flex flex-1 p-2 text-2xl font-bold justify-between items-center">
                <div>
                    Batch Upload History
                </div>  
                <input type="hidden" id="adminID" name="adminID" value="<?php echo $_SESSION['designationID']; ?>">  
            </div>

            <div class="bg-white border border-gray-200 rounded-md shadow dark:bg-gray-800 dark:border-gray-700">
                <div class="card shadow-sm bInfo relative">
                    <div class="card-body">
                        <!-- DATATABLE -->
                        <div class="mx-auto overflow-auto">
                            <table id="batchUploadHistory" class="table table-auto min-w-full divide-y divide-gray-200 table-striped table-bordered text-center pt-3">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider align-middle whitespace-nowrap">Batch ID</th>
                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider align-middle whitespace-nowrap">File Name</th>
                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider align-middle whitespace-nowrap">Uploaded On</th>
                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider align-middle whitespace-nowrap">Uploaded By</th>
                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider align-middle whitespace-nowrap">Approved</th>
                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider align-middle whitespace-nowrap">Errors</th>
                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider align-middle whitespace-nowrap">Total</th>
                                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider align-middle whitespace-nowrap">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php
                                        function formatTimestamp($date) {
                                            $dateTime = DateTime::createFromFormat('Y-m-d H:i:s', $date);

                                            if (!$dateTime) {
                                                return $date;
                                            }

                                            return $dateTime->format('M d, Y H:i:s');
                                        }

                                        $batchUplaodQuery = mysqli_query($conn, $payroll->fetchAllBatchUploadHistory());
                                        while ($batchUploadDetails = mysqli_fetch_array($batchUplaodQuery)) {
                                            $batchID = $batchUploadDetails['batchID'];
                                            $fileName = $batchUploadDetails['fileName'];
                                            $timeStamp = $batchUploadDetails['timeStamp'];
                                            $uploadedBy_empID = $batchUploadDetails['firstName'] . ' ' . $batchUploadDetails['lastName'];
                                            $approvedRows = $batchUploadDetails['approvedRows'];
                                            $errors = $batchUploadDetails['errors'];
                                            $totalRows = $batchUploadDetails['totalRows'];
                                            $status = $batchUploadDetails['status'];

                                            echo "<tr>";
                                            echo "<td class ='whitespace-nowrap'>" . $batchID . "</td>";
                                            echo "<td class ='whitespace-nowrap'>" . $fileName . "</td>";
                                            echo "<td class ='whitespace-nowrap'>" . formatTimestamp($timeStamp). "</td>";
                                            echo "<td class ='whitespace-nowrap'>" . $uploadedBy_empID . "</td>";
                                            echo "<td class ='whitespace-nowrap'>" . $approvedRows . "</td>";
                                            echo "<td class ='whitespace-nowrap'>" . $errors . "</td>";
                                            echo "<td class ='whitespace-nowrap'>" . $totalRows . "</td>";
                                            if ($status == "Completed with errors") {
                                                echo "<td><p class='inline-block bg-yellow-500 text-white px-3 py-1 my-auto rounded-full text-sm'>". $status . "</p></td>";
                                            }
                                            else if ($status == "Completed") {
                                                echo "<td><p class='inline-block bg-green-500 text-white px-3 py-1 my-auto rounded-full text-sm'>". $status . "</p></td>";
                                            }
                                            else if ($status == "Failed") {
                                                echo "<td><p class='inline-block bg-red-500 text-white px-3 py-1 my-auto rounded-full text-sm'>". $status . "</p></td>";
                                            }
                                            echo "</tr>";
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <script src="../assets/js/admin_employees.js?v=<?php echo $version; ?>"></script>

        <!-- FOOTER -->
        <?php include('../includes/footer.php'); ?>
    </body>
</html>