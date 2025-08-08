<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Project;
use DB;
use URL;
use Image;
use File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class CategoryController extends Controller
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
				0 => 'categorys.id',
				1 => 'categorys.icon',
				2 => 'categorys.name',
				3 => 'categorys.created_at',
			);
			$totalRecords = Category::get()->count();
			$totalFiltered = $totalRecords;
			$topic_data = Category::select('categorys.*');
			$searchString = str_replace("%", "zzempty", $requestData['search']['value']);
			$searchString = str_replace("'", "\'", $searchString);
			if (!empty($requestData['search']['value']))
			{
				 $topic_data=$topic_data->where(function($query) use ($searchString) {
				   return $query->where('name','LIKE','%'.$searchString.'%');
				});
				
				$totalFiltered=Category::where(function($query) use ($searchString) {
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
				$nestedData[] = '<img src="'.asset('images/category').'/'.$item->icon.'" width="50px">';
				$nestedData[] = $item->name;
				$nestedData[] = $item->discription;
				$nestedData[] = '<input type="checkbox" class="form-control" onclick="markAsFeatured('.$item->id.')" '.(($item->is_featured == 1)?"checked":"").'>';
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
                  //$subcategoryLink = '<a href="'.url('admin/category/subcategory').'/'.$item->id.'" title="Sub-Category Management"><i class="fa fa-plus-circle" aria-hidden="true"></i></a>';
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
		return view('admin/category/index');
    }
    
    public function create_category(Request $request)
	{
		if($request->ajax())
		{
			$data = array(
			'name' => $request->name,
			'discription' => $request->discription,
			'icon' => $request->icon,
			'meta_title' => $request->meta_title,
			'meta_description' => $request->meta_description,
			'meta_keyword' => $request->meta_keyword
			);
			$rules = array(
			'name' => 'required|string|max:255',
			'discription' => 'required|string',
			'icon' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
			'meta_title' => 'required|string|max:255',
			'meta_description' => 'required|string|max:255',
			'meta_keyword' => 'required|string|max:255'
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
                $data1['discription']=$request->discription;
                $data1['meta_title']=$request->meta_title;
                $data1['meta_description']=$request->meta_description;
                $data1['meta_keyword']=$request->meta_keyword;
                
                $check = Category::where('slug',Str::slug($request->name,'-'))->first();
                if(!is_null($check)){
                    $checkId = Category::orderBy('id','desc')->first();
                    $data1['slug'] = Str::slug($request->name,'-').'-'.($checkId->id+1);
                }else{
                    $data1['slug'] = Str::slug($request->name,'-');
                }
                
                $destinationPath = 'assets/images/category/'; // upload path
				if($request->hasFile('icon')) {
					$image       = $request->file('icon');
					$filename    = date('YmdHis') . "icon.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath())->encode('webp', 90);              
					//$image_resize->resize(415, 250);
					$image_resize->save(public_path($destinationPath .$filename),80);
					$data1['icon'] = $filename;
				}
				$faq = new Category($data1);
				$faq->save();
				
				return response(array(
				'status' => 1,
				'msg' => "Category Created Successfully"
				),200);
			}
		}
    }
    
    public function delete_category(Request $request)
    {
        if($request->ajax())
        {
            $check = Project::where('cat_id',$request->id)->count();
            if($check > 0){
                return response(array(
                    'status' => 0,
                    'msg' => "Error! ".$check." Project listed with this category."
                ),200);
            }
            if($data = Category::where('id',$request->id))
            {
                if(in_array($request->id,[4,5,6])){
                    return response(array(
                        'status' => 0,
                        'msg' => "Error! This is Static category. You can not delete this category."
                    ),200);
                }else{
                    $data->delete();
                    return response(array(
                        'status' => 1,
                        'msg' => "Category Deleted successfully"
                    ),200);
                }
            }
            else{
                return response(array(
                    'status' => 0,
                    'msg' => "Error While deleting Category!"
                ),200);
            }
        }
    }

    public function getEditCategoryData(Request $request)
    {
        if($request->ajax())
        {
            $data = Category::where('id',$request->id)->first();
            return response(array(
                'status' => 1,
                'data' => $data,
                'msg' => "Category Data Get Successfully"
            ),200);
        }
    }

    public function edit_category(Request $request)
    {
        if($request->ajax())
        {
            $data = array(
                'name' => $request->name,
                'discription' => $request->discription,
                'icon' => $request->icon,
                'id' => $request->id,
                'meta_title' => $request->meta_title,
			    'meta_description' => $request->meta_description,
			    'meta_keyword' => $request->meta_keyword
            );
            $rules = array(
                'name' => 'required|string|max:255',
                'discription' => 'required|string',
                'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'id' => 'required|integer|exists:categorys,id',
                'meta_title' => 'required|string|max:255',
			    'meta_description' => 'required|string|max:255',
			    'meta_keyword' => 'required|string|max:255'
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
                $data1['discription']=$request->discription;
                $data1['meta_title']=$request->meta_title;
                $data1['meta_description']=$request->meta_description;
                $data1['meta_keyword']=$request->meta_keyword;
                $destinationPath = 'assets/images/category/'; // upload path
				if($request->hasFile('icon')) {
					$image       = $request->file('icon');
					$filename    = date('YmdHis') . "icon.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath())->encode('webp', 90);              
					//$image_resize->resize(415, 250);
					$image_resize->save(public_path($destinationPath .$filename),80);
					$data1['icon'] = $filename;
				}
                $cat_data = Category::findOrFail($request->id);
                $cat_data->fill($data1)->save();
                return response(array(
                    'status' => 1,
                    'msg' => "Category Successfully updated"
                ),200);
            }
        }
    }

    public function update_category_status(Request $request)
    {
        $response = DB::statement("UPDATE categorys SET status =(CASE WHEN (status = 1) THEN '0' ELSE '1' END) where id = $request->id");
        if ($response) {
            return response(array(
                'status' => 1,
                'msg' => "Category Status Successfully updated"
            ),200);
        } else {
            return response(array(
                'status' => 0,
                'msg' => "Error While updating stauts"
            ),200);
        }
    }
    
    public function mark_as_featured(Request $request)
    {
        if($request->ajax()){
            $response = DB::statement("UPDATE categorys SET is_featured =(CASE WHEN (is_featured = 1) THEN '0' ELSE '1' END) where id = $request->id");
            if ($response) {
                return response(array(
                    'status' => 1,
                    'msg' => "Category Mark as featured Successfully"
                ), 200);
            } else {
                return response(array(
                    'status' => 0,
                    'msg' => "Error While updating stauts"
                ), 200);
            }
        }
    }


    /// Business SubCategory Management.....

    public function subcategory(Request $request)
	{
        if ($request->ajax()) {
			$requestData = $_REQUEST;
			$columns = array(
				// column index  => database column name
				0 => 'business_subcategorys.id',
				1 => 'business_subcategorys.icon',
				2 => 'business_subcategorys.name',
				3 => 'business_subcategorys.created_at',
			);
			$totalRecords = Business_subcategory::get()->count();
			$totalFiltered = $totalRecords;
			$topic_data = Business_subcategory::select('business_subcategorys.*')->with('category');
			$searchString = str_replace("%", "zzempty", $requestData['search']['value']);
			$searchString = str_replace("'", "\'", $searchString);
			if (!empty($requestData['search']['value']))
			{
				 $topic_data=$topic_data->where(function($query) use ($searchString) {
				   return $query->where('name','LIKE','%'.$searchString.'%');
				});
				
				$totalFiltered=Business_subcategory::where(function($query) use ($searchString) {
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
				$nestedData[] = '<img src="'.asset('admin_image/category').'/'.$item->icon.'" width="50px">';
				$nestedData[] = $item->name;
				$nestedData[] = $item->category->name;
				$nestedData[] = $item->discription;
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
		$category = Business_category::where('status',1)->get();
		return view('admin/category/subcategory',compact('category'));
    }

    public function create_subcategory(Request $request)
	{
		if($request->ajax())
		{
			$data = array(
			'name' => $request->name,
			'discription' => $request->discription,
			'icon' => $request->icon,
			'meta_title' => $request->meta_title,
			'meta_description' => $request->meta_description,
			'meta_keyword' => $request->meta_keyword,
			'meta_keyword' => $request->meta_keyword,
			'category_id' => $request->category_id
			);
			$rules = array(
			'name' => 'required|string|max:255',
			'discription' => 'required|string',
			'icon' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
			'meta_title' => 'required|string|max:255',
			'meta_description' => 'required|string|max:255',
			'meta_keyword' => 'required|string|max:255',
			'category_id' => 'required|integer|exists:business_categorys,id'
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
                $data1['discription']=$request->discription;
                $data1['cat_id']=$request->category_id;
                $data1['meta_title']=$request->meta_title;
                $data1['meta_description']=$request->meta_description;
                $data1['meta_keyword']=$request->meta_keyword;
                
                $check = Business_subcategory::where('slug',Str::slug($request->name,'-'))->first();
                if(!is_null($check)){
                    $checkId = Business_subcategory::orderBy('id','desc')->first();
                    $data1['slug'] = Str::slug($request->name,'-').'-'.($checkId->id+1);
                }else{
                    $data1['slug'] = Str::slug($request->name,'-');
                }
                
                $destinationPath = 'assets/admin_image/category/'; // upload path
				if($request->hasFile('icon')) {
					$image       = $request->file('icon');
					$filename    = date('YmdHis') . "icon." . $image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath());              
					$image_resize->resize(150, 150);
					$image_resize->save(public_path($destinationPath .$filename),60);
					$data1['icon'] = $filename;
				}
				$faq = new Business_subcategory($data1);
				$faq->save();
				
				return response(array(
				'status' => 1,
				'msg' => "Subcategory Created Successfully"
				),200);
			}
		}
    }

    public function delete_subcategory(Request $request)
    {
        if($request->ajax())
        {
            $check = Vehicle::where('subcat_id',$request->id)->count();
            if($check > 0){
                return response(array(
                    'status' => 0,
                    'msg' => "Error! ".$check." Vehicle listed with this sub-category."
                ),200);
            }
            if($data = Business_subcategory::where('id',$request->id))
            {
                File::delete('assets/admin_image/category/'.$data->icon);
                $data->delete();
                return response(array(
                    'status' => 1,
                    'msg' => "Subcategory Deleted successfully"
                ),200);
            }
            else{
                return response(array(
                    'status' => 1,
                    'msg' => "Error While deleting Subcategory!"
                ),200);
            }
        }
    }

    public function getEditSubCategoryData(Request $request)
    {
        if($request->ajax())
        {
            $data = Business_subcategory::where('id',$request->id)->first();
            return response(array(
                'status' => 1,
                'data' => $data,
                'msg' => "Subcategory Data Get Successfully"
            ),200);
        }
    }

    public function edit_subcategory(Request $request)
    {
        if($request->ajax())
        {
            $data = array(
                'name' => $request->name,
                'discription' => $request->discription,
                'icon' => $request->icon,
                'id' => $request->id,
                'meta_title' => $request->meta_title,
			    'meta_description' => $request->meta_description,
			    'meta_keyword' => $request->meta_keyword,
			    'category_id' => $request->category_id
            );
            $rules = array(
                'name' => 'required|string|max:255',
                'discription' => 'required|string',
                'id' => 'required',
                'meta_title' => 'required|string|max:255',
			    'meta_description' => 'required|string|max:255',
			    'meta_keyword' => 'required|string|max:255',
			    'category_id' => 'required|integer|exists:business_categorys,id'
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
                $data1['discription']=$request->discription;
                $data1['cat_id']=$request->category_id;
                $data1['meta_title']=$request->meta_title;
                $data1['meta_description']=$request->meta_description;
                $data1['meta_keyword']=$request->meta_keyword;
                $destinationPath = 'assets/admin_image/category/'; // upload path
				if($request->hasFile('icon')) {
					$image       = $request->file('icon');
					$filename    = date('YmdHis') . "icon." . $image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath());              
					$image_resize->resize(150, 150);
					$image_resize->save(public_path($destinationPath .$filename),60);
					$data1['icon'] = $filename;
				}
                $cat_data = Business_subcategory::findOrFail($request->id);
                $cat_data->fill($data1)->save();
                return response(array(
                    'status' => 1,
                    'msg' => "Subcategory Successfully updated"
                ),200);
            }
        }
    }

    public function update_subcategory_status(Request $request)
    {
        $response = DB::statement("UPDATE business_subcategorys SET status =(CASE WHEN (status = 1) THEN '0' ELSE '1' END) where id = $request->id");
        if ($response) {
            return response(array(
                'status' => 1,
                'msg' => "Subcategory Status Successfully updated"
            ),200);
        } else {
            return response(array(
                'status' => 0,
                'msg' => "Error While updating stauts"
            ),200);
        }
    }
}