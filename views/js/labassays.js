var laTable;
if (!$.fn.DataTable.isDataTable('.labassaysListTable')) {
    laTable = $('.labassaysListTable').DataTable({
        deferRender: true,
        processing: true,
        autoWidth: true,
        scrollY: 360,
        pageLength: 25,
        lengthMenu: [[25, 50], [25, 50]],
        dom: '<"datatable-header"> <"datatable-scroll"t><"datatable-footer"<"footer-left"f><"footer-right"p>>',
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
        }
    });
}

$(function () {
    // Initialize form - clear fields but don't fetch next code yet
    $("#code").val('');
    $("#abbreviation").val('');
    $("#descsription").val('');
    $("#category").val('').trigger('change');
    $("#type").val('').trigger('change');
    $("#result").val('').trigger('change');
    $("#specimen").val('').trigger('change');
    $("#unit").val('');
    $("#price").val('');
    $("#Remarks").val('');
    $("#trans_type").val('New');

    $("#btn-new").click(function(){
        Swal.fire({
          title: 'Enlist new Laboratory assay?',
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
            window.location = 'labassays';
          }
        });
    });   

    $("#btn-save").click(function () {
        let trans_type = $("#trans_type").val();
        let requiredFields = [
            { id: "#abbreviation", label: "Abbreviation" },
            { id: "#descsription", label: "Description" },
            { id: "#category", label: "Category" },
            { id: "#type", label: "Type" },
            { id: "#result", label: "Result" },
            { id: "#specimen", label: "Specimen" },
            { id: "#unit", label: "Unit" },
            { id: "#price", label: "Price" }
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
          title: trans_type == 'New' ? 'Save new laboratory assay?' : 'Edit existing laboratory assay?',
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
            saveLabAssays();
          }
        });
    });

    function newLabAssays(){
        $("#code").val('');
        $("#abbreviation").val('');
        $("#descsription").val('');
        $("#category").val('').trigger('change');
        $("#type").val('').trigger('change');
        $("#result").val('').trigger('change');
        $("#specimen").val('').trigger('change');
        $("#unit").val('');
        $("#price").val('');
        $("#Remarks").val('');
        $("#trans_type").val('New');
        
        // Fetch and display next code
        $.ajax({
            url: "ajax/labassays_get_next_code.ajax.php",
            method: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "text",
            success: function(nextCode) {
                $("#code").val(nextCode);
            }
        });
         
        $("#abbreviation").focus();
    }

    function saveLabAssays(){
        let trans_type = $("#trans_type").val();

        let code = $("#code").val();
        let abbreviation = $("#abbreviation").val();
        let description = $("#descsription").val();
        let category = $("#category").val();
        let type = $("#type").val();
        let result = $("#result").val();
        let specimen = $("#specimen").val();
        let unit = $("#unit").val();
        let price = $("#price").val();
        let remarks = $("#Remarks").val();

        let labassays = new FormData();
        labassays.append("trans_type", trans_type);

        labassays.append("code", code);
        labassays.append("abbreviation", abbreviation);
        labassays.append("description", description);
        labassays.append("category", category);
        labassays.append("type", type);
        labassays.append("result", result);
        labassays.append("specimen", specimen);
        labassays.append("unit", unit);
        labassays.append("price", price);
        labassays.append("remarks", remarks);

        $.ajax({
            url:"ajax/labassays_save_record.ajax.php",
            method: "POST",
            data: labassays,
            cache: false,
            contentType: false,
            processData: false,
            dataType:"text",
            success:function(answer){
                let trans_type = $("#trans_type").val();
                
                if (trans_type == 'New'){
                    let code = answer;
                    if (code != 'error' && code != 'existing'){
                      Swal.fire({
                          title: 'Lab Assay successfully saved!',
                          icon: 'success',
                          confirmButtonText: 'Got it',
                          customClass: {
                            confirmButton: 'btn btn-success waves-effect waves-light'
                          },
                          buttonsStyling: false
                      }).then(function (result) {
                          if (result.value) {
                              window.location = 'labassays';
                          }
                      });
                    } else if (code == 'existing'){
                      Swal.fire({
                          title: 'Code already exists!',
                          icon: 'warning',
                          confirmButtonText: 'Got it',
                          customClass: {
                            confirmButton: 'btn btn-warning waves-effect waves-light'
                          },
                          buttonsStyling: false
                      });
                    } else {
                      Swal.fire({
                          title: 'Error saving laboratory assay!',
                          icon: 'error',
                          confirmButtonText: 'Got it',
                          customClass: {
                            confirmButton: 'btn btn-danger waves-effect waves-light'
                          },
                          buttonsStyling: false
                      });
                    }
                } else if (trans_type == 'Edit'){
                    if (answer == 'ok'){
                      Swal.fire({
                          title: 'Lab Assay successfully saved!',
                          icon: 'success',
                          confirmButtonText: 'Got it',
                          customClass: {
                            confirmButton: 'btn btn-success waves-effect waves-light'
                          },
                          buttonsStyling: false
                      }).then(function (result) {
                          if (result.value) {
                              window.location = 'labassays';
                          }
                      });
                    } else {
                      Swal.fire({
                          title: 'Error updating laboratory assay!',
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

    $('#modal-search-patient').on('shown.bs.modal', function () {
        $.ajax({
            url: "ajax/labassays_list.ajax.php",
            method: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function(answer) {
                laTable.clear();   
                for (var i = 0; i < answer.length; i++) {
                    let item = answer[i];
                    let description = item.description;
                    let code = item.code;
                    let category = item.category;
                    let specimen = item.specimen;
                    let price = item.price;
                    let action = '<div style="text-align: center;"><button class="btn btn-outline-info rounded-circle edit-assay-btn" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center;" data-code="' + code + '" data-description="' + description.replace(/"/g, '&quot;') + '" title="Click to view"><i class="ti tabler-test-pipe" style="font-size: 1.2em;"></i></button></div>';
                    laTable.row.add([description, code, category, specimen, price, action]);
                }
                laTable.draw();
            }
        });
    });

    $('.labassaysListTable tbody').on('dblclick', 'tr', function () {
        var data = laTable.row(this).data(); 
        var code = data[1];
        loadAssayRecord(code);
    });

    // Handle click on the test tube button
    $(document).on('click', '.edit-assay-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        let description = $(this).data('description');
        alert(description);
    });

    function loadAssayRecord(code) {
        // Close the modal
        let modalEl = document.getElementById('modal-search-patient');
        let modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();

        // Fetch full record from server
        $.ajax({
            url: "ajax/labassays_get_record.ajax.php",
            method: "POST",
            data: { code: code },
            dataType: "json",
            success: function(record) {
                // Load all the data into the form
                $("#code").val(record.code);
                $("#abbreviation").val(record.abbr);
                $("#descsription").val(record.description);
                $("#category").val(record.category).trigger('change');
                $("#type").val(record.atype).trigger('change');
                $("#result").val(record.result).trigger('change');
                $("#specimen").val(record.specimen).trigger('change');
                $("#unit").val(record.unit);
                $("#price").val(record.price);
                $("#Remarks").val(record.remarks);
                $("#trans_type").val('Edit');

                $("#abbreviation").focus();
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
