@extends('admin.layout.admin')
@section('head_content')
<title>{{Helper::get_admin_info()->site_name}} | FAQ Topic Questions Management</title>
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
                <h3 class="card-title">Manage FAQ Question</h3>
                <button class="btn btn-success float-right btn-sm" id="AddCategoryBtn"><i class="fa fa-plus-circle"></i> Add New Question</button>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table id="business-table" class="table table-bordered table-striped dataTables-example table-responsive">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Question</th>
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
                <h5 class="modal-title" id="exampleModalLabel">Add New Question</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="AddCategoryForm" class="form-group">
                    <label>Question</label>
                        <input type="text" id="add_name" class="form-control" name="name" required>
                    <br>
                    <label>Description</label>
                        <textarea class="form-control" name="description" id="add_description"></textarea>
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
                <h5 class="modal-title" id="exampleModalLabel">Edit Question Form</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="EditCategoryForm" name="EditCategoryForm" enctype="multipart/form-data">
                    <label>Question</label>
                        <input type="text" id="edit_name" class="form-control" name="name" required>
                    <br>
                    <label>Description</label>
                        <textarea class="form-control" name="description" id="edit_description"></textarea>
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
    var TOPIC_ID = {{$topic}};
</script>
<script src="https://cdn.ckeditor.com/4.16.2/standard-all/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script src="{{asset('admin/page_js')}}/dataTables.min.js"></script>
<script src="{{asset('admin/js')}}/faq_question.js"></script>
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
</script>
<script>
CKEDITOR.addCss('.cke_editable { font-size: 15px; padding: 0em; }');
		CKEDITOR.replace('add_description', {
		  filebrowserUploadUrl: "{{route('admin_file_upload_ck', ['_token' => csrf_token()])}}",
		  filebrowserUploadMethod: 'form',
		  extraPlugins: 'image2,uploadimage,embed,autoembed',
          image2_disableResizer: false,
          contentsCss: [
            'https://cdn.ckeditor.com/4.16.2/full-all/contents.css',
            'https://ckeditor.com/docs/ckeditor4/4.16.2/examples/assets/css/widgetstyles.css'
          ],
          embed_provider: '//ckeditor.iframe.ly/api/oembed?url={url}&callback={callback}',
        });
        CKEDITOR.replace('edit_description', {
		  filebrowserUploadUrl: "{{route('admin_file_upload_ck', ['_token' => csrf_token(),'status'=>'edit'])}}",
		  filebrowserUploadMethod: 'form',
          extraPlugins: 'image2,uploadimage,embed,autoembed',
          image2_disableResizer: false,
          contentsCss: [
            'https://cdn.ckeditor.com/4.16.2/full-all/contents.css',
            'https://ckeditor.com/docs/ckeditor4/4.16.2/examples/assets/css/widgetstyles.css'
          ],
          embed_provider: '//ckeditor.iframe.ly/api/oembed?url={url}&callback={callback}',
		});
</script>
@endsection