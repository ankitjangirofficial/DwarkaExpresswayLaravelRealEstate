<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Faq_topic;
use App\Models\Faq_question;
use DB;
use URL;
use Image;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class FAQController extends Controller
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
				0 => 'faq_topics.id',
				1 => 'faq_topics.icon',
				2 => 'faq_topics.name',
				3 => 'faq_topics.created_at',
			);
			$totalRecords = Faq_topic::get()->count();
			$totalFiltered = $totalRecords;
			$topic_data = Faq_topic::select('faq_topics.*')->withCount('question');
			$searchString = str_replace("%", "zzempty", $requestData['search']['value']);
			$searchString = str_replace("'", "\'", $searchString);
			if (!empty($requestData['search']['value']))
			{
				 $topic_data=$topic_data->where(function($query) use ($searchString) {
				   return $query->where('name','LIKE','%'.$searchString.'%');
				});
				
				$totalFiltered=Faq_topic::where(function($query) use ($searchString) {
					return $query->where('name','LIKE','%'.$searchString.'%');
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
				$nestedData[] = '<img src="'.asset('images/faq/topic').'/'.$item->icon.'" width="50px">';
				$nestedData[] = $item->name;
				$nestedData[] = $item->question_count;
				$date = strtotime($item->created_at);
                $nestedData[] = date('d-m-Y g:i:s a', $date);
                if ($item->status == 1) {
                    $class = "fa fa-toggle-on text-success";
                    $title = "Click For Inactive";
                } else {
                    $class = "fa fa-toggle-off text-danger";
                    $title = "Click For Active";
                }
				  $deleteLink = '<a href="javascript:void(0);" onclick="deleteCategory(&#39;'.$item->id.'&#39;)" title="Delete"><i class="fa fa-trash" aria-hidden="true"></i></a>';
                  $editLink = '<a href="javascript:void(0);" onclick="editCategory(&#39;'.$item->id.'&#39;)" title="Edit"><i class="fa fa-edit" aria-hidden="true"></i></a>';
                  $statusLink = '<a href="javascript:void(0);" onclick="updateStatus(&#39;'.$item->id.'&#39;)" title="' . $title . '"><i class="' . $class . '" aria-hidden="true"></i></a>';
                  $addLink = '<a href="'.url('admin/faq/question_list/'.$item->id).'" title="Add New Question"><i class="fa fa-plus" aria-hidden="true"></i></a>';
                  
				 $nestedData[] = $addLink." | ".$deleteLink." | ".$editLink." | ".$statusLink;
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
		return view('admin/faq/index');
    }
    
    public function create_topic(Request $request)
	{
		if($request->ajax())
		{
			$data = array(
			'name' => $request->name,
			'icon' => $request->icon
			);
			$rules = array(
			'name' => 'required|string|max:255',
			'icon' => 'required|image|mimes:jpeg,png,jpg|max:2048'
			);
			$validator = Validator::make($data,$rules);
			if($validator->fails())
			{
				return response(array(
				'status' => 0,
				'msg'  => $validator->errors()->first()
				),200);
			}
			else{
                $data1['name']=$request->name;
                
                $check = Faq_topic::where('slug',Str::slug($request->name,'-'))->first();
                if(!is_null($check)){
                    $checkId = Faq_topic::orderBy('id','desc')->first();
                    $data1['slug'] = Str::slug($request->name,'-').'-'.($checkId->id+1);
                }else{
                    $data1['slug'] = Str::slug($request->name,'-');
                }
                
                $destinationPath = 'assets/images/faq/topic/'; // upload path
				if($request->hasFile('icon')) {
					$image       = $request->file('icon');
					$filename    = date('YmdHis') . "icon.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath());              
					$image_resize->fit(300);
					$image_resize->save(public_path($destinationPath .$filename),80);
					$data1['icon'] = $filename;
				}
				$faq = new Faq_topic($data1);
				$faq->save();
				
				return response(array(
				'status' => 1,
				'msg' => "Topic Created Successfully"
				),200);
			}
		}
    }
    
    public function delete_topic(Request $request)
    {
        if($request->ajax())
        {
            if($data = Faq_topic::where('id',$request->id))
            {
                if($data2 = Faq_question::where('topic_id',$request->id))
                {
                    $data2->delete();
                }
                $data->delete();
                return response(array(
                    'status' => 1,
                    'msg' => "Topic Deleted successfully"
                ),200);
            }
            else{
                return response(array(
                    'status' => 1,
                    'msg' => "Error While deleting Topic!"
                ),200);
            }
        }
    }

    public function getEditTopicData(Request $request)
    {
        if($request->ajax())
        {
            $data = Faq_topic::where('id',$request->id)->first();
            return response(array(
                'status' => 1,
                'data' => $data,
                'msg' => "Topic Data Get Successfully"
            ),200);
        }
    }

    public function edit_topic(Request $request)
    {
        if($request->ajax())
        {
            $data = array(
                'name' => $request->name,
                'icon' => $request->icon,
                'id' => $request->id
            );
            $rules = array(
                'name' => 'required|string|max:255',
                'icon' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'id' => 'required|integer|exists:faq_topics,id'
            );
            $validator = Validator::make($data,$rules);
            if($validator->fails())
            {
                return response(array(
                    'status' => 0,
                    'msg' => $validator->errors()->first()
                ),200);
            }
            else{
                $data1['name']=$request->name;
                $destinationPath = 'assets/images/faq/topic/'; // upload path
				if($request->hasFile('icon')) {
					$image       = $request->file('icon');
					$filename    = date('YmdHis') . "icon.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath());              
					$image_resize->fit(300);
					$image_resize->save(public_path($destinationPath .$filename),80);
					$data1['icon'] = $filename;
				}
                $cat_data = Faq_topic::findOrFail($request->id);
                $cat_data->fill($data1)->save();
                return response(array(
                    'status' => 1,
                    'msg' => "Topic Successfully updated"
                ),200);
            }
        }
    }

    public function update_topic_status(Request $request)
    {
        $response = DB::statement("UPDATE faq_topics SET status =(CASE WHEN (status = 1) THEN '0' ELSE '1' END) where id = $request->id");
        if ($response) {
            return response(array(
                'status' => 1,
                'msg' => "Topic Status Successfully updated"
            ),200);
        } else {
            return response(array(
                'status' => 0,
                'msg' => "Error While updating stauts"
            ),200);
        }
    }
    
    
    ///===========================Question Management function start===================================
    
    public function question_list(Request $request, $topic_id)
	{
        if ($request->ajax()) {
			$requestData = $_REQUEST;
			$columns = array(
				// column index  => database column name
				0 => 'faq_questions.id',
				1 => 'faq_questions.name',
				2 => 'faq_questions.description',
				3 => 'faq_questions.created_at',
			);
			$totalRecords = Faq_question::where('topic_id',$topic_id)->get()->count();
			$totalFiltered = $totalRecords;
			$topic_data = Faq_question::select('faq_questions.*')->where('topic_id',$topic_id);
			$searchString = str_replace("%", "zzempty", $requestData['search']['value']);
			$searchString = str_replace("'", "\'", $searchString);
			if (!empty($requestData['search']['value']))
			{
				 $topic_data=$topic_data->where(function($query) use ($searchString) {
				   return $query->where('name','LIKE','%'.$searchString.'%');
				});
				
				$totalFiltered=Faq_question::where('topic_id',$topic_id)->where(function($query) use ($searchString) {
					return $query->where('name','LIKE','%'.$searchString.'%');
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
				$nestedData[] = $item->name;
				$nestedData[] = '<details><summary>Question Description</summary><p>'.$item->description.'</p></details>';;
				$date = strtotime($item->created_at);
                $nestedData[] = date('d-m-Y g:i:s a', $date);
                if ($item->status == 1) {
                    $class = "fa fa-toggle-on text-success";
                    $title = "Click For Inactive";
                } else {
                    $class = "fa fa-toggle-off text-danger";
                    $title = "Click For Active";
                }
				  $deleteLink = '<a href="javascript:void(0);" onclick="deleteCategory(&#39;'.$item->id.'&#39;)" title="Delete"><i class="fa fa-trash" aria-hidden="true"></i></a>';
                  $editLink = '<a href="javascript:void(0);" onclick="editCategory(&#39;'.$item->id.'&#39;)" title="Edit"><i class="fa fa-edit" aria-hidden="true"></i></a>';
                  $statusLink = '<a href="javascript:void(0);" onclick="updateStatus(&#39;'.$item->id.'&#39;)" title="' . $title . '"><i class="' . $class . '" aria-hidden="true"></i></a>';
                  
				 $nestedData[] = $deleteLink." | ".$editLink." | ".$statusLink;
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
		$topic = $topic_id;
		return view('admin/faq/question/index',compact('topic'));
    }
    
    public function create_question(Request $request, $topic_id)
	{
		if($request->ajax())
		{
			$data = array(
			'name' => $request->name,
			'description' => $request->description
			);
			$rules = array(
			'name' => 'required|string|max:255',
			'description' => 'required|string'
			);
			$validator = Validator::make($data,$rules);
			if($validator->fails())
			{
				return response(array(
				'status' => 0,
				'msg'  => $validator->errors()->first()
				),200);
			}
			else{
                $data1['topic_id']=$topic_id;
                $data1['name']=$request->name;
                $data1['description']=$request->description;
                
				$faq = new Faq_question($data1);
				$faq->save();
				
				return response(array(
				'status' => 1,
				'msg' => "Question Created Successfully"
				),200);
			}
		}
    }
    
    public function delete_question(Request $request)
    {
        if($request->ajax())
        {
            if($data = Faq_question::where('id',$request->id))
            {
                $data->delete();
                return response(array(
                    'status' => 1,
                    'msg' => "Question Deleted successfully"
                ),200);
            }
            else{
                return response(array(
                    'status' => 1,
                    'msg' => "Error While deleting Question!"
                ),200);
            }
        }
    }

    public function getEditQuestionData(Request $request)
    {
        if($request->ajax())
        {
            $data = Faq_question::where('id',$request->id)->first();
            return response(array(
                'status' => 1,
                'data' => $data,
                'msg' => "Question Data Get Successfully"
            ),200);
        }
    }

    public function edit_question(Request $request)
    {
        if($request->ajax())
        {
            $data = array(
                'name' => $request->name,
                'description' => $request->description,
                'id' => $request->id
            );
            $rules = array(
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'id' => 'required|integer|exists:faq_questions,id'
            );
            $validator = Validator::make($data,$rules);
            if($validator->fails())
            {
                return response(array(
                    'status' => 0,
                    'msg' => $validator->errors()->first()
                ),200);
            }
            else{
                $data1['name']=$request->name;
                $data1['description']=$request->description;
                $cat_data = Faq_question::findOrFail($request->id);
                $cat_data->fill($data1)->save();
                return response(array(
                    'status' => 1,
                    'msg' => "Question Successfully updated"
                ),200);
            }
        }
    }

    public function update_question_status(Request $request)
    {
        $response = DB::statement("UPDATE faq_questions SET status =(CASE WHEN (status = 1) THEN '0' ELSE '1' END) where id = $request->id");
        if ($response) {
            return response(array(
                'status' => 1,
                'msg' => "Question Status Successfully updated"
            ),200);
        } else {
            return response(array(
                'status' => 0,
                'msg' => "Error While updating stauts"
            ),200);
        }
    }
}