@extends('admin.layout.admin')
@section('head_content')
<title>{{Helper::get_admin_info()->site_name}} | General Enquiry Management</title>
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
        <h3 class="card-title">Manage General Enquiry</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="slider-table" class="table table-bordered table-striped dataTables-example table-responsive">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Reason</th>
                    <th>Person Type</th>
                    <th>Visit Date</th>
                    <th>Agree Status</th>
                    <th>Loan Status</th>
                    <th>Enquiry For</th>
                    <th>Created At</th>
                </tr>
            </thead>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<div id="job_detail"></div>
<script>
    ASSET_URL = '{{ URL::asset('/') }}';
    BASE_URL = '{{ URL::to('/') }}';
</script>

<!-- DataTables -->
<script src="{{asset('admin/page_js')}}/dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<!--<script src="{{URL::to('admin/js')}}/paper_slider.js"></script>-->

<script>
    $(document).ready(function() {
        dataTable = $('#slider-table').DataTable({
            pageLength: 10,
            responsive: true,
            dom: '<"html5buttons"B>lTfgitp',
            buttons: [{
                    extend: 'copy'
                },
                {
                    extend: 'csv'
                },
                {
                    extend: 'pdf',
                    title: 'ExampleFile'
                },
                {
                    extend: 'print',
                    customize: function(win) {
                        $(win.document.body).addClass('white-bg');
                        $(win.document.body).css('font-size', '10px');

                        $(win.document.body).find('table')
                            .addClass('compact')
                            .css('font-size', 'inherit');
                    }
                }
            ],
            "Language": {
                "Processing": "<img class='loader' src='" + ASSET_URL + "admin/image/rotating-balls-spinner.svg'>"
            },
            "processing": true,
            "serverSide": true,
            "ajax": {
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: BASE_URL + '/admin/contact/general_enquiry', // json datasource
                type: "post", // method  , by default get
                error: function() { // error handling
                    $(".slider-table-error").html("");
                    $("#slider-table").append('<tbody class="user-table-error"><tr><th colspan="7">No data found in the server</th></tr></tbody>');
                    $("#slider-table_processing").css("display", "none");
                }
            },
            columnDefs: [{
                orderable: true,
                targets: [0, 3]
            }],
            order: [
                [0, 'desc']
            ]
        });
        $('.dataTables_filter input').attr("placeholder", "search Here.");
        $('.dataTables_filter input').attr("class", "clearable");
    });

</script>
@endsection