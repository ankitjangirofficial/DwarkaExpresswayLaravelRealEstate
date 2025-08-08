@extends('admin.layout.admin')
@section('head_content')
<title>{{Helper::get_admin_info()->site_name}} | Blocked User Management</title>
@endsection
@section('content')
<section class="content">
    <div class="container-fluid">
        @if(Session::get('success_message'))
        <div class="alert alert-success">
            <strong>Success!</strong> {{Session::get('success_message')}}
        </div>
        @endif
    </div><!-- /.End Setting Section-->
</section>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Manage Blocked Users</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="slider-table" class="table table-bordered table-striped dataTables-example table-responsive">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- Modal -->
<div class="modal fade" id="configModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">User Configuration</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="update_config" name="update_config" enctype="multipart/form-data">
                @csrf
                <div id="config_data"></div>
                <input type="submit" id="addConfig" class="btn btn-success" value="Save changes" />
                <span id="add_spinner" style="display: none;"><i class="fa fa-spinner fa-spin"></i> Please wait...</span>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    ASSET_URL = '{{ URL::asset('/') }}';
    BASE_URL = '{{ URL::to('/') }}';
</script>

<!-- DataTables -->
<script src="{{asset('admin/page_js')}}/dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<!--<script src="{{URL::to('admin/js')}}/paper_slider.js"></script>-->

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

    $(document).ready(function() {
        dataTable = $('#slider-table').DataTable({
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
                url: BASE_URL + '/admin/user/getBlockedUserData', // json datasource
                type: "post", // method  , by default get
                error: function() { // error handling
                    $(".slider-table-error").html("");
                    $("#slider-table").append('<tbody class="user-table-error"><tr><th colspan="7">No data found in the server</th></tr></tbody>');
                    $("#slider-table_processing").css("display", "none");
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

        /// Add new slider......
        $('#addConfig').click(function(e) {
            e.preventDefault();
            $('#addConfig').prop('disabled', true);
            $('#add_spinner').show();
            var form = $('#update_config')[0];
            var formdata = new FormData(form);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: BASE_URL + "/admin/user/update_config",
                type: "POST",
                data: formdata,
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data['status'] == 1) {
                        $('#addConfig').prop('disabled', false);
                        $('#add_spinner').hide();
                        $('#update_config').trigger("reset");
                        $('#configModal').modal('hide');
                        dataTable.ajax.reload(null, false)
                        toastr["success"](data['msg'], {
                            timeOut: 5000
                        });
                    } else {
                        toastr["error"](data['msg'], {
                            timeOut: 5000
                        });
                        $('#addConfig').prop('disabled', false);
                        $('#add_spinner').hide();
                    }
                }
            });
        });

});

    function updateStatus(id) {
        $(this).prop('disabled', true);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: BASE_URL + "/admin/user/update_user_status",
            type: "POST",
            data: {
                id: id
            },
            success: function(data) {
                if (data['status'] == 1) {
                    toastr["success"](data['msg'], {
                        timeOut: 5000
                    });
                    dataTable.ajax.reload(null, false)
                } else {
                    toastr["error"](data['msg'], {
                        timeOut: 5000
                    });
                    $(this).prop('disabled', false);
                }
            }
        });
    }

    function deleteUser(id) {
        var check = confirm("Are you sure you want to delete this User?");
        if (check) {
            $(this).prop('disabled', true);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: BASE_URL + "/admin/user/delete_user",
                type: "POST",
                data: {
                    id: id
                },
                success: function(data) {
                    if (data['status'] == 1) {
                        toastr["success"](data['msg'], {
                            timeOut: 5000
                        });
                        dataTable.ajax.reload(null, false)
                    } else {
                        toastr["error"](data['msg'], {
                            timeOut: 5000
                        });
                        $(this).prop('disabled', false);
                    }
                }
            });
        }
    }

    function updateConfig(id) {
        $(this).prop('disabled', true);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: BASE_URL + "/admin/user/getEditUserData",
            type: "POST",
            data: {
                id: id
            },
            success: function(data) {
                if (data['status'] == 1) {
                    toastr["success"](data['msg'], {
                            timeOut: 5000
                        });
                    $('#configModal').modal('show');
                    $('#config_data').html('');
                    $('#config_data').html(data['html']);
                }else{
                    toastr["error"](data['msg'], {
                            timeOut: 5000
                        });
                }
            }

        });
    }
</script>

@endsection