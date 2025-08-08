@extends('admin.layout.admin')
@section('head_content')
<title>{{Helper::get_admin_info()->site_name}} | Testimonial Management</title>
<style>
     .rate {
         float: left;
         height: 46px;
         padding: 0 10px;
         }
         .rate:not(:checked) > input {
         position:absolute;
         display: none;
         }
         .rate:not(:checked) > label {
         float:right;
         width:1em;
         overflow:hidden;
         white-space:nowrap;
         cursor:pointer;
         font-size:30px;
         color:#ccc;
         }
         .rated:not(:checked) > label {
         float:right;
         width:1em;
         overflow:hidden;
         white-space:nowrap;
         cursor:pointer;
         font-size:30px;
         color:#ccc;
         }
         .rate:not(:checked) > label:before {
         content: '★ ';
         }
         .rate > input:checked ~ label {
         color: #ffc700;
         }
         .rate:not(:checked) > label:hover,
         .rate:not(:checked) > label:hover ~ label {
         color: #deb217;
         }
         .rate > input:checked + label:hover,
         .rate > input:checked + label:hover ~ label,
         .rate > input:checked ~ label:hover,
         .rate > input:checked ~ label:hover ~ label,
         .rate > label:hover ~ input:checked ~ label {
         color: #c59b08;
         }
         .star-rating-complete{
            color: #c59b08;
         }
         .rating-container .form-control:hover, .rating-container .form-control:focus{
         background: #fff;
         border: 1px solid #ced4da;
         }
         .rating-container textarea:focus, .rating-container input:focus {
         color: #000;
         }
         .rated {
         float: left;
         height: 46px;
         padding: 0 10px;
         }
         .rated:not(:checked) > input {
         position:absolute;
         display: none;
         }
         .rated:not(:checked) > label {
         float:right;
         width:1em;
         overflow:hidden;
         white-space:nowrap;
         cursor:pointer;
         font-size:30px;
         color:#ffc700;
         }
         .rated:not(:checked) > label:before {
         content: '★ ';
         }
         .rated > input:checked ~ label {
         color: #ffc700;
         }
         .rated:not(:checked) > label:hover,
         .rated:not(:checked) > label:hover ~ label {
         color: #deb217;
         }
         .rated > input:checked + label:hover,
         .rated > input:checked + label:hover ~ label,
         .rated > input:checked ~ label:hover,
         .rated > input:checked ~ label:hover ~ label,
         .rated > label:hover ~ input:checked ~ label {
         color: #c59b08;
         }
</style>
@endsection
@section('content')

<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Testimonial Management</h1>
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
                <h3 class="card-title">Manage Testimonial</h3>
                <button class="btn btn-success btn-sm float-right" id="AddTestimonialBtn"><i class="fa fa-plus-circle"></i> Add New Testimonial</button>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table id="business-table" class="table table-bordered table-striped dataTables-example table-responsive">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Profile Photo</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Discription</th>
                            <th>Rate</th>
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
<div class="modal fade" id="AddTestimonialModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New Testimonial</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="AddTestimonialForm" class="form-group">
                    <label>Name
                        <input type="text" id="AddName" class="form-control" name="name" required>
                    </label><br>
                    <label>Profile Photo
                        <input type="file" id="imgIcon" class="form-control" name="image" required>
                    </label>
                    <img src="{{asset('images/dummy.png')}}" id="topic_icon" width="100px" /><br>
                    <label>Designation
                        <input type="text" id="designation" class="form-control" name="designation" required>
                    </label><br>
                    <label>Choose Rating</label>
                    <div class="row">
                        <div class="rate">
                          <input type="radio" id="star5" class="rate" name="rating" value="5"/>
                          <label for="star5" title="text">5 stars</label>
                          <input type="radio" checked id="star4" class="rate" name="rating" value="4"/>
                          <label for="star4" title="text">4 stars</label>
                          <input type="radio" id="star3" class="rate" name="rating" value="3"/>
                          <label for="star3" title="text">3 stars</label>
                          <input type="radio" id="star2" class="rate" name="rating" value="2">
                          <label for="star2" title="text">2 stars</label>
                          <input type="radio" id="star1" class="rate" name="rating" value="1"/>
                          <label for="star1" title="text">1 star</label>
                       </div>
                   </div>
                   <br>
                    <label>Discription
                        <textarea id="discription" class="form-control" rows="5" cols="50" name="discription" required></textarea>
                    </label>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" id="SubmitTestimonialBtn" class="btn btn-primary"><i class="fa fa-spinner fa-spin" id="topic-spinner" style="display: none;"></i>Save</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal For Add New Topic -->
<div class="modal fade" id="EditTestimonialModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Testimonial Form</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="EditTestimonialForm" class="form-group">
                    <label>Name
                        <input type="text" id="AddName1" class="form-control" name="name" required>
                    </label><br>
                    <label>Profile Photo
                        <input type="file" id="imgIcon1" class="form-control" name="image" required>
                    </label>
                    <img src="{{asset('images/dummy.png')}}" id="topic_icon1" width="100px" /><br>
                    <label>Designation
                        <input type="text" id="designation1" class="form-control" name="designation" required>
                    </label><br>
                    <label>Choose Rating</label>
                    <div class="row">
                        <div class="rate">
                          <input type="radio" id="e_star5" class="rate" name="rating" value="5"/>
                          <label for="e_star5" title="text">5 stars</label>
                          <input type="radio" id="e_star4" class="rate" name="rating" value="4"/>
                          <label for="e_star4" title="text">4 stars</label>
                          <input type="radio" id="e_star3" class="rate" name="rating" value="3"/>
                          <label for="e_star3" title="text">3 stars</label>
                          <input type="radio" id="e_star2" class="rate" name="rating" value="2">
                          <label for="e_star2" title="text">2 stars</label>
                          <input type="radio" id="e_star1" class="rate" name="rating" value="1"/>
                          <label for="e_star1" title="text">1 star</label>
                       </div>
                   </div>
                   <br>
                    <label>Discription
                        <textarea id="discription1" rows="5" cols="50"  class="form-control" name="discription" required></textarea>
                    </label>
                    <input type="hidden" id="testimonial_id" name="testimonial_id" >
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" id="SubmitEditTestimonialBtn" class="btn btn-primary"><i class="fa fa-spinner fa-spin" id="topic-spinner1" style="display: none;"></i>Save changes</button>
            </div>
        </div>
    </div>
</div>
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
    var BASE_URL = "{{URL::to('/')}}";
    var ASSET_URL = "{{asset('/')}}";
</script>
<script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script src="{{asset('admin/page_js')}}/dataTables.min.js"></script>
<script src="{{asset('admin/js')}}/testimonial.js"></script>
@endsection