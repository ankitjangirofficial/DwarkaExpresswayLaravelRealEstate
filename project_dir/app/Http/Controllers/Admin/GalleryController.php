<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Gallery;
use DB;
use Image;
use Helper;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class GalleryController extends Controller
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
                0 => 'gallerys.id',
                1 => 'gallerys.title',
                2 => 'gallerys.image',
                3 => 'gallerys.created_at',
            );
            $totalRecords = Gallery::get()->count();
            $totalFiltered = $totalRecords;
            $topic_data = Gallery::select('gallerys.*');
            $searchString = str_replace("%", "zzempty", $requestData['search']['value']);
            $searchString = str_replace("'", "\'", $searchString);
            if (!empty($requestData['search']['value'])) {
                $topic_data = $topic_data->where(function ($query) use ($searchString) {
                    return $query->where('title', 'LIKE', '%' . $searchString . '%');
                });

                $totalFiltered = Gallery::where(function ($query) use ($searchString) {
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
                $nestedData[] = '<img src="'.asset('images/gallery').'/'.$item->thumb.'" width="50px"/>';
                $date = strtotime($item->created_at);
                $nestedData[] = date('d-m-Y g:i:s a', $date);
                if ($item->status == 1) {
                    $class = "fa fa-toggle-on text-success";
                    $title = "Click For Inactive";
                } else {
                    $class = "fa fa-toggle-off text-danger";
                    $title = "Click For Active";
                }
                $deleteLink = '<a href="javascript:void(0);" onclick="deleteGallery(&#39;' . $item->id . '&#39;)" title="Delete Gallery"><i class="fa fa-trash" aria-hidden="true"></i></a>';
                $editLink = '<a href="javascript:void(0);" onclick="editGallery(&#39;' . $item->id . '&#39;)" title="Edit Gallery"><i class="fa fa-edit" aria-hidden="true"></i></a>';
                $statusLink = '<a href="javascript:void(0);" onclick="updateStatus(&#39;' . $item->id . '&#39;)" title="' . $title . '"><i class="' . $class . '" aria-hidden="true"></i></a>';

                $nestedData[] = $deleteLink . " | " . $editLink . " | " . $statusLink;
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
        return view('admin/gallery/index');
    }

    public function create_gallery(Request $request)
    {
        if($request->ajax()){
            $data = array(
                'title' =>  $request->title,
                'image' =>  $request->image,
                'status'   =>   $request->status
            );
            $rules = array(
                'title' => 'required|string|max:255',
                'image' => 'required|image|mimes:jpg,png,jpeg|max:2048',
                'status' => 'nullable|integer'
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
                $fill['title'] = $request->title;
                $fill['status'] = $request->status;
                $destinationPath = 'assets/images/gallery/'; // upload path
				if($request->hasFile('image')) {
					$image       = $request->file('image');
					$filename    = date('YmdHis') . "gallery." . $image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath());              
					//$image_resize->resize(150, 150);
					$image_resize->save(public_path($destinationPath .$filename),30);
					$fill['image'] = $filename;
				}
				if($request->hasFile('image')) {
					$image1       = $request->file('image');
					$filename1    = date('YmdHis') . "thumb." . $image1->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize1 = Image::make($image1->getRealPath());              
					//$image_resize1->resize(150, 150);
					$image_resize1->resize(300, null, function ($constraint) {
                        $constraint->aspectRatio();
                    });
					$image_resize1->save(public_path($destinationPath .$filename1),30);
					$fill['thumb'] = $filename1;
				}
                $slider = new Gallery($fill);
                $slider->save();
                return response(array(
                    'status' => 1,
                    'msg' => "Gallery successfully created"
                ),200);
            }
        }
    }

    public function update_gallery_status(Request $request)
    {
        $response = DB::statement("UPDATE gallerys SET status =(CASE WHEN (status = 1) THEN '0' ELSE '1' END) where id = $request->id");
        if ($response) {
            return response(array(
                'status' => 1,
                'msg' => "Gallery Status Successfully updated"
            ), 200);
        } else {
            return response(array(
                'status' => 0,
                'msg' => "Error While updating stauts"
            ), 200);
        }
    }

    public function delete_gallery(Request $request)
    {
        if ($data = Gallery::find($request->id)) {
            $data->delete();
            return response(array(
                'status' => 1,
                'msg' => "Gallery deleted successfully"
            ),200);
        } else {
            return response(array(
                'status' => 0,
                'msg' => "Error! Please try again"
            ),200);
        }
    }

    public function getEditGalleryData(Request $request)
    {
        if($request->ajax())
        {
            $data = Gallery::where('id',$request->id)->first();
            return response(array(
                'status' => 1,
                'data' => $data,
                'msg' => "Gallery Fetch Successfully"
            ),200);
        }
    }

    public function edit_gallery(Request $request)
    {
        if($request->ajax())
        {
            $data = array(
                'title' => $request->title,
                'image' => $request->image
            );
            $rules = array(
                'title' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
            );
            $validator = Validator::make($data, $rules);
            if($validator->fails())
            {
                return response(array(
                    'status' => 0,
                    'msg' => $validator->errors()->first()
                ),200);
            }
            else{
                $fill['title'] = $request->title;
                $destinationPath = 'assets/images/gallery/'; // upload path
				if($request->hasFile('image')) {
					$image       = $request->file('image');
					$filename    = date('YmdHis') . "gallery." . $image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath());              
					//$image_resize->resize(150, 150);
					$image_resize->save(public_path($destinationPath .$filename),50);
					$fill['image'] = $filename;
                }
                if($request->hasFile('image')) {
					$image1       = $request->file('image');
					$filename1    = date('YmdHis') . "thumb." . $image1->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize1 = Image::make($image1->getRealPath());              
					//$image_resize1->resize(150, 150);
					$image_resize1->resize(300, null, function ($constraint) {
                        $constraint->aspectRatio();
                    });
					$image_resize1->save(public_path($destinationPath .$filename1),30);
					$fill['thumb'] = $filename1;
				}
                $slider = Gallery::findOrFail($request->slider_id);
                $slider->fill($fill)->save();
                return response(array(
                    'status' => 1,
                    'msg' => "Gallery successfully updated"
                ),200);
            }
        }
    }
}
