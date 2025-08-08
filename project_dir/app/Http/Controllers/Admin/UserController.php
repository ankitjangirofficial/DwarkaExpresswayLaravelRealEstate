<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\User;
use DB;
use URL;
use Image;
use File;
use App\Helpers\Helper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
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
    public function all_user()
	{
		return view('admin/user/index');
    }

    public function getUserData(Request $request)
    {
        if ($request->ajax()) {
            $requestData = $_REQUEST;
            $columns = array(
                // column index  => database column name
                0 => 'users.id',
                1 => 'users.name',
                2 => 'users.mobile',
                3 => 'users.email',
                4 => 'users.created_at',
            );
            $totalRecords = User::get()->count();
            $totalFiltered = $totalRecords;
            $topic_data = User::select('users.*');
            $searchString = str_replace("%", "zzempty", $requestData['search']['value']);
            $searchString = str_replace("'", "\'", $searchString);
            if (!empty($requestData['search']['value'])) {
                $topic_data = $topic_data->where(function ($query) use ($searchString) {
                    return $query->where('mobile', 'LIKE', '%' . $searchString . '%');
                });

                $totalFiltered = User::where(function ($query) use ($searchString) {
                    return $query->where('mobile', 'LIKE', '%' . $searchString . '%');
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
                $nestedData[] = $item->mobile;
                $nestedData[] = $item->email;
                $date = strtotime($item->created_at);
                $nestedData[] = date('d-m-Y g:i:s a', $date);
                if ($item->banned == 0) {
                    $class = "fa fa-toggle-on text-success";
                    $title = "Click For Inactive";
                } else {
                    $class = "fa fa-toggle-off text-danger";
                    $title = "Click For Active";
                }
                if($item->banned == 0){
                    $banStatus = '';
                }else{
                    $banStatus = '<i class="fa fa-ban text-danger"> Account Blocked</i>';
                }
                $viewLink = '<a href="'.url('admin/user/view_user/'.$item->id).'" title="View User"><i class="fa fa-eye" aria-hidden="true"></i></a>';
                $deleteLink = '<a href="javascript:void(0);" onclick="deleteUser(&#39;' . $item->id . '&#39;)" title="Delete User"><i class="fa fa-trash" aria-hidden="true"></i></a>';
                $statusLink = '<a href="javascript:void(0);" onclick="updateStatus(&#39;' . $item->id . '&#39;)" title="' . $title . '"><i class="' . $class . '" aria-hidden="true"></i></a>';
                //$configLink = '<a href="javascript:void(0);" onclick="updateConfig(&#39;' . $item->id . '&#39;)" title="Update User Configuration"><i class="fa fa-cog" aria-hidden="true"></i></a>';

                $nestedData[] = $viewLink . " | " . $deleteLink . " | " . $statusLink .(($item->banned == 1)?' | '.$banStatus:'');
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
    
    public function view($id)
    {
        $student = User::where('id',$id)->with('state_name','city_name')->first();
        return view('admin/user/view',compact('student'));
    }

    public function update_user_status(Request $request)
    {
        $response = DB::statement("UPDATE users SET banned =(CASE WHEN (banned = 1) THEN '0' ELSE '1' END) where id = $request->id");
        if ($response) {
            return response(array(
                'status' => 1,
                'msg' => "User Successfully blocked"
            ), 200);
        } else {
            return response(array(
                'status' => 0,
                'msg' => "Error While updating stauts"
            ), 200);
        }
    }

    public function delete_user(Request $request)
    {
        if ($data = User::find($request->id)) {
                $data->delete();
            return response(array(
                'status' => 1,
                'msg' => "User deleted successfully"
            ),200);
        } else {
            return response(array(
                'status' => 0,
                'msg' => "Error! Please try again"
            ),200);
        }
    }

    public function getEditUserData(Request $request)
    {
        if($request->ajax())
        {
            $data = User::where('id',$request->id)->first();
            $html = view('admin/user/modal/config',compact('data'))->render();
            return response(array(
                'status' => 1,
                'html' => $html,
                'msg' => "User Configuration show."
            ),200);
        }
    }

    public function update_config(Request $request)
    {
        if($request->ajax())
        {
            $data = array(
                'block_status' => $request->block_status,
                'status' => $request->status,
                'student_id' => $request->student_id,
            );
            $rules = array(
                'block_status' => 'required|integer|in:0,1',
                'status' => 'required|integer|in:1,0',
                'student_id' => 'required|integer|exists:users,id',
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
                $fill['banned'] = $request->block_status;
                $fill['status'] = $request->status;
                
                $coupon = User::findOrFail($request->student_id);
                $coupon->fill($fill)->save();
                    // Update Banned Status on SSO  Auth0......
    			    $token = Helper::getAuth0Token();
    			    if($request->block_status == 1){
    			        $banned_status = true;
    			    }else{
    			        $banned_status = false;
    			    }
                        $user = array(
                          "blocked"=> $banned_status,
                        );
                    $user_id = 'auth0|'.$request->student_id;
                    $response = Helper::createAuth0User($token, $user, 'update', $user_id);

                return response(array(
                    'status' => 1,
                    'msg' => "User configuration successfully updated"
                ),200);
            }
        }
    }
    
    public function blocked_user()
	{
		return view('admin/user/blocked');
    }

    public function getBlockedUserData(Request $request)
    {
        if ($request->ajax()) {
            $requestData = $_REQUEST;
            $columns = array(
                // column index  => database column name
                0 => 'users.id',
                1 => 'users.first_name',
                2 => 'users.mobile',
                3 => 'users.email',
                4 => 'users.created_at',
            );
            $totalRecords = User::where('banned',1)->get()->count();
            $totalFiltered = $totalRecords;
            $topic_data = User::select('users.*')->where('banned',1);
            $searchString = str_replace("%", "zzempty", $requestData['search']['value']);
            $searchString = str_replace("'", "\'", $searchString);
            if (!empty($requestData['search']['value'])) {
                $topic_data = $topic_data->where(function ($query) use ($searchString) {
                    return $query->where('mobile', 'LIKE', '%' . $searchString . '%');
                });

                $totalFiltered = User::where('banned',1)->where(function ($query) use ($searchString) {
                    return $query->where('mobile', 'LIKE', '%' . $searchString . '%');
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
                $nestedData[] = $item->mobile;
                $nestedData[] = $item->email;
                $date = strtotime($item->created_at);
                $nestedData[] = date('d-m-Y g:i:s a', $date);
                if ($item->banned == 0) {
                    $class = "fa fa-toggle-on text-success";
                    $title = "Click For Inactive";
                } else {
                    $class = "fa fa-toggle-off text-danger";
                    $title = "Click For Active";
                }
                if($item->banned == 0){
                    $banStatus = '';
                }else{
                    $banStatus = '<i class="fa fa-ban text-danger"> Account Blocked</i>';
                }
                $viewLink = '<a href="'.url('admin/user/view_user/'.$item->id).'" title="View User"><i class="fa fa-eye" aria-hidden="true"></i></a>';
                $deleteLink = '<a href="javascript:void(0);" onclick="deleteUser(&#39;' . $item->id . '&#39;)" title="Delete User"><i class="fa fa-trash" aria-hidden="true"></i></a>';
                $statusLink = '<a href="javascript:void(0);" onclick="updateStatus(&#39;' . $item->id . '&#39;)" title="' . $title . '"><i class="' . $class . '" aria-hidden="true"></i></a>';
                //$configLink = '<a href="javascript:void(0);" onclick="updateConfig(&#39;' . $item->id . '&#39;)" title="Update User Configuration"><i class="fa fa-cog" aria-hidden="true"></i></a>';

                $nestedData[] = $viewLink . " | " . $deleteLink . " | " . $statusLink .(($item->banned == 1)?' | '.$banStatus:'');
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
}