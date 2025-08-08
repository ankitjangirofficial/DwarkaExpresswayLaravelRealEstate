$(document).ready(function () {
    $('#job_category').change(function () {
        $('#job_subcategory').html('');
        $('#job_subcategory').append(
            '<option value="">------Select Job Subcategory-----</option>'
        );
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            url: BASE_URL + "/admin/vacancy/getSubcategoryData",
            data: {
                cat_id: $('#job_category').val()
            },
            success: function (data) {
                if (data['status'] == 1) {
                    toastr["success"](data['msg'], {
                        timeOut: 5000
                    });
                    $.each(data['data'], function (index, value) {
                        $('#job_subcategory').append(
                            '<option value="' + value['id'] + '">' + value['name'] + '</option>'
                        );
                    });
                }
                else {
                    $('#job_subcategory').html('');
                    $('#job_subcategory').append(
                        '<option value="">------Select Job Subcategory-----</option>'
                    );
                    toastr["error"](data['msg'], {
                        timeOut: 5000
                    });
                }
            }
        });
    });
});

function delete_post(id) {
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: BASE_URL + '/admin/vacancy/delete_job_post',
        type: "POST",
        data: {
            id: id
        },
        success: function(data) {
            if (data['status'] == 1)
            {
                $('#post_row_'+id).remove();
                toastr["success"](data['msg'], {
                    timeOut: 5000
                });
            }
            else {
                toastr["error"](data['msg'], {
                    timeOut: 5000
                });
            }
        }
    });
}