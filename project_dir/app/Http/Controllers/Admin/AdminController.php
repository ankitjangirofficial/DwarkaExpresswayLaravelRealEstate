<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Admin_setting;
use App\Models\App_setting;
use App\Models\CkImage;
use App\Models\Blog_post;
use App\Models\User;
use DB;
use URL;
use Image;
use Helper;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('admin:admin');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
	{
	   // $user = User::where('mobile','9694789597')->first();
	   // $token = $user->createToken('user', ['user:verified']);
				//     $token = $token->plainTextToken;
	   // dd($token);
        $visitorData = 500;
        $total_post = 500;
        $total_views = 500;
        $total_comment = 500;
        
        $fcmuser = 500;
        
		return view('admin/index',compact('visitorData','fcmuser','total_post','total_views','total_comment'));
	}
	public function setting()
	{
		$data = Admin_setting::first();
		return view('admin.setting',compact('data'));
	}
	
	public function file_upload_ck(Request $request)
    {
		$destinationPath = 'assets/admin_image/image/cke_image/'; // upload path
		if($request->hasFile('upload')){
			$image       = $request->file('upload');
			$fileName    = date('YmdHis') . "-Viral24-News-".uniqid().".jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName

			$image_resize = Image::make($image->getRealPath())->encode('webp', 90);
			$width = $image_resize->width();
			$height = $image_resize->height();
			
            $image_resize->sharpen(10);
            
// 			$watermark = Image::make(asset('admin_image/image').'/'.Helper::get_admin_info()->watermark)->resize(round($width/2.4), null, function ($constraint) {
//                     $constraint->aspectRatio();
//                 })->opacity(25)->colorize(100, 100, 100);
                
//             $image_resize->insert($watermark,'center');
            
            // logo shadow white...
            // $logo2 = Image::make(url('admin_image/image').'/'.Helper::get_admin_info()->site_logo)->resize(round($width/6), null, function ($constraint) {
            //         $constraint->aspectRatio();
            //     })->opacity(50)->colorize(100, 100, 100);
                
            // $image_resize->insert($logo2,'top-right',round(($width*1)/100)-2,round(($width*1)/100)-2);
            // logo shadow End white...
               
               $logo = Image::make(asset('admin_image/image').'/'.Helper::get_admin_info()->photo_logo)->resize(round($width/6), null, function ($constraint) {
                    $constraint->aspectRatio();
                });
                
            $image_resize->insert($logo,'top-right',round(($width*1)/100),round(($width*1)/100));
            if($image_resize->width() > '500'){
                $image_resize->resize(500, null, function ($constraint) {
                    $constraint->aspectRatio();
                });
            }           
			$image_resize->save(public_path($destinationPath .$fileName),90);
			$fill['image'] = $fileName;
            $fill['thumb'] = $fileName;
            if(!$request->has('amp;status')){
                $post_id = Blog_post::orderBy('id','desc')->first();
                $fill['post_id'] = $post_id->id+1;
            }else{
                $fill['post_id'] = 0;
            }
            $ckImage = new CkImage($fill);
            $ckImage->save();
			
			$CKEditorFuncNum = $request->input('CKEditorFuncNum');
			$url = asset('admin_image/image/cke_image/'.$fileName);
			//$msg = 'Image Uploaded Successfully';
			$response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url')</script>";
			
			@header('content-type: text/html; charset=utf-8');
			echo $response;
		}
    }
	
	public function update_setting(Request $request)
    {
		// dd($request);
		// die();
		$this->validate($request,[
		'site_name'=>'required',
		'tag_line'=>'required',
		'admin_name'=>'required',
		'company_address'=>'required',
		'terms_condition'=>'required',
		'privacy_policy'=>'required',
		'about'=>'required',
		'web_message'=>'required',
		'gst_number'=>'required',
		'mobile'=>'required',
		'support_mobile'=>'required',
		'email'=>'required',
		'support_email'=>'required|email',
		'site_logo'  => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
		'profile_logo'  => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
		'fav_icon'  => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
		'watermark'  => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
		'photo_logo'  => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
		'tax'  => 'required|numeric|gte:0',
		'linkedin'  => 'nullable|string|max:255',
		'instagram'  => 'nullable|string|max:255',
		'facebook'  => 'nullable|string|max:255',
		'youtube'  => 'nullable|string|max:255',
		'twitter'  => 'nullable|string|max:255',
		]);
		
		$destinationPath = 'assets/admin_image/image/'; // upload path
		
		if(!empty($request->file('site_logo'))) {

		$image       = $request->file('site_logo');
		$filename    = date('YmdHis') . $image->getClientOriginalExtension(); //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName

		$image_resize = Image::make($image->getRealPath());              
		//$image_resize->resize(150, 150);
		$image_resize->save(public_path($destinationPath .$filename));
		$data['site_logo'] = $filename;
		}
		if(!empty($request->file('profile_logo'))) {

		$image       = $request->file('profile_logo');
		$filename    = date('YmdHis') . $image->getClientOriginalExtension(); //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName

		$image_resize = Image::make($image->getRealPath());              
		//$image_resize->resize(200, 200);
		$image_resize->save(public_path($destinationPath .$filename));
		$data['profile_logo'] = $filename;
		}
		if(!empty($request->file('watermark'))) {

		$image       = $request->file('watermark');
		$filename    = date('YmdHis') . "watermark".$image->getClientOriginalExtension(); //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName

		$image_resize = Image::make($image->getRealPath());              
		//$image_resize->resize(200, 200);
		$image_resize->save(public_path($destinationPath .$filename));
		$data['watermark'] = $filename;
		}
		if(!empty($request->file('photo_logo'))) {
    		$image       = $request->file('photo_logo');
    		$filename    = date('YmdHis') . "photo_logo".$image->getClientOriginalExtension(); //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
    		$image_resize = Image::make($image->getRealPath());              
    		//$image_resize->resize(200, 200);
    		$image_resize->save(public_path($destinationPath .$filename));
    		$data['photo_logo'] = $filename;
		}
		if(!empty($request->file('fav_icon'))) {
    		$image       = $request->file('fav_icon');
    		$filename    = date('YmdHis') . "fav_icon".$image->getClientOriginalExtension(); //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
    		$image_resize = Image::make($image->getRealPath());
    		$image_resize->fit(200);
    		$image_resize->save(public_path($destinationPath .$filename));
    		$data['fav_icon'] = $filename;
		}
		// $data =$request->all();
		 $data['site_name'] = $request->site_name;
		 $data['tag_line'] = $request->tag_line;
		 $data['admin_name'] = $request->admin_name;
		 $data['web_message'] = $request->web_message;
		 $data['gst_number'] = $request->gst_number;
		 $data['mobile'] = $request->mobile;
		 $data['support_mobile'] = $request->support_mobile;
		 $data['email'] = $request->email;
		 $data['support_email'] = $request->support_email;
		 $data['terms_condition'] = $request->terms_condition;
		 $data['privacy_policy'] = $request->privacy_policy;
		 $data['about'] = $request->about;
		 $data['company_address'] = $request->company_address;
		 $data['tax'] = $request->tax;
		 $data['linkedin'] = $request->linkedin;
		 $data['instagram'] = $request->instagram;
		 $data['facebook'] = $request->facebook;
		 $data['youtube'] = $request->youtube;
		 $data['twitter'] = $request->twitter;
		$setting = Admin_setting::first();
		$setting->fill($data)->save();
		Session::flash('success_message', 'Setting has been updated successfully!');
        return redirect()->back();
    }
    
    public function change_password()
    {
        return view('admin/change_password');
    }
    
    public function create_new_password(Request $request)
    {
        //dd($request);
        $rule = array(
            'old_password'     => 'required',
            'new_password'     => 'required|min:8',
            'confirm_password' => 'required|same:new_password',
        );

        $data = $request->all();
        $current_password = Auth::guard('admin')->user()->password;
        $validator = Validator::make($data, $rule);
        if($validator->fails())
        {
            Session::flash('error_message',$validator->errors()->first());
            return redirect()->back()->withInput()->withErrors($validator);
        }

        elseif(Hash::check($request->old_password, $current_password)){
            $admin_id = Auth::guard('admin')->user()->id;
            $fill['password']= Hash::make($request['new_password']);
            $admin = Admin::findOrFail($admin_id);
            $admin->fill($fill)->save();
            Session::flash('success_message','Your Password Successfully Changed');
            return redirect()->back();
            
        }else{

           Session::flash('error_message','You have entered wrong password');
             return back()->with('error','You have entered wrong password');
        }
    }
}
