@extends('admin.layout.admin')
@section('head_content')
<title>{{Helper::get_admin_info()->site_name}} | View User</title>
@endsection
@section('content')
<section class="content">
    <div class="container-fluid">
        @if(Session::get('success_message'))
        <div class="alert alert-success">
            <strong>Success!</strong> {{Session::get('success_message')}}
        </div>
        @endif
    </div><!-- /.End Setting Section-->
</section>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ucwords($student->name)}} Profile @if($student->banned == 1)<i class="fa fa-ban text-danger"> Account Blocked</i>@endif</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <div class="row">
            <div class="col-sm-12 col-md-6 font-weight-bold">Name:</div>
            <div class="col-sm-12 col-md-6">{{$student->name}}</div>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-6 font-weight-bold">Mobile:</div>
            <div class="col-sm-12 col-md-6">{{$student->mobile}}</div>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-6 font-weight-bold">Email:</div>
            <div class="col-sm-12 col-md-6">{{$student->email}}</div>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-6 font-weight-bold">Address:</div>
            <div class="col-sm-12 col-md-6">{{$student->address}}</div>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-6 font-weight-bold">State:</div>
            <div class="col-sm-12 col-md-6">{{@$student->state_name->name}}</div>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-6 font-weight-bold">City:</div>
            <div class="col-sm-12 col-md-6">{{@$student->city_name->name}}</div>
        </div>
    </div>
    <!-- /.card-body -->
</div>
@endsection