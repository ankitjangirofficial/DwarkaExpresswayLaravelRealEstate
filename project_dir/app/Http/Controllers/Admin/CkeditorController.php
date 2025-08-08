<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Vh_video;
use Image;
use DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class CkeditorController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function file_upload_ck(Request $request)
    {
		$destinationPath = '/assets/images/'; // upload path
		if($request->hasFile('upload')){
			$image       = $request->file('upload');
			$fileName    = date('YmdHis') . "." . $image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName

			$image_resize = Image::make($image->getRealPath());
			$image_resize->save(public_path($destinationPath .$fileName, 60));
			
			$CKEditorFuncNum = $request->input('CKEditorFuncNum');
			$url = asset('images/'.$fileName);
			$msg = 'Image Uploaded Successfully';
			$response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";
			
			@header('content-type: text/html; charset=utf-8');
			echo $response;
		}
    }
}
