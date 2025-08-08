@extends('admin.layout.admin')
@section('head_content')
<title>{{Helper::get_admin_info()->site_name}} | Edit Project</title>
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
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Edit Project</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form method="POST" action="{{URL::to('admin/project/submit_edit_project')}}/{{$data->id}}" name="edit_project_form" enctype="multipart/form-data">
    @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="title">Project Title<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="title" id="title" placeholder="Enter Project Title" value="{{old('title',$data->title)}}" required>
                <div class="text-danger">{{ $errors->first('title') }}</div>
            </div>
            <div class="form-group">
                <label for="discription">Short Description<span class="text-danger">*</span></label>
                <textarea class="form-control" name="short_description" placeholder="Enter Project Short Discription" required>{{old('short_discription',$data->short_description)}}</textarea>
                <div class="text-danger">{{ $errors->first('short_discription') }}</div>
            </div>
            <div class="form-group">
                <label for="discription">Description<span class="text-danger">*</span></label>
                <textarea class="form-control" name="description" id="discription" placeholder="Enter Course Discription" required>{{old('discription',$data->description)}}</textarea>
                <div class="text-danger">{{ $errors->first('discription') }}</div>
            </div>
            <div class="form-group">
                <label for="category">Select Category<span class="text-danger">*</span></label>
                <select class="form-control" name="category" id="category" required>
                    <option value="">---Select category---</option>
                    @foreach($category as $ct)
                    <option value="{{$ct->id}}" @if(old('category',$data->cat_id) == $ct->id){{'selected'}}@endif >{{$ct->name}}</option>
                    @endforeach
                </select>
                <div class="text-danger">{{ $errors->first('category') }}</div>
            </div>
            <div class="form-group">
                <label for="location">Select Location<span class="text-danger">*</span></label>
                <select class="form-control" name="location" id="location" required>
                    <option value="">---Select Location---</option>
					@foreach($location as $vs)
                    <option value="{{$vs->id}}" @if(old('location',$data->location_id) == $vs->id){{'selected'}}@endif >{{$vs->name}}</option>
                    @endforeach
                </select>
                <div class="text-danger">{{ $errors->first('location') }}</div>
            </div>
            <div class="form-group">
                <label for="location_image">Location Image<span class="text-danger">*</span></label>
				<img src="{{asset('images/project/'.$data->location_image)}}" width="auto" height="100px" />
                <input type="file" class="form-control" name="location_image" id="location_image" placeholder="Select Location Image">
                <div class="text-danger">{{ $errors->first('location_image') }}</div>
            </div>
            <div class="form-group">
                <label for="location_url">Location URL<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="location_url" id="location_url" placeholder="Enter Location LINK" value="{{old('location_url',$data->location_url)}}" required>
                <div class="text-danger">{{ $errors->first('location_url') }}</div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label for="price">Price<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="price" id="price" placeholder="Enter Project Price" value="{{old('price',$data->price)}}" required>
                <div class="text-danger">{{ $errors->first('price') }}</div>
            </div>
			<div class="form-group col-md-4 col-sm-12">
                <label for="bed">Bed<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="bed" id="bed" placeholder="Enter Number of beds" value="{{old('bed',$data->bed)}}" required>
                <div class="text-danger">{{ $errors->first('bed') }}</div>
            </div>
			<div class="form-group col-md-4 col-sm-12">
                <label for="bath">Bath<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="bath" id="bath" placeholder="Enter Number of bath" value="{{old('bath',$data->bath)}}" required>
                <div class="text-danger">{{ $errors->first('bath') }}</div>
            </div>
			<div class="form-group col-md-4 col-sm-12">
                <label for="area">Area<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="area" id="area" placeholder="Enter area in sqft" value="{{old('area',$data->area)}}" required>
                <div class="text-danger">{{ $errors->first('area') }}</div>
            </div>
            <div class="form-group">
                <label for="image">Select Image<span class="text-danger">*</span></label>
				@forelse($data->image as $key => $vs)
                    <span @if($key == 0) id="img_first" @endif >
                        <img src="{{asset('images/project/'.$vs->image)}}" class="border m-1 doc_img" width="auto" height="150px" />
                        <button type="button" class="btn btn-danger btn-sm position-relative" style="top: -60px; right: 29px;" @if($key == 0) onclick="changeImage(this,{{$vs->id}}) @else onclick="deleteImage(this,{{$vs->id}}) @endif ">&times;</button>
                    </span>
				@empty
				<input type="file" required class="form-control" onchange="readUrl(this)" name="image[]" id="other_image" capture="user" accept=".jpg,.jpeg,.png" hidden>
                <img src="{{asset('images/dummy.png')}}" onclick="imagePreview(this)" data-id="other_image" class="border m-1 doc_img" width="auto" height="150px" />
                @endforelse
                <i class="fa fa-plus-circle fa-3x ml-2 border p-2" onclick="addNewImageRow(this)"></i>
                <div class="text-danger">{{ $errors->first('image') }}</div>
            </div>
			
			<div class="border">
				<div class="col-12 mb-2 bg-light text-center"><h3>Project Details <button type="button" class="btn btn-sm btn-success float-right" onclick="addNewDetail(this)">Add New</button></h3></div>
				@foreach($data->detail as $key => $vs)
				<div class="row">
					<div class="col-md-5 col-sm-12">
						<input type="text" name="project[detail][name][]" class="form-control" placeholder="Value Name" value="{{$vs->name}}" required>
					</div>
					<div class="col-md-5 col-sm-12">
						<input type="text" name="project[detail][value][]" class="form-control" placeholder="Value" value="{{$vs->value}}" required>
					</div>
					@if($key != 0)
					<div class="col-md-2 col-sm-12">
						<button type="button" class="btn btn-sm btn-danger" onclick="removeDetailRow(this)">X</button>
					</div>
					@endif
				</div>
				@endforeach
			</div>
			
			<div class="border mt-3">
				<div class="col-12 mb-2 bg-light text-center"><h3>Project Amenities <button type="button" class="btn btn-sm btn-success float-right" onclick="addNewAmenitie(this)">Add New</button></h3></div>
				@foreach($data->amenitie as $key => $vs)
				<div class="row">
					<div class="col-md-5 col-sm-12">
						<img src="{{asset('images/project/icon/'.$vs->icon)}}" width="auto" height="50px" />
					</div>
					<div class="col-md-5 col-sm-12">
						{{$vs->value}}
					</div>
					@if($key != 0)
					<div class="col-md-2 col-sm-12">
						<button type="button" class="btn btn-sm btn-danger" onclick="deleteAmenitieRow(this,{{$vs->id}})">X</button>
					</div>
					@endif
				</div>
				@endforeach
			</div>
			
			<div class="border mt-3">
				<div class="col-12 mb-2 bg-light text-center"><h3>Project Advantages <button type="button" class="btn btn-sm btn-success float-right" onclick="addNewAdvantage(this)">Add New</button></h3></div>
				@foreach($data->advantage as $key => $vs)
				<div class="row">
					<div class="col-md-5 col-sm-12">
						<input type="text" name="project[advantage][value][]" class="form-control" placeholder="Value" value="{{$vs->value}}" required>
					</div>
					@if($key != 0)
					<div class="col-md-2 col-sm-12">
						<button type="button" class="btn btn-sm btn-danger" onclick="removeAdvantageRow(this)">X</button>
					</div>
					@endif
				</div>
				@endforeach
			</div>
			
			<div class="border mt-3">
				<div class="col-12 mb-2 bg-light text-center"><h3>Project Features <button type="button" class="btn btn-sm btn-success float-right" onclick="addNewFeature(this)">Add New</button></h3></div>
				@foreach($data->feature as $key => $vs)
				<div class="row">
					<div class="col-md-5 col-sm-12">
						<input type="text" name="project[feature][value][]" class="form-control" placeholder="Value" value="{{$vs->value}}" required>
					</div>
					@if($key != 0)
					<div class="col-md-2 col-sm-12">
						<button type="button" class="btn btn-sm btn-danger" onclick="removeFeatureRow(this)">X</button>
					</div>
					@endif
				</div>
				@endforeach
			</div>

        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>
