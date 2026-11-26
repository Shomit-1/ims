@extends('layouts.app')
@section('content')
<div class="page-body">
   <!-- Container-fluid starts-->
   <div class="container-fluid">
      <!-- head_cap starts-->
      <div class="head_cap">
         <div class="row">
            <div class="col-md-6">
               <h5 class="mb-0 f-20 head_caption"><img src="{{asset('images/icon/rate.png')}}"> Item Master</h5>
            </div>
            <div class="col-md-6 text-end">
               <span class="srch_spn d-inloine-flex justify-content-center" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Filter "><i class="fa fa-search"></i></span>
               &nbsp;&nbsp;|&nbsp;&nbsp;
               <a class="btn btn-info p-1 px-2" href="{{route('device_model.add')}}"><i class="fa fa-plus"></i> Add New</a>
             </div>
         </div>
      </div>
      <!-- head_cap ends-->
      <!-- card starts-->
      <div class="card">
         <div class="card-body p-3 pb-0 pt-3">

            <!-- table starts-->
            <div class="table-responsive">
               <table class="table">
                  <thead>
                  <tr>
                     <th>Sl. No.</th>
                     <th>Category</th>
                     <th>Item Name</th>
                     <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($deviceModels as $deviceModel)
                    <tr>
                         <td>{{ ($deviceModels->currentPage()-1)*$deviceModels->perPage()+ $loop->iteration }}</td>
                         <td>{{ $deviceModel->deviceType->name ??'' }}</td>
                         <td>{{ $deviceModel->model_name }}</td>
                         <td>
                         <a href="{{ route('device_model.edit', $deviceModel->id) }}" class="btn btn-primary btn-xxs shadow py-1 px-2"><i class="fa fa-pencil"></i> Edit</a>
                         </td>
                    </tr>
                    @endforeach
                  </tbody>
               </table>
            </div>
            <!-- table end-->
         </div>
         <!-- Pagination -->
         <div class="card-footer py-2 text-center">
            {{ $deviceModels->links('pagination::bootstrap-5') }}
         </div>
      </div>

      <!-- card ends-->
   </div>
   <!-- Container-fluid Ends-->
</div>

<!-- right_panel starts-->
<form method="GET" action="{{ route('device_model.list') }}" autocomplete="off">
<div class="right_panel">
   <div class="pc-item pc-caption d-flex justify-content-between align-items-center px-4 pt-3">
      <h6>Filter</h6>
      <i class="fa fa-times close_right_panel"></i>
   </div>
   <hr class="menu_hr">
   <div class="filter_scroll px-4">
      <div class="mb-2">
         <label class="col-form-label pb-0">Item Category</label>
         <select name="device_type_id" class="form-control">
            <option value="">Select Item Category</option>
            @foreach($deviceTypes as $deviceType)
                <option {{ request('device_type_id') == $deviceType->id ?'selected':'' }} value="{{ $deviceType->id }}">{{ $deviceType->name }}</option>
            @endforeach
            @php
                if($deviceTypes->isEmpty()) {
                    echo '<option value="">No Item Categories Available</option>';
                }
            @endphp
          </select>
      </div>
      <div class="mb-2">
         <label class="col-form-label pb-0">Item Name</label>
         <input type="text" class="form-control" name="model_name" value="{{ request('model_name') }}">
      </div>
   </div>
   <div class="bottom_search px-4 py-3 d-flex gap-2">
      <button type="submit" class="btn btn-primary tx-12 py-2"><i class="fa fa-search"></i> Search</button>
      <a href="{{ route('device_model.list') }}" class="btn btn-secondary tx-12 py-2">
         <i class="fa fa-sync"></i> Reset
      </a>
   </div>
</div>
</form>
<!-- right_panel end-->
@endsection
