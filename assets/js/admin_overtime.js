$(document).ready(function() {

    $('#overtimeTable').DataTable({
        order: [] // Disable default sorting
    });
    // var overtimeTable = $('#overtimeTable').DataTable();
    // overtimeTable.order([[0, "desc"], [1, "desc"]]).draw();

    $('#approveOT').hide();
    $('#disapproveOT').hide();
    $('.reviewerSection').hide();
    
    // VIEW FILED OT
    var array = [];
    $(document).on('click', '.filedOTview', function() {
        var ot_id = $(this).data('id');
        var designationID = $(this).data('designation');
        console.log({designationID});
        array.push(ot_id);
        var id_ot = array[array.length - 1];

        // VIEW FILED OT
        $.ajax({
            type: "GET",
            url: "../backend/admin/filedOTModal.php?ot_id=" + id_ot,
            success: function(response) {

                var res = jQuery.parseJSON(response);
                var userDept = $('#userDept').val();

                if (res.status == 404) {
                    alert(res.message);
                } 
                else if (res.status == 200 && (res.data.status == 1 || res.data.status == 0)) {
                    $('#viewFiledOTID').val(res.data.requestID);
                    $('#viewOTDate').val(res.data.otDate);
                    $('#viewOTType').val(res.data.otType);
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewName').val(res.data.employeeName);
                    $('#viewFromTime').val(res.data.fromTime);
                    $('#viewToTime').val(res.data.toTime);
                    $('#viewPurpose').val(res.data.reason);

                    if (res.data.isPaid == 1 && res.data.status == 1) {
                        $('#viewStatus').val('Approved (Paid)');
                    }
                    else if (res.data.isPaid == 0 && res.data.status == 1) {
                        $('#viewStatus').val('Approved (Unpaid)');
                    }
                    else {
                        $('#viewStatus').val('Disapproved');
                    }

                    $('#viewRemarks').val(res.data.remarks);
                    $('#viewReviewedBy').val(res.data.reviewedBy);
                    $('#viewReviewedAt').val(res.data.reviewedAt);
                    $('#approveOT').hide();
                    $('#disapproveOT').hide();
                    if (res.data.reviewedBy == null || res.data.reviewedBy == "") {
                        $('.reviewerSection').hide();
                    }
                    else {
                        $('.reviewerSection').show();
                    }
                    $('#viewFiledOTModal').modal('show');
                }
                else if (res.status == 200 && (userDept == 3 && res.data.status == null)) {
                    $('#viewFiledOTID').val(res.data.requestID);
                    $('#viewOTDate').val(res.data.otDate);
                    $('#viewOTType').val(res.data.otType);
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewName').val(res.data.employeeName);
                    $('#viewFromTime').val(res.data.fromTime);
                    $('#viewToTime').val(res.data.toTime);
                    $('#viewPurpose').val(res.data.reason);
                    $('#viewStatus').val('Pending');
                    $('#viewFiledOTModal').modal('show');

                    if (res.isCheck) {
                        $('#approveOT').show();
                        $('#disapproveOT').show();
                    }
                }
                else if (res.status == 200 && (userDept == 5 && res.data.status == null)) {
                    $('#viewFiledOTID').val(res.data.requestID);
                    $('#viewOTDate').val(res.data.otDate);
                    $('#viewOTType').val(res.data.otType);
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewName').val(res.data.employeeName);
                    $('#viewFromTime').val(res.data.fromTime);
                    $('#viewToTime').val(res.data.toTime);
                    $('#viewPurpose').val(res.data.reason);
                    $('#viewStatus').val('Pending');
                    $('#approveOT').show();
                    $('#disapproveOT').show();
                    $('#viewFiledOTModal').modal('show');
                }
            }
        });

        // APPROVE OT FORM
        $(document).on('click', '.approveOT', function() {
            var id_ot = array[array.length - 1];

            $.ajax({
                type: "GET",
                url: "../backend/admin/filedOTModal.php?ot_id=" + id_ot,
                success: function(response) {

                    var res = jQuery.parseJSON(response);
                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {

                        Swal.fire({
                            icon: 'question',
                            title: 'Approve OT Form',
                            text: 'Are you sure you want to approve this OT form?',
                            showDenyButton: true,
                            showCancelButton: true,

                            confirmButtonColor: '#28a745',
                            denyButtonColor: '#d4ba24',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Yes - Paid OT',
                            denyButtonText: 'Yes - Unpaid OT',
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
                                    url: "../backend/admin/otAction.php",
                                    type: 'POST',
                                    data: {
                                        id_ot: id_ot,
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
                                            text: 'OT Form has been approved!',
                                            timer: 2000,
                                            showConfirmButton: false,
                                        }).then(() => {
                                            loadOTModal(id_ot);
                                        })
                                    }
                                })
                            }
                            else if (result.isDenied) {
                                $.ajax({
                                    url: "../backend/admin/otAction.php",
                                    type: 'POST',
                                    data: {
                                        id_ot: id_ot,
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
                                            text: 'OT Form has been approved!',
                                            timer: 2000,
                                            showConfirmButton: false,
                                        }).then(() => {
                                            loadOTModal(id_ot);
                                        })
                                    }
                                })
                            }
                        })
                    }
                }
            });
        })

        // DISAPPROVE OT FORM
        $(document).on('click', '.disapproveOT', function() {
            var id_ot = array[array.length - 1];

            $.ajax({
                type: "GET",
                url: "../backend/admin/filedOTModal.php?ot_id=" + id_ot,
                success: function(response) {

                    var res = jQuery.parseJSON(response);
                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {

                        Swal.fire({
                            icon: 'question',
                            title: 'Disapprove OT Form',
                            text: 'Are you sure you want to disapprove this OT form?',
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
                                    url: "../backend/admin/otAction.php",
                                    type: 'POST',
                                    data: {
                                        id_ot: id_ot,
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
                                            text: 'OT Form has been disapproved!',
                                            timer: 2000,
                                            showConfirmButton: false,
                                        }).then(() => {
                                            loadOTModal(id_ot);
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

    // LOAD FILED OT MODAL 
    function loadOTModal(id_ot) {
        $.ajax({
            type: "GET",
            url: "../backend/admin/filedOTModal.php?ot_id=" + id_ot,
            success: function(response) {

                var res = jQuery.parseJSON(response);
                var userDept = $('#userDept').val();

                if (res.status == 404) {
                    alert(res.message);
                } 
                else if (res.status == 200 && (res.data.status == 1 || res.data.status == 0)) {
                    $('#viewFiledOTID').val(res.data.requestID);
                    $('#viewOTDate').val(res.data.otDate);
                    $('#viewOTType').val(res.data.otType);
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewName').val(res.data.employeeName);
                    $('#viewFromTime').val(res.data.fromTime);
                    $('#viewToTime').val(res.data.toTime);
                    $('#viewPurpose').val(res.data.reason);

                    if (res.data.isPaid == 1 && res.data.status == 1) {
                        $('#viewStatus').val('Approved (Paid)');
                    }
                    else if (res.data.isPaid == 0 && res.data.status == 1) {
                        $('#viewStatus').val('Approved (Unpaid)');
                    }
                    else {
                        $('#viewStatus').val('Disapproved');
                    }

                    $('#viewRemarks').val(res.data.remarks);
                    $('#viewReviewedBy').val(res.data.reviewedBy);
                    $('#viewReviewedAt').val(res.data.reviewedAt);
                    $('#approveOT').hide();
                    $('#disapproveOT').hide();
                    if (res.data.reviewedBy == null || res.data.reviewedBy == "") {
                        $('.reviewerSection').hide();
                    }
                    else {
                        $('.reviewerSection').show();
                    }
                }
                else if (res.status == 200 && (userDept == 3 && res.data.status == null)) {
                    $('#viewFiledOTID').val(res.data.requestID);
                    $('#viewOTDate').val(res.data.otDate);
                    $('#viewOTType').val(res.data.otType);
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewName').val(res.data.employeeName);
                    $('#viewFromTime').val(res.data.fromTime);
                    $('#viewToTime').val(res.data.toTime);
                    $('#viewPurpose').val(res.data.reason);
                    $('#viewStatus').val('Pending');

                    if (res.isCheck) {
                        $('#approveOT').show();
                        $('#disapproveOT').show();
                    }
                }
                else if (res.status == 200 && (userDept == 5 && res.data.status == null)) {
                    $('#viewFiledOTID').val(res.data.requestID);
                    $('#viewOTDate').val(res.data.otDate);
                    $('#viewOTType').val(res.data.otType);
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewName').val(res.data.employeeName);
                    $('#viewFromTime').val(res.data.fromTime);
                    $('#viewToTime').val(res.data.toTime);
                    $('#viewPurpose').val(res.data.reason);
                    $('#viewStatus').val('Pending');
                    $('#approveOT').show();
                    $('#disapproveOT').show();
                }
            }
        });
    }

    // FILE OT BUTTON
    $("#fileOTform").submit(function (e) {

        e.preventDefault();

        var fileOvertime = new FormData();
        var user = $('#user').val();
        var otDate = $('#otDate').val();
        var otType = $('#otType').val();
        var fromTime = $('#fromTime').val();
        var toTime = $('#toTime').val();
        var purpose = $('#purpose').val();

        if (user == "" || otDate == "" || otType == "" || fromTime == "" || toTime == "" || purpose == "") {
            Swal.fire({
                icon: 'warning',
                title: 'Required Information',
                text: 'Please fill up all the required Information',
            })
        } else {
            Swal.fire({
                icon: 'question',
                title: 'File Overtime Form',
                text: 'Are you sure you want to file overtime?',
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

                fileOvertime.append("latitude", loc.lat);
                fileOvertime.append("longitude", loc.lng);
                fileOvertime.append("accuracy", loc.acc);

                fileOvertime.append("user", user);
                fileOvertime.append("otDate", otDate);
                fileOvertime.append("otType", otType);
                fileOvertime.append("fromTime", fromTime);
                fileOvertime.append("toTime", toTime);
                fileOvertime.append("purpose", purpose);

                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "../backend/admin/fileOT.php",
                        data: fileOvertime,
                        contentType: false,
                        processData: false,
                        success: function (res) {
                            const data = JSON.parse(res);
                            var message = data.em
                            if (data.error == 0) {
                                var id = data.id;
                                var userDeptFileOT = $('#userDeptFileOT').val();
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: message,
                                    timer: 2000,
                                    showConfirmButton: false,
                                }).then(() => {
                                    $('#fileOTmodal').modal('hide');
                                    loadOTModal(id, userDeptFileOT);
                                    $('#viewFiledOTModal').modal('show');
                                })
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: message,
                                })
                            }
                        }
                    });
                }
            });
        }
        

    });

    $('#btnClose').on('click', function() {
        window.location.reload();
    });
});