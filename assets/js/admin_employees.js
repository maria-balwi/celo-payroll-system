function formatNumberWithCommas(number) {
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

function formatDate(dateStr) {
    if (!dateStr) return "";

    var dateObj = new Date(dateStr);

    return dateObj.toLocaleDateString("en-US", {
        month: "short",
        day: "2-digit",
        year: "numeric",
    });
}

$(document).ready(function () {
    function showAddEmployeeSpinner() {
        $("#addEmployeeSpinner").removeClass("d-none");

        // disable buttons only (safe)
        $("#addEmployeeModal button").prop("disabled", true);
    }

    function hideAddEmployeeSpinner() {
        $("#addEmployeeSpinner").addClass("d-none");
        $("#addEmployeeModal button").prop("disabled", false);
    }

    function showUpdateEmployeeSpinner() {
        $("#updateEmployeeSpinner").removeClass("d-none");

        // disable buttons only (safe)
        $("#updateEmployeeModal button").prop("disabled", true);
    }

    function hideUpdateEmployeeSpinner() {
        $("#updateEmployeeSpinner").addClass("d-none");
        $("#updateEmployeeModal button").prop("disabled", false);
    }

    // if ($("#adminID").val() == 9 || $("#adminID").val() == 8 || $("#adminID").val() == 15 || $("#adminID").val() == 19) {
    //     $("#btnAddEmployee").show();
    //     $("#btnUpdateEmployee").show();
    //     $("#btnResignEmployee").show();
    //     $("#btnRehireEmployee").show();
    //     $(".allAdjustmentsSection").show();
    // } else {
    //     $("#btnAddEmployee").hide();
    //     $("#btnUpdateEmployee").hide();
    //     $("#btnResignEmployee").hide();
    //     $("#btnRehireEmployee").hide();
    //     $(".allAdjustmentsSection").hide();
    // }


    // HR ACCESS
    if ($("#levelID").val() == 4 || $("#levelID").val() == 5) {
        $(".employeeSalaryRow").hide();

        $("#btnAddEmployee").show();
        $(".allAdjustmentsSection").hide();

        if ($("#levelID").val() == 4) {
            $("#btnUpdateEmployee").hide();
            $("#btnResignEmployee").hide();
            $("#btnRehireEmployee").hide();
            $("#btnNotifyMissingRequirements").hide();
        }
        else {
            $("#btnUpdateEmployee").show();
            $("#btnResignEmployee").show();
            $("#btnRehireEmployee").show();
            $("#btnNotifyMissingRequirements").show();
        }
    }
    else {
        $(".employeeSalaryRow").show();
    }


    // iNITIALIZE TABLES
    $("#activeAgentsTable").DataTable();
    $("#inactiveAgentsTable").DataTable();
    $("#activeTrainerTable").DataTable();
    $("#inactiveTrainerTable").DataTable();
    $("#activesSMETable").DataTable();
    $("#inactiveSMETable").DataTable();
    $("#activeQATable").DataTable();
    $("#inactiveQATable").DataTable();
    $("#activeWorkforceTable").DataTable();
    $("#inactiveWorkforceTable").DataTable();
    $("#activeTLManTable").DataTable();
    $("#inactiveTLManTable").DataTable();
    $("#activeRecruitmentTable").DataTable();
    $("#inactiveRecruitmentTable").DataTable();
    $("#activeBusinessDevTable").DataTable();
    $("#inactiveBusinessDevTable").DataTable();
    $("#activeFacilitiesTable").DataTable();
    $("#inactiveFacilitiesTable").DataTable();
    $("#activeLogisticsTable").DataTable();
    $("#inactiveLogisticsTable").DataTable();
    $("#activeITTable").DataTable();
    $("#inactiveITTable").DataTable();
    $("#activeFinanceTable").DataTable();
    $("#inactiveFinanceTable").DataTable();
    $("#activeHRTable").DataTable();
    $("#inactiveHRTable").DataTable();
    $("#activeAdminTable").DataTable();
    $("#inactiveAdminTable").DataTable();

    $('#batchUploadHistory').DataTable();
    var batchUploadHistory = $('#batchUploadHistory').DataTable();
    batchUploadHistory.order([[0, "DESC"]]).draw();

    // INPUT MASK - ADD EMPLOYEE
    $("#sss").inputmask("99-9999999-9", {
        placeholder: "00-0000000-0",
    });

    $("#pagIbig").inputmask("999999999999", {
        placeholder: "000000000000",
    });

    $("#philhealth").inputmask("99-999999999-9", {
        placeholder: "00-000000000-0",
    });

    $("#tin").inputmask("999-999-999-999", {
        placeholder: "000-000-000-000",
    });

    $("#mobileNumber").inputmask("0999-999-9999", {
        placeholder: "XXXX-XXX-XXXX",
    });

    $("#employeeID").inputmask("999-999", {
        placeholder: "XXX-XXX",
    });

    // INPUT MASK - UPDATE EMPLOYEE
    $("#updateSSS").inputmask("99-9999999-9", {
        placeholder: "00-0000000-0",
    });

    $("#updatePagIbig").inputmask("999999999999", {
        placeholder: "000000000000",
    });

    $("#updatePhilhealth").inputmask("99-999999999-9", {
        placeholder: "00-000000000-0",
    });

    $("#updateTIN").inputmask("999-999-999-999", {
        placeholder: "000-000-000-000",
    });

    $("#updateMobileNumber").inputmask("0999-999-9999", {
        placeholder: "XXXX-XXX-XXXX",
    });

    $("#updateEmployeeID").inputmask("999-999", {
        placeholder: "XXX-XXX",
    });

    // INPUT MASK - REFERRAL
    $("#referral_employeeID").inputmask("999-999", {
        placeholder: "XXX-XXX",
    });

    $(".dateRegularizedLabel").hide();
    $("select[id='employmentStatus']").on("change", function () {
        if ($(this).val() == "Probationary") {
            $(".dateRegularizedLabel").hide();
        } else {
            $(".dateRegularizedLabel").show();
        }
    });

    $("input[id='dateHired']").on("input", function () {
        var dateHired = $(this).val();
        var date = new Date(dateHired);
        date.setMonth(date.getMonth() + 6);
        // Format the result as 'YYYY-MM-DD'
        var regularizedDate = date.toISOString().split("T")[0];

        // Set the regularized date in the #dateRegularized input
        $("#dateRegularized").val(regularizedDate);
    });

    $("select[id='updateEmploymentStatus']").on("change", function () {
        if ($(this).val() == "Regular") {
            var date = new Date($("#updateDateHired").val());
            date.setMonth(date.getMonth() + 6);
            // Format the result as 'YYYY-MM-DD'
            var regularizedDate = date.toISOString().split("T")[0];

            $("#updateDateRegularized").val(regularizedDate);
            $("#updateDateRegularizedLabel").show();
        } else {
            $("#updateDateRegularizedLabel").hide();
        }
    });

    $("input[id='updateDateHired']").on("input", function () {
        var dateHired = $(this).val();
        var date = new Date(dateHired);
        date.setMonth(date.getMonth() + 6);
        // Format the result as 'YYYY-MM-DD'
        var regularizedDate = date.toISOString().split("T")[0];

        // Set the regularized date in the #dateRegularized input
        $("#updateDateRegularized").val(regularizedDate);
    });

    // HOURLY RATE COMPUTATION - ADD EMPLOYEE
    $("input[id='basicPay']").on("input", function () {
        var basicPay = $(this).val();
        var dailyRate = ((basicPay * 12) / 261).toFixed(2);
        $("#dailyRate").val(dailyRate).trigger("input");
    });

    $("input[id='dailyRate']").on("input", function () {
        var dailyRate = $(this).val();
        var hourlyRate = (dailyRate / 8).toFixed(2);
        $("#hourlyRate").val(hourlyRate);
    });

    // HOURLY RATE COMPUTATION - UPDATE EMPLOYEE
    $("input[id='updateBasicPay']").on("input", function () {
        var updateBasicPay = $(this).val();
        var updateDailyRate = ((updateBasicPay * 12) / 261).toFixed(2);
        $("#updateDailyRate").val(updateDailyRate).trigger("input");
    });

    $("input[id='updateDailyRate']").on("input", function () {
        var updateDailyRate = $(this).val();
        var updateHourlyRate = (updateDailyRate / 8).toFixed(2);
        $("#updateHourlyRate").val(updateHourlyRate);
    });

    // CHECKBOXES FOR REQUIREMENTS - SSS, PAGIBIG, PHILHEALTH, TIN (ADD EMPLOYEE)
    $("input[id='sss']").on("input", function () {
        if ($(this).val().trim() !== "") {
        $("#req_sss").prop("checked", true);
        } else {
            $("#req_sss").prop("checked", false);
        }
    });

    $("input[id='pagIbig']").on("input", function () {
        if ($(this).val().trim() !== "") {
            $("#req_pagIbig").prop("checked", true);
        } else {
            $("#req_pagIbig").prop("checked", false);
        }
    });

    $("input[id='philhealth']").on("input", function () {
        if ($(this).val().trim() !== "") {
            $("#req_philhealth").prop("checked", true);
        } else {
            $("#req_philhealth").prop("checked", false);
        }
    });

    $("input[id='tin']").on("input", function () {
        if ($(this).val().trim() !== "") {
            $("#req_tin").prop("checked", true);
        } else {
            $("#req_tin").prop("checked", false);
        }
    });

    // CHECKBOXES FOR REQUIREMENTS - SSS, PAGIBIG, PHILHEALTH, TIN (UPDATE EMPLOYEE)
    $("input[id='updateSSS']").on("input", function () {
        if ($(this).val().trim() !== "") {
            $("#update_req_sss").prop("checked", true);
        } else {
            $("#update_req_sss").prop("checked", false);
        }
    });

    $("input[id='updatePagIbig']").on("input", function () {
        if ($(this).val().trim() !== "") {
            $("#update_req_pagIbig").prop("checked", true);
        } else {
            $("#update_req_pagIbig").prop("checked", false);
        }
    });

    $("input[id='updatePhilhealth']").on("input", function () {
        if ($(this).val().trim() !== "") {
            $("#update_req_philhealth").prop("checked", true);
        } else {
            $("#update_req_philhealth").prop("checked", false);
        }
    });

    $("input[id='updateTIN']").on("input", function () {
        if ($(this).val().trim() !== "") {
            $("#update_req_tin").prop("checked", true);
        } else {
            $("#update_req_tin").prop("checked", false);
        }
    });

    // CHECKBOXES FOR WEEK OFF (ADD EMPLOYEE)
    $("input.wo_day[type='checkbox']").on("change", function () {
        const $checkboxes = $("input.wo_day[type='checkbox']");
        const checkedCount = $checkboxes.filter(":checked").length;

        if (checkedCount >= 2) {
            // Disable all unchecked boxes
            $checkboxes.not(":checked").prop("disabled", true);
        } else {
            // Re-enable all boxes
            $checkboxes.prop("disabled", false);
        }
    });

    // CHECKBOXES FOR WEEK OFF (UPDATE EMPLOYEE)
    $("input.update_wo_day[type='checkbox']").on("change", function () {
        const $checkboxes = $("input.update_wo_day[type='checkbox']");
        const checkedCount = $checkboxes.filter(":checked").length;

        if (checkedCount >= 2) {
            // Disable all unchecked boxes
            $checkboxes.not(":checked").prop("disabled", true);
        } else {
            // Re-enable all boxes
        $checkboxes.prop("disabled", false);
        }
    });


    // ADD LAST DAY OF WORK BASED ON RESIGNATION DATE
    $('#resignationDate').on('change', function() {
        const resignationDate = $(this).val();
        
        if (resignationDate) {
            const date = new Date(resignationDate);
            date.setDate(date.getDate() + 30);
            
            // Format back to YYYY-MM-DD for the date input
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            
            $('#lastDayofWork').val(`${year}-${month}-${day}`);
        } else {
            $('#lastDayofWork').val('');
        }
    });

    // ADD EMPLOYEE - UPLOAD PHOTO
    $("#photo").change(function () {
        const [file] = this.files;
        const acceptedImageTypes = ["image/jpeg", "image/png", "image/jpg"];
        const img = $("#previewPhoto");
        const placeholder = $("#photoPlaceholder");

        if (file) {
            const fileType = file["type"];

            if ($.inArray(fileType, acceptedImageTypes) < 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Invalid Picture",
                    text: "Invalid File only accept (JPG/JPEG/PNG) file",
                });
                img.show();
                $(this).val("");
                // placeholder.show().text("Photo");
            } else {
                const reader = new FileReader();
                reader.onload = (e) => {
                    img.attr("src", e.target.result).show();
                    placeholder.hide();
                };
                reader.readAsDataURL(file);
            }
        } else {
            placeholder.show().text("Photo");
            img.hide();
        }
    });

    // UPDATE EMPLOYEE - UPLOAD PHOTO
    $("#updateProfilePhoto").change(function () {
        const [file] = this.files;
        const acceptedImageTypes = ["image/jpeg", "image/png", "image/jpg"];
        const img = $("#updatePreviewPhoto");
        const placeholder = $("#updatePhotoPlaceholder");

        if (file) {
            const fileType = file["type"];

            if ($.inArray(fileType, acceptedImageTypes) < 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Invalid Picture",
                    text: "Invalid File only accept (JPG/JPEG/PNG) file",
                });
                img.show();
                $(this).val("");
                // placeholder.show().text("Photo");
            } else {
                const reader = new FileReader();
                reader.onload = (e) => {
                    img.attr("src", e.target.result).show();
                    placeholder.hide();
                };
                reader.readAsDataURL(file);
            }
        } else {
            placeholder.show().text("Photo");
            img.hide();
        }
    });

    $("input.attachment[type='checkbox']").on("change", function () {
        const $checkboxes = $("input.attachment[type='checkbox']");
        const checkedCount = $checkboxes.filter(":checked").length;

        if (checkedCount >= 1) {
            // Disable all unchecked boxes
            $checkboxes.not(":checked").prop("disabled", true);
        } else {
            // Re-enable all boxes
            $checkboxes.prop("disabled", false);
        }
    });

    // ADD ALLOWANCE MODAL
    $("#effectivityDate_allowanceLabel").hide();
    $("#effectivityDate_allowance").hide();

    $(
        "select[id='allowanceName'], select[id='allowanceType'], input[id='allowanceAmount']"
    ).on("input change", function () {
        if (
            $("#allowanceName").val() !== null &&
            $("#allowanceType").val() !== null &&
            $("#allowanceAmount").val() !== ""
        ) {
            $("#allowanceAdd").attr("disabled", false);
        } else {
            $("#allowanceAdd").attr("disabled", true);
        }
    });

    $("#allowanceType").on("change", function () {
        if ($(this).val() == "3") {
            $("#effectivityDate_allowanceLabel").show();
            $("#effectivityDate_allowance").show();
        } else {
            $("#effectivityDate_allowanceLabel").hide();
            $("#effectivityDate_allowance").hide();
        }
    });

    // ADD REIMBURSEMENT MODAL
    $("#reimbursement_oncePayrollCycleIDLabel").hide();
    $("#reimbursement_oncePayrollCycleID").hide();

    $(
        "input[id='reimbursementName'], select[id='reimbursementType'], input[id='reimbursementAmount']"
    ).on("input change", function () {
        if (
            $("#reimbursementName").val() !== null &&
            $("#reimbursementType").val() !== null &&
            $("#reimbursementAmount").val() !== ""
        ) {
            $("#reimbursementAdd").attr("disabled", false);
        } else {
            $("#reimbursementAdd").attr("disabled", true);
        }
    });

    $("#reimbursementType").on("change", function () {
        if ($(this).val() == "3") {
            $("#reimbursement_oncePayrollCycleIDLabel").show();
            $("#reimbursement_oncePayrollCycleID").show();
        } else {
            $("#reimbursement_oncePayrollCycleIDLabel").hide();
            $("#reimbursement_oncePayrollCycleID").hide();
        }
    });

    // ADD DEDUCTION MODAL
    $("#deduction_oncePayrollCycleIDLabel").hide();
    $("#deduction_oncePayrollCycleID").hide();

    $(
        "input[id='deductionName'], select[id='deductionType'], input[id='deductionAmount']"
    ).on("input change", function () {
        if (
        $("#deductionName").val() !== null &&
        $("#deductionType").val() !== null &&
        $("#deductionAmount").val() !== ""
        ) {
        $("#deductionAdd").attr("disabled", false);
        } else {
        $("#deductionAdd").attr("disabled", true);
        }
    });

    $("#deductionType").on("change", function () {
        if ($(this).val() == "3") {
        $("#deduction_oncePayrollCycleIDLabel").show();
        $("#deduction_oncePayrollCycleID").show();
        } else {
        $("#deduction_oncePayrollCycleIDLabel").hide();
        $("#deduction_oncePayrollCycleID").hide();
        }
    });

    // ADD ADJUSTMENT MODAL
    $("#adjustment_oncePayrollCycleIDLabel").hide();
    $("#adjustment_oncePayrollCycleID").hide();

    $(
        "input[id='adjustmentName'], select[id='adjustmentType'], input[id='adjustmentAmount']"
    ).on("input change", function () {
        if (
        $("#adjustmentName").val() !== null &&
        $("#adjustmentType").val() !== null &&
        $("#adjustmentAmount").val() !== ""
        ) {
        $("#adjustmentAdd").attr("disabled", false);
        } else {
        $("#adjustmentAdd").attr("disabled", true);
        }
    });

    $("#adjustmentType").on("change", function () {
        if ($(this).val() == "3") {
        $("#adjustment_oncePayrollCycleIDLabel").show();
        $("#adjustment_oncePayrollCycleID").show();
        } else {
        $("#adjustment_oncePayrollCycleIDLabel").hide();
        $("#adjustment_oncePayrollCycleID").hide();
        }
    });

    $(".viewDateRegularizedLabel").hide();

    // ADD EMPLOYEE
    $("#addEmployeeForm").submit(function (e) {
        e.preventDefault();

        let addEmployee = new FormData(this);
        var lastName = $("#lastName").val();
        var firstName = $("#firstName").val();
        var middleName = $("#middleName").val();
        var gender = $("#gender").val();
        var civilStatus = $("#civilStatus").val();
        var address = $("#address").val();
        var dateOfBirth = $("#dateOfBirth").val();
        var placeOfBirth = $("#placeOfBirth").val();
        var emailAddress = $("#emailAddress").val();
        var employeeID = $("#employeeID").val();
        var mobileNumber = $("#mobileNumber").val();
        var department = $("#department").val();
        var designation = $("#designation").val();
        var teamID = $("#teamID").val();
        var shiftID = $("#shiftID").val();
        var employmentStatus = $("#employmentStatus").val();
        var dateHired = $("#dateHired").val();
        var dateRegularized = $("#dateRegularized").val();
        var basicPay = $("#basicPay").val();
        var dailyRate = $("#dailyRate").val();
        var hourlyRate = $("#hourlyRate").val();
        var vacationLeaves = $("#vacationLeaves").val();
        var sickLeaves = $("#sickLeaves").val();
        
        if (
        lastName == "" ||
        firstName == "" ||
        gender == "" ||
        civilStatus == "" ||
        address == "" ||
        dateOfBirth == "" ||
        placeOfBirth == "" ||
        emailAddress == "" ||
        employeeID == "" ||
        mobileNumber == "" ||
        department == "" ||
        designation == "" ||
        employmentStatus == "" ||
        dateHired == "" ||
        vacationLeaves == "" ||
        sickLeaves == ""
        ) {
        Swal.fire({
            icon: "warning",
            title: "Required Information",
            text: "Please fill up all the required Information",
        });
        } else {
        Swal.fire({
            icon: "question",
            title: "Add Employee",
            text: "Are you sure you want to add this employee?",
            showCancelButton: true,
            cancelButtonColor: "#6c757d",
            confirmButtonColor: "#28a745",
            confirmButtonText: "Yes",
        }).then(async (result) => {
            if (result.isConfirmed) {
                showAddEmployeeSpinner();

                // GET LOCATION (getLocation() returns { lat, lng, acc })
                let loc;
                try {
                    loc = await getLocation();
                } catch (err) {
                    hideUpdateEmployeeSpinner();
                    Swal.fire({
                        icon: "warning",
                        ttile: "Location required",
                        text: "Please allow location access to update employee information.",
                    });
                    return
                }

                addEmployee.append("latitude", loc.lat);
                addEmployee.append("longitude", loc.lng);
                addEmployee.append("accuracy", loc.acc);

                $.ajax({
                    type: "POST",
                    url: "../backend/admin/addEmployee.php",
                    data: addEmployee,
                    contentType: false,
                    processData: false,
                    success: function (res) {
                        const data = JSON.parse(res);
                        var message = data.em;

                        if (data.error == 0) {
                            var id = data.id;
                            loadEmployeeData(id);
                            Swal.fire({
                                icon: "success",
                                title: "Success",
                                text: message,
                                timer: 2000,
                                showConfirmButton: false,
                            }).then(() => {
                                // Refresh the View Employee Modal with new added data
                                $("#addEmployeeModal").modal("hide");
                                $("#viewEmployeeModal").modal("show");
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: message,
                            });
                        }
                    },
                    complete: function () {
                    hideAddEmployeeSpinner();
                    },
                });
            }
        });
        }
    });

    // RENDERED DAYS DIV
    $(".renderedDaysDiv").hide();
    $("#resignationStatus").on("change", function () {
        var resignationStatus = $(this).val();
        if (resignationStatus == "Incomplete") {
        $(".renderedDaysDiv").show();
        } else {
        $(".renderedDaysDiv").hide();
        }
    });

    $(".operationsRow").hide();

    // VIEW, UPDATE, RESIGN ACTIVE EMPLOYEE
    var array = [];
    var referrer_empID;
    var referee_empID;
    $(document).on("click", ".employeeView", function () {
        var employee_id = $(this).data("id");
        array.push(employee_id);
        var id_employee = array[array.length - 1];
        referrer_empID = id_employee;

        // VIEW EMPLOYEE
        $.ajax({
            url: "../backend/admin/employeeModal.php",
            method: "GET",
            data: { employee_id: employee_id },
            dataType: "json",
            success: function (res) {
                // var res = jQuery.parseJSON(response);

                if (res.status == 404) {
                    alert(res.message);
                } else if (res.status == 200) {
                    $("#viewID").val(res.data.id);
                    $("#viewLastName").val(res.data.lastName);
                    $("#viewFirstName").val(res.data.firstName);
                    $("#viewMiddleName").val(res.data.middleName);
                    $("#viewGender").val(res.data.gender);
                    $("#viewCivilStatus").val(res.data.civilStatus);
                    $("#viewAddress").val(res.data.address);
                    $("#viewDateOfBirth").val(res.data.dateOfBirth);
                    $("#viewPlaceOfBirth").val(res.data.placeOfBirth);
                    $("#viewsss").val(res.data.sss);
                    $("#viewpagIbig").val(res.data.pagIbig);
                    $("#viewphilhealth").val(res.data.philhealth);
                    $("#viewtin").val(res.data.tin);
                    $("#viewEmailAddress").val(res.data.emailAddress);
                    $("#viewEmployeeID").val(res.data.employeeID);
                    $("#viewMobileNumber").val(res.data.mobileNumber);
                    
                    if (res.data.departmentName == "Operations") {
                        $("#viewDepartment").val(res.data.departmentName);
                        $("#viewDesignation").val(res.data.position);
                        $("#viewShiftID").val(res.data.startTime + " - " + res.data.endTime);
                        $("#viewOperationsTeam").val(res.data.teamName);
                        $(".operationsRow").show();
                        $(".defaultRow").hide();
                    }
                    else {
                        $("#viewDept").val(res.data.departmentName);
                        $("#viewDesig").val(res.data.position);
                        $("#viewShift").val(res.data.startTime + " - " + res.data.endTime);
                        $(".operationsRow").hide();
                        $(".defaultRow").show();
                    }
                    $("#viewEmploymentStatus").val(res.data.employmentStatus);
                    $("#viewDateHired").val(res.data.dateHired);
                    $("#viewLeavePoints").val(res.data.leavePoints);

                    $("#viewDateRegularized").val(res.data.dateRegularized);
                    if (res.data.employmentStatus == "Regular") {
                        $(".viewDateRegularizedLabel").show();
                    } else {
                        $(".viewDateRegularizedLabel").hide();
                    }

                    $("#viewBasicPay").val(res.data.basicPay);
                    $("#viewDailyRate").val(res.data.dailyRate);
                    $("#viewHourlyRate").val(res.data.hourlyRate);
                    $("#viewVacationLeaves").val(res.data.availableVL);
                    $("#viewSickLeaves").val(res.data.availableSL);

                    // WEEK OFF SECTION
                    $("#view_wo_monday").val(
                        res.data.wo_mon == 1
                        ? $("#view_wo_monday").prop("checked", true)
                        : $("#view_wo_monday").prop("checked", false)
                    );
                    $("#view_wo_tuesday").val(
                        res.data.wo_tue == 1
                        ? $("#view_wo_tuesday").prop("checked", true)
                        : $("#view_wo_tuesday").prop("checked", false)
                    );
                    $("#view_wo_wednesday").val(
                        res.data.wo_wed == 1
                        ? $("#view_wo_wednesday").prop("checked", true)
                        : $("#view_wo_wednesday").prop("checked", false)
                    );
                    $("#view_wo_thursday").val(
                        res.data.wo_thu == 1
                        ? $("#view_wo_thursday").prop("checked", true)
                        : $("#view_wo_thursday").prop("checked", false)
                    );
                    $("#view_wo_friday").val(
                        res.data.wo_fri == 1
                        ? $("#view_wo_friday").prop("checked", true)
                        : $("#view_wo_friday").prop("checked", false)
                    );
                    $("#view_wo_saturday").val(
                        res.data.wo_sat == 1
                        ? $("#view_wo_saturday").prop("checked", true)
                        : $("#view_wo_saturday").prop("checked", false)
                    );
                    $("#view_wo_sunday").val(
                        res.data.wo_sun == 1
                        ? $("#view_wo_sunday").prop("checked", true)
                        : $("#view_wo_sunday").prop("checked", false)
                    );

                    // REQUIREMENTS SECTION
                    $("#view_req_sss").val(
                        res.data.req_sss == 1
                        ? $("#view_req_sss").prop("checked", true)
                        : $("#view_req_sss").prop("checked", false)
                    );
                    $("#view_req_pagIbig").val(
                        res.data.req_pagIbig == 1
                        ? $("#view_req_pagIbig").prop("checked", true)
                        : $("#view_req_pagIbig").prop("checked", false)
                    );
                    $("#view_req_philhealth").val(
                        res.data.req_philhealth == 1
                        ? $("#view_req_philhealth").prop("checked", true)
                        : $("#view_req_philhealth").prop("checked", false)
                    );
                    $("#view_req_tin").val(
                        res.data.req_tin == 1
                        ? $("#view_req_tin").prop("checked", true)
                        : $("#view_req_tin").prop("checked", false)
                    );
                    $("#view_req_nbi").val(
                        res.data.req_nbi == 1
                        ? $("#view_req_nbi").prop("checked", true)
                        : $("#view_req_nbi").prop("checked", false)
                    );
                    $("#view_req_medicalExam").val(
                        res.data.req_medicalExam == 1
                        ? $("#view_req_medicalExam").prop("checked", true)
                        : $("#view_req_medicalExam").prop("checked", false)
                    );
                    $("#view_req_2x2pic").val(
                        res.data.req_2x2pic == 1
                        ? $("#view_req_2x2pic").prop("checked", true)
                        : $("#view_req_2x2pic").prop("checked", false)
                    );
                    $("#view_req_vaccineCard").val(
                        res.data.req_vaccineCard == 1
                        ? $("#view_req_vaccineCard").prop("checked", true)
                        : $("#view_req_vaccineCard").prop("checked", false)
                    );
                    $("#view_req_psa").val(
                        res.data.req_psa == 1
                        ? $("#view_req_psa").prop("checked", true)
                        : $("#view_req_psa").prop("checked", false)
                    );
                    $("#view_req_validID").val(
                        res.data.req_validID == 1
                        ? $("#view_req_validID").prop("checked", true)
                        : $("#view_req_validID").prop("checked", false)
                    );
                    $("#view_req_helloMoney").val(
                        res.data.req_helloMoney == 1
                        ? $("#view_req_helloMoney").prop("checked", true)
                        : $("#view_req_helloMoney").prop("checked", false)
                    );

                    // UPDATE ALLOWANCES SECTION
                    var allowancesHTML = "";
                    res.allowances.forEach(function (allowance) {
                        allowancesHTML +=
                        '<div class="flex justify-between items-center bg-white p-2 border border-gray-200">';
                        allowancesHTML += "<span>" + allowance.allowanceName + "</span>";
                        allowancesHTML +=
                        '<p class="text-sm bg-green-500 text-white py-1 px-2 rounded-full my-auto">₱ ' +
                        allowance.amount +
                        "</p>";
                        allowancesHTML +=
                        '<button class="p-2 rounded deleteAllowance" data-id="' +
                        allowance.empAllowanceID +
                        '">';
                        allowancesHTML +=
                        '<svg class="h-5 w-5 text-gray-800"  fill="none" viewBox="0 0 24 24" stroke="currentColor">';
                        allowancesHTML +=
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>';
                        allowancesHTML += "</svg>";
                        allowancesHTML += "</button>";
                        allowancesHTML += "</div>";
                    });
                    $("#allowancesSection").html(allowancesHTML);

                    // UPDATE REIMBURSEMENTS SECTION
                    var reimbursementsHTML = "";
                    res.reimbursements.forEach(function (reimbursement) {
                        reimbursementsHTML +=
                        '<div class="flex justify-between items-center bg-white p-2 border border-gray-200">';
                        reimbursementsHTML +=
                        "<span>" + reimbursement.reimbursementName + "</span>";
                        reimbursementsHTML +=
                        '<p class="text-sm bg-green-500 text-white py-1 px-2 rounded-full my-auto">₱ ' +
                        reimbursement.amount +
                        "</p>";
                        reimbursementsHTML +=
                        '<button class="p-2 rounded deleteReimbursement" data-id="' +
                        reimbursement.empReimbursementID +
                        '">';
                        reimbursementsHTML +=
                        '<svg class="h-5 w-5 text-gray-800"  fill="none" viewBox="0 0 24 24" stroke="currentColor">';
                        reimbursementsHTML +=
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>';
                        reimbursementsHTML += "</svg>";
                        reimbursementsHTML += "</button>";
                        reimbursementsHTML += "</div>";
                    });
                    $("#reimbursementsSection").html(reimbursementsHTML);

                    // UPDATE DEDUCTIONS SECTION
                    var deductionsHTML = "";
                    res.deductions.forEach(function (deduction) {
                        deductionsHTML +=
                        '<div class="flex justify-between items-center bg-white p-2 border border-gray-200">';
                        deductionsHTML += "<span>" + deduction.deductionName + "</span>";
                        deductionsHTML +=
                        '<p class="text-sm bg-red-500 text-white py-1 px-2 rounded-full my-auto">₱ ' +
                        deduction.amount +
                        "</p>";
                        deductionsHTML +=
                        '<button class="p-2 rounded deleteDeduction" data-id="' +
                        deduction.empDeductionID +
                        '">';
                        deductionsHTML +=
                        '<svg class="h-5 w-5 text-gray-800"  fill="none" viewBox="0 0 24 24" stroke="currentColor">';
                        deductionsHTML +=
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>';
                        deductionsHTML += "</svg>";
                        deductionsHTML += "</button>";
                        deductionsHTML += "</div>";
                    });
                    $("#deductionsSection").html(deductionsHTML);

                    // UPDATE ADJUSTMENTS SECTION
                    var adjustmentsHTML = "";
                    res.adjustments.forEach(function (adjustment) {
                        adjustmentsHTML +=
                        '<div class="flex justify-between items-center bg-white p-2 border border-gray-200">';
                        adjustmentsHTML += "<span>" + adjustment.adjustmentName + "</span>";
                        if (adjustment.adjustmentType == "Add") {
                        adjustmentsHTML +=
                            '<p class="text-sm bg-green-500 text-white py-1 px-2 rounded-full my-auto">₱ ' +
                            adjustment.amount +
                            "</p>";
                        } else {
                        adjustmentsHTML +=
                            '<p class="text-sm bg-red-500 text-white py-1 px-2 rounded-full my-auto">₱ ' +
                            adjustment.amount +
                            "</p>";
                        }
                        adjustmentsHTML +=
                        '<button class="p-2 rounded deleteAdjustment" data-id="' +
                        adjustment.empAdjustmentID +
                        '">';
                        adjustmentsHTML +=
                        '<svg class="h-5 w-5 text-gray-800"  fill="none" viewBox="0 0 24 24" stroke="currentColor">';
                        adjustmentsHTML +=
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>';
                        adjustmentsHTML += "</svg>";
                        adjustmentsHTML += "</button>";
                        adjustmentsHTML += "</div>";
                    });
                    $("#adjustmentsSection").html(adjustmentsHTML);

                    // UPDATE REFERRAL SECTION
                    var referralHTML = "";
                    res.referrals.forEach(function (referral) {
                        referralHTML += `
                                        <div class="flex bg-white p-3 border border-gray-200 gap-4 items-start">

                                            <div class="font-semibold min-w-[200px]">
                                                ${referral.firstName} ${referral.lastName}
                                            </div>
                                            <div class="flex flex-col gap-1 flex-1">
                                                <span>Employee ID: ${
                                                referral.employeeID
                                                }</span>
                                                <span>Employment Status: ${
                                                referral.employmentStatus
                                                }</span>
                                                <span>Date Hired: ${formatDate(
                                                referral.dateHired
                                                )}</span>

                                                <span class="flex flex-col">
                                                    <span>Referral Bonus:</span> 
                                                    <span class="flex items-center gap-2 pl-6">
                                                        - (3 Months) ₱ 2,500
                                                        ${
                                                        referral.threeMonths_status == 1
                                                            ? '<span class="text-sm bg-green-500 text-white px-2 rounded-full">Paid</span>'
                                                            : ""
                                                        }
                                                    </span>
                                                    <span class="flex items-center gap-2 pl-6">
                                                        - (6 Months) ₱ 2,500
                                                        ${
                                                        referral.sixMonths_status == 1
                                                            ? '<span class="text-sm bg-green-500 text-white px-2 rounded-full">Paid</span>'
                                                            : ""
                                                        }
                                                    </span>
                                                </span>
                                            </div>

                                            <div>
                                                <button class="p-2 rounded deleteReferral"
                                                        data-id="${referral.referralID}">
                                                    <svg class="h-5 w-5 text-gray-800" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862
                                                                a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6
                                                                m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </div>

                                        </div>
                                    `;
                    });
                    $("#referralSection").html(referralHTML);

                    // LOAD PROFILE PICTURE
                    const img = $("#viewProfilePhoto");
                    let employeeID_string = res.data.employeeID;
                    const imagePath =
                        "../assets/images/profiles/" +
                        employeeID_string.replace("-", "") +
                        ".png"; // Set your directory path here
                    fetch(imagePath)
                        .then((response) => {
                        if (response.ok) {
                            console.log("Image loaded");
                            img.attr("src", imagePath).show();
                        } else {
                            // Swal.fire({
                            //     title: 'Profile Picture',
                            //     imageUrl: "../assets/images/profiles/profile.png",
                            //     imageHeight: 300,
                            // });
                            console.log("Image not found");
                            img.attr("src", "../assets/images/profiles/profile.png").show();
                        }
                        })
                        .catch((error) => {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "An error occurred while fetching the image.",
                        });
                        console.error("Error fetching image:", error);
                        });

                    // Show the modal
                    $("#viewEmployeeModal").modal("show");
                }
            },
        });

        // UPDATE EMPLOYEE
        $(document).on("click", ".employeeUpdate", function () {
            $("#viewEmployeeModal").modal("hide");
            var id_employee = array[array.length - 1];

            $.ajax({
                url: "../backend/admin/employeeModal.php",
                method: "GET",
                data: { employee_id: employee_id },
                dataType: "json",
                success: function (res) {
                    // var res = jQuery.parseJSON(response);
                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {
                        $("#updateID").val(res.data.id);
                        $("#updateLastName").val(res.data.lastName);
                        $("#updateFirstName").val(res.data.firstName);
                        $("#updateMiddleName").val(res.data.middleName);
                        $("#updateGender").val(res.data.gender);
                        $("#updateCivilStatus").val(res.data.civilStatus);
                        $("#updateAddress").val(res.data.address);
                        $("#updateDateOfBirth").val(res.data.dateOfBirth);
                        $("#updatePlaceOfBirth").val(res.data.placeOfBirth);
                        $("#updateSSS").val(res.data.sss);
                        $("#updatePagIbig").val(res.data.pagIbig);
                        $("#updatePhilhealth").val(res.data.philhealth);
                        $("#updateTIN").val(res.data.tin);
                        $("#updateEmailAddress").val(res.data.emailAddress);
                        $("#updateEmployeeID").val(res.data.employeeID);
                        $("#updateMobileNumber").val(res.data.mobileNumber);
                        $("#updateDepartment").val(res.data.departmentName);
                        $("#updateDesignation").val(res.data.position);
                        if (res.data.departmentName == "Operations") {
                            $("#updateTeamID").prop("disabled", false);
                            $("#updateTeamID").val(res.data.teamName);
                        }
                        $("#updateShiftID").val(
                        res.data.startTime + " - " + res.data.endTime
                        );
                        $("#updateEmploymentStatus").val(res.data.employmentStatus);
                        $("#updateDateHired").val(res.data.dateHired);

                        if (res.data.employmentStatus == "Regular") {
                        $("#updateDateRegularized").val(res.data.dateRegularized);
                        } else {
                        $("#updateDateRegularizedLabel").hide();
                        }

                        $("#updateBasicPay").val(res.data.basicPay);
                        $("#updateDailyRate").val(res.data.dailyRate);
                        $("#updateHourlyRate").val(res.data.hourlyRate);
                        $("#updateVacationLeaves").val(res.data.availableVL);
                        $("#updateSickLeaves").val(res.data.availableSL);

                        // WEEK OFF SECTION
                        let selectedWeekOffCounter = 0;
                        // $('#update_wo_mon').val(res.data.wo_mon == 1 ? $('#update_wo_mon').prop('checked', true) : $('#update_wo_mon').prop('checked', false));
                        if (res.data.wo_mon == 1) {
                            $("#update_wo_mon").prop("checked", true);
                            selectedWeekOffCounter++;
                        } else {
                            $("#update_wo_mon").prop("checked", false);
                        }
                        if (res.data.wo_tue == 1) {
                            $("#update_wo_tue").prop("checked", true);
                            selectedWeekOffCounter++;
                        } else {
                            $("#update_wo_tue").prop("checked", false);
                        }
                        if (res.data.wo_wed == 1) {
                            $("#update_wo_wed").prop("checked", true);
                            selectedWeekOffCounter++;
                        } else {
                            $("#update_wo_wed").prop("checked", false);
                        }
                        if (res.data.wo_thu == 1) {
                            $("#update_wo_thu").prop("checked", true);
                            selectedWeekOffCounter++;
                        } else {
                            $("#update_wo_thu").prop("checked", false);
                        }
                        if (res.data.wo_fri == 1) {
                            $("#update_wo_fri").prop("checked", true);
                            selectedWeekOffCounter++;
                        } else {
                            $("#update_wo_fri").prop("checked", false);
                        }
                        if (res.data.wo_sat == 1) {
                            $("#update_wo_sat").prop("checked", true);
                            selectedWeekOffCounter++;
                        } else {
                            $("#update_wo_sat").prop("checked", false);
                        }
                        if (res.data.wo_sun == 1) {
                            $("#update_wo_sun").prop("checked", true);
                            selectedWeekOffCounter++;
                        } else {
                            $("#update_wo_sun").prop("checked", false);
                        }

                        const $checkboxes = $("input.update_wo_day[type='checkbox']");
                        if (selectedWeekOffCounter >= 2) {
                            $checkboxes.not(":checked").prop("disabled", true);
                        } else {
                            $checkboxes.prop("disabled", false);
                        }
                        // REQUIREMENTS SECTION
                        $("#update_req_sss").val(
                        res.data.req_sss == 1
                            ? $("#update_req_sss").prop("checked", true)
                            : $("#update_req_sss").prop("checked", false)
                        );
                        $("#update_req_pagIbig").val(
                        res.data.req_pagIbig == 1
                            ? $("#update_req_pagIbig").prop("checked", true)
                            : $("#update_req_pagIbig").prop("checked", false)
                        );
                        $("#update_req_philhealth").val(
                        res.data.req_philhealth == 1
                            ? $("#update_req_philhealth").prop("checked", true)
                            : $("#update_req_philhealth").prop("checked", false)
                        );
                        $("#update_req_tin").val(
                        res.data.req_tin == 1
                            ? $("#update_req_tin").prop("checked", true)
                            : $("#update_req_tin").prop("checked", false)
                        );
                        $("#update_req_nbi").val(
                        res.data.req_nbi == 1
                            ? $("#update_req_nbi").prop("checked", true)
                            : $("#update_req_nbi").prop("checked", false)
                        );
                        $("#update_req_medicalExam").val(
                        res.data.req_medicalExam == 1
                            ? $("#update_req_medicalExam").prop("checked", true)
                            : $("#update_req_medicalExam").prop("checked", false)
                        );
                        $("#update_req_2x2pic").val(
                        res.data.req_2x2pic == 1
                            ? $("#update_req_2x2pic").prop("checked", true)
                            : $("#update_req_2x2pic").prop("checked", false)
                        );
                        $("#update_req_vaccineCard").val(
                        res.data.req_vaccineCard == 1
                            ? $("#update_req_vaccineCard").prop("checked", true)
                            : $("#update_req_vaccineCard").prop("checked", false)
                        );
                        $("#update_req_psa").val(
                        res.data.req_psa == 1
                            ? $("#update_req_psa").prop("checked", true)
                            : $("#update_req_psa").prop("checked", false)
                        );
                        $("#update_req_validID").val(
                        res.data.req_validID == 1
                            ? $("#update_req_validID").prop("checked", true)
                            : $("#update_req_validID").prop("checked", false)
                        );
                        $("#update_req_helloMoney").val(
                        res.data.req_helloMoney == 1
                            ? $("#update_req_helloMoney").prop("checked", true)
                            : $("#update_req_helloMoney").prop("checked", false)
                        );

                        $("#oldEmailAddress").val(res.data.emailAddress);
                        $("#oldEmployeeID").val(res.data.employeeID);

                        // LOAD PROFILE PICTURE
                        const img = $("#updatePreviewPhoto");
                        let employeeID_string = res.data.employeeID;
                        const imagePath =
                        "../assets/images/profiles/" +
                        employeeID_string.replace("-", "") +
                        ".png";
                        fetch(imagePath)
                        .then((response) => {
                            if (response.ok) {
                            console.log("Image loaded");
                            img.attr("src", imagePath).show();
                            } else {
                            console.log("Image not found");
                            }
                        })
                        .catch((error) => {
                            Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "An error occurred while fetching the image.",
                            });
                            console.error("Error fetching image:", error);
                        });
                        
                        $("#updateEmployeeModal").modal("show");
                    }
                },
            });
        });

        // RESIGN EMPLOYEE
        $(document).on("click", ".employeeResign", function () {
            var id_employee = array[array.length - 1];

            $.ajax({
                url: "../backend/admin/employeeModal.php",
                method: "GET",
                data: { employee_id: employee_id },
                dataType: "json",
                success: function (res) {
                // var res = jQuery.parseJSON(response);

                if (res.status == 404) {
                    alert(res.message);
                } else if (res.status == 200) {
                    $("#resignee").val(res.data.firstName + " " + res.data.lastName);
                    $("#resignEmpID").val(id_employee);
                    $("#resignEmployeeID").val(res.data.employeeID);
                    $("#viewEmployeeModal").modal("hide");
                    $("#resignEmployeeModal").modal("show");
                }
                },
            });
        });
    });

    // VIEW AND REHIRE RESIGNED EMPLOYEE
    var array = [];
    $(document).on("click", ".resignedView", function () {
        var employee_id = $(this).data("id");
        array.push(employee_id);
        var id_employee = array[array.length - 1];

        // VIEW EMPLOYEE
        $.ajax({
            url: "../backend/admin/employeeModal.php",
            method: "GET",
            data: { employee_id: id_employee },
            dataType: "json",
            success: function (res) {
                // var res = jQuery.parseJSON(response);

                if (res.status == 404) {
                    alert(res.message);
                } else if (res.status == 200) {
                    $("#res_viewID").val(res.data.id);
                    $("#res_viewLastName").val(res.data.lastName);
                    $("#res_viewFirstName").val(res.data.firstName);
                    $("#res_viewGender").val(res.data.gender);
                    $("#res_viewCivilStatus").val(res.data.civilStatus);
                    $("#res_viewAddress").val(res.data.address);
                    $("#res_viewDateOfBirth").val(res.data.dateOfBirth);
                    $("#res_viewPlaceOfBirth").val(res.data.placeOfBirth);
                    $("#res_viewsss").val(res.data.sss);
                    $("#res_viewpagIbig").val(res.data.pagIbig);
                    $("#res_viewphilhealth").val(res.data.philhealth);
                    $("#res_viewtin").val(res.data.tin);
                    $("#res_viewEmailAddress").val(res.data.emailAddress);
                    $("#res_viewEmployeeID").val(res.data.employeeID);
                    $("#res_viewMobileNumber").val(res.data.mobileNumber);
                    $("#res_viewDepartment").val(res.data.departmentName);
                    $("#res_viewDesignation").val(res.data.position);
                    $("#res_viewShiftID").val(
                        res.data.startTime + " - " + res.data.endTime
                    );
                    if (res.data.resignationStatus == "Incomplete") {
                        $("#res_viewEmploymentStatus").val(
                        res.data.employmentStatus +
                            " - " +
                            res.data.resignationStatus +
                            " (" +
                            res.data.renderedDays +
                            " days rendered)"
                        );
                    } else {
                        $("#res_viewEmploymentStatus").val(
                        res.data.employmentStatus + " - " + res.data.resignationStatus
                        );
                    }
                    $("#res_viewDateHired").val(res.data.dateHired);
                    $("#res_viewDateRegularized").val(res.data.dateRegularized);
                    $("#res_viewBasicPay").val(res.data.basicPay);
                    $("#res_viewDailyRate").val(res.data.dailyRate);
                    $("#res_viewHourlyRate").val(res.data.hourlyRate);
                    $("#res_viewVacationLeaves").val(res.data.availableVL);

                    // Show the modal
                    $("#viewResignedModal").modal("show");

                    if (res.data.clearanceForm == 1) {
                        $("#withClearanceForm").show();
                        $("#withoutClearanceForm").hide();
                    } else if (res.data.clearanceForm == 0) {
                        $("#withClearanceForm").hide();
                        $("#withoutClearanceForm").show();
                    } else {
                        $("#withClearanceForm").hide();
                        $("#withoutClearanceForm").hide();
                    }
                }
            },
        });

        // REHIRE EMPLOYEE
        $(document).on("click", ".employeeRehire", function () {
            var id_employee = array[array.length - 1];

            $.ajax({
                url: "../backend/admin/employeeModal.php",
                method: "GET",
                data: { employee_id: employee_id },
                dataType: "json",
                success: function (res) {
                    // var res = jQuery.parseJSON(response);
                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {
                        Swal.fire({
                            icon: "question",
                            title: "Rehire Employee",
                            text: "Are you sure you want to rehire this employee?",
                            showCancelButton: true,
                            cancelButtonColor: "#6c757d",
                            confirmButtonColor: "#28a745",
                            confirmButtonText: "Yes",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "../backend/admin/employeeAction.php",
                                    type: "POST",
                                    data: {
                                        id_employee: id_employee,
                                        action: "rehire",
                                    },
                                    cache: false,
                                    success: function (data) {
                                        res = jQuery.parseJSON(data);
                                        var message = res.em;
                                        Swal.fire({
                                            icon: "success",
                                            title: "Success",
                                            text: message,
                                            timer: 2000,
                                            showConfirmButton: false,
                                        }).then(() => {
                                            // Refresh the View Employee Modal with updated data
                                            loadEmployeeData(id_employee);
                                            $("#viewResignedModal").modal("hide");
                                            $("#viewEmployeeModal").modal("show");
                                        });
                                    },
                                });
                            }
                        });
                    }
                },
            });
        });
    });

    // UPDATE EMPLOYEE
    $("#updateEmployeeForm").submit(function (e) {
        e.preventDefault();

        let updateEmployee = new FormData(this);
        var updateID = $("#updateID").val();
        var updateLastName = $("#updateLastName").val();
        var updateFirstName = $("#updateFirstName").val();
        var updateGender = $("#updateGender").val();
        var updateCivilStatus = $("#updateCivilStatus").val();
        var updateAddress = $("#updateAddress").val();
        var updateDateOfBirth = $("#updateDateOfBirth").val();
        var updatePlaceOfBirth = $("#updatePlaceOfBirth").val();
        var updateEmailAddress = $("#updateEmailAddress").val();
        var updateEmployeeID = $("#updateEmployeeID").val();
        var updateMobileNumber = $("#updateMobileNumber").val();
        var updateDepartment = $("#updateDepartment").val();
        var updateDesignation = $("#updateDesignation").val();
        var updateShiftID = $("#updateShiftID").val();
        var updateTeamID = $("#updateTeamID").val();
        var updateBasicPay = $("#updateBasicPay").val();
        var updateDailyRate = $("#updateDailyRate").val();
        var updateHourlyRate = $("#updateHourlyRate").val();
        var updateVacationLeaves = $("#updateVacationLeaves").val();
        var updateSickLeaves = $("#updateSickLeaves").val();
        var updateEmploymentStatus = $("#updateEmploymentStatus").val();
        var updateDateHired = $("#updateDateHired").val();

        if (
        updateLastName == "" ||
        updateFirstName == "" ||
        updateGender == "" ||
        updateCivilStatus == "" ||
        updateAddress == "" ||
        updateDateOfBirth == "" ||
        updatePlaceOfBirth == "" ||
        updateSSS == "" ||
        updatePagIbig == "" ||
        updatePhilhealth == "" ||
        updateTIN == "" ||
        updateEmailAddress == "" ||
        updateEmployeeID == "" ||
        updateMobileNumber == "" ||
        updateDepartment == "" ||
        updateDesignation == "" ||
        updateShiftID == "" ||
        updateBasicPay == "" ||
        updateDailyRate == "" ||
        updateHourlyRate == "" ||
        updateVacationLeaves == "" ||
        updateSickLeaves == "" ||
        updateEmploymentStatus == "" ||
        updateDateHired == ""
        ) {
            Swal.fire({
                icon: "warning",
                title: "Required Information",
                text: "Please fill up all the required Information",
            });
        } else {
            Swal.fire({
                icon: "question",
                title: "Update Employee Information",
                text: "Are you sure you want to save the changes you made?",
                showCancelButton: true,
                cancelButtonColor: "#6c757d",
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
            }).then(async (result) => {
                if (result.isConfirmed) {
                    showUpdateEmployeeSpinner();

                    // GET LOCATION (getLocation() returns { lat, lng, acc })
                    let loc;
                    try {
                        loc = await getLocation();
                    } catch (err) {
                        hideUpdateEmployeeSpinner();
                        Swal.fire({
                            icon: "warning",
                            title: "Location required",
                            text: "Please allow location access to update employee information.",
                        });
                        return;
                    }

                    updateEmployee.append("latitude", loc.lat);
                    updateEmployee.append("longitude", loc.lng);
                    updateEmployee.append("accuracy", loc.acc);

                    $.ajax({
                        url: "../backend/admin/updateEmployee.php",
                        type: "POST",
                        data: updateEmployee,
                        contentType: false,
                        processData: false,
                        success: function (res) {
                            const data = JSON.parse(res);
                            var message = data.em;
                            if (data.error == 0) {
                                Swal.fire({
                                    icon: "success",
                                    title: "Success",
                                    text: message,
                                    timer: 2000,
                                    showConfirmButton: false,
                                }).then(() => {
                                    // Refresh the View Employee Modal with updated data
                                    loadEmployeeData(updateID);
                                    $("#updateEmployeeModal").modal("hide");
                                    $("#viewEmployeeModal").modal("show");
                                });
                            } else {
                                Swal.fire({
                                    icon: "warning",
                                    title: "Warning",
                                    text: message,
                                });
                            }
                        },
                        error: function () {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: "Failed to update employee information. Please try again.",
                            });
                        },
                        complete: function () {
                            hideUpdateEmployeeSpinner();
                        },
                    });
                }
            });
        }
    });

    // RESIGN EMPLOYEE
    $("#resignClearanceForm").submit(function (e) {
        e.preventDefault();

        var resignEmployee = new FormData();
        var resignEmpID = $("#resignEmpID").val();
        var resignEmployeeID = $("#resignEmployeeID").val();
        var resignationStatus = $("#resignationStatus").val();
        var renderedDays = $("#renderedDays").val();
        var action = "resign";
        var resignationDate = $("#resignationDate").val();
        var lastDayofWork = $("#lastDayofWork").val();
        // var clearanceForm = $("#clearanceForm")[0].files[0];
        var withAttachment = $("#withAttachment").val();
        var withoutAttachment = $("#withoutAttachment").val();

        if (resignEmpID == "" || resignationStatus == "") {
        Swal.fire({
            icon: "warning",
            title: "Required Information",
            text: "Please fill up all the required information",
        });
        } else {
            resignEmployee.append("id_employee", resignEmpID);
            resignEmployee.append("employeeID", resignEmployeeID);
            resignEmployee.append("action", action);
            resignEmployee.append("resignationStatus", resignationStatus);
            resignEmployee.append("renderedDays", renderedDays);
            resignEmployee.append("resignationDate", resignationDate);
            resignEmployee.append("lastDayofWork", lastDayofWork);
            // resignEmployee.append("clearanceForm", clearanceForm);
            resignEmployee.append("withAttachment", withAttachment);
            resignEmployee.append("withoutAttachment", withoutAttachment);

            Swal.fire({
                icon: "question",
                title: "Resign Employee",
                text: "Are you sure this employee resigned?",
                showCancelButton: true,
                cancelButtonColor: "#6c757d",
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
            }).then(async (result) => {
                if (result.isConfirmed) {

                    // GET LOCATION (getLocation() returns { lat, lng, acc })
                    let loc;
                    try {
                        loc = await getLocation();
                    } catch (err) {
                        hideUpdateEmployeeSpinner();
                        Swal.fire({
                            icon: "warning",
                            ttile: "Location required",
                            text: "Please allow location access to update employee information.",
                        });
                        return
                    }

                    resignEmployee.append("latitude", loc.lat);
                    resignEmployee.append("longitude", loc.lng);
                    resignEmployee.append("accuracy", loc.acc);

                    $.ajax({
                        type: "POST",
                        url: "../backend/admin/employeeAction.php",
                        data: resignEmployee,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            const data = JSON.parse(response);
                            var message = data.em;
                            if (data.error == 0) {
                                Swal.fire({
                                    icon: "success",
                                    title: "Success",
                                    text: message,
                                    timer: 2000,
                                    showConfirmButton: false,
                                }).then(() => {
                                    // Refresh the View Employee Modal with updated data
                                    loadInactiveEmployeeData(resignEmpID);
                                    $("#resignEmployeeModal").modal("hide");
                                    $("#viewResignedModal").modal("show");
                                    // window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: "warning",
                                    title: "Warning",
                                    text: message,
                                });
                            }
                        },
                    });
                }
            });
        }
    });

    // NOTIFY MISSING REQUIREMENTS
    $("#btnNotifyMissingRequirements").click(function (e) {
        Swal.fire({
            icon: "question",
            title: "Notify Employees",
            text: "Are you sure you want to notify the employees with missing requirements?",
            showCancelButton: true,
            cancelButtonColor: "#6c757d",
            confirmButtonColor: "#28a745",
            confirmButtonText: "Yes",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "../backend/admin/notifyMissingRequirements.php",
                    contentType: false,
                    processData: false,
                    success: function (res) {
                        const data = JSON.parse(res);
                        var message = data.em;
                        if (data.error == 0) {
                            var id = data.id;
                            loadEmployeeData(id);
                            Swal.fire({
                                icon: "success",
                                title: "Success",
                                text: message,
                                timer: 2000,
                                showConfirmButton: false,
                            }).then(() => {
                                $("#addEmployeeModal").modal("hide");
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: message,
                            });
                        }
                    },
                });
            }
        });
    });

    function loadEmployeeData(id_employee) {
        $.ajax({
            url: "../backend/admin/employeeModal.php",
            method: "GET",
            data: { employee_id: id_employee },
            dataType: "json",
            success: function (res) {
                // var res = jQuery.parseJSON(response);

                if (res.status == 404) {
                    alert(res.message);
                } else if (res.status == 200) {
                    $("#viewID").val(res.data.id);
                    $("#viewLastName").val(res.data.lastName);
                    $("#viewFirstName").val(res.data.firstName);
                    $("#viewMiddleName").val(res.data.middleName);
                    $("#viewGender").val(res.data.gender);
                    $("#viewCivilStatus").val(res.data.civilStatus);
                    $("#viewAddress").val(res.data.address);
                    $("#viewDateOfBirth").val(res.data.dateOfBirth);
                    $("#viewPlaceOfBirth").val(res.data.placeOfBirth);
                    $("#viewsss").val(res.data.sss);
                    $("#viewpagIbig").val(res.data.pagIbig);
                    $("#viewphilhealth").val(res.data.philhealth);
                    $("#viewtin").val(res.data.tin);
                    $("#viewEmailAddress").val(res.data.emailAddress);
                    $("#viewEmployeeID").val(res.data.employeeID);
                    $("#viewMobileNumber").val(res.data.mobileNumber);
                    
                    if (res.data.departmentName == "Operations") {
                        $("#viewDepartment").val(res.data.departmentName);
                        $("#viewDesignation").val(res.data.position);
                        $("#viewShiftID").val(res.data.startTime + " - " + res.data.endTime);
                        $("#viewOperationsTeam").val(res.data.teamName);
                        $(".operationsRow").show();
                        $(".defaultRow").hide();
                    }
                    else {
                        $("#viewDept").val(res.data.departmentName);
                        $("#viewDesig").val(res.data.position);
                        $("#viewShift").val(res.data.startTime + " - " + res.data.endTime);
                        $(".operationsRow").hide();
                        $(".defaultRow").show();
                    }

                    $("#viewEmploymentStatus").val(res.data.employmentStatus);
                    $("#viewDateHired").val(res.data.dateHired);
                    $("#viewLeavePoints").val(res.data.leavePoints);

                    $("#viewDateRegularized").val(res.data.dateRegularized);
                    if (res.data.employmentStatus == "Regular") {
                        $(".viewDateRegularizedLabel").show();
                    } else {
                        $(".viewDateRegularizedLabel").hide();
                    }

                    $("#viewBasicPay").val(res.data.basicPay);
                    $("#viewDailyRate").val(res.data.dailyRate);
                    $("#viewHourlyRate").val(res.data.hourlyRate);
                    $("#viewVacationLeaves").val(res.data.availableVL);
                    $("#viewSickLeaves").val(res.data.availableSL);

                    // WEEK OFF SECTION
                    $("#view_wo_monday").val(
                        res.data.wo_mon == 1
                        ? $("#view_wo_monday").prop("checked", true)
                        : $("#view_wo_monday").prop("checked", false)
                    );
                    $("#view_wo_tuesday").val(
                        res.data.wo_tue == 1
                        ? $("#view_wo_tuesday").prop("checked", true)
                        : $("#view_wo_tuesday").prop("checked", false)
                    );
                    $("#view_wo_wednesday").val(
                        res.data.wo_wed == 1
                        ? $("#view_wo_wednesday").prop("checked", true)
                        : $("#view_wo_wednesday").prop("checked", false)
                    );
                    $("#view_wo_thursday").val(
                        res.data.wo_thu == 1
                        ? $("#view_wo_thursday").prop("checked", true)
                        : $("#view_wo_thursday").prop("checked", false)
                    );
                    $("#view_wo_friday").val(
                        res.data.wo_fri == 1
                        ? $("#view_wo_friday").prop("checked", true)
                        : $("#view_wo_friday").prop("checked", false)
                    );
                    $("#view_wo_saturday").val(
                        res.data.wo_sat == 1
                        ? $("#view_wo_saturday").prop("checked", true)
                        : $("#view_wo_saturday").prop("checked", false)
                    );
                    $("#view_wo_sunday").val(
                        res.data.wo_sun == 1
                        ? $("#view_wo_sunday").prop("checked", true)
                        : $("#view_wo_sunday").prop("checked", false)
                    );

                    // REQUIREMENTS SECTION
                    $("#view_req_sss").val(
                        res.data.req_sss == 1
                        ? $("#view_req_sss").prop("checked", true)
                        : $("#view_req_sss").prop("checked", false)
                    );
                    $("#view_req_pagIbig").val(
                        res.data.req_pagIbig == 1
                        ? $("#view_req_pagIbig").prop("checked", true)
                        : $("#view_req_pagIbig").prop("checked", false)
                    );
                    $("#view_req_philhealth").val(
                        res.data.req_philhealth == 1
                        ? $("#view_req_philhealth").prop("checked", true)
                        : $("#view_req_philhealth").prop("checked", false)
                    );
                    $("#view_req_tin").val(
                        res.data.req_tin == 1
                        ? $("#view_req_tin").prop("checked", true)
                        : $("#view_req_tin").prop("checked", false)
                    );
                    $("#view_req_nbi").val(
                        res.data.req_nbi == 1
                        ? $("#view_req_nbi").prop("checked", true)
                        : $("#view_req_nbi").prop("checked", false)
                    );
                    $("#view_req_medicalExam").val(
                        res.data.req_medicalExam == 1
                        ? $("#view_req_medicalExam").prop("checked", true)
                        : $("#view_req_medicalExam").prop("checked", false)
                    );
                    $("#view_req_2x2pic").val(
                        res.data.req_2x2pic == 1
                        ? $("#view_req_2x2pic").prop("checked", true)
                        : $("#view_req_2x2pic").prop("checked", false)
                    );
                    $("#view_req_vaccineCard").val(
                        res.data.req_vaccineCard == 1
                        ? $("#view_req_vaccineCard").prop("checked", true)
                        : $("#view_req_vaccineCard").prop("checked", false)
                    );
                    $("#view_req_psa").val(
                        res.data.req_psa == 1
                        ? $("#view_req_psa").prop("checked", true)
                        : $("#view_req_psa").prop("checked", false)
                    );
                    $("#view_req_validID").val(
                        res.data.req_validID == 1
                        ? $("#view_req_validID").prop("checked", true)
                        : $("#view_req_validID").prop("checked", false)
                    );
                    $("#view_req_helloMoney").val(
                        res.data.req_helloMoney == 1
                        ? $("#view_req_helloMoney").prop("checked", true)
                        : $("#view_req_helloMoney").prop("checked", false)
                    );

                    // UPDATE ALLOWANCES SECTION
                    var allowancesHTML = "";
                    res.allowances.forEach(function (allowance) {
                        allowancesHTML +=
                        '<div class="flex justify-between items-center bg-white p-2 border border-gray-200">';
                        allowancesHTML += "<span>" + allowance.allowanceName + "</span>";
                        allowancesHTML +=
                        '<p class="text-sm bg-green-500 text-white py-1 px-2 rounded-full my-auto">₱ ' +
                        allowance.amount +
                        "</p>";
                        allowancesHTML +=
                        '<button class="p-2 rounded deleteAllowance" data-id="' +
                        allowance.empAllowanceID +
                        '">';
                        allowancesHTML +=
                        '<svg class="h-5 w-5 text-gray-800"  fill="none" viewBox="0 0 24 24" stroke="currentColor">';
                        allowancesHTML +=
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>';
                        allowancesHTML += "</svg>";
                        allowancesHTML += "</button>";
                        allowancesHTML += "</div>";
                    });
                    $("#allowancesSection").html(allowancesHTML);

                    // UPDATE REIMBURSEMENTS SECTION
                    var reimbursementsHTML = "";
                    res.reimbursements.forEach(function (reimbursement) {
                        reimbursementsHTML +=
                        '<div class="flex justify-between items-center bg-white p-2 border border-gray-200">';
                        reimbursementsHTML +=
                        "<span>" + reimbursement.reimbursementName + "</span>";
                        reimbursementsHTML +=
                        '<p class="text-sm bg-green-500 text-white py-1 px-2 rounded-full my-auto">₱ ' +
                        reimbursement.amount +
                        "</p>";
                        reimbursementsHTML +=
                        '<button class="p-2 rounded deleteReimbursement" data-id="' +
                        reimbursement.empReimbursementID +
                        '">';
                        reimbursementsHTML +=
                        '<svg class="h-5 w-5 text-gray-800"  fill="none" viewBox="0 0 24 24" stroke="currentColor">';
                        reimbursementsHTML +=
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>';
                        reimbursementsHTML += "</svg>";
                        reimbursementsHTML += "</button>";
                        reimbursementsHTML += "</div>";
                    });
                    $("#reimbursementsSection").html(reimbursementsHTML);

                    // UPDATE DEDUCTIONS SECTION
                    var deductionsHTML = "";
                    res.deductions.forEach(function (deduction) {
                        deductionsHTML +=
                        '<div class="flex justify-between items-center bg-white p-2 border border-gray-200">';
                        deductionsHTML += "<span>" + deduction.deductionName + "</span>";
                        deductionsHTML +=
                        '<p class="text-sm bg-red-500 text-white py-1 px-2 rounded-full my-auto">₱ ' +
                        deduction.amount +
                        "</p>";
                        deductionsHTML +=
                        '<button class="p-2 rounded deleteDeduction" data-id="' +
                        deduction.empDeductionID +
                        '">';
                        deductionsHTML +=
                        '<svg class="h-5 w-5 text-gray-800"  fill="none" viewBox="0 0 24 24" stroke="currentColor">';
                        deductionsHTML +=
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>';
                        deductionsHTML += "</svg>";
                        deductionsHTML += "</button>";
                        deductionsHTML += "</div>";
                    });
                    $("#deductionsSection").html(deductionsHTML);

                    // UPDATE ADJUSTMENTS SECTION
                    var adjustmentsHTML = "";
                    res.adjustments.forEach(function (adjustment) {
                        adjustmentsHTML +=
                        '<div class="flex justify-between items-center bg-white p-2 border border-gray-200">';
                        adjustmentsHTML += "<span>" + adjustment.adjustmentName + "</span>";
                        if (adjustment.adjustmentType == "Add") {
                        adjustmentsHTML +=
                            '<p class="text-sm bg-green-500 text-white py-1 px-2 rounded-full my-auto">₱ ' +
                            adjustment.amount +
                            "</p>";
                        } else {
                        adjustmentsHTML +=
                            '<p class="text-sm bg-red-500 text-white py-1 px-2 rounded-full my-auto">₱ ' +
                            adjustment.amount +
                            "</p>";
                        }
                        adjustmentsHTML +=
                        '<button class="p-2 rounded deleteAdjustment" data-id="' +
                        adjustment.empAdjustmentID +
                        '">';
                        adjustmentsHTML +=
                        '<svg class="h-5 w-5 text-gray-800"  fill="none" viewBox="0 0 24 24" stroke="currentColor">';
                        adjustmentsHTML +=
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>';
                        adjustmentsHTML += "</svg>";
                        adjustmentsHTML += "</button>";
                        adjustmentsHTML += "</div>";
                    });
                    $("#adjustmentsSection").html(adjustmentsHTML);

                    // UPDATE REFERRAL SECTION
                    var referralHTML = "";
                    res.referrals.forEach(function (referral) {
                        referralHTML += `
                                        <div class="flex bg-white p-3 border border-gray-200 gap-4 items-start">

                                            <div class="font-semibold min-w-[200px]">
                                                ${referral.firstName} ${referral.lastName}
                                            </div>
                                            <div class="flex flex-col gap-1 flex-1">
                                                <span>Employee ID: ${
                                                referral.employeeID
                                                }</span>
                                                <span>Employment Status: ${
                                                referral.employmentStatus
                                                }</span>
                                                <span>Date Hired: ${formatDate(
                                                referral.dateHired
                                                )}</span>

                                                <span class="flex flex-col">
                                                    <span>Referral Bonus:</span> 
                                                    <span class="flex items-center gap-2 pl-6">
                                                        - (3 Months) ₱ 2,500
                                                        ${
                                                        referral.threeMonths_status == 1
                                                            ? '<span class="text-sm bg-green-500 text-white px-2 rounded-full">Paid</span>'
                                                            : ""
                                                        }
                                                    </span>
                                                    <span class="flex items-center gap-2 pl-6">
                                                        - (6 Months) ₱ 2,500
                                                        ${
                                                        referral.sixMonths_status == 1
                                                            ? '<span class="text-sm bg-green-500 text-white px-2 rounded-full">Paid</span>'
                                                            : ""
                                                        }
                                                    </span>
                                                </span>
                                            </div>

                                            <div>
                                                <button class="p-2 rounded deleteReferral"
                                                        data-id="${referral.referralID}">
                                                    <svg class="h-5 w-5 text-gray-800" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862
                                                                a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6
                                                                m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </div>

                                        </div>
                                    `;
                    });
                    $("#referralSection").html(referralHTML);

                    // LOAD PROFILE PICTURE
                    const img = $("#viewProfilePhoto");
                    let employeeID_string = res.data.employeeID;
                    const imagePath =
                        "../assets/images/profiles/" +
                        employeeID_string.replace("-", "") +
                        ".png"; // Set your directory path here
                    fetch(imagePath)
                        .then((response) => {
                        if (response.ok) {
                            console.log("Image loaded");
                            img.attr("src", imagePath).show();
                        } else {
                            // Swal.fire({
                            //     title: 'Profile Picture',
                            //     imageUrl: "../assets/images/profiles/profile.png",
                            //     imageHeight: 300,
                            // });
                            console.log("Image not found");
                            img.attr("src", "../assets/images/profiles/profile.png").show();
                        }
                        })
                        .catch((error) => {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "An error occurred while fetching the image.",
                        });
                        console.error("Error fetching image:", error);
                        });
                }
            },
        });
    }

    function loadInactiveEmployeeData(id_employee) {
        $.ajax({
            url: "../backend/admin/employeeModal.php",
            method: "GET",
            data: { employee_id: id_employee },
            dataType: "json",
            success: function (res) {
                // var res = jQuery.parseJSON(response);

                if (res.status == 404) {
                    alert(res.message);
                } else if (res.status == 200) {
                    $("#res_viewID").val(res.data.id);
                    $("#res_viewLastName").val(res.data.lastName);
                    $("#res_viewFirstName").val(res.data.firstName);
                    $("#res_viewGender").val(res.data.gender);
                    $("#res_viewCivilStatus").val(res.data.civilStatus);
                    $("#res_viewAddress").val(res.data.address);
                    $("#res_viewDateOfBirth").val(res.data.dateOfBirth);
                    $("#res_viewPlaceOfBirth").val(res.data.placeOfBirth);
                    $("#res_viewsss").val(res.data.sss);
                    $("#res_viewpagIbig").val(res.data.pagIbig);
                    $("#res_viewphilhealth").val(res.data.philhealth);
                    $("#res_viewtin").val(res.data.tin);
                    $("#res_viewEmailAddress").val(res.data.emailAddress);
                    $("#res_viewEmployeeID").val(res.data.employeeID);
                    $("#res_viewMobileNumber").val(res.data.mobileNumber);
                    $("#res_viewDepartment").val(res.data.departmentName);
                    $("#res_viewDesignation").val(res.data.position);
                    $("#res_viewShiftID").val(
                        res.data.startTime + " - " + res.data.endTime
                    );
                    if (res.data.resignationStatus == "Incomplete") {
                        $("#res_viewEmploymentStatus").val(
                        res.data.employmentStatus +
                            " - " +
                            res.data.resignationStatus +
                            " (" +
                            res.data.renderedDays +
                            " days rendered)"
                        );
                    } else {
                        $("#res_viewEmploymentStatus").val(
                        res.data.employmentStatus + " - " + res.data.resignationStatus
                        );
                    }
                    $("#res_viewDateHired").val(res.data.dateHired);
                    $("#res_viewDateRegularized").val(res.data.dateRegularized);
                    $("#res_viewBasicPay").val(res.data.basicPay);
                    $("#res_viewDailyRate").val(res.data.dailyRate);
                    $("#res_viewHourlyRate").val(res.data.hourlyRate);
                    $("#res_viewVacationLeaves").val(res.data.availableVL);

                    if (res.data.clearanceForm == 1) {
                        $("#withClearanceForm").show();
                        $("#withoutClearanceForm").hide();
                    } else if (res.data.clearanceForm == 0) {
                        $("#withClearanceForm").hide();
                        $("#withoutClearanceForm").show();
                    } else {
                        $("#withClearanceForm").hide();
                        $("#withoutClearanceForm").hide();
                    }
                }
            },
        });
    }

    // CLOSE VIEW ACTIVE EMPLOYEE MODAL
    $("#btnClose").on("click", function () {
        window.location.reload();
    });

    // CLOSE VIEW INACTIVE EMPLOYEE MODAL
    $("#btnResClose").on("click", function () {
        window.location.reload();
    });

    // =============================== ADJUSTMENTS =====================================
    // REMOVE ALLOWANCE ROW ON VIEW EMPLOYEE MODAL
    $(document).on("click", ".deleteAllowance", function () {
        var empAllowanceID = $(this).data("id");
        var viewID = $("#viewID").val();

        Swal.fire({
        icon: "question",
        title: "Delete Allowance",
        text: "Are you sure you want to delete this allowance?",
        showCancelButton: true,
        cancelButtonColor: "#6c757d",
        confirmButtonColor: "#28a745",
        confirmButtonText: "Yes",
        }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
            url: "../backend/admin/deleteEmpAdjustment.php",
            type: "POST",
            data: { empAllowanceID: empAllowanceID },
            success: function (response) {
                const res = JSON.parse(response);
                var message = res.em;
                if (res.error == 0) {
                loadEmployeeData(viewID);
                Swal.fire({
                    icon: "success",
                    title: "Success",
                    text: message,
                    timer: 2000,
                    showConfirmButton: false,
                }).then(() => {
                    $("#viewEmployeeModal").modal("show");
                });
                } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: message,
                });
                }
            },
            });
        }
        });
    });

    // REMOVE REIMBURSEMENT ROW ON VIEW EMPLOYEE MODAL
    $(document).on("click", ".deleteReimbursement", function () {
        var empReimbursementID = $(this).data("id");
        var viewID = $("#viewID").val();

        Swal.fire({
        icon: "question",
        title: "Delete Reimbursement",
        text: "Are you sure you want to delete this reimbursement?",
        showCancelButton: true,
        cancelButtonColor: "#6c757d",
        confirmButtonColor: "#28a745",
        confirmButtonText: "Yes",
        }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
            url: "../backend/admin/deleteEmpAdjustment.php",
            type: "POST",
            data: { empReimbursementID: empReimbursementID },
            success: function (response) {
                const res = JSON.parse(response);
                var message = res.em;
                if (res.error == 0) {
                loadEmployeeData(viewID);
                Swal.fire({
                    icon: "success",
                    title: "Success",
                    text: message,
                    timer: 2000,
                    showConfirmButton: false,
                }).then(() => {
                    $("#viewEmployeeModal").modal("show");
                });
                } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: message,
                });
                }
            },
            });
        }
        });
    });

    // REMOVE DEDUCTION ROW ON VIEW EMPLOYEE MODAL
    $(document).on("click", ".deleteDeduction", function () {
        var empDeductionID = $(this).data("id");
        var viewID = $("#viewID").val();

        Swal.fire({
        icon: "question",
        title: "Delete Deduction",
        text: "Are you sure you want to delete this deduction?",
        showCancelButton: true,
        cancelButtonColor: "#6c757d",
        confirmButtonColor: "#28a745",
        confirmButtonText: "Yes",
        }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
            url: "../backend/admin/deleteEmpAdjustment.php",
            type: "POST",
            data: { empDeductionID: empDeductionID },
            success: function (response) {
                const res = JSON.parse(response);
                var message = res.em;
                if (res.error == 0) {
                loadEmployeeData(viewID);
                Swal.fire({
                    icon: "success",
                    title: "Success",
                    text: message,
                    timer: 2000,
                    showConfirmButton: false,
                }).then(() => {
                    $("#viewEmployeeModal").modal("show");
                });
                } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: message,
                });
                }
            },
            });
        }
        });
    });

    // REMOVE ADJUSTMENT ROW ON VIEW EMPLOYEE MODAL
    $(document).on("click", ".deleteAdjustment", function () {
        var empAdjustmentID = $(this).data("id");
        var viewID = $("#viewID").val();

        Swal.fire({
        icon: "question",
        title: "Delete Adjustment",
        text: "Are you sure you want to delete this adjustment?",
        showCancelButton: true,
        cancelButtonColor: "#6c757d",
        confirmButtonColor: "#28a745",
        confirmButtonText: "Yes",
        }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
            url: "../backend/admin/deleteEmpAdjustment.php",
            type: "POST",
            data: { empAdjustmentID: empAdjustmentID },
            success: function (response) {
                const res = JSON.parse(response);
                var message = res.em;
                if (res.error == 0) {
                loadEmployeeData(viewID);
                Swal.fire({
                    icon: "success",
                    title: "Success",
                    text: message,
                    timer: 2000,
                    showConfirmButton: false,
                }).then(() => {
                    $("#viewEmployeeModal").modal("show");
                });
                } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: message,
                });
                }
            },
            });
        }
        });
    });

    // REMOVE REFERRAL ROW ON VIEW EMPLOYEE MODAL
    $(document).on("click", ".deleteReferral", function () {
        var empReferralID = $(this).data("id");
        var viewID = $("#viewID").val();
        Swal.fire({
            icon: "question",
            title: "Delete Referral",
            text: "Are you sure you want to delete this referee?",
            showCancelButton: true,
            cancelButtonColor: "#6c757d",
            confirmButtonColor: "#28a745",
            confirmButtonText: "Yes",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "../backend/admin/deleteEmpAdjustment.php",
                    type: "POST",
                    data: { empReferralID: empReferralID },
                    success: function (response) {
                        const res = JSON.parse(response);
                        var message = res.em;
                        if (res.error == 0) {
                            loadEmployeeData(viewID);
                            Swal.fire({
                                icon: "success",
                                title: "Success",
                                text: message,
                                timer: 2000,
                                showConfirmButton: false,
                            }).then(() => {
                                $("#viewEmployeeModal").modal("show");
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: message,
                            });
                        }
                    },
                });
            }
        });
    });

    // ADD DATA - ALLOWANCE MODAL
    $("#allowanceForm").on("submit", function (e) {
        e.preventDefault();

        // GET FORM VALUES
        var allowanceName = $("#allowanceName option:selected").text();
        var allowanceID = $("#allowanceName").val();
        var allowanceAmount = $("#allowanceAmount").val();
        var allowanceType = $("#allowanceType option:selected").text();
        var effectivityDate = $("#effectivityDate_allowance").val();

        // VALIDATION IF THERE IS NULL / EMPTY
        if (!allowanceID || !allowanceAmount || !$("#allowanceType").val()) {
        Swal.fire({
            icon: "warning",
            title: "Required Information",
            text: "Please fill in all required fields: Name, Type, and Amount.",
        });
        } else {
        // ADD ROW TO THE TABLE
        var markup =
            "<tr data-allowance-id='" +
            allowanceID +
            "' data-amount='" +
            allowanceAmount +
            "' data-type='" +
            $("#allowanceType").val() +
            "' data-date='" +
            effectivityDate +
            "'>" +
            "<td>" +
            allowanceName +
            "</td>" +
            "<td>" +
            allowanceType +
            "</td>" +
            "<td>" +
            allowanceAmount +
            "</td>" +
            "<td><button type='button' class='btn btn-danger btn-sm removeRow'>Remove</button></td>" +
            "</tr>";

        $("#allowanceTable tbody").append(markup);

        // CLEAR FORM FIELDS
        $("#allowanceForm")[0].reset();

        // RESET THE SELECT ELEMENTS TO DEFAULT OPTIONS
        $("#allowanceName").prop("selectedIndex", 0);
        $("#allowanceType").prop("selectedIndex", 0);
        }
    });

    // ADD DATA - REIMBURSEMENT MODAL
    $("#reimbursementForm").on("submit", function (e) {
        e.preventDefault();

        // GET FORM VALUES
        var reimbursementName = $("#reimbursementName option:selected").text();
        var reimbursementID = $("#reimbursementName").val();
        var reimbursementAmount = $("#reimbursementAmount").val();
        var reimbursementType = $("#reimbursementType option:selected").text();
        var reimbursement_oncePayrollCycleID = $(
        "#reimbursement_oncePayrollCycleID option:selected"
        ).val();

        // VALIDATION IF THERE IS NULL / EMPTY
        if (
        !reimbursementID ||
        !reimbursementAmount ||
        !$("#reimbursementType").val()
        ) {
        Swal.fire({
            icon: "warning",
            title: "Required Information",
            text: "Please fill in all required fields: Name, Type, and Amount.",
        });
        } else {
        // ADD ROW TO THE TABLE
        var markup =
            "<tr data-reimbursement-id='" +
            reimbursementID +
            "' data-amount='" +
            reimbursementAmount +
            "' data-type='" +
            $("#reimbursementType").val() +
            "' data-cycle='" +
            $("#reimbursement_oncePayrollCycleID").val() +
            "'>" +
            "<td>" +
            reimbursementName +
            "</td>" +
            "<td>" +
            reimbursementType +
            "</td>" +
            "<td>" +
            reimbursementAmount +
            "</td>" +
            "<td><button type='button' class='btn btn-danger btn-sm removeRow'>Remove</button></td>" +
            "</tr>";

        $("#reimbursementTable tbody").append(markup);

        // CLEAR FORM FIELDS
        $("#reimbursementForm")[0].reset();

        // RESET THE SELECT ELEMENTS TO DEFAULT OPTIONS
        $("#reimbursementName").prop("selectedIndex", 0);
        $("#reimbursementType").prop("selectedIndex", 0);
        }
    });

    // ADD DATA - DEDUCTION MODAL
    $("#deductionForm").on("submit", function (e) {
        e.preventDefault();

        // GET FORM VALUES
        var deductionName = $("#deductionName option:selected").text();
        var deductionID = $("#deductionName").val();
        var deductionAmount = $("#deductionAmount").val();
        var deductionType = $("#deductionType option:selected").text();
        var deduction_oncePayrollCycleID = $(
        "#deduction_oncePayrollCycleID option:selected"
        ).val();

        // VALIDATION IF THERE IS NULL / EMPTY
        if (!deductionID || !deductionAmount || !$("#deductionType").val()) {
        Swal.fire({
            icon: "warning",
            title: "Required Information",
            text: "Please fill in all required fields: Name, Type, and Amount.",
        });
        }

        // ADD ROW TO THE TABLE
        var markup =
        "<tr data-deduction-id='" +
        deductionID +
        "' data-amount='" +
        deductionAmount +
        "' data-type='" +
        $("#deductionType").val() +
        "' data-cycle='" +
        $("#deduction_oncePayrollCycleID").val() +
        "'>" +
        "<td>" +
        deductionName +
        "</td>" +
        "<td>" +
        deductionType +
        "</td>" +
        "<td>" +
        deductionAmount +
        "</td>" +
        "<td><button type='button' class='btn btn-danger btn-sm removeRow'>Remove</button></td>" +
        "</tr>";

        $("#deductionTable tbody").append(markup);

        // CLEAR FORM FIELDS
        $("#deductionForm")[0].reset();

        // RESET THE SELECT ELEMENTS TO DEFAULT OPTIONS
        $("#deductionName").prop("selectedIndex", 0);
        $("#deductionType").prop("selectedIndex", 0);
    });

    // ADD DATA - ADJUSTMENT MODAL
    $("#adjustmentForm").on("submit", function (e) {
        e.preventDefault();

        // GET FORM VALUES
        var adjustmentName = $("#adjustmentName option:selected").text();
        var adjustmentID = $("#adjustmentName").val();
        var adjustmentAmount = $("#adjustmentAmount").val();
        var adjustmentType = $("#adjustmentType option:selected").text();
        var adjustment_oncePayrollCycleID = $(
        "#adjustment_oncePayrollCycleID option:selected"
        ).val();

        // VALIDATION IF THERE IS NULL / EMPTY
        if (!adjustmentID || !adjustmentAmount || !$("#adjustmentType").val()) {
        Swal.fire({
            icon: "warning",
            title: "Required Information",
            text: "Please fill in all required fields: Name, Type, and Amount.",
        });
        }

        // ADD ROW TO THE TABLE
        var markup =
            "<tr data-adjustment-id='" +
            adjustmentID +
            "' data-amount='" +
            adjustmentAmount +
            "' data-type='" +
            $("#adjustmentType").val() +
            "' data-cycle='" +
            $("#adjustment_oncePayrollCycleID").val() +
            "'>" +
            "<td>" +
            adjustmentName +
            "</td>" +
            "<td>" +
            adjustmentType +
            "</td>" +
            "<td>" +
            adjustmentAmount +
            "</td>" +
            "<td><button type='button' class='btn btn-danger btn-sm removeRow'>Remove</button></td>" +
            "</tr>";

        $("#adjustmentTable tbody").append(markup);

        // CLEAR FORM FIELDS
        $("#adjustmentForm")[0].reset();

        // RESET THE SELECT ELEMENTS TO DEFAULT OPTIONS
        $("#adjustmentName").prop("selectedIndex", 0);
        $("#adjustmentType").prop("selectedIndex", 0);
    });

    // HANDLE REMOVING OF ROWS ON THE TABLE - ALLOWANCES
    $(document).on("click", ".removeRow", function () {
        $(this).closest("tr").remove();
    });

    // HANDLE SAVING DATA ON THE DATABASE - ALLOWANCES
    $(".allowanceSave").on("click", function () {
        var allowances = [];
        var viewID = $("#viewID").val();

        $("#allowanceTable tbody tr").each(function () {
        var allowanceID = $(this).data("allowance-id");
        var amount = $(this).data("amount");
        var type = $(this).data("type");
        var date = $(this).data("date");

        allowances.push({
            id: viewID,
            allowanceID: allowanceID,
            amount: amount,
            type: type,
            date: date,
        });
        });

        // SEND THE DATA TO HE SERVER VIA AJAX
        $.ajax({
        url: "../backend/admin/saveEmpAdjustments.php",
        method: "POST",
        data: { allowances: JSON.stringify(allowances) }, // Ensure this is JSON string
        success: function (response) {
            const data = JSON.parse(response);
            var message = data.em;
            if (data.error == 0) {
            var id = data.id;
            loadEmployeeData(id);
            Swal.fire({
                icon: "success",
                title: "Success",
                text: message,
                timer: 2000,
                showConfirmButton: false,
            }).then(() => {
                $("#allowanceModal").modal("hide");
                $("#viewEmployeeModal").modal("show");
            });
            } else {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: message,
            });
            }
        },
        error: function () {
            alert("An error occurred while saving the allowances.");
        },
        });
    });

    // HANDLE SAVING DATA ON THE DATABASE - REIMBURSEMENTS
    $(".reimbursementSave").on("click", function () {
        var reimbursements = [];
        var viewID = $("#viewID").val();

        $("#reimbursementTable tbody tr").each(function () {
        var reimbursementID = $(this).data("reimbursement-id");
        var amount = $(this).data("amount");
        var type = $(this).data("type");
        var payrollCycleID = $(this).data("cycle");

        reimbursements.push({
            id: viewID,
            reimbursementID: reimbursementID,
            amount: amount,
            type: type,
            payrollCycleID: payrollCycleID,
        });
        });

        // SEND THE DATA TO HE SERVER VIA AJAX
        $.ajax({
        url: "../backend/admin/saveEmpAdjustments.php",
        method: "POST",
        data: { reimbursements: JSON.stringify(reimbursements) }, // Ensure this is JSON string
        success: function (response) {
            const data = JSON.parse(response);
            var message = data.em;
            if (data.error == 0) {
            var id = data.id;
            loadEmployeeData(id);
            Swal.fire({
                icon: "success",
                title: "Success",
                text: message,
                timer: 2000,
                showConfirmButton: false,
            }).then(() => {
                $("#reimbursementModal").modal("hide");
                $("#viewEmployeeModal").modal("show");
            });
            } else {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: message,
            });
            }
        },
        error: function () {
            alert("An error occurred while saving the reimbursements.");
        },
        });
    });

    // HANDLE SAVING DATA ON THE DATABASE - DEDUCTIONS
    $(".deductionSave").on("click", function () {
        var deductions = [];
        var viewID = $("#viewID").val();

        $("#deductionTable tbody tr").each(function () {
        var deductionID = $(this).data("deduction-id");
        var amount = $(this).data("amount");
        var type = $(this).data("type");
        var payrollCycleID = $(this).data("cycle");

        deductions.push({
            id: viewID,
            deductionID: deductionID,
            amount: amount,
            type: type,
            payrollCycleID: payrollCycleID,
        });
        });

        // SEND THE DATA TO HE SERVER VIA AJAX
        $.ajax({
        url: "../backend/admin/saveEmpAdjustments.php",
        method: "POST",
        data: { deductions: JSON.stringify(deductions) }, // Ensure this is JSON string
        success: function (response) {
            const data = JSON.parse(response);
            var message = data.em;
            if (data.error == 0) {
            var id = data.id;
            loadEmployeeData(id);
            Swal.fire({
                icon: "success",
                title: "Success",
                text: message,
                timer: 2000,
                showConfirmButton: false,
            }).then(() => {
                $("#deductionModal").modal("hide");
                $("#viewEmployeeModal").modal("show");
            });
            } else {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: message,
            });
            }
        },
        error: function () {
            alert("An error occurred while saving the allowances.");
        },
        });
    });

    // HANDLE SAVING DATA ON THE DATABASE - ADJUSTMENTS
    $(".adjustmentSave").on("click", function () {
        var adjustments = [];
        var viewID = $("#viewID").val();

        $("#adjustmentTable tbody tr").each(function () {
        var adjustmentID = $(this).data("adjustment-id");
        var amount = $(this).data("amount");
        var type = $(this).data("type");
        var payrollCycleID = $(this).data("cycle");

        adjustments.push({
            id: viewID,
            adjustmentID: adjustmentID,
            amount: amount,
            type: type,
            payrollCycleID: payrollCycleID,
        });
        });

        // SEND THE DATA TO THE SERVER VIA AJAX
        $.ajax({
        url: "../backend/admin/saveEmpAdjustments.php",
        method: "POST",
        data: { adjustments: JSON.stringify(adjustments) }, // Ensure this is JSON string
        success: function (response) {
            const data = JSON.parse(response);
            var message = data.em;
            if (data.error == 0) {
            var id = data.id;
            loadEmployeeData(id);
            Swal.fire({
                icon: "success",
                title: "Success",
                text: message,
                timer: 2000,
                showConfirmButton: false,
            }).then(() => {
                $("#adjustmentModal").modal("hide");
                $("#viewEmployeeModal").modal("show");
            });
            } else {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: message,
            });
            }
        },
        error: function () {
            alert("An error occurred while saving the adjustments.");
        },
        });
    });

    // REFERRAL SECTION - SEARCH EMPLOYEES
    let employeeTypingTimer; // OUTSIDE THE EVENT
    const debounceDelay = 400; // ms

    $("#referral_employeeID").on("input", function () {
        clearTimeout(employeeTypingTimer);

        let employeeID = $(this).val().trim();

        if (employeeID === "") {
        $("#referral_employeeName").val("");
        $("#referral_dateHired").val("");
        $("#referral_employmentStatus").val("");
        return;
        }

        employeeTypingTimer = setTimeout(function () {
        $.ajax({
            type: "GET",
            url: "../backend/admin/fetchEmployees.php",
            data: { employeeID: employeeID },
            success: function (response) {
            var res = jQuery.parseJSON(response);

            if (res.status == 200) {
                $("#referral_employeeName").val(
                res.data.firstName + " " + res.data.lastName
                );
                $("#referral_dateHired").val(formatDate(res.data.dateHired));
                $("#referral_employmentStatus").val(res.data.employmentStatus);
                $("#referee_empID").val(res.data.id);
                $("#referrer_empID").val(referrer_empID);

                referee_empID = res.data.id;
            } else {
                $("#referral_employeeName").val("");
                $("#referral_dateHired").val("");
                $("#referral_employmentStatus").val("");
                $("#referee_empID").val("");
                $("#referrer_empID").val("");
            }
            },
        });
        }, debounceDelay);
    });

    // ADD REFERRAL FORM
    $("#referralForm").submit(function (e) {
        e.preventDefault();

        var referee_empID = $("#referee_empID").val();
        var action = "referral";

        if (referee_empID == "" || referrer_empID == "") {
        Swal.fire({
            icon: "warning",
            title: "Required Information",
            text: "Please fill up all the required Information",
        });
        } else {
        Swal.fire({
            icon: "question",
            title: "Referral Form",
            text: "Are you sure you want to add this referee?",
            showCancelButton: true,
            cancelButtonColor: "#6c757d",
            confirmButtonColor: "#28a745",
            confirmButtonText: "Yes",
        }).then((result) => {
            if (result.isConfirmed) {
            $.ajax({
                type: "POST",
                url: "../backend/admin/employeeAction.php",
                data: {
                referee_empID: referee_empID,
                action: action,
                referrer_empID: referrer_empID,
                },
                success: function (res) {
                const data = JSON.parse(res);
                var message = data.em;
                if (data.error == 0) {
                    loadEmployeeData(referrer_empID);
                    Swal.fire({
                    icon: "success",
                    title: "Success",
                    text: message,
                    timer: 2000,
                    showConfirmButton: false,
                    }).then(() => {
                    // Refresh the View Employee Modal with new added data
                    $("#referralModal").modal("hide");
                    $("#viewEmployeeModal").modal("show");
                    });
                } else {
                    Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: message,
                    });
                }
                },
            });
            }
        });
        }
    });

    // IMPORT BULK EMPLOYEE DATA 
    $("#importBulkEmployeeForm").on("submit", function (e) {
        e.preventDefault();

        var bulkEmployeeForm = new FormData(this);
        var userPassword = $("#userPassword").val();
        var userRetypePassword = $("#userRetypePassword").val();
        var csvFile = $("#csvFile")[0].files[0];

        if (userPassword == "" || userRetypePassword == "") {
            Swal.fire({
                icon: 'warning',
                title: 'Required Information', 
                text: 'Please provide both password and retype password',
            })
        }
        else if (userPassword !== userRetypePassword) {
            Swal.fire({
                icon: 'warning',
                title: 'Password Mismatch', 
                text: 'Password and retype password do not match',
            })
        }
        else {
            Swal.fire({
                icon: 'question',
                title: 'Import Bulk Employee Data',
                text: 'Are you sure you want to import this csv file of employee data?',
                showCancelButton: true,
                cancelButtonColor: '#6c757d',
                confirmButtonColor: '#28a745',
                confirmButtonText: 'Yes',
            }).then(async (result) => {
                bulkEmployeeForm.append("userPassword", userPassword);
                bulkEmployeeForm.append("userRetypePassword", userRetypePassword);
                bulkEmployeeForm.append("csvFile", csvFile);

                if (result.isConfirmed) {

                    // GET LOCATION (getLocation() returns { lat, lng, acc })
                    let loc;
                    try {
                        loc = await getLocation();
                    } catch (err) {
                        hideUpdateEmployeeSpinner();
                        Swal.fire({
                            icon: "warning",
                            ttile: "Location required",
                            text: "Please allow location access to update employee information.",
                        });
                        return
                    }

                    bulkEmployeeForm.append("latitude", loc.lat);
                    bulkEmployeeForm.append("longitude", loc.lng);
                    bulkEmployeeForm.append("accuracy", loc.acc);

                    $.ajax({
                        url: "../backend/admin/processExcelUpload.php",
                        method: "POST",
                        data: bulkEmployeeForm,
                        contentType: false,
                        processData: false,
                        dataType: "json",
                        success: function (data) {
                            var message = data.em;
                            if (data.error == 0) {
                                Swal.fire({
                                    icon: "success",
                                    title: "Success",
                                    text: message,
                                    timer: 2000,
                                    showConfirmButton: false,
                                }).then(() => {
                                    window.location.reload();
                                })
                            } else {
                                let errorHtml = `<p>${data.em}</p>`;
                                if (data.errorSummary && data.errorSummary.length > 0) {
                                    errorHtml += `<div style="text-align:left; max-height:250px; overflow-y:auto;">`;
                                    errorHtml += `<ul style="padding-left:18px;">`;
                                    data.errorSummary.forEach(function (group) {
                                        errorHtml += `<li><strong>${group.reason}</strong> — ${group.count} row(s): 
                                                    <em>${group.rows.join(', ')}</em></li>`;
                                    });
                                    errorHtml += `</ul></div>`;
                                }

                                if (data.status === "Failed") {
                                    Swal.fire({
                                        icon: "error",
                                        title: data.status,
                                        html: errorHtml,
                                        confirmButtonText: "OK"
                                    }).then(() => {
                                        window.location.reload();
                                    });
                                }
                                else {
                                    Swal.fire({
                                        icon: "warning",
                                        title: data.status,
                                        html: errorHtml,
                                        confirmButtonText: "OK"
                                    }).then(() => {
                                        window.location.reload();
                                    });
                                }

                                
                            }
                        },
                    });
                }
            })
        }
    });
});