@extends('layouts.app')
@section('content')
<div class="page-body">
   <!-- Container-fluid starts-->
   <div class="container-fluid">
      <!-- head_cap starts-->
   		<div class="head_cap">
         <div class="row">
            <div class="col-md-6">
               <h5 class="mb-0 f-18 head_caption"><img src="{{asset('images/icon/car.png')}}"> Update Vendor Details </h5>
            </div>
            <div class="col-md-6 text-end">
               <a class="btn btn-info p-1 px-2" href="{{route('vendor.list')}}"><i class="fa fa-eye"></i> View All List</a>

            </div>
         </div>
      </div>
      <!-- head_cap ends-->
      <form id="vendorAddForm" autocomplete="off" method="POST">
        @csrf
      <div class="row">
         <div class="col-sm-12 col-md-6 offset-md-3">
            <!-- card starts-->
            <div class="card">
                <div class="card-header px-4 py-3">
                    <h5>Update Vendor Description</h5>
                </div>
                <div class="card-body p-4 pb-0 pt-3">
                    <div class="mb-3 row">
                        <label class="col-form-label col-md-3">Vendor Name<b style="color:red;">*</b></label>
                        <div class=" col-md-9 ">
                            <input type="text" class="form-control" name="name" placeholder="Enter Vendor Name" autofocus value="{{ old('name', $vendors->name) }}">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-form-label col-md-3">Contact No.<b style="color:red;">*</b></label>
                        <div class=" col-md-9 ">
                            <input type="text" class="form-control" name="contact_no" id="contact_no" placeholder="Enter Vendor Contact No." value="{{ old('contact_no', $vendors->contact_no) }}">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-form-label col-md-3">GST No.<b style="color:red;">*</b></label>
                        <div class=" col-md-9 ">
                            <input type="text" class="form-control" name="gst_no" placeholder="Enter Vendor GST No." value="{{ old('gst_no', $vendors->gst_no) }}">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-form-label col-md-3">Vendor Address</label>
                        <div class=" col-md-9 ">
                            <textarea cols="30" rows="5" class="form-control" name="address" placeholder="Enter Address">{{old('address',$vendors->address)}}</textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end py-3">
                    <button class="btn btn-primary" type="submit">Submit</button>
                    <a class="btn btn-light" href="{{route('vendor.list')}}">Cancel</a>
                </div>
            </div>

            <!-- card end-->
        </div>
      </div>
      </form>
   </div>
   <!-- Container-fluid Ends-->
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
         // Toastr options
        let toastrOption = {
            showMethod: 'fadeIn',
            positionClass: 'toast-top-center',
            timeOut: 3000,
        };
        document.getElementById('contact_no').addEventListener('input', function (e) {
            this.value = this.value.replace(/[^0-9]/g, ''); // Removes non-digits
        });
        $('#vendorAddForm').on('submit', function(e) {
            e.preventDefault();
            toastr.clear();
           $('span.error-text').remove();

            // Proceed to AJAX submission
            let formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '{{ route("vendor.update",$vendors->id) }}',
                data: formData,
                success: function (response) {
                    toastr.success('Vendor update successfully!', 'Success', toastrOption);
                    setTimeout(function () {
                        window.location.href = '{{ route("vendor.list") }}'; // Redirect to Vendor list
                    }, 1500);
                    $('input[name="name"]').focus();
                    $(this).find('input, textarea, select').val('');
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        $('span.error-text').remove();
                        $('.form-control').removeClass('is-invalid is-valid'); // Reset all borders

                        let errors = xhr.responseJSON.errors;

                        // Loop over all form fields
                        $('#vendorAddForm .form-control').each(function () {
                            let input = $(this);
                            let name = input.attr('name');

                            if (errors[name]) {
                                // Has error → add is-invalid
                                input.addClass('is-invalid');
                                input.val('');
                                let errorSpan = $('<span class="text-danger error-text"></span>').text(errors[name][0]);
                                input.closest('div').append(errorSpan);
                            } else {
                                // No error → add is-valid
                                input.addClass('is-valid');
                            }
                        });
                    } else {
                        toastr.error('An unexpected error occurred.', 'Error', toastrOption);
                    }
                }
            });
        });
    });
</script>
@endpush



