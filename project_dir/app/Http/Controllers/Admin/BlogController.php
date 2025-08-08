<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Blog;
use DB;
use URL;
use Image;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class BlogController extends Controller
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
				0 => 'blogs.id',
				1 => 'blogs.icon',
				2 => 'blogs.name',
				3 => 'blogs.created_at',
			);
			$totalRecords = Blog::get()->count();
			$totalFiltered = $totalRecords;
			$topic_data = Blog::select('blogs.*');
			$searchString = str_replace("%", "zzempty", $requestData['search']['value']);
			$searchString = str_replace("'", "\'", $searchString);
			if (!empty($requestData['search']['value']))
			{
				 $topic_data=$topic_data->where(function($query) use ($searchString) {
				   return $query->where('name','LIKE','%'.$searchString.'%');
				});
				
				$totalFiltered=Blog::where(function($query) use ($searchString) {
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
				$nestedData[] = '<img src="'.asset('images/blog_category').'/'.$item->icon.'" width="50px">';
				$nestedData[] = $item->name;
				$nestedData[] = $item->redirect;
				$date = strtotime($item->created_at);
                $nestedData[] = date('d-m-Y g:i:s a', $date);
                if ($item->status == 1) {
                    $class = "fa fa-toggle-on text-success";
                    $title = "Click For Inactive";
                } else {
                    $class = "fa fa-toggle-off text-danger";
                    $title = "Click For Active";
                }
				  $deleteLink = '<a href="javascript:void(0);" onclick="deleteBlog(&#39;'.$item->id.'&#39;)" title="Delete"><i class="fa fa-trash" aria-hidden="true"></i></a>';
                  $editLink = '<a href="javascript:void(0);" onclick="editBlog(&#39;'.$item->id.'&#39;)" title="Edit"><i class="fa fa-edit" aria-hidden="true"></i></a>';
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
		return view('admin/blog/index');
    }
    
    public function create_blog(Request $request)
	{
		if($request->ajax())
		{
			$data = array(
			'name' => $request->name,
			'redirect' => $request->redirect,
			'icon' => $request->icon
			);
			$rules = array(
			'name' => 'required|string|max:255',
			'redirect' => 'required|string|unique:blogs,redirect',
			'icon' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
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
                $data1['redirect']=$request->redirect;
                $destinationPath = 'assets/images/blog_category/'; // upload path
				if($request->hasFile('icon')) {
					$image       = $request->file('icon');
					$filename    = date('YmdHis') . "icon.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath());              
					//$image_resize->fit(300);
					$image_resize->save(public_path($destinationPath .$filename),90);
					$data1['icon'] = $filename;
				}
				$faq = new Blog($data1);
				$faq->save();
				
				return response(array(
				'status' => 1,
				'msg' => "Blog Created Successfully"
				),200);
			}
		}
    }
    
    public function delete_blog(Request $request)
    {
        if($request->ajax())
        {
            if($data = Blog::where('id',$request->id))
            {
                $data->delete();
                return response(array(
                    'status' => 1,
                    'msg' => "Blog Deleted successfully"
                ),200);
            }
            else{
                return response(array(
                    'status' => 1,
                    'msg' => "Error While deleting Blog!"
                ),200);
            }
        }
    }

    public function getEditBlogData(Request $request)
    {
        if($request->ajax())
        {
            $data = Blog::where('id',$request->id)->first();
            return response(array(
                'status' => 1,
                'data' => $data,
                'msg' => "Blog Data Get Successfully"
            ),200);
        }
    }

    public function edit_blog(Request $request)
    {
        if($request->ajax())
        {
            $data = array(
                'name' => $request->name,
                'redirect' => $request->redirect,
                'icon' => $request->icon,
                'id' => $request->id
            );
            $rules = array(
                'name' => 'required|string|max:255',
                'redirect' => 'required|string|unique:blogs,redirect,'.$request->id,
                'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'id' => 'required|integer|exists:blogs,id'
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
                $data1['redirect']=$request->redirect;
                $destinationPath = 'assets/images/blog_category/'; // upload path
				if($request->hasFile('icon')) {
					$image       = $request->file('icon');
					$filename    = date('YmdHis') . "icon.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath());              
					//$image_resize->fit(300);
					$image_resize->save(public_path($destinationPath .$filename),90);
					$data1['icon'] = $filename;
				}
                $cat_data = Blog::findOrFail($request->id);
                $cat_data->fill($data1)->save();
                return response(array(
                    'status' => 1,
                    'msg' => "Blog Successfully updated"
                ),200);
            }
        }
    }

    public function update_blog_status(Request $request)
    {
        $response = DB::statement("UPDATE blogs SET status =(CASE WHEN (status = 1) THEN '0' ELSE '1' END) where id = $request->id");
        if ($response) {
            return response(array(
                'status' => 1,
                'msg' => "Blog Status Successfully updated"
            ),200);
        } else {
            return response(array(
                'status' => 0,
                'msg' => "Error While updating stauts"
            ),200);
        }
    }
}