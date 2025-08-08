@extends('admin.layout.admin')
@section('head_content')
<title>{{Helper::get_admin_info()->site_name}} | Banner Management</title>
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
        <h3 class="card-title">Manage Banners</h3>
        <button type="button" class="btn btn-primary float-right btn-sm" data-toggle="modal" data-target="#addSliderModal"><i class="fa fa-plus-circle"></i> Add New Slider</button>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="slider-table" class="table table-bordered table-striped dataTables-example table-responsive">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Title</th>
                    <th>Discription</th>
                    <th>Image</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- Modal -->
<div class="modal fade" id="addSliderModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Add New Banner</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="add_slider" name="add_slider" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Slider Title</label>
                            <input type="text" class="form-control" name="title" placeholder="Enter Title">
                            <div class="text-danger">{{ $errors->first('title') }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Discription</label>
                            <input type="text" class="form-control" name="discription" placeholder="Enter Discription">
                            <div class="text-danger">{{ $errors->first('discription') }}</div>
                        </div>
                    </div>
                    <!--<div class="col-sm-6">-->
                    <!--    <div class="form-group">-->
                    <!--        <label>Link</label>-->
                    <!--        <input type="text" class="form-control" name="url" placeholder="Enter Redirect url">-->
                    <!--        <div class="text-danger">{{ $errors->first('url') }}</div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="image">Chooes Slider Image</label>
                            <input type="file" required class="form-control" name="image" id="image" required>
                            <div class="text-danger">{{ $errors->first('image') }}</div>
                        </div>
                        <img src="{{asset('images/dummy.png')}}" id="topic_icon" width="100px" />
                    </div>
                    <div class="col-sm-6">
                        <label>Status</label><br>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="rd_1" name="status" class="custom-control-input" value="1">
                            <label class="custom-control-label green" for="rd_1">Active</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="rd_2" name="status" class="custom-control-input" value="0" checked>
                            <label class="custom-control-label red" for="rd_2">Inactive</label>
                            <div class="text-danger">{{ $errors->first('status') }}</div>
                        </div>
                    </div>
                </div>
                <input type="submit" id="addSlider" class="btn btn-success" value="Add Slider" />
                <span id="add_spinner" style="display: none;"><i class="fa fa-spinner fa-spin"></i> Please wait...</span>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="EditSliderModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Edit Banner</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="edit_slider" name="edit_slider" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Slider Title</label>
                            <input type="text" class="form-control" id="edit_title" name="title" placeholder="Enter Title">
                            <div class="text-danger">{{ $errors->first('title') }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Discription</label>
                            <input type="text" class="form-control" name="discription" placeholder="Enter Discription" id="discription">
                            <div class="text-danger">{{ $errors->first('discription') }}</div>
                        </div>
                    </div>
                    <!--<div class="col-sm-6">-->
                    <!--    <div class="form-group">-->
                    <!--        <label>Link</label>-->
                    <!--        <input type="text" class="form-control" name="url" placeholder="Enter Redirect url" id="url">-->
                    <!--        <div class="text-danger">{{ $errors->first('url') }}</div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="image">Chooes Slider Image</label>
                            <input type="file" required class="form-control" name="image" id="slider_image">
                            <div class="text-danger">{{ $errors->first('image') }}</div>
                        </div>
                        <img src="{{asset('images/dummy.png')}}" id="topic_icon1" width="100px" />
                    </div>
                </div>
                <input type="hidden" name="slider_id" id="slider_id" value="">
                <input type="submit" id="editSlider" class="btn btn-success" value="Update Slider" />
                <span id="edit_spinner" style="display: none;"><i class="fa fa-spinner fa-spin"></i> Please wait...</span>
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
                url: BASE_URL + '/admin/slider/slider_list', // json datasource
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

        $("#image").change(function() {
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
    
        $("#slider_image").change(function() {
            readURL1(this);
        });

        /// Add new slider......
        $('#addSlider').click(function(e) {
            e.preventDefault();
            $(this).prop('disabled', true);
            $('#add_spinner').show();
            var form = $('#add_slider')[0];
            var formdata = new FormData(form);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: BASE_URL + "/admin/slider/create_slider",
                type: "POST",
                data: formdata,
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data['status'] == 1) {
                        toastr["success"](data['msg'], {
                            timeOut: 5000
                        });
                        $('#addSlider').prop('disabled', false);
                        $('#add_spinner').hide();
                        $('#addSliderModal').modal('hide');
                        $('#add_slider').trigger("reset");
                        $('#topic_icon').attr('src', BASE_URL + "/images/dummy.png");
                        dataTable.ajax.reload(null, false)
                    } else {
                        toastr["error"](data['msg'], {
                            timeOut: 5000
                        });
                        $('#addSlider').prop('disabled', false);
                        $('#add_spinner').hide();
                    }
                }
            });
        });

        // For Edit Submit modal....
    
    $('#editSlider').click(function(e) {
        e.preventDefault();
        $('#edit_spinner').show();
        $(this).prop('disabled', true);
        var form = $('#edit_slider')[0];
        var formData = new FormData(form);
        //console.log(formData);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: BASE_URL + "/admin/slider/edit_slider",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
    
            success: function(data) {
                $('#edit_spinner').hide();
                $('#editSlider').prop('disabled', false);
                $('#EditSliderModal').modal('hide');
                //console.log(data);
                if (data['status'] == 1) {
                    toastr["success"](data['msg'], {
                        timeOut: 5000
                    });
                    $('#edit_slider').trigger("reset");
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

    function updateStatus(id) {
        $(this).prop('disabled', true);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: BASE_URL + "/admin/slider/update_slider_status",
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

    function deleteSlider(id) {
        var check = confirm("Are you sure you want to delete this Slider?");
        if (check) {
            $(this).prop('disabled', true);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: BASE_URL + "/admin/slider/delete_slider",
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

    function editSlider(id) {
        $(this).prop('disabled', true);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: BASE_URL + "/admin/slider/getEditSliderData",
            type: "POST",
            data: {
                id: id
            },
            success: function(data) {
                if (data['status'] == 1) {
                    $('#EditSliderModal').modal('show');
                    $('#edit_title').val(data['data']['title']);
                    $('#discription').val(data['data']['discription']);
                    $('#url').val(data['data']['url']);
                    $('#topic_icon1').attr('src', ASSET_URL + "/images/slider/" + data['data']['image']);
                    $('#slider_id').val(data['data']['id']);
                }
            }

        });
    }
</script>

@endsection

<style>
    .custom-control-input:checked~.custom-control-label::before {
        color: #fff;
        border-color: #7B1FA2;
    }

    .custom-control-input:checked~.custom-control-label.red::before {
        background-color: red;
    }

    .custom-control-input:checked~.custom-control-label.green::before {
        background-color: #1BFA62;
    }
</style>