<script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script>
    CKEDITOR.replace( 'discription', {
    } );
</script>
<script>
var BASE_URL = "{{URL::to('/')}}";
</script>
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
$(document).ready(function(){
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
        var image = $(this).val().replace(/C:\\fakepath\\/i, '');
        $('#image_label').text(image);
    });

});
function removeDetailRow(btn){
    $(btn).parent().parent().remove();
}
function addNewDetail(btn){
    $(btn).parent().parent().parent().append(
        '<div class="row">'+
			'<div class="col-md-5 col-sm-12">'+
				'<input type="text" name="project[detail][name][]" class="form-control" placeholder="Value Name" required>'+
			'</div>'+
			'<div class="col-md-5 col-sm-12">'+
				'<input type="text" name="project[detail][value][]" class="form-control" placeholder="Value" required>'+
			'</div>'+
			'<div class="col-md-2 col-sm-12">'+
				'<button type="button" class="btn btn-sm btn-danger" onclick="removeDetailRow(this)">X</button>'+
			'</div>'+
		'</div>'
    );
}

function removeAmenitieRow(btn){
    $(btn).parent().parent().remove();
}

function deleteAmenitieRow(btn,id){
	var check = confirm("Are you sure you want to delete this Amenitie?");
        if (check) {
            $(btn).prop('disabled', true);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: BASE_URL + "/admin/project/delete_single_amenitie",
                type: "POST",
                data: {
                    id: id
                },
                success: function(data) {
                    if (data['status'] == 1) {
                        toastr["success"](data['msg'], {
                            timeOut: 5000
                        });
                        $(btn).parent().parent().remove();
                    } else {
                        toastr["error"](data['msg'], {
                            timeOut: 5000
                        });
                    }
                }
            });
        }
}
function addNewAmenitie(btn){
    $(btn).parent().parent().parent().append(
        '<div class="row">'+
			'<div class="col-md-5 col-sm-12">'+
				'<input type="file" name="project[amenitie][icon][]" class="form-control" placeholder="Select Icon" required>'+
			'</div>'+
			'<div class="col-md-5 col-sm-12">'+
				'<input type="text" name="project[amenitie][value][]" class="form-control" placeholder="Value" required>'+
			'</div>'+
			'<div class="col-md-2 col-sm-12">'+
				'<button type="button" class="btn btn-sm btn-danger" onclick="removeAmenitieRow(this)">X</button>'+
			'</div>'+
		'</div>'
    );
}

