var apTable;
if (!$.fn.DataTable.isDataTable('.accessprivilegeListTable')) {
    apTable = $('.accessprivilegeListTable').DataTable({
        deferRender: true,
        processing: true,
        autoWidth: false,
        scrollY: 360,
        pageLength: 25,
        lengthMenu: [[25, 50], [25, 50]],
        dom: '<"datatable-header"f> <"datatable-scroll"t><"datatable-footer"lip>',
        language: {
            loadingRecords: 'Please wait - loading...',
            processing: '<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i>',
            search: '<span>Filter:</span> _INPUT_',
            searchPlaceholder: 'Type to filter...',
            lengthMenu: '<span>Show:</span> _MENU_',
            paginate: { 
                'first': 'First', 
                'last': 'Last', 
                'next': $('html').attr('dir') == 'rtl' ? '&larr;' : '&rarr;', 
                'previous': $('html').attr('dir') == 'rtl' ? '&rarr;' : '&larr;' 
            }
        },
        columnDefs: [
            { targets: 0, visible: false, searchable: false },
            { targets: 1, orderable: true },
            { targets: 2, orderable: true, width: '8%' },
            { targets: 3, orderable: true, width: '8%' },
            { targets: 4, orderable: true, width: '8%' },
            { targets: 5, orderable: true, width: '10%' },
            { targets: 6, orderable: true, width: '8%' },
            { targets: 7, orderable: true, width: '8%' },
            { targets: 8, orderable: true, width: '8%' },
            { targets: 9, orderable: false, width: '8%' }
        ]
    });
}

