@extends('admin.layout.admin')
@section('head_content')
<title>{{Helper::get_admin_info()->site_name}} | Location Management</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
<style>
    .bootstrap-tagsinput {
        display: block !important;
        line-height: 25px !important;
    }

    .bootstrap-tagsinput .tag {
        background: #9595f5;
        padding: 2px;
        padding-left: 7px;
        font-size: 14px;
        border-radius: 2px;
    }
</style>
@endsection
@section('content')

<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Project Location Management</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{URL::to('admin/dashboard')}}">Home</a></li>>>
                    <a href="{{ URL::previous() }}">
                        <li class="breadcrumb-item active">Back
                    </a></li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content bg-white mb-2">
    <div class="container-fluid">
        @if(Session::get('success_message'))
        <div class="alert alert-success">
            <strong>Success!</strong> {{Session::get('success_message')}}
        </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Manage Project Location</h3>
                <button class="btn btn-success float-right btn-sm" id="AddCategoryBtn"><i class="fa fa-plus-circle"></i> Add New Location</button>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table id="business-table" class="table table-bordered table-striped dataTables-example table-responsive">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Icon</th>
                            <th>Location Name</th>
                            <th>Description</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
            <!-- /.card-body -->
        </div>

</section>


<!-- Modal For Add New Topic -->
<div class="modal fade" id="AddCategoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Location</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="AddCategoryForm" class="form-group">
                    <label>Location Name</label>
                        <input type="text" id="AddName" class="form-control" name="name" required>
                    <br>
                    <label>Description</label>
                        <textarea id="AddDescription" class="form-control" rows="5" name="discription" required></textarea>
                    <br>
                    <label>Location Icon</label>
                        <input type="file" id="imgIcon" class="form-control" name="icon" required>
                    
                    <img src="{{asset('images/dummy.png')}}" id="topic_icon" width="100px" />
                    
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" id="SubmitCategoryBtn" class="btn btn-primary"><i class="fa fa-spinner fa-spin" id="topic-spinner" style="display: none;"></i>Save changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal For Add New Topic -->
<div class="modal fade" id="EditCategoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Location Form</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="EditCategoryForm" name="EditCategoryForm" enctype="multipart/form-data">
                    <label>Location Name</label>
                        <input type="text" id="EditName" class="form-control" name="name" required>
                    <br>
                    <label>Description</label>
                        <textarea id="EditDescription" rows="5" class="form-control" name="discription" required></textarea>
                    <br>
                    <label>Location Icon</label>
                        <input type="file" id="imgIcon1" class="form-control" name="icon">
                    
                    <img src="{{asset('images/dummy.png')}}" id="topic_icon1" width="100px" />
                    
                    <input type="hidden" class="form-control" name="id" id="cat_id" required>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" id="SubmitEditCategoryBtn" class="btn btn-primary"><i class="fa fa-spinner fa-spin" id="topic-spinner1" style="display: none;"></i>Save changes</button>
            </div>
        </div>
    </div>
</div>
<script>
    var BASE_URL = "{{URL::to('/')}}";
    var ASSET_URL = "{{asset('/')}}";
    var CAT_ID = "{{Request::segment(4)}}";
</script>
<script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script src="{{asset('admin/page_js')}}/dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
<script>
// Add remove loading class on body element based on Ajax request status
$(document).on({
    ajaxStart: function(){
        $("body").addClass("loading"); 
    },
    ajaxStop: function(){ 
        $("body").removeClass("loading"); 
    }
});
$('#tags-input').tagsinput();
$('#tags_input2').tagsinput();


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
            url: BASE_URL + '/admin/project/location_list', // json datasource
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
            url: BASE_URL + "/admin/project/create_location",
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
            url: BASE_URL + "/admin/project/edit_location",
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
    var check = confirm("Are you sure you want to delete this Location?");
    if (check) {
        $(this).prop('disabled', true);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: BASE_URL + "/admin/project/delete_location",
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
        url: BASE_URL+"/admin/project/getEditLocationData",
        type: "POST",
        data: {
            id: id
        },
        success: function(data){
            if(data['status']==1){
                $('#EditCategoryModal').modal('show');
                $('#EditName').val(data['data']['name']);
                $('#EditDescription').val(data['data']['discription']);
                $('#topic_icon1').attr('src',ASSET_URL+"/images/location/"+data['data']['icon']);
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
        url: BASE_URL+"/admin/project/update_location_status",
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
</script>
@endsection