@extends('admin.layout.admin')
@section('head_content')
<title>{{Helper::get_admin_info()->site_name}} | Subcategory Management</title>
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
                <h1 class="m-0 text-dark">Course Subcategory Management</h1>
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
                <h3 class="card-title">Manage Course Subcategory</h3>
                <button class="btn btn-success float-right btn-sm" id="AddCategoryBtn"><i class="fa fa-plus-circle"></i> Add New Subcategory</button>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table id="business-table" class="table table-bordered table-striped dataTables-example table-responsive">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Icon</th>
                            <th>Category Name</th>
                            <th>Parent Category</th>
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
                <h5 class="modal-title" id="exampleModalLabel">Add New Subcategory</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="AddCategoryForm" class="form-group">
                    <label>Subcategory Name</label>
                        <input type="text" id="AddName" class="form-control" name="name" required>
                    <br>
                    <label>Description</label>
                        <textarea id="AddDescription" class="form-control" rows="5" name="discription" required></textarea>
                    <br>
                    <label>Select Parent Category</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">---Select Category---</option>
                            @foreach($category as $vs)
                                <option value="{{$vs->id}}">{{$vs->name}}</option>
                            @endforeach
                        </select>
                    <br>
                    <label>Category Icon
                        <input type="file" id="imgIcon" class="form-control" name="icon" required>
                    </label>
                    <img src="{{asset('images/dummy.png')}}" id="topic_icon" width="100px" />
                    
                    <h4 class="col-12 bg-light p-2 text-center">Meta Details</h4>
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="form-group">
                                <label>Meta Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="meta_title" placeholder="Enter Meta Title">
                                <div class="text-danger">{{ $errors->first('meta_title') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="form-group">
                                <label>Meta Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="meta_description" placeholder="Enter Meta Description"></textarea>
                                <div class="text-danger">{{ $errors->first('meta_description') }}</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="meta_keyword">Search Keyword<span class="text-danger">*</span></label>
                            <input type="text" name="meta_keyword" id="tags-input" class="form-control" placeholder="Enter Search Keyword" required>
                            <div class="text-danger">{{$errors->first('meta_keyword')}}</div>
                        </div>
                    </div>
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
                <h5 class="modal-title" id="exampleModalLabel">Edit Subcategory Form</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="EditCategoryForm" class="form-group">
                    <label>Subcategory Name</label>
                        <input type="text" id="EditName" class="form-control" name="name" required>
                    <br>
                    <label>Description</label>
                        <textarea id="EditDescription" rows="5" class="form-control" name="discription" required></textarea>
                    <br>
                    <label>Select Parent Category</label>
                        <select name="category_id" id="parent_category" class="form-control" required>
                            <option value="">---Select Category---</option>
                            @foreach($category as $vs)
                                <option value="{{$vs->id}}">{{$vs->name}}</option>
                            @endforeach
                        </select>
                    <br>
                    <label>Category Icon
                        <input type="file" id="imgIcon1" class="form-control" name="icon">
                    </label>
                    <img src="{{asset('images/dummy.png')}}" id="topic_icon1" width="100px" />
                    
                    <h4 class="col-12 bg-light p-2 text-center">Meta Details</h4>
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="form-group">
                                <label>Meta Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="EditMetaTitle" name="meta_title" placeholder="Enter Meta Title">
                                <div class="text-danger">{{ $errors->first('meta_title') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="form-group">
                                <label>Meta Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="EditMetaDescription" name="meta_description" placeholder="Enter Meta Description"></textarea>
                                <div class="text-danger">{{ $errors->first('meta_description') }}</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="meta_keyword">Search Keyword<span class="text-danger">*</span></label>
                            <input type="text" name="meta_keyword" id="tags_input2" class="form-control" placeholder="Enter Search Keyword" required>
                            <div class="text-danger">{{$errors->first('meta_keyword')}}</div>
                        </div>
                    </div>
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
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script src="{{asset('admin/page_js')}}/dataTables.min.js"></script>
<script src="{{asset('admin/js')}}/business_subcategory.js"></script>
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
</script>
@endsection