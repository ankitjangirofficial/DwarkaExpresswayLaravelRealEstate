$(document).ready(function() {

    dataTable = $('#business-table').DataTable({
        pageLength: 10,
        responsive: true,
        dom: '<"html5buttons"B>lTfgitp',
        buttons: [{
                extend: 'copy'
            },
            {
                extend: 'csv'
            },
            {
                extend: 'pdf',
                title: 'ExampleFile'
            },
            {
                extend: 'print',
                customize: function(win) {
                    $(win.document.body).addClass('white-bg');
                    $(win.document.body).css('font-size', '10px');
    
                    $(win.document.body).find('table')
                        .addClass('compact')
                        .css('font-size', 'inherit');
                }
            }
        ],
        "Language": {
            "Processing": "<img class='loader' src='" + ASSET_URL + "admin/image/rotating-balls-spinner.svg'>"
        },
        "processing": true,
        "serverSide": true,
        "ajax": {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: BASE_URL + '/admin/category/employment_type', // json datasource
            type: "post", // method  , by default get
            error: function() { // error handling
                $(".business-table-error").html("");
                $("#business-table").append('<tbody class="user-table-error"><tr><th colspan="7">No data found in the server</th></tr></tbody>');
                $("#business-table_processing").css("display", "none");
            }
        },
        columnDefs: [{
            orderable: true,
            targets: [0, 3]
        }],
        order: [
            [0, 'desc']
        ]
    });
    $('.dataTables_filter input').attr("placeholder", "search Here.");
    $('.dataTables_filter input').attr("class", "clearable");
    
    //End DataTable.....
    
    $('#AddCategoryBtn').click(function() {
        $('#AddCategoryModal').modal('show');
    });
    
    //For Add New Topic....
    
    $('#SubmitCategoryBtn').click(function(e) {
        e.preventDefault();
        $('#topic-spinner').show();
        $(this).prop('disabled', true);
        var form = $('#AddCategoryForm')[0];
        var formData = new FormData(form);
        //console.log(formData);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: BASE_URL + "/admin/category/create_employment_type",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
    
            success: function(data) {
                $('#topic-spinner').hide();
                $('#SubmitCategoryBtn').prop('disabled', false);
                $('#AddCategoryModal').modal('hide');
                //console.log(data);
                if (data['status'] == 1) {
                    toastr["success"](data['msg'], {
                        timeOut: 5000
                    });
                    $('#AddCategoryForm').trigger("reset");
                    dataTable.ajax.reload(null, false)
                } else {
                    toastr["error"](data['msg'], {
                        timeOut: 5000
                    });
                }
            }
        });
    });
    
    // For Edit Submit modal....
    
    $('#SubmitEditCategoryBtn').click(function(e) {
        e.preventDefault();
        $('#topic-spinner1').show();
        $(this).prop('disabled', true);
        var form = $('#EditCategoryForm')[0];
        var formData = new FormData(form);
        //console.log(formData);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: BASE_URL + "/admin/category/edit_employment_type",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
    
            success: function(data) {
                $('#topic-spinner1').hide();
                $('#SubmitEditCategoryBtn').prop('disabled', false);
                $('#EditCategoryModal').modal('hide');
                //console.log(data);
                if (data['status'] == 1) {
                    toastr["success"](data['msg'], {
                        timeOut: 5000
                    });
                    $('#EditCategoryForm').trigger("reset");
                    dataTable.ajax.reload(null, false)
                } else {
                    toastr["error"](data['msg'], {
                        timeOut: 5000
                    });
                }
            }
        });
    });
    
    });
    
    function deleteType(id) {
    var check = confirm("Are you sure you want to delete this Employment Type?");
    if (check) {
        $(this).prop('disabled', true);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: BASE_URL + "/admin/category/delete_employment_type",
            type: "POST",
            data: {
                id: id
            },
            success: function(data) {
                if (data['status'] == 1) {
                    toastr["success"](data['msg'], {
                        timeOut: 5000
                    });
                    dataTable.ajax.reload();
                } else {
                    toastr["error"](data['msg'], {
                        timeOut: 5000
                    });
                }
            }
        });
    }
    }
    
    function editType(id)
    {
    $(this).prop('disabled',true);
    $.ajax({
        headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        url: BASE_URL+"/admin/category/getEditEmploymentData",
        type: "POST",
        data: {
            id: id
        },
        success: function(data){
            if(data['status']==1){
                $('#EditCategoryModal').modal('show');
                $('#EditName').val(data['data']['employment_type']);
                $('#cat_id').val(data['data']['id']);
            }
        }
    
    });
    }
    
    function updateStatus(id)
    {
    $(this).prop('disabled',true);
    $.ajax({
        headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        url: BASE_URL+"/admin/category/update_employment_status",
        type: "POST",
        data: {
            id: id
        },
        success: function(data){
            if (data['status'] == 1) {
                toastr["success"](data['msg'], {
                    timeOut: 5000
                });
                dataTable.ajax.reload();
            } else {
                toastr["error"](data['msg'], {
                    timeOut: 5000
                });
            }
        }
    
    });
    }