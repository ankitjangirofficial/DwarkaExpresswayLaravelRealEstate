<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Project;
use App\Models\Project_image;
use App\Models\Project_advantage;
use App\Models\Project_amenitie;
use App\Models\Project_detail;
use App\Models\Project_feature;
use App\Models\Category;
use App\Models\Location;
use DB;
use Image;
use Helper;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class ProjectController extends Controller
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
                0 => 'projects.id',
                1 => 'projects.image',
                2 => 'projects.title',
                3 => 'projects.short_description',
                4 => 'projects.location_id',
                5 => 'projects.created_at',
            );
            $totalRecords = Project::get()->count();
            $totalFiltered = $totalRecords;
            $topic_data = Project::select('projects.*')->with('first_image','location');
            $searchString = str_replace("%", "zzempty", $requestData['search']['value']);
            $searchString = str_replace("'", "\'", $searchString);
            if (!empty($requestData['search']['value'])) {
                $topic_data = $topic_data->where(function ($query) use ($searchString) {
                    return $query->where('title', 'LIKE', '%' . $searchString . '%');
                });

                $totalFiltered = Project::where(function ($query) use ($searchString) {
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
                $nestedData[] = (!is_null($item->first_image))?'<img src="'.asset('images/project/thumb').'/'.$item->first_image->thumb.'" width="50px">':'';
                $nestedData[] = $item->title;
                $nestedData[] = '<details><summary>Project Description</summary><p>'.$item->short_description.'</p></details>';
                $nestedData[] = $item->location->name;
                $date = strtotime($item->created_at);
                $nestedData[] = date('d-m-Y g:i:s a', $date);
                if ($item->status == 1) {
                    $class = "fa fa-toggle-on text-success";
                    $title = "Click For Inactive";
                } else {
                    $class = "fa fa-toggle-off text-danger";
                    $title = "Click For Active";
                }
                $deleteLink = '<a href="javascript:void(0);" onclick="deleteCourse(&#39;' . $item->id . '&#39;)" title="Delete"><i class="fa fa-trash" aria-hidden="true"></i></a>';
                $editLink = '<a href="'.url('admin/project/edit_project').'/'.$item->id.'" title="Edit Project"><i class="fa fa-edit" aria-hidden="true"></i></a>';
                $statusLink = '<a href="javascript:void(0);" onclick="updateStatus(&#39;' . $item->id . '&#39;)" title="' . $title . '"><i class="' . $class . '" aria-hidden="true"></i></a>';
                $faqLink = '<a href="'.url('admin/faq/question_list/').'/'.$item->id.'" title="FAQ List"><i class="fa fa-question-circle" aria-hidden="true"></i></a>';

                $nestedData[] = $deleteLink . " | " . $editLink . " | " . $statusLink." | ".$faqLink;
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
        return view('admin/project/index');
    }

    public function create_project()
    {
        $category = Category::where('status',1)->get();
        $location = Location::where('status',1)->get();
        return view('admin/project/create_project',compact('category','location'));
    }

    public function submit_project(Request $request)
    {
        //dd($request->all());
        try{
            $data = array(
                'title' => $request->title,
                'short_description' => $request->short_description,
                'description' => $request->description,
                'category' => $request->category,
                'location' => $request->location,
                'location_image' => $request->location_image,
                'location_url' => $request->location_url,
                'bed' => $request->bed,
                'bath' => $request->bath,
                'area' => $request->area,
                'image' => $request->image,
                'project' => $request->project,
                'price' => $request->price
            );
            $rule = array(
                'title' => 'required|string|max:255',
                'short_description' => 'required|string',
                'description' => 'required|string',
                'category' => 'required|integer|exists:categorys,id',
                'location' => 'required|integer|exists:locations,id',
                'location_image' => 'required|image|mimes:jpg,png,jpeg,svg|max:2048',
                'location_url' => 'required|string',
                'bed' => 'required|string|max:255',
                'bath' => 'required|string|max:255',
                'area' => 'required|string|max:255',
                'price' => 'required|string|max:255',
                'image' => 'required',
                'image.*' => 'image|mimes:jpg,png,jpeg|max:2048',
                'project.detail.name.*' => 'required|string|max:255',
                'project.detail.value.*' => 'required|string|max:255',
                'project.amenitie.icon.*' => 'required|image|mimes:jpg,png,jpeg,svg|max:2048',
                'project.amenitie.value.*' => 'required|string|max:255',
                'project.advantage.value.*' => 'required|string|max:255',
                'project.feature.value.*' => 'required|string|max:255'
            );
            $validator = Validator::make($data,$rule);
            if($validator->fails())
            {
                Session::flash('error_message',$validator->errors()->first());
                return redirect()->back()->withInput()->withErrors($validator);
            }
            else{
                DB::beginTransaction();
                $create['title'] = $request->title;
                $create['short_description'] = $request->short_description;
                $create['description'] = $request->description;
                $create['cat_id'] = $request->category;
                $create['location_id'] = $request->location;
                $create['location_url'] = $request->location_url;
                $create['bed'] = $request->bed;
                $create['bath'] = $request->bath;
                $create['area'] = $request->area;
                $create['price'] = $request->price;
                $create['status'] = 1;
				
				$destinationPath = 'assets/images/project/'; // upload path
				if($request->hasFile('location_image')) {
					$image       = $request->file('location_image');
					$filename    = date('YmdHis') . "-location-image.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath())->encode('webp', 90);              
					//$image_resize->resize(415, 250);
					$image_resize->save(public_path($destinationPath .$filename),80);
					$create['location_image'] = $filename;
				}
                
                $check = Project::where('slug',Str::slug($request->title,'-'))->first();
                if(!is_null($check)){
                    $checkId = Project::orderBy('id','desc')->first();
                    $create['slug'] = Str::slug($request->title,'-').'-'.($checkId->id+1);
                }else{
                    $create['slug'] = Str::slug($request->title,'-');
                }
                $project = new Project($create);
                $project->save();
                
                $destinationThumbPath = 'assets/images/project/thumb/'; // upload path
                foreach($request->image as $img){
                    if($request->hasFile('image')) {
    					$image       = $img;
    					$filename    = date('YmdHis') .uniqid(6). "-project-image.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
    					$image_resize = Image::make($image->getRealPath());
    					$image_resize->save(public_path($destinationPath .$filename),100);
    					//Create Thumbnail...
    					$Thumbname    = date('YmdHis') .uniqid(6). "-project-thumb.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
    					$img = Image::make($image->getRealPath());
    					$img->fit(480,304);
    					$img->save(public_path($destinationThumbPath .$Thumbname),80);
    					$ImageArray['image'] = $filename;
    					$ImageArray['thumb'] = $Thumbname;
    					$ImageArray['project_id'] = $project->id;
    					$createImage = new Project_image($ImageArray);
    					$createImage->save();
    				}
                }
    
                foreach($request->project['detail']['name'] as $key => $vs)
                {
                    $fill['project_id'] = $project->id;
                    $fill['name'] = $vs;
                    $fill['value'] = $request->project['detail']['value'][$key];
                    $detail = new Project_detail($fill);
                    $detail->save();
                }
				
				foreach($request->project['advantage']['value'] as $vs)
                {
                    $fillAdv['project_id'] = $project->id;
                    $fillAdv['value'] = $vs;
                    $advantage = new Project_advantage($fillAdv);
                    $advantage->save();
                }
				
				foreach($request->project['feature']['value'] as $vs)
                {
                    $fillFet['project_id'] = $project->id;
                    $fillFet['value'] = $vs;
                    $feature = new Project_feature($fillFet);
                    $feature->save();
                }
				
				$destinationIconPath = 'assets/images/project/icon/'; // upload path
				foreach($request->project['amenitie']['value'] as $key => $vs)
                {
                    $fillDetail['project_id'] = $project->id;
						$image2       = $request->project['amenitie']['icon'][$key];
						$filename2    = date('YmdHis').uniqid(6) . "-amenitie-icon.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
						$image_resize2 = Image::make($image2->getRealPath())->encode('webp', 90);              
						$image_resize2->resize(150, 150);
						$image_resize2->save(public_path($destinationIconPath .$filename2),80);
						$fillDetail['icon'] = $filename2;
                    $fillDetail['value'] = $vs;
                    $amenitie = new Project_amenitie($fillDetail);
                    $amenitie->save();
                }
                DB::commit();
                Session::flash('success_message','New Project Successfully Created');
                return redirect('admin/project/all_project');
            }
        }catch(\Exception $e){
            DB::rollback();
            Session::flash('error_message',$e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function edit_project($id)
    {
        $data = Project::where('id',$id)->with('detail','amenitie','image','advantage','feature')->first();
        $category = Category::where('status',1)->get();
        $location = Location::where('status',1)->get();
        return view('admin/project/edit_project',compact('data','category','location'));
    }
    
    public function delete_single_image(Request $request)
    {
        if($request->ajax()){
            if ($dl_data = Project_image::find($request->id)) {
                $dl_data->delete();
            }
            return response(array(
                'status' => 1,
                'msg' => 'Image deleted successfully.'
                ),200);
        }
    }
	
	public function delete_single_amenitie(Request $request)
    {
        if($request->ajax()){
            if ($dl_data = Project_amenitie::find($request->id)) {
                $dl_data->delete();
            }
            return response(array(
                'status' => 1,
                'msg' => 'Amenitie deleted successfully.'
                ),200);
        }
    }

    public function update_project(Request $request, $id)
    {
        //dd($request->all());
        try{
            $data = array(
                'title' => $request->title,
                'short_description' => $request->short_description,
                'description' => $request->description,
                'category' => $request->category,
                'location' => $request->location,
                'location_image' => $request->location_image,
                'location_url' => $request->location_url,
                'bed' => $request->bed,
                'bath' => $request->bath,
                'area' => $request->area,
                'price' => $request->price,
                'image' => $request->image,
                'project' => $request->project,
				'project_id' => $id
            );
            $rule = array(
                'title' => 'required|string|max:255',
                'short_description' => 'required|string',
                'description' => 'required|string',
                'category' => 'required|integer|exists:categorys,id',
                'location' => 'required|integer|exists:locations,id',
                'location_image' => 'nullable|image|mimes:jpg,png,jpeg,svg|max:2048',
                'location_url' => 'required|string',
                'bed' => 'required|string|max:255',
                'bath' => 'required|string|max:255',
                'area' => 'required|string|max:255',
                'price' => 'required|string|max:255',
                'image' => 'nullable',
                'image.*' => 'image|mimes:jpg,png,jpeg|max:2048',
                'project.detail.name.*' => 'required|string|max:255',
                'project.detail.value.*' => 'required|string|max:255',
                'project.amenitie.icon.*' => 'nullable|image|mimes:jpg,png,jpeg,svg|max:2048',
                'project.amenitie.value.*' => 'required|string|max:255',
                'project.advantage.value.*' => 'required|string|max:255',
                'project.feature.value.*' => 'required|string|max:255',
				'project_id' => 'required|exists:projects,id'
            );
            $validator = Validator::make($data,$rule);
            if($validator->fails())
            {
                Session::flash('error_message',$validator->errors()->first());
                return redirect()->back()->withInput()->withErrors($validator);
            }
            else{
                DB::beginTransaction();
                $create['title'] = $request->title;
                $create['short_description'] = $request->short_description;
                $create['description'] = $request->description;
                $create['cat_id'] = $request->category;
                $create['location_id'] = $request->location;
                $create['location_url'] = $request->location_url;
                $create['bed'] = $request->bed;
                $create['bath'] = $request->bath;
                $create['area'] = $request->area;
                $create['price'] = $request->price;
				
				$destinationPath = 'assets/images/project/'; // upload path
				if($request->hasFile('location_image')) {
					$image       = $request->file('location_image');
					$filename    = date('YmdHis') . "-location-image.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath())->encode('webp', 90);              
					//$image_resize->resize(415, 250);
					$image_resize->save(public_path($destinationPath .$filename),80);
					$create['location_image'] = $filename;
				}
                
                $project = Project::where('id',$id)->update($create);
                
                $destinationThumbPath = 'assets/images/project/thumb/'; // upload path
				if(!empty($request->image)){
					foreach($request->image as $img){
						if($request->hasFile('image')) {
							$image       = $img;
							$filename    = date('YmdHis') .uniqid(6). "-project-image.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
							$image_resize = Image::make($image->getRealPath());
							$image_resize->save(public_path($destinationPath .$filename),100);
							//Create Thumbnail...
							$Thumbname    = date('YmdHis') .uniqid(6). "-project-thumb.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
							$img = Image::make($image->getRealPath());
							$img->fit(480,304);
							$img->save(public_path($destinationThumbPath .$Thumbname),80);
							$ImageArray['image'] = $filename;
							$ImageArray['thumb'] = $Thumbname;
							$ImageArray['project_id'] = $id;
							$createImage = new Project_image($ImageArray);
							$createImage->save();
						}
					}
				}
				
				// Delete Previous Details......
				Project_detail::where('project_id',$id)->delete();
                foreach($request->project['detail']['name'] as $key => $vs)
                {
                    $fill['project_id'] = $id;
                    $fill['name'] = $vs;
                    $fill['value'] = $request->project['detail']['value'][$key];
                    $detail = new Project_detail($fill);
                    $detail->save();
                }
				
				// Delete Previous advantage......
				Project_advantage::where('project_id',$id)->delete();
				foreach($request->project['advantage']['value'] as $vs)
                {
                    $fillAdv['project_id'] = $id;
                    $fillAdv['value'] = $vs;
                    $advantage = new Project_advantage($fillAdv);
                    $advantage->save();
                }
				
				// Delete Previous feature......
				Project_feature::where('project_id',$id)->delete();
				foreach($request->project['feature']['value'] as $vs)
                {
                    $fillFet['project_id'] = $id;
                    $fillFet['value'] = $vs;
                    $feature = new Project_feature($fillFet);
                    $feature->save();
                }
				
				$destinationIconPath = 'assets/images/project/icon/'; // upload path
				if(!empty($request->project['amenitie'])){
					foreach($request->project['amenitie']['value'] as $key => $vs)
					{
						$fillDetail['project_id'] = $id;
							$image2       = $request->project['amenitie']['icon'][$key];
							$filename2    = date('YmdHis').uniqid(6) . "-amenitie-icon.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
							$image_resize2 = Image::make($image2->getRealPath())->encode('webp', 90);              
							$image_resize2->resize(150, 150);
							$image_resize2->save(public_path($destinationIconPath .$filename2),80);
							$fillDetail['icon'] = $filename2;
						$fillDetail['value'] = $vs;
						$amenitie = new Project_amenitie($fillDetail);
						$amenitie->save();
					}
				}
                DB::commit();
                Session::flash('success_message','Project Successfully Updated');
                return redirect('admin/project/all_project');
            }
        }catch(\Exception $e){
            DB::rollback();
            Session::flash('error_message',$e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function update_project_status(Request $request)
    {
        $response = DB::statement("UPDATE projects SET status =(CASE WHEN (status = 1) THEN '0' ELSE '1' END) where id = $request->id");
        if ($response) {
            return response(array(
                'status' => 1,
                'msg' => "Project Status Successfully updated"
            ), 200);
        } else {
            return response(array(
                'status' => 0,
                'msg' => "Error While updating stauts"
            ), 200);
        }
    }

    public function delete_project(Request $request)
    {

		if ($data = Project::find($request->id)) {
			$data->delete();
			if ($adv_data = Project_advantage::where('project_id',$request->id)) {
				$adv_data->delete();
			}
			if ($dtl_data = Project_detail::where('project_id',$request->id)) {
				$dtl_data->delete();
			}
			if ($amt_data = Project_amenitie::where('project_id',$request->id)) {
				$amt_data->delete();
			}
			if ($fet_data = Project_feature::where('project_id',$request->id)) {
				$fet_data->delete();
			}
			if ($cs_data = Project_image::where('project_id',$request->id)) {
				$cs_data->delete();
			}
			return response(array(
				'status' => 1,
				'msg' => "Course deleted successfully"
			),200);
		}
    }
    
    public function mark_as_featured(Request $request)
    {
        if($request->ajax()){
            $response = DB::statement("UPDATE courses SET is_featured =(CASE WHEN (is_featured = 1) THEN '0' ELSE '1' END) where id = $request->id");
            if ($response) {
                return response(array(
                    'status' => 1,
                    'msg' => "Course Mark as featured Successfully"
                ), 200);
            } else {
                return response(array(
                    'status' => 0,
                    'msg' => "Error While updating stauts"
                ), 200);
            }
        }
    }
}