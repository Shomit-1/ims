@extends('layouts.app')
@section('content')
<div class="page-body">
   <!-- Container-fluid starts-->
   <div class="container-fluid">
      <!-- head_cap starts-->
      <div class="head_cap">
         <div class="row">
            <div class="col-md-6">
               <h5 class="mb-0 f-18 head_caption"><img src="{{asset('images/icon/fees.png')}}"> list of Item Sales Details </h5>
            </div>
            <div class="col-md-6 text-end">
               <span class="srch_spn d-inloine-flex justify-content-center" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Filter "><i class="fa fa-search"></i></span>
               &nbsp;&nbsp;|&nbsp;&nbsp;
               <a class="btn btn-info p-1 px-2" href="{{route('sale.add')}}"><i class="fa fa-plus"></i> Add New</a>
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
                              <th>Client Name</th>
                              <th>Work Order No.</th>
                              <th>Work Order Date</th>
                              <th>Total Amount</th>
                              <th>Taxable Amount</th>
                              <th>Payble Amount</th>
                              <th>Payment Method</th>
                              <th>Action</th>
                           </tr>
                           </thead>
                           <tbody>
                           @foreach ($sales as $list)
                              <tr>
                                 <td>{{ ($sales->currentPage()-1)*$sales->perPage() + $loop->iteration }}</td>
                                 <td>{{$list->client->name}}</td>
                                 <td>{{ $list->work_order_number }}</td>
                                 <td>{{ !empty($list->work_order_date)?date('d/m/Y',strtotime($list->work_order_date)):''}}</td>
                                 <td>{{ $list->total_amount }}</td>
                                 <td>{{ $list->tax_amount }}</td>
                                 <td>{{ $list->total_payable_amount }}</td>
                                 <td>{{ Str::of($list->payment_method)->replace('_', ' ')->title() }}</td>
                                 <td>
                                    <a href="{{route('sale.edit',$list->id)}}" class="btn btn-primary btn-xxs shadow py-1 px-2"><i class="fa fa-pencil"></i> Edit</a>
                                 </td>
                              </tr>
                           @endforeach
                           </tbody>
                        </table>
                     </div>
                  </div>

                  @if ($sales->count() == 0)
                  <div class="card d-block p-3 mb-2 text-center">
                        <h5 class="mb-0">There is no transaction yet</h5>
                  </div>
                  @endif
                  <!-- Pagination -->
                  <div class="card-footer py-2 text-center">
                     {{ $sales->links('pagination::bootstrap-5') }}
                  </div>

               </div>
               <!-- card ends-->
      </div>

      <!-- card ends-->
   </div>
   <!-- Container-fluid Ends-->

<!-- right_panel starts-->
<form method="GET" action="{{ route('sale.list') }}" autocomplete="off">
<div class="right_panel ">
	<div class="pc-item pc-caption d-flex">
		<h6 class="flex_1">Filter</h6>
		<p class="dropdown_top_icon close_right_panel">
			<i class="fa fa-times "></i>
		</p>
		<hr class="menu_hr">
	</div>
	<div class="filter_scroll">
      <div class="px-4 mb-2">
         <label class=" col-form-label pb-0">Client Name</label>
         <select id="client_id" class="form-control " name="client_id">
            <option value="">Select Client</option>
            @foreach ($clients as $client)
               <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
            @endforeach
         </select>
      </div>
      <div class="px-4 mb-2">
         <label class=" col-form-label pb-0">Work Order From Date</label>
         <input type="text" class="form-control srchDate" name="work_order_from_date" value="{{ request('work_order_from_date') }}" readonly placeholder="dd-mm-yyyy">
      </div>
      <div class="px-4 mb-2">
         <label class=" col-form-label pb-0">Work Order To Date</label>
         <input type="text" class="form-control srchDate" name="work_order_to_date" value="{{ request('work_order_to_date') }}" readonly placeholder="dd-mm-yyyy">
      </div>
      <div class="px-4 mb-2">
         <label class=" col-form-label pb-0">Payment Method</label><br>
         <div class="form-check radio radio-primary d-inline-block col-form-label">
            <input class="form-check-input" id="bank" type="radio" name="payment_method" value="bank_transfer" {{ request('payment_method') == 'bank_transfer' ? 'checked' : '' }}>
            <label class="form-check-label mb-0" for="bank"><b>Bank Transfer</b></label>
         </div>
         <div class="form-check radio radio-primary d-inline-block col-form-label">
            <input class="form-check-input" id="credi" type="radio" name="payment_method" value="credit" {{ request('payment_method') == 'credit' ? 'checked' : '' }}>
            <label class="form-check-label mb-0" for="credi"><b>Credit</b></label>
         </div>
         <div class="form-check radio radio-primary d-inline-block col-form-label">
            <input class="form-check-input" id="cas" type="radio" name="payment_method" value="cash" {{ request('payment_method') == 'cash' ? 'checked' : '' }}>
            <label class="form-check-label mb-0" for="cas"><b>Cash</b></label>
         </div>
      </div>
   </div>
   <div class="bottom_search px-4 py-3">
   	<button type="submit" class="btn btn-primary tx-12 py-2"><i class="fa fa-search"></i> Search</button>
	<a href="{{route('sale.list')}}" class="btn btn-grey-light tx-12 py-2"><i class="fa fa-sync"></i> Reset</a>
   </div>
</div>
</form>
<!-- right_panel end-->
@endsection
@push('scripts')
<script>
   $(document).ready(function(){
      $(".srchDate").datepicker({
         dateFormat: 'dd-mm-yy',
         changeMonth: true,
         changeYear: true,
         yearRange: "-100:+0",
         maxDate: 0
      });
   });
</script>
@endpush
