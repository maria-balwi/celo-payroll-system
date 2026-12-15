function formatDate(dateStr) {
    if (!dateStr) return '';

    var dateObj = new Date(dateStr);

    return dateObj.toLocaleDateString("en-US", {
        month: "short",
        day: "2-digit",
        year: "numeric"
    });
}

function formatNumberWithCommas(number) {
    number = parseFloat(number);
    if (isNaN(number)) return "0.00";
    return number.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

$(document).ready(function() {

    // DISABLE DEFAULT SORTING
    $('#pendingAttendanceTable').DataTable({
        order: [] 
    });
    $('#approvedAttendanceTable').DataTable({
        order: [] 
    });
    $('#disapprovedAttendanceTable').DataTable({
        order: [] 
    });
    $('#pendingLeavesTable').DataTable({
        order: [] 
    });
    $('#approvedLeavesTable').DataTable({
        order: [] 
    });
    $('#disapprovedLeavesTable').DataTable({
        order: [] 
    });
    $('#pendingOvertimeTable').DataTable({
        order: [] 
    });
    $('#approvedOvertimeTable').DataTable({
        order: [] 
    });
    $('#disapprovedOvertimeTable').DataTable({
        order: [] 
    });

    // HIDE ALL SECTIONS INITIALLY 
    $('.attendanceSection').hide();
    $('.dateFiledSection').hide();
    $('.employeeSection').hide();
    $('.leaveSection').hide();
    $('.overtimeSection').hide();
    $('.remarksSection').hide();

    $('#dataType').change(function() {
        if ($(this).val() == 1) {
            $('.attendanceSection').show();
            $('.dateFiledSection').show();
            $('.employeeSection').show();
            $('.leaveSection').hide();
            $('.overtimeSection').hide();
            $('.reasonSection').show();
        }
        else if ($(this).val() == 2) {
            $('.leaveSection').show();
            $('.dateFiledSection').show();
            $('.employeeSection').show();
            $('.attendanceSection').hide();
            $('.overtimeSection').hide();
            $('.reasonSection').show();
        }
        else {
            $('.overtimeSection').show();
            $('.dateFiledSection').show();
            $('.employeeSection').show();
            $('.attendanceSection').hide();
            $('.leaveSection').hide();
            $('.reasonSection').show();
        }
    });

    $("#viewWithAttachmentRow").hide();
    $("#viewWithoutAttachmentRow").hide();

    $('#employeeID').inputmask('999-999', {
        placeholder: 'XXX-XXX'
    });

    // REFERRAL SECTION - SEARCH EMPLOYEES
    let employeeTypingTimer; // OUTSIDE THE EVENT
    const debounceDelay = 400; // ms

    $("#employeeID").on("input", function() {
        clearTimeout(employeeTypingTimer);

        let employeeID = $(this).val().trim();

        if (employeeID === "") {
            $("#employeeName").val("");
            $("#currentSalary").val("");
            return;
        }

        employeeTypingTimer = setTimeout(function() {
            $.ajax({
                type: "GET",
                url: "../backend/admin/fetchEmployees.php",
                data: { employeeID: employeeID },
                success: function (response) {
                    var res = jQuery.parseJSON(response);

                    if (res.status == 200) {
                        $("#employeeName").val(res.data.firstName + " " + res.data.lastName);
                        $("#currentSalary").val(formatNumberWithCommas(res.data.basicPay));
                        $("#empID").val(res.data.id);
                    } else {
                        $("#employeeName").val("");
                        $("#currentSalary").val("");
                        $("#empID").val("");
                    }
                },
            });
        }, debounceDelay);
    });

    $('#approveDispute').hide();
    $('#disapproveDispute').hide();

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
    
    // ADD DATA
    $("#fileDisputeForm").submit(function (e) {
        e.preventDefault();

        let fileDispute = new FormData(this);
        var dataType = $("#dataType").val(); 
        var empID = $("#empID").val();
        var action = "fileDispute";

        var attendanceDate_timeIn = $("#attendanceDate_timeIn").val();
        var attendanceTime_timeIn = $("#attendanceTime_timeIn").val();
        var attendanceDate_timeOut = $("#attendanceDate_timeOut").val();
        var attendanceTime_timeOut = $("#attendanceTime_timeOut").val();
        var logTypeID_timeIn = $("#attendanceLogType_timeIn").val();
        var logTypeID_timeOut = $("#attendanceLogType_timeOut").val();

        var leaveType = $("#leaveType").val();
        var leaveStartDate = $("#leaveStartDate").val();
        var leaveEndDate = $("#leaveEndDate").val();
        var withAttachment = $("#withAttachment").val();
        var withoutAttachment = $("#withoutAttachment").val();

        var overtimeOTDate = $("#overtimeOTDate").val();
        var otType = $("#otType").val();
        var overtimeFromTime = $("#overtimeFromTime").val();
        var overtimeToTime = $("#overtimeToTime").val();

        var remarks = $("#remarks").val();

        if (dataType == '') {
            if (dataType == 1 && empID && (attendanceDate_timeIn == '' || attendanceTime_timeIn == '' || logTypeID_timeIn == '' || attendanceDate_timeOut == '' || attendanceTime_timeOut == '' || logTypeID_timeOut == '' || remarks == '')) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Required Information',
                    text: 'Please fill up all the required Information',
                })
            }
            else if (dataType == 2 && empID && (leaveType == '' || leaveStartDate == '' || leaveEndDate == '' || withAttachment == '' || withoutAttachment == '' || remarks == '')) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Required Information',
                    text: 'Please fill up all the required Information',
                })
            }
            else if (dataType == 3 && empID && (overtimeOTDate == '' || otType == '' || overtimeFromTime == '' || overtimeToTime == '' || remarks == '')) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Required Information',
                    text: 'Please fill up all the required Information',
                })
            }
        } else {
            Swal.fire({
                icon: 'question',
                title: 'Add Data',
                text: 'Are you sure you want to file this dispute?',
                showCancelButton: true,
                cancelButtonColor: '#6c757d',
                confirmButtonColor: '#28a745',
                confirmButtonText: 'Yes',
            }).then(async (result) => {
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

                fileDispute.append('latitude', loc.lat);
                fileDispute.append('longitude', loc.lng);
                fileDispute.append('accuracy', loc.acc);

                if (result.isConfirmed) {
                    fileDispute.append('dataType', dataType);
                    fileDispute.append('empID', empID);
                    fileDispute.append('remarks', remarks);
                    fileDispute.append('action', action);

                    fileDispute.append('attendanceDate_timeIn', attendanceDate_timeIn);
                    fileDispute.append('attendanceTime_timeIn', attendanceTime_timeIn);
                    fileDispute.append('logTypeID_timeIn', logTypeID_timeIn);
                    fileDispute.append('attendanceDate_timeOut', attendanceDate_timeOut);
                    fileDispute.append('attendanceTime_timeOut', attendanceTime_timeOut);
                    fileDispute.append('logTypeID_timeOut', logTypeID_timeOut);

                    fileDispute.append('leaveType', leaveType);
                    fileDispute.append('leaveStartDate', leaveStartDate);
                    fileDispute.append('leaveEndDate', leaveEndDate);
                    fileDispute.append('withAttachment', withAttachment);
                    fileDispute.append('withoutAttachment', withoutAttachment);

                    fileDispute.append('overtimeOTDate', overtimeOTDate);
                    fileDispute.append('otType', otType);
                    fileDispute.append('overtimeFromTime', overtimeFromTime);
                    fileDispute.append('overtimeToTime', overtimeToTime);

                    $.ajax({
                        type: "POST",
                        url: "../backend/admin/disputeAction.php",
                        data: fileDispute,
                        contentType: false,
                        processData: false,
                        success: function (res) {
                            const data = JSON.parse(res);
                            var message = data.em;
                            if (data.error == 0) {
                                var id = data.id;
                                if (dataType == 1) {
                                    loadAttendanceDispute(id);
                                }
                                else if (dataType == 2) {
                                    loadLeaveDispute(id);
                                }
                                else if (dataType == 3) {
                                    loadOvertimeDispute(id);
                                }
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: message,
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    $('#fileDisputeModal').modal('hide');
                                    $('#viewModal').modal('show');
                                    
                                })
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: message
                                }) 
                            }
                        }
                    });
                }
            });
        }
    });

    // VIEW ATTENDANCE DISPUTE
    var array = [];
    $(document).on('click', '.attendanceView', function() {
        var dispute_id = $(this).data('id');
        array.push(dispute_id);
        var id_dispute = array[array.length - 1];

        // VIEW ATTENDANCE DISPUTE
        $.ajax({
            type: "GET",
            url: "../backend/admin/disputeModal.php?dispute_id=" + id_dispute,
            success: function(response) {
                var res = jQuery.parseJSON(response);
                var userDept = $('#userDept').val();

                $('.attendanceSection').show();
                $('.dateFiledSection').show();
                $('.employeeSection').show();
                $('.leaveSection').hide();
                $('.overtimeSection').hide();
                $('.reasonSection').show();

                if (res.status == 404) {
                    alert(res.message);
                } 
                else if (res.status == 200 && (res.data.status == "Approved" || res.data.status == "Disapproved")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Attendance");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewStatus').val(res.data.status);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewAttendanceDate_timeIn').val(res.data.attendanceDate_timeIn);
                    $('#viewAttendanceTime_timeIn').val(res.data.attendanceTime_timeIn);
                    $('#viewAttendanceLogType_timeIn').val(res.data.logTypeID_timeIn == 1 ? 'Time In' : 'Late');
                    $('#viewAttendanceDate_timeOut').val(res.data.attendanceDate_timeOut);
                    $('#viewAttendanceTime_timeOut').val(res.data.attendanceTime_timeOut);
                    $('#viewAttendanceLogType_timeOut').val(res.data.logTypeID_timeOut == 3 ? 'Undertime' : 'Time Out');
                    $('#viewReason').val(res.data.reason);
                    $('#viewRemarks').val(res.data.remarks);

                    $('#approveDispute').hide();
                    $('#disapproveDispute').hide();
                    $('.remarksSection').show();

                    $("#viewModal").modal("show");
                }
                else if (res.status == 200 && (userDept == 3 && res.data.status == "Pending")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Attendance");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewStatus').val(res.data.status);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewAttendanceDate_timeIn').val(res.data.attendanceDate_timeIn);
                    $('#viewAttendanceTime_timeIn').val(res.data.attendanceTime_timeIn);
                    $('#viewAttendanceLogType_timeIn').val(res.data.logTypeID_timeIn == 1 ? 'Time In' : 'Late');
                    $('#viewAttendanceDate_timeOut').val(res.data.attendanceDate_timeOut);
                    $('#viewAttendanceTime_timeOut').val(res.data.attendanceTime_timeOut);
                    $('#viewAttendanceLogType_timeOut').val(res.data.logTypeID_timeOut == 3 ? 'Undertime' : 'Time Out');
                    $('#viewReason').val(res.data.reason);
                    
                    $('#approveDispute').show();
                    $('#disapproveDispute').show();

                    $("#viewModal").modal("show");
                }
                else if (res.status == 200 && (userDept == 5 && res.data.status == "Pending")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Attendance");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewStatus').val(res.data.status);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewAttendanceDate_timeIn').val(res.data.attendanceDate_timeIn);
                    $('#viewAttendanceTime_timeIn').val(res.data.attendanceTime_timeIn);
                    $('#viewAttendanceLogType_timeIn').val(res.data.logTypeID_timeIn == 1 ? 'Time In' : 'Late');
                    $('#viewAttendanceDate_timeOut').val(res.data.attendanceDate_timeOut);
                    $('#viewAttendanceTime_timeOut').val(res.data.attendanceTime_timeOut);
                    $('#viewAttendanceLogType_timeOut').val(res.data.logTypeID_timeOut == 3 ? 'Undertime' : 'Time Out');
                    $('#viewReason').val(res.data.reason);
                    
                    $('#approveDispute').show();
                    $('#disapproveDispute').show();

                    $("#viewModal").modal("show");
                }
            }
        });

        const remarkOptions = {
            valid: 'Valid timestamp',
            system_error: 'System error',
            manual_entry: 'Manual entry approved'
        };

        // APPROVE ATTENDANCE DISPUTE
        $(document).on('click', '.approveDispute', function() {
            var id_dispute = array[array.length - 1];

            $.ajax({
                type: "GET",
                url: "../backend/admin/disputeModal.php?dispute_id=" + id_dispute,
                success: function(response) {

                    var res = jQuery.parseJSON(response);
                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {

                        Swal.fire({
                            icon: 'question',
                            title: 'Approve Attendance Dispute',
                            text: 'Are you sure you want to approve this attendance dispute?',
                            input: 'select',
                            inputOptions: remarkOptions,
                            inputPlaceholder: 'Select a remark',
                            inputValidator: (value) => {
                                if (!value) return 'Please select an option';
                            }, 
                            showCancelButton: true,
                            confirmButtonColor: '#28a745',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Yes',
                            cancelButtonText: 'Cancel',
                        }).then(async (result) => {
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

                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "../backend/admin/disputeAction.php",
                                    type: 'POST',
                                    data: {
                                        id_dispute: id_dispute,
                                        type: 'attendance',
                                        action: 'approve',
                                        remark: remarkOptions[result.value], 
                                        latitude: loc.lat,
                                        longitude: loc.lng,
                                        accuracy: loc.acc
                                    },
                                    cache: false,
                                    success: function(data) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Success',
                                            text: 'Attendance dispute has been approved!',
                                            timer: 2000,
                                            showConfirmButton: false,
                                        }).then(() => {
                                            loadAttendanceDispute(id_dispute);
                                            $("#viewModal").modal("show");
                                        })
                                    }
                                })
                            }
                        })
                    }
                }
            });
        })

        // DISAPPROVE ATTENDANCE DISPUTE
        $(document).on('click', '.disapproveDispute', function() {
            var id_dispute = array[array.length - 1];

            $.ajax({
                type: "GET",
                url: "../backend/admin/disputeModal.php?dispute_id=" + id_dispute,
                success: function(response) {

                    var res = jQuery.parseJSON(response);
                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {

                        Swal.fire({
                            icon: 'question',
                            title: 'Disapprove Attendance Dispute',
                            text: 'Are you sure you want to disapprove this attendance dispute?',
                            showCancelButton: true,
                            cancelButtonColor: '#6c757d',
                            confirmButtonColor: '#28a745',
                            confirmButtonText: 'Yes',

                        }).then(async (result) => {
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

                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "../backend/admin/disputeAction.php",
                                    type: 'POST',
                                    data: {
                                        id_dispute: id_dispute,
                                        type: 'attendance',
                                        action: 'disapprove', 
                                        latitude: loc.lat,
                                        longitude: loc.lng,
                                        accuracy: loc.acc
                                    },
                                    cache: false,
                                    success: function(data) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Success',
                                            text: 'Attendance Dispute has been disapproved!',
                                            timer: 2000,
                                            showConfirmButton: false,
                                        }).then(() => {
                                            loadAttendanceDispute(id_dispute);
                                            $("#viewModal").modal("show");
                                        })
                                    }
                                })
                            }
                        })
                    }
                }
            });
        })
    });

    // VIEW LEAVE DISPUTE
    var array = [];
    $(document).on('click', '.leaveView', function() {
        var dispute_id = $(this).data('id');
        array.push(dispute_id);
        var id_dispute = array[array.length - 1];

        // VIEW LEAVE DISPUTE
        $.ajax({
            type: "GET",
            url: "../backend/admin/disputeModal.php?dispute_id=" + id_dispute,
            success: function(response) {
                var res = jQuery.parseJSON(response);
                var userDept = $('#userDept').val();

                $('.leaveSection').show();
                $('.dateFiledSection').show();
                $('.employeeSection').show();
                $('.attendanceSection').hide();
                $('.overtimeSection').hide();
                $('.reasonSection').show();

                if (res.status == 404) {
                    alert(res.message);
                } 
                else if (res.status == 200 && (res.data.status == "Approved" || res.data.status == "Disapproved")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Leave");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewLeaveType').val(res.data.leaveType);
                    $('#viewLeaveStartDate').val(res.data.startDate);
                    $('#viewLeaveEndDate').val(res.data.endDate);
                    $('#viewReason').val(res.data.reason);
                    $('#viewStatus').val(res.data.status);
                    $('#viewRemarks').val(res.data.remarks);
                    
                    $('#approveDispute').hide();
                    $('#disapproveDispute').hide();
                    $('.remarksSection').show();

                    if (res.data.attachment == 1) {
                        $("#viewWithAttachmentRow").show();
                        $("#viewWithoutAttachmentRow").hide();
                    } else if (res.data.attachment == 0) {
                        $("#viewWithAttachment").hide();
                        $("#viewWithoutAttachment").show();
                    } else {
                        $("#viewWithAttachment").hide();
                        $("#viewWithoutAttachment").hide();
                    }
                    $("#viewModal").modal("show");
                }
                else if (res.status == 200 && (userDept == 3 && res.data.status == "Pending")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Leave");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewStatus').val(res.data.status);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewLeaveType').val(res.data.leaveType);
                    $('#viewLeaveStartDate').val(res.data.startDate);
                    $('#viewLeaveEndDate').val(res.data.endDate);
                    $('#viewReason').val(res.data.reason);

                    $('#approveDispute').show();
                    $('#disapproveDispute').show();
                    
                    if (res.data.attachment == 1) {
                        $("#viewWithAttachmentRow").show();
                        $("#viewWithoutAttachmentRow").hide();
                    } else if (res.data.attachment == 0) {
                        $("#viewWithAttachmentRow").hide();
                        $("#viewWithoutAttachmentRow").show();
                    } else {
                        $("#viewWithAttachmentRow").hide();
                        $("#viewWithoutAttachmentRow").hide();
                    }
                    $("#viewModal").modal("show");
                }
                else if (res.status == 200 && (userDept == 5 && res.data.status == "Pending")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Leave");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewStatus').val(res.data.status);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewLeaveType').val(res.data.leaveType);
                    $('#viewLeaveStartDate').val(res.data.startDate);
                    $('#viewLeaveEndDate').val(res.data.endDate);
                    $('#viewReason').val(res.data.reason);

                    $('#approveDispute').show();
                    $('#disapproveDispute').show();
                    
                    if (res.data.attachment == 1) {
                        $("#viewWithAttachmentRow").show();
                        $("#viewWithoutAttachmentRow").hide();
                    } else if (res.data.attachment == 0) {
                        $("#viewWithAttachment").hide();
                        $("#viewWithoutAttachment").show();
                    } else {
                        $("#viewWithAttachment").hide();
                        $("#viewWithoutAttachment").hide();
                    }
                    $("#viewModal").modal("show");
                }
            }
        });

        // APPROVE LEAVE DISPUTE
        $(document).on('click', '.approveDispute', function() {
            var id_dispute = array[array.length - 1];

            $.ajax({
                type: "GET",
                url: "../backend/admin/disputeModal.php?dispute_id=" + id_dispute,
                success: function(response) {

                    var res = jQuery.parseJSON(response);
                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {

                        Swal.fire({
                            icon: 'question',
                            title: 'Approve Attendance Dispute',
                            text: 'Are you sure you want to approve this attendance dispute?',
                            showDenyButton: true,
                            showCancelButton: true,

                            confirmButtonColor: '#28a745',
                            denyButtonColor: '#d4ba24',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Yes - Paid Leave',
                            denyButtonText: 'Yes - Unpaid Leave',
                            cancelButtonText: 'Cancel',

                        }).then(async (result) => {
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

                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "../backend/admin/disputeAction.php",
                                    type: 'POST',
                                    data: {
                                        id_dispute: id_dispute,
                                        type: 'leave',
                                        action: 'approve', 
                                        isPaid: 1, 
                                        latitude: loc.lat,
                                        longitude: loc.lng,
                                        accuracy: loc.acc
                                    },
                                    cache: false,
                                    success: function(data) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Success',
                                            text: 'Leave application has been approved!',
                                            timer: 2000,
                                            showConfirmButton: false,
                                        }).then(() => {
                                            loadLeaveDispute(id_dispute);
                                            $("#viewModal").modal("show");
                                        })
                                    }
                                })
                            }
                            else if (result.isDenied) {
                                $.ajax({
                                    url: "../backend/admin/disputeAction.php",
                                    type: 'POST',
                                    data: {
                                        id_dispute: id_dispute,
                                        type: 'leave',
                                        action: 'approve',
                                        isPaid: 0,
                                        latitude: loc.lat,
                                        longitude: loc.lng,
                                        accuracy: loc.acc
                                    },
                                    cache: false,
                                    success: function(data) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Success',
                                            text: 'Leave application has been approved!',
                                            timer: 2000,
                                            showConfirmButton: false,
                                        }).then(() => {
                                            loadLeaveDispute(id_dispute);
                                            $("#viewModal").modal("show");
                                        })
                                    }
                                })
                            }
                        })
                    }
                }
            });
        })

        // DISAPPROVE LEAVE DISPUTE
        $(document).on('click', '.disapproveDispute', function() {
            var id_dispute = array[array.length - 1];

            $.ajax({
                type: "GET",
                url: "../backend/admin/disputeModal.php?dispute_id=" + id_dispute,
                success: function(response) {

                    var res = jQuery.parseJSON(response);
                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {

                        Swal.fire({
                            icon: 'question',
                            title: 'Disapprove Leave Dispute',
                            text: 'Are you sure you want to disapprove this leave dispute?',
                            showCancelButton: true,
                            cancelButtonColor: '#6c757d',
                            confirmButtonColor: '#28a745',
                            confirmButtonText: 'Yes',

                        }).then(async (result) => {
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

                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "../backend/admin/disputeAction.php",
                                    type: 'POST',
                                    data: {
                                        id_dispute: id_dispute,
                                        type: 'leave',
                                        action: 'disapprove', 
                                        latitude: loc.lat,
                                        longitude: loc.lng,
                                        accuracy: loc.acc
                                    },
                                    cache: false,
                                    success: function(data) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Success',
                                            text: 'Leave dispute has been disapproved!',
                                            timer: 2000,
                                            showConfirmButton: false,
                                        }).then(() => {
                                            loadLeaveDispute(id_dispute);
                                            $("#viewModal").modal("show");
                                        })
                                    }
                                })
                            }
                        })
                    }
                }
            });
        })
    });

    // VIEW OVERTIME DISPUTE
    var array = [];
    $(document).on('click', '.overtimeView', function() {
        var dispute_id = $(this).data('id');
        array.push(dispute_id);
        var id_dispute = array[array.length - 1];

        // VIEW OVERTIME DISPUTE
        $.ajax({
            type: "GET",
            url: "../backend/admin/disputeModal.php?dispute_id=" + id_dispute,
            success: function(response) {
                var res = jQuery.parseJSON(response);
                var userDept = $('#userDept').val();

                $('.overtimeSection').show();
                $('.dateFiledSection').show();
                $('.employeeSection').show();
                $('.attendanceSection').hide();
                $('.leaveSection').hide();
                $('.reasonSection').show();

                if (res.status == 404) {
                    alert(res.message);
                } 
                else if (res.status == 200 && (res.data.status == "Approved" || res.data.status == "Disapproved")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Overtime");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewOvertimeOTDate').val(res.data.otDate);
                    $('#viewOtType').val(res.data.otType);
                    $('#viewOvertimeFromTime').val(res.data.fromTime);
                    $('#viewOvertimeToTime').val(res.data.toTime);
                    $('#viewReason').val(res.data.reason);
                    $('#viewStatus').val(res.data.status);
                    $('#viewRemarks').val(res.data.remarks);

                    $('#approveDispute').hide();
                    $('#disapproveDispute').hide();
                    $('.remarksSection').show();

                    $("#viewModal").modal("show");
                }
                else if (res.status == 200 && (userDept == 3 && res.data.status == "Pending")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Overtime");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewStatus').val(res.data.status);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewOvertimeOTDate').val(res.data.otDate);
                    $('#viewOtType').val(res.data.otType);
                    $('#viewOvertimeFromTime').val(res.data.fromTime);
                    $('#viewOvertimeToTime').val(res.data.toTime);
                    $('#viewReason').val(res.data.reason);
                    
                    $('#approveDispute').show();
                    $('#disapproveDispute').show();

                    $("#viewModal").modal("show");
                }
                else if (res.status == 200 && (userDept == 5 && res.data.status == "Pending")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Overtime");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewStatus').val(res.data.status);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewOvertimeOTDate').val(res.data.otDate);
                    $('#viewOtType').val(res.data.otType);
                    $('#viewOvertimeFromTime').val(res.data.fromTime);
                    $('#viewOvertimeToTime').val(res.data.toTime);
                    $('#viewReason').val(res.data.reason);
                    
                    $('#approveDispute').show();
                    $('#disapproveDispute').show();

                    $("#viewModal").modal("show");
                }
            }
        });

        // APPROVE OVERTIME DISPUTE
        $(document).on('click', '.approveDispute', function() {
            var id_dispute = array[array.length - 1];

            $.ajax({
                type: "GET",
                url: "../backend/admin/disputeModal.php?dispute_id=" + id_dispute,
                success: function(response) {

                    var res = jQuery.parseJSON(response);
                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {

                        Swal.fire({
                            icon: 'question',
                            title: 'Approve Overtime Dispute',
                            text: 'Are you sure you want to approve this overtime dispute?',
                            showDenyButton: true,
                            showCancelButton: true,

                            confirmButtonColor: '#28a745',
                            denyButtonColor: '#d4ba24',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Yes - Paid Overtime',
                            denyButtonText: 'Yes - Unpaid Overtime',
                            cancelButtonText: 'Cancel',

                        }).then(async (result) => {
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

                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "../backend/admin/disputeAction.php",
                                    type: 'POST',
                                    data: {
                                        id_dispute: id_dispute,
                                        type: 'overtime',
                                        action: 'approve', 
                                        isPaid: 1,
                                        latitude: loc.lat, 
                                        longitude: loc.lng,
                                        accuracy: loc.acc
                                    },
                                    cache: false,
                                    success: function(data) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Success',
                                            text: 'Overtime dispute has been approved!',
                                            timer: 2000,
                                            showConfirmButton: false,
                                        }).then(() => {
                                            loadOvertimeDispute(id_dispute);
                                            $("#viewModal").modal("show");
                                        })
                                    }
                                })
                            }
                            else if (result.isDenied) {
                                $.ajax({
                                    url: "../backend/admin/disputeAction.php",
                                    type: 'POST',
                                    data: {
                                        id_dispute: id_dispute,
                                        type: 'overtime',
                                        action: 'approve', 
                                        isPaid: 0,
                                        latitude: loc.lat,
                                        longitude: loc.lng,
                                        accuracy: loc.acc
                                    },
                                    cache: false,
                                    success: function(data) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Success',
                                            text: 'Overtime dispute has been approved!',
                                            timer: 2000,
                                            showConfirmButton: false,
                                        }).then(() => {
                                            loadOvertimeDispute(id_dispute);
                                            $("#viewModal").modal("show");
                                        })
                                    }
                                })
                            }
                        })
                    }
                }
            });
        })

        // DISAPPROVE OVERTIME DISPUTE
        $(document).on('click', '.disapproveDispute', function() {
            var id_dispute = array[array.length - 1];

            $.ajax({
                type: "GET",
                url: "../backend/admin/disputeModal.php?dispute_id=" + id_dispute,
                success: function(response) {

                    var res = jQuery.parseJSON(response);
                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {

                        Swal.fire({
                            icon: 'question',
                            title: 'Disapprove Overtime Dispute',
                            text: 'Are you sure you want to disapprove this overtime dispute?',
                            showCancelButton: true,
                            cancelButtonColor: '#6c757d',
                            confirmButtonColor: '#28a745',
                            confirmButtonText: 'Yes',

                        }).then(async (result) => {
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

                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "../backend/admin/disputeAction.php",
                                    type: 'POST',
                                    data: {
                                        id_dispute: id_dispute,
                                        type: 'overtime',
                                        action: 'disapprove',
                                        latitude: loc.lat,
                                        longitude: loc.lng, 
                                        accuracy: loc.acc
                                    },
                                    cache: false,
                                    success: function(data) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Success',
                                            text: 'Overtime dispute has been disapproved!',
                                            timer: 2000,
                                            showConfirmButton: false,
                                        }).then(() => {
                                            loadOvertimeDispute(id_dispute);
                                            $("#viewModal").modal("show");
                                        })
                                    }
                                })
                            }
                        })
                    }
                }
            });
        })
    });

    function loadAttendanceDispute(id_dispute) {
        $.ajax({
            type: "GET",
            url: "../backend/admin/disputeModal.php?dispute_id=" + id_dispute,
            success: function(response) {
                var res = jQuery.parseJSON(response);
                var userDept = $('#userDept').val();

                $('.attendanceSection').show();
                $('.dateFiledSection').show();
                $('.employeeSection').show();
                $('.leaveSection').hide();
                $('.overtimeSection').hide();
                $('.reasonSection').show();

                if (res.status == 404) {
                    alert(res.message);
                } 
                else if (res.status == 200 && (res.data.status == "Approved" || res.data.status == "Disapproved")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Attendance");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewStatus').val(res.data.status);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewAttendanceDate_timeIn').val(res.data.attendanceDate_timeIn);
                    $('#viewAttendanceTime_timeIn').val(res.data.attendanceTime_timeIn);
                    $('#viewAttendanceLogType_timeIn').val(res.data.logTypeID_timeIn == 1 ? 'Time In' : 'Late');
                    $('#viewAttendanceDate_timeOut').val(res.data.attendanceDate_timeOut);
                    $('#viewAttendanceTime_timeOut').val(res.data.attendanceTime_timeOut);
                    $('#viewAttendanceLogType_timeOut').val(res.data.logTypeID_timeOut == 3 ? 'Undertime' : 'Time Out');
                    $('#viewReason').val(res.data.reason);
                    $('#viewRemarks').val(res.data.remarks);

                    $('#approveDispute').hide();
                    $('#disapproveDispute').hide();
                    $('.remarksSection').show();
                }
                else if (res.status == 200 && (userDept == 3 && res.data.status == "Pending")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Attendance");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewStatus').val(res.data.status);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewAttendanceDate_timeIn').val(res.data.attendanceDate_timeIn);
                    $('#viewAttendanceTime_timeIn').val(res.data.attendanceTime_timeIn);
                    $('#viewAttendanceLogType_timeIn').val(res.data.logTypeID_timeIn == 1 ? 'Time In' : 'Late');
                    $('#viewAttendanceDate_timeOut').val(res.data.attendanceDate_timeOut);
                    $('#viewAttendanceTime_timeOut').val(res.data.attendanceTime_timeOut);
                    $('#viewAttendanceLogType_timeOut').val(res.data.logTypeID_timeOut == 3 ? 'Undertime' : 'Time Out');
                    $('#viewReason').val(res.data.reason);
                    
                    $('#approveDispute').show();
                    $('#disapproveDispute').show();
                }
                else if (res.status == 200 && (userDept == 5 && res.data.status == "Pending")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Attendance");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewStatus').val(res.data.status);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewAttendanceDate_timeIn').val(res.data.attendanceDate_timeIn);
                    $('#viewAttendanceTime_timeIn').val(res.data.attendanceTime_timeIn);
                    $('#viewAttendanceLogType_timeIn').val(res.data.logTypeID_timeIn == 1 ? 'Time In' : 'Late');
                    $('#viewAttendanceDate_timeOut').val(res.data.attendanceDate_timeOut);
                    $('#viewAttendanceTime_timeOut').val(res.data.attendanceTime_timeOut);
                    $('#viewAttendanceLogType_timeOut').val(res.data.logTypeID_timeOut == 3 ? 'Undertime' : 'Time Out');
                    $('#viewReason').val(res.data.reason);
                    
                    $('#approveDispute').show();
                    $('#disapproveDispute').show();
                }
            }
        });
    }

    function loadLeaveDispute(id_dispute) {
        $.ajax({
            type: "GET",
            url: "../backend/admin/disputeModal.php?dispute_id=" + id_dispute,
            success: function(response) {
                var res = jQuery.parseJSON(response);
                var userDept = $('#userDept').val();

                $('.leaveSection').show();
                $('.dateFiledSection').show();
                $('.employeeSection').show();
                $('.attendanceSection').hide();
                $('.overtimeSection').hide();
                $('.reasonSection').show();

                if (res.status == 404) {
                    alert(res.message);
                } 
                else if (res.status == 200 && (res.data.status == "Approved" || res.data.status == "Disapproved")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Leave");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewLeaveType').val(res.data.leaveType);
                    $('#viewLeaveStartDate').val(res.data.startDate);
                    $('#viewLeaveEndDate').val(res.data.endDate);
                    $('#viewReason').val(res.data.reason);
                    $('#viewStatus').val(res.data.status);
                    $('#viewRemarks').val(res.data.remarks);
                    
                    $('#approveDispute').hide();
                    $('#disapproveDispute').hide();
                    $('.remarksSection').show();

                    if (res.data.attachment == 1) {
                        $("#viewWithAttachmentRow").show();
                        $("#viewWithoutAttachmentRow").hide();
                    } else if (res.data.attachment == 0) {
                        $("#viewWithAttachment").hide();
                        $("#viewWithoutAttachment").show();
                    } else {
                        $("#viewWithAttachment").hide();
                        $("#viewWithoutAttachment").hide();
                    }
                }
                else if (res.status == 200 && (userDept == 3 && res.data.status == "Pending")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Leave");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewStatus').val(res.data.status);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewLeaveType').val(res.data.leaveType);
                    $('#viewLeaveStartDate').val(res.data.startDate);
                    $('#viewLeaveEndDate').val(res.data.endDate);
                    $('#viewReason').val(res.data.reason);

                    $('#approveDispute').show();
                    $('#disapproveDispute').show();
                    
                    if (res.data.attachment == 1) {
                        $("#viewWithAttachmentRow").show();
                        $("#viewWithoutAttachmentRow").hide();
                    } else if (res.data.attachment == 0) {
                        $("#viewWithAttachmentRow").hide();
                        $("#viewWithoutAttachmentRow").show();
                    } else {
                        $("#viewWithAttachmentRow").hide();
                        $("#viewWithoutAttachmentRow").hide();
                    }
                }
                else if (res.status == 200 && (userDept == 5 && res.data.status == "Pending")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Leave");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewStatus').val(res.data.status);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewLeaveType').val(res.data.leaveType);
                    $('#viewLeaveStartDate').val(res.data.startDate);
                    $('#viewLeaveEndDate').val(res.data.endDate);
                    $('#viewReason').val(res.data.reason);

                    $('#approveDispute').show();
                    $('#disapproveDispute').show();
                    
                    if (res.data.attachment == 1) {
                        $("#viewWithAttachmentRow").show();
                        $("#viewWithoutAttachmentRow").hide();
                    } else if (res.data.attachment == 0) {
                        $("#viewWithAttachment").hide();
                        $("#viewWithoutAttachment").show();
                    } else {
                        $("#viewWithAttachment").hide();
                        $("#viewWithoutAttachment").hide();
                    }
                }
            }
        });
    }

    function loadOvertimeDispute(id_dispute) {
        $.ajax({
            type: "GET",
            url: "../backend/admin/disputeModal.php?dispute_id=" + id_dispute,
            success: function(response) {
                var res = jQuery.parseJSON(response);
                var userDept = $('#userDept').val();

                $('.overtimeSection').show();
                $('.dateFiledSection').show();
                $('.employeeSection').show();
                $('.attendanceSection').hide();
                $('.leaveSection').hide();
                $('.reasonSection').show();

                if (res.status == 404) {
                    alert(res.message);
                } 
                else if (res.status == 200 && (res.data.status == "Approved" || res.data.status == "Disapproved")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Overtime");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewOvertimeOTDate').val(res.data.otDate);
                    $('#viewOtType').val(res.data.otType);
                    $('#viewOvertimeFromTime').val(res.data.fromTime);
                    $('#viewOvertimeToTime').val(res.data.toTime);
                    $('#viewReason').val(res.data.reason);
                    $('#viewStatus').val(res.data.status);
                    $('#viewRemarks').val(res.data.remarks);

                    $('#approveDispute').hide();
                    $('#disapproveDispute').hide();
                    $('.remarksSection').show();
                }
                else if (res.status == 200 && (userDept == 3 && res.data.status == "Pending")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Overtime");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewStatus').val(res.data.status);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewOvertimeOTDate').val(res.data.otDate);
                    $('#viewOtType').val(res.data.otType);
                    $('#viewOvertimeFromTime').val(res.data.fromTime);
                    $('#viewOvertimeToTime').val(res.data.toTime);
                    $('#viewReason').val(res.data.reason);
                    
                    $('#approveDispute').show();
                    $('#disapproveDispute').show();
                }
                else if (res.status == 200 && (userDept == 5 && res.data.status == "Pending")) {
                    $('#viewDisputeID').val(res.data.disputeID);
                    $('#viewDataType').val("Overtime");
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewStatus').val(res.data.status);
                    $('#viewEmployeeID').val(res.data.employeeID);
                    $('#viewEmployeeName').val(res.data.firstName + " " + res.data.lastName);
                    $('#viewOvertimeOTDate').val(res.data.otDate);
                    $('#viewOtType').val(res.data.otType);
                    $('#viewOvertimeFromTime').val(res.data.fromTime);
                    $('#viewOvertimeToTime').val(res.data.toTime);
                    $('#viewReason').val(res.data.reason);
                    
                    $('#approveDispute').show();
                    $('#disapproveDispute').show();
                }
            }
        });
    }

    $('#btnClose').on('click', function() {
        window.location.reload();
    });
});