function removeAdvantageRow(btn){
    $(btn).parent().parent().remove();
}
function addNewAdvantage(btn){
    $(btn).parent().parent().parent().append(
        '<div class="row">'+
			'<div class="col-md-5 col-sm-12">'+
				'<input type="text" name="project[advantage][value][]" class="form-control" placeholder="Value" required>'+
			'</div>'+
			'<div class="col-md-2 col-sm-12">'+
				'<button type="button" class="btn btn-sm btn-danger" onclick="removeAdvantageRow(this)">X</button>'+
			'</div>'+
		'</div>'
    );
}

function removeFeatureRow(btn){
    $(btn).parent().parent().remove();
}
function addNewFeature(btn){
    $(btn).parent().parent().parent().append(
        '<div class="row">'+
			'<div class="col-md-5 col-sm-12">'+
				'<input type="text" name="project[feature][value][]" class="form-control" placeholder="Value" required>'+
			'</div>'+
			'<div class="col-md-2 col-sm-12">'+
				'<button type="button" class="btn btn-sm btn-danger" onclick="removeFeatureRow(this)">X</button>'+
			'</div>'+
		'</div>'
    );
}

function removeImageGroup(parent){
    $(parent).parent('span').remove();
}

function readUrl(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                var image = $(input).next('img');
                reader.onload = function(e) {
                    $(image).attr('src', e.target.result);
                    //$(image).css('display', 'block');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        
function imagePreview(value){
        var input = $(value).data('id');
        $('#'+input).click();
    }
i = 1;
function addNewImageRow(btn){
    $(btn).before(
        '<span>'+
            '<input type="file" required class="form-control" onchange="readUrl(this)" name="image[]" capture="user" id="other_image_'+i+'" accept=".jpg,.jpeg,.png" hidden>'+
            '<img src="{{asset("images/dummy.png")}}" onclick="imagePreview(this)" data-id="other_image_'+i+'" class="border m-1 doc_img" width="auto" height="150px" />'+
            '<button class="btn btn-danger btn-sm position-relative" style="top: -60px; right: 29px;" onclick="removeImageGroup(this)">&times;</button>'+
        '</span>'
        );
    i++;
}

function changeImage(parent,id){
    if(id != 0){
        var check = confirm("Are you sure you want to delete this Image?");
        if (check) {
            $(parent).prop('disabled', true);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: BASE_URL + "/admin/project/delete_single_image",
                type: "POST",
                data: {
                    id: id
                },
                success: function(data) {
                    if (data['status'] == 1) {
                        toastr["success"](data['msg'], {
                            timeOut: 5000
                        });
                    } else {
                        toastr["error"](data['msg'], {
                            timeOut: 5000
                        });
                    }
                }
            });
        }
    }
    var parent_span = $(parent).parent('span');
    $(parent_span).html('');
    $(parent_span).html(
        '<input type="file" required class="form-control" onchange="readUrl(this)" name="image[]" capture="user" id="other_image" accept=".jpg,.jpeg,.png" hidden>'+
            '<img src="{{asset("images/dummy.png")}}" onclick="imagePreview(this)" data-id="other_image" class="border m-1 doc_img" width="auto" height="150px" />'+
            '<button class="btn btn-danger btn-sm position-relative" style="top: -60px; right: 29px;" onclick="changeImage(this,0)">&times;</button>'
        );
}

// delete single image...
function deleteImage(btn,id){
    var check = confirm("Are you sure you want to delete this Image?");
        if (check) {
            $(btn).prop('disabled', true);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: BASE_URL + "/admin/project/delete_single_image",
                type: "POST",
                data: {
                    id: id
                },
                success: function(data) {
                    if (data['status'] == 1) {
                        toastr["success"](data['msg'], {
                            timeOut: 5000
                        });
                        $(btn).parent('span').remove();
                    } else {
                        toastr["error"](data['msg'], {
                            timeOut: 5000
                        });
                    }
                }
            });
        }
}
</script>
@endsection