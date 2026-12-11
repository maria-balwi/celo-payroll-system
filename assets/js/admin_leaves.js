$(document).ready(function() {

    $('#leavesTable').DataTable({
        order: [] // Disable default sorting
    });

    $('#approveLeave').hide();
    $('#disapproveLeave').hide();
    $('.reviewerSection').hide();

    // VIEW LEAVE APPLICATION
    var array = [];
    $(document).on('click', '.leaveView', function() {
        var leave_id = $(this).data('id');
        var designationID = $(this).data('designation');
        console.log({designationID});
        array.push(leave_id);
        var id_leave = array[array.length - 1];

        // VIEW LEAVE
        $.ajax({
            type: "GET",
            url: "../backend/admin/leaveModal.php?leave_id=" + id_leave + "&designationID=" + designationID,
            success: function(response) {

                var res = jQuery.parseJSON(response);
                var userDept = $('#userDept').val();

                if (res.status == 404) {
                    alert(res.message);
                } 
                // LEAVE ALREADY APPROVED
                else if (res.status == 200 && (res.data.status == "Approved" || res.data.status == "Disapproved")) {
                    $('#viewLeaveID').val(res.data.requestID);
                    $('#viewEmpID').val(res.data.employeeID);
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewName').val(res.data.employeeName);
                    $('#viewLeaveType').val(res.data.leaveType);
                    $('#viewStartDate').val(res.data.effectivityStartDate);
                    $('#viewEndDate').val(res.data.effectivityEndDate);
                    $('#viewPurpose').val(res.data.reason);
                    if (res.data.isPaid == 1 && res.data.status == "Approved") {
                        $('#viewStatus').val(res.data.status + ' (Paid)');
                    }
                    else if (res.data.isPaid == 0 && res.data.status == "Approved") {
                        $('#viewStatus').val(res.data.status + ' (Unpaid)');
                    }
                    else {
                        $('#viewStatus').val(res.data.status);  
                    }
                    $('#approveLeave').hide();
                    $('#disapproveLeave').hide();
                    
                    if (res.data.reviewedBy == null || res.data.reviewedBy == "") {
                        $('.reviewerSection').hide();
                    }
                    else {
                        $('.reviewerSection').show();
                    }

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

                    $('#viewRemarks').val(res.data.remarks);
                    $('#viewReviewedBy').val(res.data.reviewedBy);
                    $('#viewReviewedAt').val(res.data.reviewedAt);
                    $("#viewLeaveModal").modal("show");
                }
                else if (res.status == 200 && (userDept == 3 && res.data.status == "Pending")) {
                    $('#viewLeaveID').val(res.data.requestID);
                    $('#viewEmpID').val(res.data.employeeID);
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewName').val(res.data.employeeName);
                    $('#viewLeaveType').val(res.data.leaveType);
                    $('#viewStartDate').val(res.data.effectivityStartDate);
                    $('#viewEndDate').val(res.data.effectivityEndDate);
                    $('#viewPurpose').val(res.data.reason);
                    $('#viewStatus').val(res.data.status);

                    if (res.isCheck) {
                        $('#approveLeave').show();
                        $('#disapproveLeave').show();
                    }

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
                    $("#viewLeaveModal").modal("show");
                }
                else if (res.status == 200 && (userDept == 5 && res.data.status == "Pending")) {
                    $('#viewLeaveID').val(res.data.requestID);
                    $('#viewEmpID').val(res.data.employeeID);
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewName').val(res.data.employeeName);
                    $('#viewLeaveType').val(res.data.leaveType);
                    $('#viewStartDate').val(res.data.effectivityStartDate);
                    $('#viewEndDate').val(res.data.effectivityEndDate);
                    $('#viewPurpose').val(res.data.reason);
                    $('#viewStatus').val(res.data.status);
                    $('#approveLeave').show();
                    $('#disapproveLeave').show();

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
                    $("#viewLeaveModal").modal("show");
                }
            }
        });

        // APPROVE LEAVE APPPLICATION
        $(document).on('click', '.approveLeave', function() {
            var id_leave = array[array.length - 1];

            $.ajax({
                type: "GET",
                url: "../backend/admin/leaveModal.php?leave_id=" + id_leave,
                success: function(response) {

                    var res = jQuery.parseJSON(response);
                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {

                        Swal.fire({
                            icon: 'question',
                            title: 'Approve Leave Application',
                            text: 'Are you sure you want to approve this leave application?',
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
                                    url: "../backend/admin/leaveAction.php",
                                    type: 'POST',
                                    data: {
                                        id_leave: id_leave,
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
                                            updateLeaveModal(id_leave, designationID);
                                        })
                                    }
                                })
                            }
                            else if (result.isDenied) {
                                $.ajax({
                                    url: "../backend/admin/leaveAction.php",
                                    type: 'POST',
                                    data: {
                                        id_leave: id_leave,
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
                                            updateLeaveModal(id_leave, designationID);
                                        })
                                    }
                                })
                            }
                        })
                    }
                }
            });
        })

        // DISAPPROVE LEAVE APPPLICATION
        $(document).on('click', '.disapproveLeave', function() {
            var id_leave = array[array.length - 1];

            $.ajax({
                type: "GET",
                url: "../backend/admin/leaveModal.php?leave_id=" + id_leave,
                success: function(response) {

                    var res = jQuery.parseJSON(response);
                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {

                        Swal.fire({
                            icon: 'question',
                            title: 'Disapprove Leave Application',
                            text: 'Are you sure you want to disapprove this leave application?',
                            showCancelButton: true,
                            cancelButtonColor: '#6c757d',
                            confirmButtonColor: '#28a745',
                            confirmButtonText: 'Yes',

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
                                        title: "Location required",
                                        text: "Please allow location access to update employee information.",
                                    });
                                    return;
                                }

                                $.ajax({
                                    url: "../backend/admin/leaveAction.php",
                                    type: 'POST',
                                    data: {
                                        id_leave: id_leave,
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
                                            text: 'Leave application has been disapproved!',
                                            timer: 2000,
                                            showConfirmButton: false,
                                        }).then(() => {
                                            updateLeaveModal(id_leave);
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

    function updateLeaveModal(id_leave, designationID) {
        $.ajax({
            type: "GET",
            url: "../backend/admin/leaveModal.php?leave_id=" + id_leave + "&designationID=" + designationID,
            success: function(response) {

                var res = jQuery.parseJSON(response);
                var userDept = $('#userDept').val();

                if (res.status == 404) {
                    alert(res.message);
                } 
                // LEAVE ALREADY APPROVED
                else if (res.status == 200 && (res.data.status == "Approved" || res.data.status == "Disapproved")) {
                    $('#viewLeaveID').val(res.data.requestID);
                    $('#viewEmpID').val(res.data.employeeID);
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewName').val(res.data.employeeName);
                    $('#viewLeaveType').val(res.data.leaveType);
                    $('#viewStartDate').val(res.data.effectivityStartDate);
                    $('#viewEndDate').val(res.data.effectivityEndDate);
                    $('#viewPurpose').val(res.data.reason);
                    if (res.data.isPaid == 1 && res.data.status == "Approved") {
                        $('#viewStatus').val(res.data.status + ' (Paid)');
                    }
                    else if (res.data.isPaid == 0 && res.data.status == "Approved") {
                        $('#viewStatus').val(res.data.status + ' (Unpaid)');
                    }
                    else {
                        $('#viewStatus').val(res.data.status);  
                    }
                    $('#approveLeave').hide();
                    $('#disapproveLeave').hide();
                    
                    if (res.data.reviewedBy == null || res.data.reviewedBy == "") {
                        $('.reviewerSection').hide();
                    }
                    else {
                        $('.reviewerSection').show();
                    }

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

                    $('#viewRemarks').val(res.data.remarks);
                    $('#viewReviewedBy').val(res.data.reviewedBy);
                    $('#viewReviewedAt').val(res.data.reviewedAt);
                }
                else if (res.status == 200 && (userDept == 3 && res.data.status == "Pending")) {
                    $('#viewLeaveID').val(res.data.requestID);
                    $('#viewEmpID').val(res.data.employeeID);
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewName').val(res.data.employeeName);
                    $('#viewLeaveType').val(res.data.leaveType);
                    $('#viewStartDate').val(res.data.effectivityStartDate);
                    $('#viewEndDate').val(res.data.effectivityEndDate);
                    $('#viewPurpose').val(res.data.reason);
                    $('#viewStatus').val(res.data.status);

                    if (res.isCheck) {
                        $('#approveLeave').show();
                        $('#disapproveLeave').show();
                    }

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
                    $('#viewLeaveID').val(res.data.requestID);
                    $('#viewEmpID').val(res.data.employeeID);
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewName').val(res.data.employeeName);
                    $('#viewLeaveType').val(res.data.leaveType);
                    $('#viewStartDate').val(res.data.effectivityStartDate);
                    $('#viewEndDate').val(res.data.effectivityEndDate);
                    $('#viewPurpose').val(res.data.reason);
                    $('#viewStatus').val(res.data.status);
                    $('#approveLeave').show();
                    $('#disapproveLeave').show();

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
            }
        });
    }

    $('#btnClose').on('click', function() {
        window.location.reload();
    });
});