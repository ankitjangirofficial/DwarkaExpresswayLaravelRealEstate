<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Admin_setting;
use App\Models\Cms;
use App\Models\Meta;
use App\Models\Testimonial;
use App\Models\General_query;
use App\Helpers\Helper;
use App\Models\Partner;
use App\Models\Faq_topic;
use App\Models\Faq_question;
use App\Models\Slider;
use App\Models\Gallery;
use App\Models\Subscribe_email;
use App\Models\Project;
use App\Models\Location;
use App\Models\Category;
use Image;
use DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('admin:admin');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $cms = Cms::where('type','home')->get();
        $testimonial = Testimonial::where('status',1)->orderBy('id','desc')->get();
        $partner = Partner::where('status',1)->orderBy('id','desc')->get();
        $slider = Slider::where('status',1)->orderBy('id','desc')->get();
        $gallery = Gallery::where('status',1)->orderBy('id','desc')->take(9)->get();
		$location = Location::where('status',1)->orderBy('id','desc')->get();
		$project = Project::where('status',1)->with('first_image','location')->orderBy('id','desc')->get();
        return view('web/index',compact('cms','testimonial','partner','slider','gallery','location','project'));
    }
	
	public function project_list(Request $request)
	{
		$project = Project::where('status',1)->with('first_image','location')->orderBy('id','desc');
		if($request->has('cat')){
			$catid = Category::where('slug',$request->cat)->first();
			$project = $project->where('cat_id',$catid->id);
		}
		if($request->has('location')){
			$locationid = Location::where('slug',$request->location)->first();
			$project = $project->where('location_id',$locationid->id);
		}
		$project = $project->paginate(20);
		$location = Location::where('status',1)->orderBy('id','desc')->get();
		$category = Category::where('status',1)->orderBy('id','desc')->get();
		return view('web/project-list',compact('project','location','category'));
	}
	
	public function project_detail(Request $request,$slug)
	{
		$project = Project::where('slug',$slug)->where('status',1)->with('image','location','category','advantage','amenitie','detail','feature')->first();
		$related = Project::where('status',1)->with('first_image','location')->orderBy('id','desc')->take(10)->get();
		$cms = Cms::where('type','home')->get();
		$faq = Faq_question::where('topic_id',$project->id)->where('status',1)->get();
		return view('web/project-detail',compact('project','related','cms','faq'));
	}
    
    public function getGalleryData(Request $request)
    {
        if($request->ajax())
        {
            $gallery = Gallery::where('status',1)->orderBy('id','desc')->skip($request->skip)->take($request->offset)->get();
            return response(array(
                'status' => ($gallery->count() > 0)?1:0,
                'data' => $gallery,
                'msg' => 'Gallary Data Fetch Successfully.'
                ),200);
        }
    }
	
	public function search(Request $request)
	{
		$searchString = str_replace("%", "zzempty", $request->q);
        $searchString = str_replace("'", "\'", $searchString);
		$project = Project::where('title', 'LIKE', '%' . $searchString . '%')->where('status',1)->with('first_image','location')->orderBy('id','desc')->paginate(20);
		return view('web/search',compact('project'));
	}
    
    public function submitForm(Request $request, $projectId)
    {
		if($request->has('agree_status')){
			$agreeStatus = 1;
		}else{
			$agreeStatus = 0;
		}
		if($request->has('loan_status')){
			$loanStatus = 1;
		}else{
			$loanStatus = 0;
		}
        $data = array(
            'name' => strip_tags($request->name),
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => strip_tags($request->subject),
            'message' => strip_tags($request->message),
            'identity' => strip_tags($request->identity),
            'visit_date' => strip_tags($request->visit_date),
            'agree_status' => strip_tags($agreeStatus),
            'loan_status' => strip_tags($loanStatus),
            'project_id' => strip_tags($projectId),
            //'g-recaptcha-response' => $request->input('g-recaptcha-response')
        );
        $roles = array(
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|max:255',
            'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'subject' => 'required|string|in:Investment,Self Use',
            'message' => 'required|string|max:300',
            'identity' => 'required|in:Individual,Dealer',
            'visit_date' => 'required|date|after_or_equal:today',
            'agree_status' => 'required|in:0,1',
            'loan_status' => 'required|in:0,1',
            'project_id' => 'required|exists:projects,id',
            //'g-recaptcha-response' => 'required|recaptcha'
        );
        // $message = array(
        //     'g-recaptcha-response.recaptcha' => 'Captcha verification failed',
        //     'g-recaptcha-response.required' => 'Please complete the captcha'
        // );
        $validator = Validator::make($data,$roles);
        if($validator->fails())
        {
            Session::flash('error_message',$validator->errors()->first());
            return redirect()->back()->withInput()->withErrors($validator);
        }
        else{
            $general_query = new General_query($data);
            $general_query->save();
            Session::flash('success_message','Your request successfully submit. We will contact you soon');
            return redirect()->back();
        }
    }
    
    /// subscribe for new letter
    public function subscribe(Request $request)
    {
        //dd($request);
        $data = array(
            'email' => $request->subscribe_email
        );
        $roles = array(
            'email' => 'required|email|unique:subscribe_emails,email|max:255'
        );
        $validator = Validator::make($data,$roles);
        if($validator->fails())
        {
            Session::flash('error_message',$validator->errors()->first());
            return redirect()->back()->withInput()->withErrors($validator);
        }
        else{
            $data['email'] = $request->subscribe_email;
            $enquiry = new Subscribe_email($data);
            $enquiry->save();
            Session::flash('success_message','Your request successfully submit.');
            return redirect()->back();
        }
    }
}