$(function () {
    // Initialize form - clear fields
    $("#empid").val('').trigger('change');
    $("#usertype").val('').trigger('change');
    $("#diagnostics").val('').trigger('change');
    $("#clinicstaff").val('').trigger('change');
    $("#patientregistry").val('').trigger('change');
    $("#laboratoryassays").val('').trigger('change');
    $("#reports").val('').trigger('change');
    $("#accessprivilege").val('').trigger('change');
    $("#trans_type").val('New');

    // Load staff clinic dropdown
    $.ajax({
        url: "ajax/accessprivilege_get_staff.ajax.php",
        method: "POST",
        cache: false,
        dataType: "json",
        success: function(staffList) {
            console.log('Staff list loaded:', staffList);
            let select = $('#empid');
            for (var i = 0; i < staffList.length; i++) {
                let staff = staffList[i];
                let displayName = staff.firstname + ', ' + staff.lastname;
                let option = $('<option></option>')
                    .attr('value', staff.empid)
                    .text(displayName);
                select.append(option);
            }
            select.trigger('change');
        },
        error: function(xhr, status, error) {
            console.log('Error loading staff list:', status, error);
            console.log('Response:', xhr.responseText);
        }
    });

    $("#btn-new").click(function(){
        Swal.fire({
          title: 'Enlist new user?',
          icon: 'question',
          showCancelButton: true,
          confirmButtonText: 'Yes',
          customClass: {
            confirmButton: 'btn btn-primary',
            cancelButton: 'btn btn-label-secondary'
          },
          buttonsStyling: false
        }).then(function (result) {
          if (result.value) {
            newAccessPrivilege();
          }
        });
    });

    $("#btn-save").click(function () {
        let trans_type = $("#trans_type").val();
        let requiredFields = [
            { id: "#empid", label: "Staff Clinic" },
            { id: "#usertype", label: "User Type" },
            { id: "#diagnostics", label: "Diagnostics" },
            { id: "#clinicstaff", label: "Clinic Staff" },
            { id: "#patientregistry", label: "Patient Registry" },
            { id: "#laboratoryassays", label: "Laboratory Assays" },
            { id: "#reports", label: "Reports" },
            { id: "#accessprivilege", label: "Access Privilege" }
        ];

        let emptyFields = [];
        requiredFields.forEach(function (field) {
            let value = $(field.id).val();
            if (!value || value.trim() === '') {
                emptyFields.push(field.label);
            }
        });

        if (emptyFields.length > 0) {
            Swal.fire({
                title: 'Required Fields Missing',
                icon: 'warning',
                html: '<div style="text-align:left;margin-left:20px;">' +
                      '<p>The following fields are required:</p>' +
                      '<ul>' +
                      emptyFields.map(f => `<li>${f}</li>`).join('') +
                      '</ul></div>',
                confirmButtonText: 'OK',
                customClass: {
                    confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
            });
            return;
        }

        Swal.fire({
          title: trans_type == 'New' ? 'Enlist new user?' : 'Edit existing access privilege?',
          icon: 'question',
          showCancelButton: true,
          confirmButtonText: 'Yes',
          customClass: {
            confirmButton: 'btn btn-primary',
            cancelButton: 'btn btn-label-secondary'
          },
          buttonsStyling: false
        }).then(function (result) {
          if (result.value) {
            saveAccessPrivilege();
          }
        });
    });

    $("#btn-search").click(function(){
        loadAccessPrivilegeList();
    });

    loadAccessPrivilegeList();

    function newAccessPrivilege(){
        $("#empid").val('').trigger('change');
        $("#usertype").val('').trigger('change');
        $("#diagnostics").val('').trigger('change');
        $("#clinicstaff").val('').trigger('change');
        $("#patientregistry").val('').trigger('change');
        $("#laboratoryassays").val('').trigger('change');
        $("#reports").val('').trigger('change');
        $("#accessprivilege").val('').trigger('change');
        $("#trans_type").val('New');
          
        $("#usertype").focus();
    }

    function saveAccessPrivilege(){
        let trans_type = $("#trans_type").val();

        let empid = $("#empid").val();
        let usertype = $("#usertype").val();
        let diagnostics = $("#diagnostics").val();
        let clinicstaff = $("#clinicstaff").val();
        let patientregistry = $("#patientregistry").val();
        let laboratoryassays = $("#laboratoryassays").val();
        let reports = $("#reports").val();
        let accessprivilege = $("#accessprivilege").val();

        let accessPrivData = new FormData();
        accessPrivData.append("trans_type", trans_type);
        accessPrivData.append("empid", empid);
        accessPrivData.append("usertype", usertype);
        accessPrivData.append("diagnostics", diagnostics);
        accessPrivData.append("clinicstaff", clinicstaff);
        accessPrivData.append("patientregistry", patientregistry);
        accessPrivData.append("laboratoryassays", laboratoryassays);
        accessPrivData.append("reports", reports);
        accessPrivData.append("accessprivilege", accessprivilege);

        $.ajax({
            url:"ajax/accessprivilege_save_record.ajax.php",
            method: "POST",
            data: accessPrivData,
            cache: false,
            contentType: false,
            processData: false,
            dataType:"json",
            success:function(answer){
               let trans_type = $("#trans_type").val();
               
                if (trans_type == 'New'){
                    let result = answer;
                    if (result != 'error' && result != 'existing'){
                      Swal.fire({
                          title: 'User credentials successfully saved!',
                          icon: 'success',
                         confirmButtonText: 'Got it',
                         customClass: {
                           confirmButton: 'btn btn-success waves-effect waves-light'
                         },
                         buttonsStyling: false
                     }).then(function (result) {
                         if (result.value) {
                             window.location = 'accessprivilege';
                         }
                     });
                   } else if (result == 'existing'){
                     Swal.fire({
                         title: 'Staff already has access privileges!',
                         icon: 'warning',
                         confirmButtonText: 'Got it',
                         customClass: {
                           confirmButton: 'btn btn-warning waves-effect waves-light'
                         },
                         buttonsStyling: false
                     });
                   }
               } else if (trans_type == 'Edit') {
                   if (answer == 'ok') {
                     Swal.fire({
                         title: 'Access privilege updated successfully!',
                         icon: 'success',
                         confirmButtonText: 'Got it',
                         customClass: {
                           confirmButton: 'btn btn-success waves-effect waves-light'
                         },
                         buttonsStyling: false
                     }).then(function (result) {
                         if (result.value) {
                             window.location = 'accessprivilege';
                         }
                     });
                   } else {
                     Swal.fire({
                         title: 'Error updating access privilege!',
                         icon: 'error',
                         confirmButtonText: 'Got it',
                         customClass: {
                           confirmButton: 'btn btn-danger waves-effect waves-light'
                         },
                         buttonsStyling: false
                     });
                   }
               }
             },
             error: function () {
                 Swal.fire({
                     title: 'Oops. Something went wrong!',
                     icon: 'error',
                     confirmButtonText: 'Got it',
                     customClass: {
                       confirmButton: 'btn btn-danger waves-effect waves-light'
                     },
                     buttonsStyling: false
                 });
             }
        });
    }

    function loadAccessPrivilegeList() {
        $.ajax({
            url: "ajax/accessprivilege_list.ajax.php",
            method: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function(answer) {
                apTable.clear();   
                for (var i = 0; i < answer.length; i++) {
                    let item = answer[i];
                    let empid = item.empid;
                    let staffName = (item.firstname && item.lastname) ? item.firstname + ', ' + item.lastname : empid;
                    let usertype = item.usertype;
                    let diagnostics = item.diagnostics;
                    let clinicstaff = item.clinicstaff;
                    let patientregistry = item.patientregistry;
                    let laboratoryassays = item.laboratoryassays;
                    let reports = item.reports;
                    let accessprivilege = item.accessprivilege;
                    let action = '<div style="text-align: center;"><button class="btn btn-outline-info rounded-circle edit-privilege-btn" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center;" data-empid="' + empid + '" title="Click to view"><i class="ti tabler-edit" style="font-size: 1.2em;"></i></button></div>';
                    apTable.row.add([empid, staffName, usertype, diagnostics, clinicstaff, patientregistry, laboratoryassays, reports, accessprivilege, action]);
                }
                apTable.draw();
            }
        });
    }

    $('.accessprivilegeListTable tbody').on('dblclick', 'tr', function () {
        var data = apTable.row(this).data(); 
        var empid = data[0];
        loadPrivilegeRecord(empid);
    });

    $(document).on('click', '.edit-privilege-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        let empid = $(this).data('empid');
        loadPrivilegeRecord(empid);
    });

    function loadPrivilegeRecord(empid) {
        let modalEl = document.getElementById('modal-search-accessprivilege');
        let modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();

        $.ajax({
            url: "ajax/accessprivilege_get_record.ajax.php",
            method: "POST",
            data: { empid: empid },
            dataType: "json",
            success: function(record) {
                $("#empid").val(record.empid).trigger('change');
                $("#usertype").val(record.usertype).trigger('change');
                $("#diagnostics").val(record.diagnostics).trigger('change');
                $("#clinicstaff").val(record.clinicstaff).trigger('change');
                $("#patientregistry").val(record.patientregistry).trigger('change');
                $("#laboratoryassays").val(record.laboratoryassays).trigger('change');
                $("#reports").val(record.reports).trigger('change');
                $("#accessprivilege").val(record.accessprivilege).trigger('change');
                $("#trans_type").val('Edit');

                $("#usertype").focus();
            },
            error: function() {
                Swal.fire({
                    title: 'Error loading record!',
                    icon: 'error',
                    confirmButtonText: 'Got it',
                    customClass: {
                      confirmButton: 'btn btn-danger waves-effect waves-light'
                    },
                    buttonsStyling: false
                });
            }
        });
    }
});