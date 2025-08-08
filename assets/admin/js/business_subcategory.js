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
            url: BASE_URL + '/admin/vehicle/subcategory', // json datasource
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
    
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
    
                reader.onload = function(e) {
                    $('#topic_icon').attr('src', e.target.result);
                    $('#topic_icon').css('display', 'block');
                }
    
                reader.readAsDataURL(input.files[0]);
            }
        }
    
        $("#imgIcon").change(function() {
            readURL(this);
        });
    
        function readURL1(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
    
                reader.onload = function(e) {
                    $('#topic_icon1').attr('src', e.target.result);
                    $('#topic_icon1').css('display', 'block');
                }
    
                reader.readAsDataURL(input.files[0]);
            }
        }
    
        $("#imgIcon1").change(function() {
            readURL1(this);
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
            url: BASE_URL + "/admin/vehicle/create_subcategory",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
    
            success: function(data) {
                $('#topic-spinner').hide();
                $('#SubmitCategoryBtn').prop('disabled', false);
                //console.log(data);
                if (data['status'] == 1) {
                    $('#AddCategoryModal').modal('hide');
                    toastr["success"](data['msg'], {
                        timeOut: 5000
                    });
                    $('#AddCategoryForm').trigger("reset");
                    $('#topic_icon').attr('src',ASSET_URL+"/images/dummy.png");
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
            url: BASE_URL + "/admin/vehicle/edit_subcategory",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
    
            success: function(data) {
                $('#topic-spinner1').hide();
                $('#SubmitEditCategoryBtn').prop('disabled', false);
                //console.log(data);
                if (data['status'] == 1) {
                    $('#EditCategoryModal').modal('hide');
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
    
    function deleteCategory(id) {
    var check = confirm("Are you sure you want to delete this Business Sub-Category?");
    if (check) {
        $(this).prop('disabled', true);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: BASE_URL + "/admin/vehicle/delete_subcategory",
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
    
    function editCategory(id)
    {
    $(this).prop('disabled',true);
    $.ajax({
        headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        url: BASE_URL+"/admin/vehicle/getEditSubCategoryData",
        type: "POST",
        data: {
            id: id
        },
        success: function(data){
            if(data['status']==1){
                $('#EditCategoryModal').modal('show');
                $('#EditName').val(data['data']['name']);
                $('#EditDescription').val(data['data']['discription']);
                $('#parent_category').val(data['data']['cat_id']);
                $('#EditMetaTitle').val(data['data']['meta_title']);
                $('#EditMetaDescription').val(data['data']['meta_description']);
                $('#tags_input2').tagsinput('add', data['data']['meta_keyword']);
                $('#topic_icon1').attr('src',ASSET_URL+"/admin_image/category/"+data['data']['icon']);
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
        url: BASE_URL+"/admin/vehicle/update_subcategory_status",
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