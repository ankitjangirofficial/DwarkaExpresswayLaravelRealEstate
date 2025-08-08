@extends('admin.layout.admin')
@section('head_content')
<title>{{Helper::get_admin_info()->site_name}} | Blog Management</title>
@endsection
@section('content')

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
                <h3 class="card-title">Manage Blog</h3>
                <button class="btn btn-success float-right btn-sm" id="AddCategoryBtn"><i class="fa fa-plus-circle"></i> Add New Blog</button>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table id="business-table" class="table table-bordered table-striped dataTables-example table-responsive">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Icon</th>
                            <th>Name</th>
                            <th>Redirect To</th>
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
                <h5 class="modal-title" id="exampleModalLabel">Add New Blog</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="AddCategoryForm" class="form-group">
                    <label>Title</label>
                        <input type="text" class="form-control" name="name" required>
                    <br>
                    <label>Redirect To</label>
                        <input type="text" class="form-control" name="redirect" required>
                    <br>
                    <label>Blog Thumbnail</label>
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
                <h5 class="modal-title" id="exampleModalLabel">Edit Blog Form</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="EditCategoryForm"name="EditCategoryForm" enctype="multipart/form-data">
                    <label>Title</label>
                        <input type="text" id="EditName" class="form-control" name="name" required>
                    <br>
                    <label>Redirect To</label>
                        <input type="text" id="EditRedirect" class="form-control" name="redirect" required>
                    <br>
                    <label>Category Icon</label>
                        <input type="file" id="imgIcon1" class="form-control" name="icon">
                    
                    <img src="{{asset('images/dummy.png')}}" id="topic_icon1" width="100px" />
                    <input type="hidden" class="form-control" name="id" id="blog_id" required>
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
<script src="{{asset('admin/js')}}/blog_category.js"></script>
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
</script>
@endsection