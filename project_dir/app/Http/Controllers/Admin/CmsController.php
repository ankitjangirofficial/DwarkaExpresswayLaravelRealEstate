<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Meta;
use App\Models\Cms;
use App\Models\Cms_box;
use DB;
use Image;
use Helper;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class CmsController extends Controller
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
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $requestData = $_REQUEST;
            $columns = array(
                // column index  => database column name
                0 => 'cms_pages.id',
                1 => 'cms_pages.title',
                2 => 'cms_pages.description',
                3 => 'cms_pages.created_at',
            );
            $totalRecords = Cms::whereNull('subtype')->get()->count();
            $totalFiltered = $totalRecords;
            $topic_data = Cms::whereNull('subtype');
            $searchString = str_replace("%", "zzempty", $requestData['search']['value']);
            $searchString = str_replace("'", "\'", $searchString);
            if (!empty($requestData['search']['value'])) {
                $topic_data = $topic_data->where(function ($query) use ($searchString) {
                    return $query->where('title', 'LIKE', '%' . $searchString . '%');
                });

                $totalFiltered = Cms::whereNull('subtype')->where(function ($query) use ($searchString) {
                    return $query->where('title', 'LIKE', '%' . $searchString . '%');
                })->get()->count();
            }

            $orderColumn = $columns[$requestData['order'][0]['column']];
            $orderColumnDir = $requestData['order'][0]['dir'];
            $limit = $requestData['length'];
            $offset = $requestData['start'];
            $topic_data = $topic_data->offset($offset)->limit($limit)->orderBy($orderColumn, $orderColumnDir)->get();
            $data = array();
            $i = $offset;
            foreach ($topic_data as $item) {
                $i++;
                $nestedData = array();
                $nestedData[] = $i;
                $nestedData[] = $item->title;
                $nestedData[] = substr(strip_tags($item->description),0,50).'...';
                $nestedData[] = $item->type;
                $date = strtotime($item->created_at);
                $nestedData[] = date('d-m-Y g:i:s a', $date);

                $editLink = '<a href="javascript:void(0);" onclick="editCms(&#39;' . $item->id . '&#39;)" title="Edit Registrar"><i class="fa fa-edit" aria-hidden="true"></i></a>';
                $sectionLink = '<a href="'.url('admin/cms/section/'.$item->type).'" title="Manage Sections"><button class="btn btn-success btn-sm">Edit Section</button></a>';

                $nestedData[] = $editLink.' | '.$sectionLink;
                $data[] = $nestedData;
            }
            $json_data = array(
                "draw" => intval($requestData['draw']),
                "recordsTotal" => intval($totalRecords),
                "recordsFiltered" => intval($totalFiltered),
                "data" => $data
            );

            return json_encode($json_data);
        }
        $permission = Helper::getCMSPermissionList();
        return view('admin/cms/index',compact('permission'));
    }

    public function edit_cms(Request $request)
    {
        if($request->ajax()){
            $cms = Cms::where('id',$request->id)->first();
            $permissions = json_decode($cms->permission,true);
            $request['type'] = $cms->type;
            //dd($request->all());
            $data = array(
                'title' =>  $request->title,
                'subtitle' =>  $request->subtitle,
                'description'   =>   $request->description,
                'image'   =>   $request->image,
                'box' => $request->box,
                'meta_title' =>  $request->meta_title,
                'meta_description'   =>   $request->meta_description,
                'meta_keyword'   =>   $request->meta_keyword,
                'id'   =>   $request->id
            );
            $rules = array(
                'id' => 'required|integer|exists:cms_pages,id',
                'meta_title' => 'required_if:type,!=,home|max:255',
                'meta_description' => 'required_if:type,!=,home|max:255',
                'meta_keyword' => 'required_if:type,!=,home|max:255'
            );
            foreach($permissions as $vs){
                if(in_array($vs,['title','subtitle'])){
                    $rules[$vs] = 'required|string|max:255';
                }elseif(in_array($vs,['description'])){
                    $rules[$vs] = 'required|string|max:5000';
                }elseif(in_array($vs,['box'])){
                    if(in_array($vs,['box_title'])){
                        $rules[$vs.'.*.title'] = 'required|string|max:255';
                    }elseif(in_array($vs,['box_description'])){
                        $rules[$vs.'.*.description'] = 'required|string|max:500';
                    }
                    $rules[$vs.'.*.icon'] = 'nullable|image|max:2048|mimes:jpg,png,jpeg';
                }elseif(in_array($vs,['image'])){
                    $rules[$vs] = 'nullable|image|max:2048|mimes:jpg,png,jpeg';
                }
            }
            $validator = Validator::make($data,$rules);
            if($validator->fails())
            {
                return response(array(
                    'status' => 0,
                    'msg' => $validator->errors()->first()
                ),200);
            }
            else{
                //dd($request->all());
                $destinationPath = 'assets/images/cms/'; // upload path
                $boxIcon = [];
                $boxTitle = [];
                $boxDescription = [];
                foreach($permissions as $vs){
                    if(in_array($vs,['title','subtitle','description'])){
                        $fill[$vs] = $request->input($vs);
                    }elseif(in_array($vs,['image'])){
                        if($request->hasFile($vs)) {
        					$image       = $request->file($vs);
        					$filename    = date('YmdHis') . rand(10,99).uniqid(). "-thumb.".$image->getClientOriginalExtension();; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
        					$image_resize = Image::make($image->getRealPath());
        					$image_resize->save(public_path($destinationPath .$filename));
        					$fill[$vs] = $filename;
        				}
                    }
                }
                
                $cmsUpdate = Cms::where('id',$request->id)->update($fill);
                
                if(in_array('box',$permissions)){
                    //dd($request->box_id);
                        foreach($request->box_id as $key => $bx){
                            if($request->hasFile('box.'.$bx.'.icon')) {
            					$image1       = $request->file('box.'.$bx.'.icon');
            					$filename1    = date('YmdHis') .'-'.$bx.'-'. rand(10,99).uniqid(). "-thumb.".$image1->getClientOriginalExtension(); //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
            					$image_resize1 = Image::make($image1->getRealPath());
            					$image_resize1->save(public_path($destinationPath .$filename1));
            					$boxFill[$key]['icon'] = $filename1;
            				}
            				if(isset($request->box[$bx]['title'])) {
            				    $boxFill[$key]['title'] = $request->box[$bx]['title'];
            				}
            				if(isset($request->box[$bx]['description'])) {
            				    $boxFill[$key]['description'] = $request->box[$bx]['description'];
            				}
            				$updateBox = Cms_box::where('id',$bx)->update($boxFill[$key]);
                        }
                    }
                
                if(is_null($cms->subtype)){
                    $meta['title'] = $request->meta_title;
                    $meta['description'] = $request->meta_description;
                    $meta['keyword'] = $request->meta_keyword;
                    $updateMeta = Meta::where('content_id',$request->id)->where('type',$cms->type)->update($meta);
                }
                return response(array(
                    'status' => 1,
                    'msg' => "Cms Page successfully updated"
                ),200);
            }
        }
    }


    public function getEditCmsData(Request $request)
    {
        if($request->ajax())
        {
            $data = Cms::where('id',$request->id)->with('meta','box')->first();
            $html = view('admin/cms/include/edit',compact('data'))->render();
            return response(array(
                'status' => 1,
                'html' => $html,
                'msg' => "Cms Page Data Fetch Successfully"
            ),200);
        }
    }
    
    
    // Home section function start........
    
    public function manage_section(Request $request, $type)
    {
        if ($request->ajax()) {
            $requestData = $_REQUEST;
            $columns = array(
                // column index  => database column name
                0 => 'cms_pages.id',
                1 => 'cms_pages.title',
                2 => 'cms_pages.subtitle',
                3 => 'cms_pages.description',
                4 => 'cms_pages.subtype',
                5 => 'cms_pages.created_at',
            );
            $totalRecords = Cms::where('type',$type)->whereNotNull('subtype')->get()->count();
            $totalFiltered = $totalRecords;
            $topic_data = Cms::where('type',$type)->whereNotNull('subtype');
            $searchString = str_replace("%", "zzempty", $requestData['search']['value']);
            $searchString = str_replace("'", "\'", $searchString);
            if (!empty($requestData['search']['value'])) {
                $topic_data = $topic_data->where(function ($query) use ($searchString) {
                    return $query->where('title', 'LIKE', '%' . $searchString . '%');
                });

                $totalFiltered = Cms::where('type',$type)->whereNotNull('subtype')->where(function ($query) use ($searchString) {
                    return $query->where('title', 'LIKE', '%' . $searchString . '%');
                })->get()->count();
            }

            $orderColumn = $columns[$requestData['order'][0]['column']];
            $orderColumnDir = $requestData['order'][0]['dir'];
            $limit = $requestData['length'];
            $offset = $requestData['start'];
            $topic_data = $topic_data->offset($offset)->limit($limit)->orderBy($orderColumn, $orderColumnDir)->get();
            $data = array();
            $i = $offset;
            foreach ($topic_data as $item) {
                $i++;
                $nestedData = array();
                $nestedData[] = $i;
                $nestedData[] = ((!is_null($item->image))?'<img src="'.asset('images/cms/'.$item->image).'" height="100px" width="auto">':'<span class="text-muted">Not Required</span>');
                $nestedData[] = $item->title;
                $nestedData[] = $item->subtitle;
                $nestedData[] = substr(strip_tags($item->description),0,50).'...';
                $nestedData[] = $item->subtype;
                $date = strtotime($item->created_at);
                $nestedData[] = date('d-m-Y g:i:s a', $date);

                //$deleteLink = '<a href="javascript:void(0);" onclick="deletePincode(&#39;' . $item->id . '&#39;)" title="Delete"><i class="fa fa-trash" aria-hidden="true"></i></a>';
                $editLink = '<a href="javascript:void(0);" onclick="editCms(&#39;' . $item->id . '&#39;)" title="Edit Registrar"><i class="fa fa-edit" aria-hidden="true"></i></a>';

                $nestedData[] = $editLink;
                $data[] = $nestedData;
            }
            $json_data = array(
                "draw" => intval($requestData['draw']),
                "recordsTotal" => intval($totalRecords),
                "recordsFiltered" => intval($totalFiltered),
                "data" => $data
            );

            return json_encode($json_data);
        }
        $permission = Helper::getCMSPermissionList();
        return view('admin/cms/home_section',compact('permission','type'));
    }
    
    public function create_cms_home(Request $request)
    {
        //dd($request->all());
        $data = array(
            'type' => $request->type,
            'subtype' => $request->subtype,
            'box' => $request->box,
            'permission' => $request->permission
            );
        $rules = array(
            'type' => 'required|string|alpha_dash|max:255',
            'subtype' => 'nullable|string|alpha_dash|unique:cms_pages,subtype',
            'box' => 'required|integer|gte:0',
            'permission.*' => 'required|string'
            );
        $validator = Validator::make($data, $rules);
        if($validator->fails()){
            return response(array(
                'status' => 0,
                'msg' => $validator->errors()->first()
                ),200);
        }else{
            $fill['type'] = $request->type;
            $fill['subtype'] = $request->subtype;
            $fill['box_count'] = $request->box;
            $fill['permission'] = json_encode($request->permission,true);
            if(is_null($request->subtype)){
                $fill['title'] = ucwords(str_replace('_',' ',$request->type)).' Page';
            }
            $createCms = new Cms($fill);
            $createCms->save();
            
            if(in_array('box',$request->permission)){
                for($i = 1; $i <= $request->box; $i++){
                    $fill1['cms_id'] = $createCms->id;
                    $createBox = new Cms_box($fill1);
                    $createBox->save();
                }
            }
            if(is_null($request->subtype)){
                $fill2['content_id'] = $createCms->id;
                $fill2['title'] = 'Dummy Page Title';
                $fill2['description'] = 'Dummy Page Description';
                $fill2['keyword'] = 'keyword';
                $fill2['type'] = $createCms->type;
                $createMeta = new Meta($fill2);
                $createMeta->save();
            }
            return response(array(
                'status' => 1,
                'msg' => 'New CMS Section Created successfully.'
                ),200);
        }
    }
    
    public function update_home_meta(Request $request)
    {
        $data = array(
                'title' =>  $request->home_meta_title,
                'description'   =>   $request->home_meta_description,
                'meta_keyword'   =>   $request->home_meta_keyword,
                'id'   =>   $request->meta_id
            );
            $rules = array(
                'title' => 'required|string|max:255',
                'id' => 'required|integer|exists:cms_pages,id',
                'description' => 'required|string|max:255',
                'meta_keyword' => 'required|max:255'
            );
            $validator = Validator::make($data,$rules);
            if($validator->fails())
            {
                Session::flash('error_message',$validator->errors()->first());
                return redirect()->back()->withInput()->withErrors($validator);
            }
            else{
                $fill['title'] = $request->home_meta_title;
                $fill['description'] = $request->home_meta_description;
                $fill['keyword'] = $request->home_meta_keyword;
                $updateMeta = Meta::where('id',$request->meta_id)->update($fill);
                Session::flash('success_message','Home page meta contents updated');
                return redirect()->back();
            }
    }
}