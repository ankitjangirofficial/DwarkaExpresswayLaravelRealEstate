@extends('admin.layout.admin')
@section('head_content')
<title>{{Helper::get_admin_info()->site_name}} | CMS Pages Management</title>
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
<section class="content">
    <div class="container-fluid">
        @if(Session::get('success_message'))
        <div class="alert alert-success">
            <strong>Success!</strong> {{Session::get('success_message')}}
        </div>
        @endif
        @if(Session::get('error_message'))
        <div class="alert alert-danger">
            <strong>Error!</strong> {{Session::get('error_message')}}
        </div>
        @endif
    </div><!-- /.End Setting Section-->
</section>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Manage CMS Pages</h3>
        <button class="btn btn-success btn-sm float-right" data-toggle="modal" data-target="#addSliderModal"><i class="fa fa-plus-circle"></i> Create New</button>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="slider-table" class="table table-bordered table-striped dataTables-example table-responsive">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Page Name</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>
    <!-- /.card-body -->
</div>

<!-- Modal -->
<div class="modal fade" id="EditSliderModal" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Edit CMS Page</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="edit_cms" name="edit_cms" enctype="multipart/form-data">
                @csrf
                <div id="formInclude"></div>
                <input type="submit" id="editCms" class="btn btn-success" value="Update CMS Page" />
                <span id="edit_spinner" style="display: none;"><i class="fa fa-spinner fa-spin"></i> Please wait...</span>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="addSliderModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Add New Slider</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="add_gallery" method="POST" name="add_gallery" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Page Name</label>
                            <input type="text" class="form-control" name="type" placeholder="Enter Type of Section" value="home">
                        </div>
                    </div>
                    <div class="col-sm-6" style="display:none;">
                        <div class="form-group">
                            <label>Section Name</label>
                            <input type="text" class="form-control" name="subtype" placeholder="Enter Sub-Type of Section">
                        </div>
                    </div>
                    <div class="col-sm-6" style="display:none;">
                        <div class="form-group">
                            <label>Number Of Box <span class="text-muted small">(Required if box permission checked.)</span></label>
                            <input type="number" class="form-control" name="box" placeholder="Enter number of boxes" value="0">
                        </div>
                    </div>
                    <div class="col-md-12" style="display:none;">
                        <label>Select Permission</label>
                        @foreach($permission as $pr)
                        <p>
					      <div class="col-md-12"><input type="checkbox"  name="permission[]" value="{{$pr['value']}}" @if($pr['value'] == 'title'){{'checked'}}@endif > {{$pr['name']}}
					      @if(!is_null($pr['child']))
					      <ul>
					        @foreach($pr['child'] as $cl)
    						     <li><label><input type="checkbox" name="permission[]" value="{{$cl['value']}}"> {{$cl['name']}}</label></li>
    						  @endforeach
    						 </ul>
						   @endif
						  </div>
						</p>
						@endforeach
                    </div>
                </div>
                <input type="submit" id="addSlider" class="btn btn-success" value="Create CMS" />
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
<script src="https://cdn.ckeditor.com/4.16.2/standard-all/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>

<script>
$('#home_meta_keyword').tagsinput();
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
                url: BASE_URL + '/admin/cms/all_cms_pages', // json datasource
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
    $('#addSlider').click(function(e) {
        e.preventDefault();
        $(this).prop('disabled', true);
        $('#add_spinner').show();
        var form = $('#add_gallery')[0];
        var formdata = new FormData(form);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: BASE_URL + "/admin/cms/create_cms_home",
            type: "POST",
            data: formdata,
            processData: false,
            contentType: false,
            success: function(data) {
                if (data['status'] == 1) {
                    $('#addSlider').prop('disabled', false);
                    $('#add_spinner').hide();
                    $('#add_gallery').trigger("reset");
                    $('#topic_icon').attr('src', BASE_URL + "/images/dummy.png");
                    $('#addSliderModal').modal('hide');
                    dataTable.ajax.reload(null, false)
                    toastr["success"](data['msg'], {
                        timeOut: 5000
                    });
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
       
    $('#editCms').click(function(e) {
        e.preventDefault();
        $('#edit_spinner').show();
        $(this).prop('disabled', true);
        var form = $('#edit_cms')[0];
        var formData = new FormData(form);
        if(CKEDITOR.instances.description){
            formData.append('description', CKEDITOR.instances.description.getData());
        }
        //console.log(formData);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: BASE_URL + "/admin/cms/edit_cms",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
    
            success: function(data) {
                $('#edit_spinner').hide();
                $('#editCms').prop('disabled', false);
                //console.log(data);
                if (data['status'] == 1) {
                    toastr["success"](data['msg'], {
                        timeOut: 5000
                    });
                    $('#edit_cms').trigger("reset");
                    $('#EditSliderModal').modal('hide');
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

    function editCms(id) {
        $(this).prop('disabled', true);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: BASE_URL + "/admin/cms/getEditCmsData",
            type: "POST",
            data: {
                id: id
            },
            success: function(data) {
                if (data['status'] == 1) {
                    $('#EditSliderModal').modal('show');
                    $('#formInclude').html('');
                    $('#formInclude').html(data['html']);
                }
            }

        });
    }
</script>

@endsection