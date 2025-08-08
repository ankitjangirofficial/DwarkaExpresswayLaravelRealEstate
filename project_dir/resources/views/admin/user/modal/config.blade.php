<div class="row">
    <div class="col-sm-6">
        <div class="form-group">
            <label>Select Student Block Status</label>
            <select class="form-control" name="block_status">
                <option value="0" @if($data->banned == 0){{'selected'}}@endif >Un-block</option>
                <option value="1" @if($data->banned == 1){{'selected'}}@endif >Block</option>
            </select>
            <div class="text-danger">{{ $errors->first('block_status') }}</div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group">
            <label>Select Verification Status</label>
            <select class="form-control" name="status">
                <option value="1" @if($data->status == 1){{'selected'}}@endif >Verified</option>
                <option value="0" @if($data->status == 0){{'selected'}}@endif >Un-verified</option>
            </select>
            <div class="text-danger">{{ $errors->first('status') }}</div>
        </div>
    </div>
</div>
<input type="hidden" name="student_id" value="{{$data->id}}">