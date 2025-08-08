@extends('admin.layout.admin')
@section('head_content')
<title>{{Helper::get_admin_info()->site_name}} | Setting</title>
@endsection
@section('content')

    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">{{Helper::get_admin_info()->site_name}} Admin Setting</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{URL::to('admin/dashboard')}}">Home</a></li>>>
              <a href="{{ URL::previous() }}"><li class="breadcrumb-item active">Back</a></li>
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
        <!-- ApniExam Setting For Website -->
		<form method="POST" action="{{URL::to('admin/update_setting')}}" class="form-horizontal" id="update_setting" name="update_setting" enctype="multipart/form-data">
			@csrf
			
			<nav>
              <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <button class="nav-link active" id="nav-website-setting-tab" data-toggle="tab" data-target="#nav-website-setting" type="button" role="tab" aria-controls="nav-website-setting" aria-selected="true">Website settings</button>
                <!--<button class="nav-link" id="nav-cms-page-tab" data-toggle="tab" data-target="#nav-cms-page" type="button" role="tab" aria-controls="nav-cms-page" aria-selected="false">Cms pages</button>-->
                <button class="nav-link" id="nav-contact-tab" data-toggle="tab" data-target="#nav-contact" type="button" role="tab" aria-controls="nav-contact" aria-selected="false">Contact</button>
                <!--<button class="nav-link" id="nav-tax-tab" data-toggle="tab" data-target="#nav-tax" type="button" role="tab" aria-controls="nav-tax" aria-selected="false">Tax</button>-->
                <button class="nav-link" id="nav-social-tab" data-toggle="tab" data-target="#nav-social" type="button" role="tab" aria-controls="nav-social" aria-selected="false">Social</button>
              </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
              <div class="tab-pane fade show active" id="nav-website-setting" role="tabpanel" aria-labelledby="nav-website-setting-tab">
                  <div class="row">
    				<div class="col-sm-6">
    				  <div class="form-group">
    					<label>Website Name</label>
    					<input type="text" class="form-control" name="site_name" placeholder="Enter Website Name" value="{{$data->site_name}}">
    					<div class="text-danger">{{ $errors->first('site_name') }}</div>
    				  </div>
    				</div>
    				<div class="col-sm-6">
    				  <div class="form-group">
    					<label>Website Tag Line</label>
    					<input type="text" class="form-control" name="tag_line" placeholder="Enter Tag Line" value="{{$data->tag_line}}">
    					<div class="text-danger">{{ $errors->first('tag_line') }}</div>
    				  </div>
    				</div>
    			 </div>
    			<div class="row">
    				<div class="col-sm-6">
    					 <div class="form-group">
    						<div class="custom-file">
    						  <input type="file" class="custom-file-input" id="site_logo" name="site_logo">
    						  <label class="custom-file-label" for="site_logo">Choose Website Logo file</label>
    						  <div class="text-danger">{{ $errors->first('site_logo') }}</div>
    						  <img src="{{asset('admin_image/image')}}/{{$data->site_logo }}" width="50px"/>
    						</div>
    					 </div>
    				</div>
    				<div class="col-sm-6">
    					 <div class="form-group">
    						<div class="custom-file">
    						  <input type="file" class="custom-file-input" id="profile_logo" name="profile_logo">
    						  <label class="custom-file-label" for="profile_logo">Choose Admin Profile Photo</label>
    						  <div class="text-danger">{{ $errors->first('profile_logo') }}</div>
    						  <img src="{{asset('admin_image/image')}}/{{$data->profile_logo }}" width="50px"/>
    						</div>
    					 </div>
    				</div>
    				<div class="col-sm-6">
    					 <div class="form-group">
    						<div class="custom-file">
    						  <input type="file" class="custom-file-input" id="fav_icon" name="fav_icon">
    						  <label class="custom-file-label" for="fav_icon">Choose Website Fav Icon</label>
    						  <div class="text-danger">{{ $errors->first('fav_icon') }}</div>
    						  <img src="{{asset('admin_image/image')}}/{{$data->fav_icon }}" width="50px"/>
    						</div>
    					 </div>
    				</div>
    			</div>
    			<div class="row">
    				<div class="col-sm-6">
    				  <div class="form-group">
    					<label>Admin Name</label>
    					<input type="text" class="form-control" name="admin_name" placeholder="Enter Admin Name" value="{{$data->admin_name}}">
    					<div class="text-danger">{{ $errors->first('admin_name') }}</div>
    				  </div>
    				</div>
    				<div class="col-sm-6">
    				  <div class="form-group">
    					<label>Disclaimer</label>
    					<textarea class="form-control" name="about" placeholder="Enter About us content">{{$data->about}}</textarea>
    					<div class="text-danger">{{ $errors->first('about') }}</div>
    				  </div>
    				</div>
    			 </div>
              </div>
              
              <!--Website Setting tab end-->
              
              <div class="tab-pane fade" id="nav-cms-page" role="tabpanel" aria-labelledby="nav-cms-page-tab">
                  <div class="row">
                    <div class="col-sm-6">
    				  <div class="form-group">
    					<label>Terms & Condition</label>
    					<textarea class="form-control" name="terms_condition" placeholder="Enter Terms & Condition">{{$data->terms_condition}}</textarea>
    					<div class="text-danger">{{ $errors->first('terms_condition') }}</div>
    				  </div>
        			</div>
        			<div class="col-sm-6">
    				  <div class="form-group">
    					<label>Privacy Policy</label>
    					<textarea class="form-control" name="privacy_policy" placeholder="Enter Privacy Policy">{{$data->privacy_policy}}</textarea>
    					<div class="text-danger">{{ $errors->first('privacy_policy') }}</div>
    				  </div>
    				</div>
                    <div class="col-sm-6">
    				  <div class="form-group">
    					<label>Website scroll message</label>
    					<input type="text" class="form-control" name="web_message" placeholder="Enter message for website users" value="{{$data->web_message}}">
    					<div class="text-danger">{{ $errors->first('web_message') }}</div>
    				  </div>
    				</div>
                  </div>
              </div>
              
              <!--Social tab Start-->
              
              <div class="tab-pane fade" id="nav-social" role="tabpanel" aria-labelledby="nav-social-tab">
                  <div class="row">
                    <div class="col-sm-6">
    				  <div class="form-group">
    					<label>LinkedIn Profile</label>
    					<input type="text" class="form-control" name="linkedin" placeholder="Enter LinkedIn Profile URL" value="{{$data->linkedin}}">
    					<div class="text-danger">{{ $errors->first('linkedin') }}</div>
    				  </div>
        			</div>
        			<div class="col-sm-6">
    				  <div class="form-group">
    					<label>Instagram Profile</label>
    					<input type="text" class="form-control" name="instagram" placeholder="Enter Instagram Profile URL" value="{{$data->instagram}}">
    					<div class="text-danger">{{ $errors->first('instagram') }}</div>
    				  </div>
        			</div>
        			<div class="col-sm-6">
    				  <div class="form-group">
    					<label>Facebook Profile</label>
    					<input type="text" class="form-control" name="facebook" placeholder="Enter Facebook Profile URL" value="{{$data->facebook}}">
    					<div class="text-danger">{{ $errors->first('facebook') }}</div>
    				  </div>
        			</div>
        			<div class="col-sm-6">
    				  <div class="form-group">
    					<label>YouTube Channel</label>
    					<input type="text" class="form-control" name="youtube" placeholder="Enter YouTube Channel URL" value="{{$data->youtube}}">
    					<div class="text-danger">{{ $errors->first('youtube') }}</div>
    				  </div>
        			</div>
        			<div class="col-sm-6">
    				  <div class="form-group">
    					<label>Twitter Profile</label>
    					<input type="text" class="form-control" name="twitter" placeholder="Enter Twitter Profile URL" value="{{$data->twitter}}">
    					<div class="text-danger">{{ $errors->first('twitter') }}</div>
    				  </div>
        			</div>
                  </div>
              </div>
              
              <!--cms page tab end-->
              
              <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
                  <div class="row">
    				<div class="col-sm-6">
    				  <div class="form-group">
    					<label>Company Address</label>
    					<textarea class="form-control" name="company_address" rows="13" placeholder="Enter Privacy Policy">{{$data->company_address}}</textarea>
    					<div class="text-danger">{{ $errors->first('company_address') }}</div>
    				  </div>
    				</div>
    				<div class="col-sm-6">
    				  <div class="form-group">
    					<!--<label>Company GSTIN Number</label>-->
    					<input type="text" class="form-control" name="gst_number" placeholder="Enter GSTIN Number" value="{{$data->gst_number}}" hidden>
                        <div class="text-danger">{{ $errors->first('gst_number') }}</div><br>
                        <label>Mobile Number</label>
                        <input type="number" class="form-control" name="mobile" placeholder="Enter Your Phone Number" value="{{$data->mobile}}">
                        <div class="text-danger">{{ $errors->first('mobile') }}</div><br>
                        <label>Hr Mobile Number</label>
                        <input type="number" class="form-control" name="support_mobile" placeholder="Enter Your HR Dept. Phone Number" value="{{$data->support_mobile}}">
                        <div class="text-danger">{{ $errors->first('support_mobile') }}</div><br>
                        <label>General Email Id</label>
                        <input type="email" class="form-control" name="email" placeholder="Enter Your General Email Id" value="{{$data->email}}">
                        <div class="text-danger">{{ $errors->first('email') }}</div><br>
                        <label>Support Email Id</label>
                        <input type="email" class="form-control" name="support_email" placeholder="Enter Your Support Email Id" value="{{$data->support_email}}">
    					<div class="text-danger">{{ $errors->first('support_email') }}</div><br>
    				  </div>
    				</div>
    			 </div>
              </div>
              
              <!--contact tab end-->
              
              <div class="tab-pane fade" id="nav-tax" role="tabpanel" aria-labelledby="nav-tax-tab">
                  <div class="row">
    				<div class="col-sm-6">
    				  <div class="form-group">
    					<label>Tax <small class="text-muted">(In %)</small></label>
    					<input type="number" class="form-control" name="tax" value="{{$data->tax}}" placeholder="Enter Tax value">
    					<div class="text-danger">{{ $errors->first('tax') }}</div>
    				  </div>
    				</div>
    			 </div>
              </div>
              
              <!--Tax tab end-->
              
            </div>
			<input type="submit" class="btn btn-success" value="Update setting"/>
		</form>
      </div><!-- /.End Setting Section-->
    </section>
