<?PHP $permission = json_decode($data->permission,true); ?>
<div class="row">
    @if(in_array('title',$permission))
    <div class="col-md-6 col-sm-12">
        <div class="form-group">
            <label>Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Enter Title" value="{{$data->title}}">
            <div class="text-danger">{{ $errors->first('title') }}</div>
        </div>
    </div>
    @endif
    @if(in_array('subtitle',$permission))
    <div class="col-md-6 col-sm-12">
        <div class="form-group">
            <label>Sub-Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="subtitle" name="subtitle" placeholder="Enter Subtitle" value="{{$data->subtitle}}">
            <div class="text-danger">{{ $errors->first('subtitle') }}</div>
        </div>
    </div>
    @endif
    
    @if(in_array('description',$permission))
    <div class="col-md-12 col-sm-12">
        <div class="form-group">
            <label>Description <span class="text-danger">*</span></label>
            <textarea class="form-control" id="description" name="description" placeholder="Enter Description">{{$data->description}}</textarea>
            <div class="text-danger">{{ $errors->first('description') }}</div>
        </div>
    </div>
    @endif
    
    @if(in_array('image',$permission))
        <div class="col-md-12 col-sm-12">
            <div class="form-group">
                <label>Image <span class="text-danger">*</span></label>
                <input type="file" class="form-control" onchange="readUrl(this)" name="image" id="main_image" accept="image/*" hidden>
                <img src="{{asset('images/cms/'.$data->image)}}" onclick="imagePreview(this)" height="150px" width="auto" data-id="main_image">
                <div class="text-danger">{{ $errors->first('image') }}</div>
            </div>
        </div>
    @endif
    
    @if(in_array('box',$permission))
    <h4 class="col-12 bg-light p-2 text-center">Boxes</h4>
        @foreach($data->box as $key => $vs)
            <div class="col-md-4 col-sm-12 border py-2">
                @if(in_array('box_icon',$permission))
                <label>Select Icon <span class="text-danger">*</span></label>
                <input type="file" class="form-control" name="box[{{$vs->id}}][icon]" placeholder="Select icon image" id="box{{$key}}Image" onchange="readUrl(this)" hidden>
                <img src="{{asset('images/cms')}}/{{$vs->icon}}" onclick="imagePreview(this)" height="150px" width="auto" data-id="box{{$key}}Image">
                <br>
                @endif
                @if(in_array('box_title',$permission))
                <label>Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="box[{{$vs->id}}][title]" placeholder="Enter Title" value="{{$vs->title}}">
                <br>
                @endif
                @if(in_array('box_description',$permission))
                <label>Description <span class="text-danger">*</span></label>
                <textarea class="form-control" name="box[{{$vs->id}}][description]" placeholder="Enter Description">{{$vs->description}}</textarea>
                @endif
                <input type="hidden" name="box_id[]" value="{{$vs->id}}">
            </div>
        @endforeach
    @endif
    
    @if(is_null($data->subtype))
    <h4 class="col-12 bg-light p-2 text-center">Meta Details</h4>
    <div class="col-md-6 col-sm-12">
        <div class="form-group">
            <label>Meta Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="meta_title" name="meta_title" placeholder="Enter Meta Title" value="{{$data->meta->title}}">
            <div class="text-danger">{{ $errors->first('meta_title') }}</div>
        </div>
    </div>
    <div class="col-md-6 col-sm-12">
        <div class="form-group">
            <label>Meta Description <span class="text-danger">*</span></label>
            <textarea class="form-control" id="meta_description" name="meta_description" placeholder="Enter Meta Description">{{$data->meta->description}}</textarea>
            <div class="text-danger">{{ $errors->first('meta_description') }}</div>
        </div>
    </div>
    <div class="col-12">
        <label for="meta_keyword">Search Keyword<span class="text-danger">*</span></label>
        <input type="text" name="meta_keyword" id="tags-input" class="form-control" placeholder="Enter Search Keyword" value="{{$data->meta->keyword}}" required>
        <div class="text-danger">{{$errors->first('meta_keyword')}}</div>
    </div>
    @endif
    
</div>
<input type="hidden" name="id" id="id" value="{{$data->id}}">

<script>
CKEDITOR.addCss('.cke_editable { font-size: 15px; padding: 0em; }');
		
		CKEDITOR.replace('description', {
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
var tagInputEle = $('#tags-input');
tagInputEle.tagsinput();
</script>