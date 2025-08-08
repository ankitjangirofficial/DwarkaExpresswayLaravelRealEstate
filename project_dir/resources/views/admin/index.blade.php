@extends('admin.layout.admin')
@section('head_content')
<title>{{Helper::get_admin_info()->site_name}} | Admin Dashboard</title>
@endsection
@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">{{Helper::get_admin_info()->site_name}} Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{URL::to('admin/index')}}">Home</a></li>>>
              <a href="{{ URL::previous() }}"><li class="breadcrumb-item active">Back</a></li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3>{{Helper::number_format_short($fcmuser)}}</h3><small>Total: <strong>{{$fcmuser}}</strong></small>

                <p>Total Subscribers FCM</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a href="javascript:void(0);" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3>{{$total_post}}</h3>

                <p>Total Post</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="javascript:void(0);" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>{{Helper::number_format_short($total_views)}}</h3><small>Total: <strong>{{$total_views}}</strong></small>

                <p>Total Views</p>
              </div>
              <div class="icon">
                <i class="fa fa-info-circle"></i>
              </div>
              <a href="javascript:void(0);" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>{{$total_comment}}</h3>

                <p>Total Comments</p>
              </div>
              <div class="icon">
                <i class="fa fa-info-circle"></i>
              </div>
              <a href="javascript:void(0);" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
        </div>
        
        
		<div class="row">
          <div class="col-lg-12 col-12 text-center">
			<h2><?=date('d-F-Y');?></h2>
		  </div>
		</div>
      </div><!-- /.container-fluid -->
    </section>
 @endsection