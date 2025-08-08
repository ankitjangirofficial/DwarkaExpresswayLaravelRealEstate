<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Enquiry;
use App\Models\General_query;
use App\Models\Subscribe_email;
use DB;
use Image;
use Helper;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class EnquiryController extends Controller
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
                0 => 'enquirys.id',
                1 => 'enquirys.name',
                2 => 'enquirys.email',
                3 => 'enquirys.type',
                4 => 'enquirys.created_at',
            );
            $totalRecords = Enquiry::get()->count();
            $totalFiltered = $totalRecords;
            $topic_data = Enquiry::select('enquirys.*');
            $searchString = str_replace("%", "zzempty", $requestData['search']['value']);
            $searchString = str_replace("'", "\'", $searchString);
            if (!empty($requestData['search']['value'])) {
                $topic_data = $topic_data->where(function ($query) use ($searchString) {
                    return $query->where('name', 'LIKE', '%' . $searchString . '%')->orWhere('mobile', 'LIKE', '%' . $searchString . '%')->orWhere('email', 'LIKE', '%' . $searchString . '%');
                });

                $totalFiltered = Enquiry::where(function ($query) use ($searchString) {
                    return $query->where('name', 'LIKE', '%' . $searchString . '%')->orWhere('mobile', 'LIKE', '%' . $searchString . '%')->orWhere('email', 'LIKE', '%' . $searchString . '%');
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
                $nestedData[] = $item->email;
                $nestedData[] = $item->mobile;
                $nestedData[] = (($item->type=='university')?'For University Course':'For Coumpur Course');
                $date = strtotime($item->created_at);
                $nestedData[] = date('d-m-Y g:i:s a', $date);
                if ($item->status == 1) {
                    $class = "fa fa-toggle-on text-success";
                    $title = "Click For Inactive";
                } else {
                    $class = "fa fa-toggle-off text-danger";
                    $title = "Click For Active";
                }
                $viewLink = '<a href="javascript:void(0);" onclick="viewEnquiry(&#39;' . $item->id . '&#39;)" title="View Details"><i class="fa fa-eye" aria-hidden="true"></i></a>';
                
                $nestedData[] = $viewLink;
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
        return view('admin/job_enquiry/index');
    }

    public function getJobEnquiryDetails(Request $request)
    {
        if($request->ajax())
        {
            $data = Enquiry::with('university')->where('id',$request->id)->first();
            $html = view('admin/job_enquiry/view_enquiry',compact('data'))->render();
            return response(array(
                'status' => 1,
                'html' => $html,
                'msg' => "Enquiry Details Fetch Successfully"
            ),200);
        }
    }

    public function general_query(Request $request)
    {
        if ($request->ajax()) {
            $requestData = $_REQUEST;
            $columns = array(
                // column index  => database column name
                0 => 'general_querys.id',
                1 => 'general_querys.name',
                2 => 'general_querys.email',
                3 => 'general_querys.phone',
                4 => 'general_querys.created_at',
            );
            $totalRecords = General_query::get()->count();
            $totalFiltered = $totalRecords;
            $topic_data = General_query::select('general_querys.*')->with('project');
            $searchString = str_replace("%", "zzempty", $requestData['search']['value']);
            $searchString = str_replace("'", "\'", $searchString);
            if (!empty($requestData['search']['value'])) {
                $topic_data = $topic_data->where(function ($query) use ($searchString) {
                    return $query->where('name', 'LIKE', '%' . $searchString . '%')->orWhere('phone', 'LIKE', '%' . $searchString . '%')->orWhere('email', 'LIKE', '%' . $searchString . '%');
                });

                $totalFiltered = General_query::where(function ($query) use ($searchString) {
                    return $query->where('name', 'LIKE', '%' . $searchString . '%')->orWhere('phone', 'LIKE', '%' . $searchString . '%')->orWhere('email', 'LIKE', '%' . $searchString . '%');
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
                $nestedData[] = $item->email;
                $nestedData[] = $item->phone;
                $nestedData[] = $item->subject;
                $nestedData[] = $item->identity;
                $nestedData[] = $item->visit_date;
                $nestedData[] = $item->agree_status==1?'Yes':'No';
                $nestedData[] = $item->loan_status==1?'Yes':'No';
                $nestedData[] = $item->project->title;
                $date = strtotime($item->created_at);
                $nestedData[] = date('d-m-Y g:i:s a', $date);
                if ($item->status == 1) {
                    $class = "fa fa-toggle-on text-success";
                    $title = "Click For Inactive";
                } else {
                    $class = "fa fa-toggle-off text-danger";
                    $title = "Click For Active";
                }
                //$viewLink = '<a href="javascript:void(0);" onclick="viewEnquiry(&#39;' . $item->id . '&#39;)" title="View Details"><i class="fa fa-eye" aria-hidden="true"></i></a>';
                
                //$nestedData[] = $viewLink;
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
        return view('admin/general_enquiry/index');
    }
    public function subscribe_request(Request $request)
    {
        if ($request->ajax()) {
            $requestData = $_REQUEST;
            $columns = array(
                // column index  => database column name
                0 => 'subscribe_emails.id',
                1 => 'subscribe_emails.email',
                2 => 'subscribe_emails.created_at',
            );
            $totalRecords = Subscribe_email::get()->count();
            $totalFiltered = $totalRecords;
            $topic_data = Subscribe_email::select('subscribe_emails.*');
            $searchString = str_replace("%", "zzempty", $requestData['search']['value']);
            $searchString = str_replace("'", "\'", $searchString);
            if (!empty($requestData['search']['value'])) {
                $topic_data = $topic_data->where(function ($query) use ($searchString) {
                    return $query->where('email', 'LIKE', '%' . $searchString . '%');
                });

                $totalFiltered = Subscribe_email::where(function ($query) use ($searchString) {
                    return $query->where('email', 'LIKE', '%' . $searchString . '%');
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
                $nestedData[] = $item->email;
                $date = strtotime($item->created_at);
                $nestedData[] = date('d-m-Y g:i:s a', $date);
                if ($item->status == 1) {
                    $class = "fa fa-toggle-on text-success";
                    $title = "Click For Inactive";
                } else {
                    $class = "fa fa-toggle-off text-danger";
                    $title = "Click For Active";
                }
                //$viewLink = '<a href="javascript:void(0);" onclick="viewEnquiry(&#39;' . $item->id . '&#39;)" title="View Details"><i class="fa fa-eye" aria-hidden="true"></i></a>';
                
                //$nestedData[] = $viewLink;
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
        return view('admin/subscribe/index');
    }
}