$(document).ready(function() {

    $('#overtimeTable').DataTable({
        order: [] // Disable default sorting
    });

    $('.reviewerSection').hide();

    // VIEW FILED OT
    var array = [];
    $(document).on('click', '.filedOTview', function() {
        var ot_id = $(this).data('id');
        array.push(ot_id);
        var id_ot = array[array.length - 1];

        // VIEW FILED OT
        $.ajax({
            type: "GET",
            url: "../backend/user/filedOTModal.php?ot_id=" + id_ot,
            success: function(response) {

                var res = jQuery.parseJSON(response);

                if (res.status == 404) {
                    alert(res.message);
                } 
                else if (res.status == 200 && res.data.status == null) {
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
                }
                else if (res.status == 200 && res.data.status == 1 || res.data.status == 0) {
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

                    if (res.data.reviewedBy == null || res.data.reviewedBy == "") {
                        $('.reviewerSection').hide();
                    }
                    else {
                        $('.reviewerSection').show();
                    }

                    $('#viewRemarks').val(res.data.remarks);
                    $('#viewReviewedBy').val(res.data.reviewedBy);
                    $('#viewReviewedAt').val(res.data.reviewedAt);

                    $('#viewFiledOTModal').modal('show');
                }
                else if (res.status == 200 && res.data.status == 2) {
                    $('#viewFiledOTID').val(res.data.requestID);
                    $('#viewOTDate').val(res.data.otDate);
                    $('#viewOTType').val(res.data.otType);
                    $('#viewDateFiled').val(res.data.dateFiled);
                    $('#viewName').val(res.data.employeeName);
                    $('#viewFromTime').val(res.data.fromTime);
                    $('#viewToTime').val(res.data.toTime);
                    $('#viewPurpose').val(res.data.reason);
                    $('#viewStatus').val('Approved');
                    $('#viewFiledOTModal').modal('show');
                }
            }
        });
    });
});