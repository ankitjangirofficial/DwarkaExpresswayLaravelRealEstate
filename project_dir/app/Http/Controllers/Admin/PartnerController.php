<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Partner;
use DB;
use Image;
use Helper;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class PartnerController extends Controller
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
                0 => 'partners.id',
                1 => 'partners.title',
                2 => 'partners.image',
                3 => 'partners.created_at',
            );
            $totalRecords = Partner::get()->count();
            $totalFiltered = $totalRecords;
            $topic_data = Partner::select('partners.*');
            $searchString = str_replace("%", "zzempty", $requestData['search']['value']);
            $searchString = str_replace("'", "\'", $searchString);
            if (!empty($requestData['search']['value'])) {
                $topic_data = $topic_data->where(function ($query) use ($searchString) {
                    return $query->where('title', 'LIKE', '%' . $searchString . '%');
                });

                $totalFiltered = Partner::where(function ($query) use ($searchString) {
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
                $nestedData[] = '<img src="'.asset('partner_image').'/'.$item->image.'" width="50px"/>';
                $date = strtotime($item->created_at);
                $nestedData[] = date('d-m-Y g:i:s a', $date);
                if ($item->status == 1) {
                    $class = "fa fa-toggle-on text-success";
                    $title = "Click For Inactive";
                } else {
                    $class = "fa fa-toggle-off text-danger";
                    $title = "Click For Active";
                }
                $deleteLink = '<a href="javascript:void(0);" onclick="deletePartner(&#39;' . $item->id . '&#39;)" title="Delete"><i class="fa fa-trash" aria-hidden="true"></i></a>';
                $editLink = '<a href="javascript:void(0);" onclick="editPartner(&#39;' . $item->id . '&#39;)" title="Edit Partner"><i class="fa fa-edit" aria-hidden="true"></i></a>';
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
        return view('admin/partner/index');
    }

    public function create_partner(Request $request)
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
                $destinationPath = 'assets/partner_image/'; // upload path
				if($request->hasFile('image')) {
					$image       = $request->file('image');
					$filename    = date('YmdHis') . "slider." . $image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath());              
					//$image_resize->resize(150, 150);
					$image_resize->save(public_path($destinationPath .$filename),50);
					$fill['image'] = $filename;
				}
                $slider = new Partner($fill);
                $slider->save();
                return response(array(
                    'status' => 1,
                    'msg' => "New Partner successfully created"
                ),200);
            }
        }
    }

    public function update_partner_status(Request $request)
    {
        $response = DB::statement("UPDATE partners SET status =(CASE WHEN (status = 1) THEN '0' ELSE '1' END) where id = $request->id");
        if ($response) {
            return response(array(
                'status' => 1,
                'msg' => "Partner Status Successfully updated"
            ), 200);
        } else {
            return response(array(
                'status' => 0,
                'msg' => "Error While updating stauts"
            ), 200);
        }
    }

    public function delete_partner(Request $request)
    {
        if ($data = Partner::find($request->id)) {
            $data->delete();
            return response(array(
                'status' => 1,
                'msg' => "Partner deleted successfully"
            ),200);
        } else {
            return response(array(
                'status' => 0,
                'msg' => "Error! Please try again"
            ),200);
        }
    }

    public function getEditPartnerData(Request $request)
    {
        if($request->ajax())
        {
            $data = Partner::where('id',$request->id)->first();
            return response(array(
                'status' => 1,
                'data' => $data,
                'msg' => "Partner Data Fetch Successfully"
            ),200);
        }
    }

    public function edit_partner(Request $request)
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
                $destinationPath = 'assets/partner_image/'; // upload path
				if($request->hasFile('image')) {
					$image       = $request->file('image');
					$filename    = date('YmdHis') . "slider." . $image->getClientOriginalExtension(); // For Original Image name: Use getClientOriginalName
					$image_resize = Image::make($image->getRealPath());              
					//$image_resize->resize(150, 150);
					$image_resize->save(public_path($destinationPath .$filename),50);
					$fill['image'] = $filename;
                }
                $slider = Partner::findOrFail($request->slider_id);
                $slider->fill($fill)->save();
                return response(array(
                    'status' => 1,
                    'msg' => "Partner successfully updated"
                ),200);
            }
        }
    }
}
