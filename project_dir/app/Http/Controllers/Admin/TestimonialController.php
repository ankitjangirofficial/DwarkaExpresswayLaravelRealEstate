<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use DB;
use URL;
use Image;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class TestimonialController extends Controller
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
		return view('admin/testimonial/index');
	}
	public function create_testimonial(Request $request)
	{
		if($request->ajax())
		{
			$data = array(
			'name' => $request->name,
			'image' => $request->image,
			'designation' => $request->designation,
			'discription' => $request->discription,
			'rating' => $request->rating,
			);
			$rules = array(
			'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg',
            'designation' => 'nullable|string|max:255',
            'discription' => 'required|string|max:499',
            'rating' => 'required|integer|in:1,2,3,4,5'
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
				$data1['designation']=$request->designation;
				$data1['discription']=$request->discription;
				$data1['star']=$request->rating;
				$destinationPath = 'assets/images/testimonial/'; // upload path
				if($request->hasFile('image')) {
					$image       = $request->file('image');
					$filename    = date('YmdHis') . "user.jpg";  //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath());              
					$image_resize->resize(200, 200);
					$image_resize->save(public_path($destinationPath .$filename),60);
					$data1['image'] = $filename;
				}
				$faq = new Testimonial($data1);
				$faq->save();
				
				return response(array(
				'status' => 1,
				'msg' => "Testimonial Created Successfully"
				),200);
			}
		}
	}
	
	public function getTestimonialData(Request $request)
	{
		if ($request->ajax()) {
			$requestData = $_REQUEST;
			$columns = array(
				// column index  => database column name
				0 => 'testimonials.id',
				1 => 'testimonials.image',
				2 => 'testimonials.name',
				3 => 'testimonials.designation',
				4 => 'testimonials.discription',
				5 => 'testimonials.created_at',
			);
			$totalRecords = Testimonial::get()->count();
			$totalFiltered = $totalRecords;
			$topic_data = Testimonial::select('testimonials.*');
			$searchString = str_replace("%", "zzempty", $requestData['search']['value']);
			$searchString = str_replace("'", "\'", $searchString);
			if (!empty($requestData['search']['value']))
			{
				 $topic_data=$topic_data->where(function($query) use ($searchString) {
				   return $query->where('name','LIKE','%'.$searchString.'%');
				});
				
				$totalFiltered=Testimonial::where(function($query) use ($searchString) {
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
				$nestedData[] = '<img src="'.asset('/images/testimonial').'/'.$item->image.'" width="50px">';
				$nestedData[] = $item->name;
				$nestedData[] = $item->designation;
				$nestedData[] = $item->discription;
				$star = '';
				if(!is_null($item->star)){
				    $i = 0;
				    for($i=1; $i <= $item->star; $i++){
				        $star .= '<i class="fas fa-star text-warning small"></i>';
				    }
				    for($i=1; $i <= (5-$item->star); $i++){
				        $star .= '<i class="fas fa-star small"></i>';
				    }
				}
				$nestedData[] = $star;
				$date = strtotime($item->created_at);
                $nestedData[] = date('d-m-Y g:i:s a', $date); 
                if ($item->status == 1) {
                    $class = "fa fa-toggle-on text-success";
                    $title = "Click For Inactive";
                } else {
                    $class = "fa fa-toggle-off text-danger";
                    $title = "Click For Active";
                }
				  $deleteLink = '<a href="javascript:void(0);" onclick="deleteTestimonial(&#39;'.$item->id.'&#39;)" title="Delete"><i class="fa fa-trash" aria-hidden="true"></i></a>';
                  $editLink = '<a href="javascript:void(0);" onclick="editTestimonial(&#39;'.$item->id.'&#39;)" title="Edit"><i class="fa fa-edit" aria-hidden="true"></i></a>';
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
    }
    
    public function delete_testimonial(Request $request)
    {
        if($request->ajax())
        {
            if($data = Testimonial::where('id',$request->id))
            {
                $data->delete();
                return response(array(
                    'status' => 1,
                    'msg' => "Testimonial Deleted successfully"
                ),200);
            }
            else{
                return response(array(
                    'status' => 1,
                    'msg' => "Error While deleting testimonial!"
                ),200);
            }
        }
    }

    public function getEditTestimonialData(Request $request)
    {
        if($request->ajax())
        {
            $data = Testimonial::where('id',$request->id)->first();
            return response(array(
                'status' => 1,
                'data' => $data,
                'msg' => "Testimonial Data Get Successfully"
            ),200);
        }
    }

    public function edit_testimonial(Request $request)
    {
        if($request->ajax())
        {
            $data = array(
                'name' => $request->name,
                'image' => $request->image,
                'designation' => $request->designation,
                'discription' => $request->discription,
                'rating' => $request->rating,
                'testimonial_id' => $request->testimonial_id
                );
                $rules = array(
                'name' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg',
                'designation' => 'nullable|string|max:255',
                'discription' => 'required|string|max:499',
                'rating' => 'required|integer|in:1,2,3,4,5',
                'testimonial_id' => 'required|integer'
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
                $data1['designation']=$request->designation;
                $data1['discription']=$request->discription;
                $data1['star']=$request->rating;
				$destinationPath = 'assets/images/testimonial/'; // upload path
				if($request->hasFile('image')) {
					$image       = $request->file('image');
					$filename    = date('YmdHis') . "user.jpg"; //$image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath());              
					$image_resize->resize(200, 200);
					$image_resize->save(public_path($destinationPath .$filename),60);
					$data1['image'] = $filename;
                }
                $faq_data = Testimonial::findOrFail($request->testimonial_id);
                $faq_data->fill($data1)->save();
                return response(array(
                    'status' => 1,
                    'msg' => "Testimonial Successfully updated"
                ),200);
            }
        }
    }

    public function update_testimonial_status(Request $request)
    {
        $response = DB::statement("UPDATE testimonials SET status =(CASE WHEN (status = 1) THEN '0' ELSE '1' END) where id = $request->id");
        if ($response) {
            return response(array(
                'status' => 1,
                'msg' => "Testimonial Status Successfully updated"
            ),200);
        } else {
            return response(array(
                'status' => 0,
                'msg' => "Error While updating stauts"
            ),200);
        }
    }
}