<script src="https://cdn.ckeditor.com/4.16.2/standard-all/ckeditor.js"></script>
<script>
CKEDITOR.addCss('.cke_editable { font-size: 15px; padding: 2em; }');
		
		CKEDITOR.replace('terms_condition', {
		  toolbarGroups: [{
              "name": "basicstyles",
              "groups": ["basicstyles"]
            },
            {
              "name": "paragraph",
              "groups": ["list", "blocks", "align"]
            },
            {
              "name": "document",
              "groups": ["mode"]
            },
            {
              "name": "insert",
              "groups": ["insert"]
            },
            {
              "name": "styles",
              "groups": ["styles","links"]
            },
            { "name": 'colors', "groups": [ 'TextColor', 'BGColor' ] }
          ],
		  filebrowserUploadUrl: "{{route('admin_file_upload_ck', ['_token' => csrf_token() ])}}",
		  filebrowserUploadMethod: 'form',
		  extraPlugins: 'image2,uploadimage,embed,autoembed,justify,colorbutton,colordialog',
		  removePlugins: 'sourcearea',
          image2_disableResizer: false,
          contentsCss: [
            'https://cdn.ckeditor.com/4.16.2/full-all/contents.css',
            'https://ckeditor.com/docs/ckeditor4/4.16.2/examples/assets/css/widgetstyles.css'
          ],
          embed_provider: '//ckeditor.iframe.ly/api/oembed?url={url}&callback={callback}',
        });
        CKEDITOR.replace('about', {
		  toolbarGroups: [{
              "name": "basicstyles",
              "groups": ["basicstyles"]
            },
            {
              "name": "paragraph",
              "groups": ["list", "blocks", "align"]
            },
            {
              "name": "document",
              "groups": ["mode"]
            },
            {
              "name": "insert",
              "groups": ["insert"]
            },
            {
              "name": "styles",
              "groups": ["styles","links"]
            },
            { "name": 'colors', "groups": [ 'TextColor', 'BGColor' ] }
          ],
		  filebrowserUploadUrl: "{{route('admin_file_upload_ck', ['_token' => csrf_token() ])}}",
		  filebrowserUploadMethod: 'form',
		  extraPlugins: 'image2,uploadimage,embed,autoembed,justify,colorbutton,colordialog',
		  removePlugins: 'sourcearea',
          image2_disableResizer: false,
          contentsCss: [
            'https://cdn.ckeditor.com/4.16.2/full-all/contents.css',
            'https://ckeditor.com/docs/ckeditor4/4.16.2/examples/assets/css/widgetstyles.css'
          ],
          embed_provider: '//ckeditor.iframe.ly/api/oembed?url={url}&callback={callback}',
		});
        CKEDITOR.replace('privacy_policy', {
		  toolbarGroups: [{
              "name": "basicstyles",
              "groups": ["basicstyles"]
            },
            {
              "name": "paragraph",
              "groups": ["list", "blocks", "align"]
            },
            {
              "name": "document",
              "groups": ["mode"]
            },
            {
              "name": "insert",
              "groups": ["insert"]
            },
            {
              "name": "styles",
              "groups": ["styles","links"]
            },
            { "name": 'colors', "groups": [ 'TextColor', 'BGColor' ] }
          ],
		  filebrowserUploadUrl: "{{route('admin_file_upload_ck', ['_token' => csrf_token() ])}}",
		  filebrowserUploadMethod: 'form',
		  extraPlugins: 'image2,uploadimage,embed,autoembed,justify,colorbutton,colordialog',
		  removePlugins: 'sourcearea',
          image2_disableResizer: false,
          contentsCss: [
            'https://cdn.ckeditor.com/4.16.2/full-all/contents.css',
            'https://ckeditor.com/docs/ckeditor4/4.16.2/examples/assets/css/widgetstyles.css'
          ],
          embed_provider: '//ckeditor.iframe.ly/api/oembed?url={url}&callback={callback}',
		});
</script>
 @endsection