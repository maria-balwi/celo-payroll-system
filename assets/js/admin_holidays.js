$(document).ready(function() {

    $('#holidayTable').DataTable();

    // GENERATE CALENDAR
    const monthNames = ["January", "February", "March", 
                        "April", "May", "June",
                        "July", "August", "September", 
                        "October", "November", "December"];
    let today = new Date();
    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();

    // DISPLAYING DATE
    function displayDate(day) {
        let date = new Date(day);
        let months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
        let formattedDate = months[date.getMonth()] + " " + date.getDate() + ", " + date.getFullYear();
        return formattedDate;
    }

    function renderCalendar(month, year) {
        $('#monthYear').text(`${monthNames[month]} ${year}`);
        let firstDay = new Date(year, month).getDay();
        let daysInMonth = 32 - new Date(year, month, 32).getDate();
        $('#days').empty();
        
        // Create blank days for the first week
        for (let i = 0; i < firstDay; i++) {
            $('#days').append('<div class="text-gray-400"></div>');
        }

        // Create days of the month
        for (let i = 1; i <= daysInMonth; i++) {
            $('#days').append(`<div class="py-2 px-4 rounded cursor-pointer hover:bg-gray-200">${i}</div>`);
        }
    }

    // PREVIOUS BUTTON
    $('#prev').click(function () {
        if (currentMonth === 0) {
            currentMonth = 11;
            currentYear--;
        } else {
            currentMonth--;
        }
        renderCalendar(currentMonth, currentYear);
    });


    // NEXT BUTTON
    $('#next').click(function () {
        if (currentMonth === 11) {
            currentMonth = 0;
            currentYear++;
        } else {
            currentMonth++;
        }
        renderCalendar(currentMonth, currentYear);
    });

    renderCalendar(currentMonth, currentYear);


    // ADD HOLIDAY
    $("#addHolidayForm").submit(function (e) {

        e.preventDefault();

        let addHoliday = new FormData();
        var holidayName = $("#holidayName").val();
        var dateFrom = $("#dateFrom").val();
        var holidayType = $("#holidayType").val();

        if (holidayName == '' || dateFrom == '' || holidayType == '') {
            Swal.fire({
                icon: 'warning',
                title: 'Required Information',
                text: 'Please fill up all the required Information',
            })
        } else {
            Swal.fire({
                icon: 'question',
                title: 'Add Holiday',
                text: 'Are you sure you want to add this holiday?',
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

                addHoliday.append("latitude", loc.lat);
                addHoliday.append("longitude", loc.lng);
                addHoliday.append("accuracy", loc.acc);

                addHoliday.append("holidayName", holidayName);
                addHoliday.append("dateFrom", dateFrom);
                addHoliday.append("holidayType", holidayType);
                addHoliday.append("action", 'add');

                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "../backend/admin/holidayAction.php",
                        data: addHoliday,
                        contentType: false,
                        processData: false,
                        success: function (res) {
                            const data = JSON.parse(res);
                            var message = data.em;
                            if (data.error == 0) {
                                var id = data.id;
                                loadHolidayData(id);
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: message,
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    // Refresh the View Employee Modal with new added data
                                    $('#addHolidayModal').modal('hide');
                                    $('#viewHolidayModal').modal('show');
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

    // VIEW AND UPDATE HOLIDAY
    var array = [];
    $(document).on('click', '.holidayView', function() {
        var holiday_id = $(this).data('id');
        array.push(holiday_id);
        var id_holiday = array[array.length - 1];

        // VIEW HOLIDAY
        $.ajax({
            type: "GET",
            url: "../backend/admin/holidayModal.php?holiday_id=" + id_holiday,
            success: function(response) {

                var res = jQuery.parseJSON(response);

                if (res.status == 404) {
                    alert(res.message);
                } 
                else if (res.status == 200) {
                    $('#viewHolidayID').val(res.data.holidayID);
                    $('#view_holidayName').val(res.data.holidayName);
                    $('#view_dateFrom').val(displayDate(res.data.dateFrom));
                    $('#view_holidayType').val(res.data.type);
                    $('#viewHolidayModal').modal('show');
                }
            }
        });

        // UPDATE HOLIDAY
        $(document).on('click', '.holidayUpdate', function() {
            $('#viewHolidayModal').modal('hide');
            var id_holiday = array[array.length - 1];

            $.ajax({
                type: "GET",
                url: "../backend/admin/holidayModal.php?holiday_id=" + id_holiday,
                success: function(response) {

                    var res = jQuery.parseJSON(response);
                    if (res.status == 404) {
                        alert(res.message);
                    } 
                    else if (res.status == 200) {
                        $('#updateHolidayID').val(res.data.holidayID);
                        $('#updateHolidayName').val(res.data.holidayName);
                        $('#updateDateFrom').val(res.data.dateFrom);
                        $('#updateDateTo').val(res.data.dateTo);
                        $('#updateHolidayType').val(res.data.type);
                        $('#updateHolidayModal').modal('show');
                    }
                }
            });
        })

        // DELETE HOLIDAY
        $(document).on('click', '.holidayDelete', function() {
            var id_holiday = array[array.length - 1];

            $.ajax({
                type: "GET",
                url: "../backend/admin/holidayModal.php?holiday_id=" + id_holiday,
                success: function(response) {

                    var res = jQuery.parseJSON(response);
                    if (res.status == 404) {
                        alert(res.message);
                    } else if (res.status == 200) {

                        Swal.fire({
                            icon: 'question',
                            title: 'Delete Holiday',
                            text: 'Are you sure you want to delete this holiday?',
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
                                    url: "../backend/admin/holidayAction.php",
                                    type: 'POST',
                                    data: {
                                        id_holiday: id_holiday, 
                                        action: 'delete', 
                                        latitude: loc.lat,
                                        longitude: loc.lng, 
                                        accuracy: loc.acc
                                    },
                                    cache: false,
                                    success: function(data) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Success',
                                            text: 'Holiday Deleted Successfully',
                                            timer: 2000,
                                            showConfirmButton: false,
                                        }).then(() => {
                                            window.location.reload();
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

    // UPDATE HOLIDAY
    $("#updateHolidayForm").submit(function (e) {
        
        e.preventDefault();

        let updateHoliday = new FormData();
        var updateHolidayID = $("#updateHolidayID").val();
        var updateHolidayName = $("#updateHolidayName").val();
        var updateHolidayType = $("#updateHolidayType").val();
        var updateDateFrom = $("#updateDateFrom").val();
        var updateDateTo = $("#updateDateTo").val();

        if (updateHolidayName == "" || updateHolidayType == "" || updateDateFrom == "" || updateDateTo == "") {

            Swal.fire({
                icon: 'warning',
                title: 'Required Information',
                text: 'Please fill up all the required Information',

            })

        } else {
            Swal.fire({
                icon: 'question',
                title: 'Update Holiday Information',
                text: 'Are you sure you want to save the changes you made?',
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

                updateHoliday.append("latitude", loc.lat);
                updateHoliday.append("longitude", loc.lng);
                updateHoliday.append("accuracy", loc.acc);

                updateHoliday.append("updateHolidayID", updateHolidayID);
                updateHoliday.append("updateHolidayName", updateHolidayName);
                updateHoliday.append("updateDateFrom", updateDateFrom);
                updateHoliday.append("updateHolidayType", updateHolidayType);
                updateHoliday.append("action", 'update');

                if (result.isConfirmed) {

                    $.ajax({
                        url: '../backend/admin/holidayAction.php',
                        type: 'POST',
                        data: updateHoliday,
                        contentType: false,
                        processData: false,
                        success: function(res) {
                            const data = JSON.parse(res);
                            if (data.error == 0) {
                                var message = data.em
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: message,
                                    timer: 2000, 
                                    showConfirmButton: false,
                                }).then(() => {
                                    loadHolidayData(updateHolidayID);
                                    $('#updateHolidayModal').modal('hide');
                                    $('#viewHolidayModal').modal('show');
                                })
                            } else {
                                var message = data.em
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Warning', 
                                    text: message,
                                })
                            }
                        }
                    })
                }
            })
        }       

    });

    function loadHolidayData(id_holiday) {
        $.ajax({
            type: "GET",
            url: "../backend/admin/holidayModal.php?holiday_id=" + id_holiday,
            success: function(response) {

                var res = jQuery.parseJSON(response);

                if (res.status == 404) {
                    alert(res.message);
                } 
                else if (res.status == 200) {
                    $('#viewHolidayID').val(res.data.holidayID);
                    $('#view_holidayName').val(res.data.holidayName);
                    $('#view_dateFrom').val(displayDate(res.data.dateFrom));
                    // $('#view_dateTo').val(displayDate(res.data.dateTo));
                    $('#view_holidayType').val(res.data.type);
                }
            }
        });
    }

    $('#btnClose').on('click', function() {
        window.location.reload();
    });
});