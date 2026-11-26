@extends('layouts.app')
@section('content')
<div class="page-body">
   <!-- Container-fluid starts-->
   <div class="container-fluid">
      <!-- head_cap starts-->
   		<div class="head_cap">
         <div class="row">
            <div class="col-md-6">
               <h5 class="mb-0 f-18 head_caption"><img src="{{asset('images/icon/vehicle.png')}}"> Update Existing Vendor Billing </h5>
            </div>
            <div class="col-md-6 text-end">
               <a class="btn btn-info p-1 px-2" href="{{route('purchase.list')}}"><i class="fa fa-eye"></i> View All List</a>
            </div>
         </div>
      </div>
      <!-- head_cap ends-->
      <form id="UpdatePurchaseForm" autocomplete="off">
      @csrf
        <div class="row">
            <div class="col-md-1 d-none d-md-block"></div>
            <div class="col-sm-12 col-md-10">
                <!-- card starts-->
                <div class="card">
                    <div class="card-header px-4 py-3">
                        <h5>Update Old Purchase Details</h5>
                    </div>
                    <div class="card-body p-4 pt-3">
                        <div class="mb-2 row">
                            <label class="col-form-label col-md-2 pe-0">Vendor Name<b style="color:red;">*</b></label>
                            <div class=" col-md-4">
                                <input type="text" name="vendor_id" id="vendor_id" class="form-control" autofocus value="{{ old('vendor_id',$purchase->vendor->name) }}" placeholder="Enter Vendor Name" required>
                            </div>
                            <label class="col-form-label col-md-2 pe-0">GST Invoice No.<b style="color:red;">*</b></label>
                            <div class=" col-md-4">
                                <input type="text" class="form-control" name="gst_invoice_number" id="gst_invoice_number" value="{{old('gst_invoice_number',$purchase->gst_invoice_number)}}" placeholder="Enter GST Invoice No." onblur="validateGST()">
                            </div>
                        </div>
                        <div class="mb-2 row">
                            <label class="col-form-label col-md-2 pe-0">GST Invoice Date<b style="color:red;">*</b></label>
                            <div class=" col-md-4">
                                <input type="text" class="form-control" name="gst_invoice_date" id="gst_invoice_date" value="{{old('gst_invoice_date',$purchase->gst_invoice_date)}}" placeholder="Enter GST Invoice Date" autocomplete="off" readonly>
                            </div>
                            <label class="col-form-label col-md-2 pe-0">Payment Method<b style="color:red;">*</b></label>
                            <div class=" col-md-4">
                                <select class="form-select" name="payment_method" >
                                    <option value="">Select</option>
                                    <option {{old('payment_method',$purchase->payment_method)=='bank_transfer'?'selected':''}} value="bank_transfer">Bank Transfer</option>
                                    <option {{old('payment_method',$purchase->payment_method)=='credit'?'selected':''}} value="credit">Credit</option>
                                    <option {{old('payment_method',$purchase->payment_method)=='cash'?'selected':''}} value="cash">Cash</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-2 row">
                            <label class="col-form-label col-md-2 pe-0">Notes</label>
                            <div class=" col-md-10">
                                <textarea class="form-control" name="notes" id="notes" cols="30" rows="4">{{old('notes',$purchase->notes)}}</textarea>
                            </div>
                        </div>

                        <div class="">
                            <div class="card-header px-0 py-2 mb-3">
                                <h5>Item Information</h5>
                            </div>
                            <div class="mb-2 row">
                                <div class=" col-md-3">
                                    <label class="col-form-label py-0">Item Category<b style="color:red;">*</b></label>
                                    <select class="form-select" id="device_type_id" name="device_type_id">
                                        <option value="">Select</option>
                                        @foreach($deviceTypes as $type)
                                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach

                                    </select>
                                </div>
                                <div class=" col-md-3">
                                    <label class="col-form-label py-0">Item Name<b style="color:red;">*</b></label>
                                    <select class="form-select" id="device_model_id">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                                <div class=" col-md-3">
                                    <label class="col-form-label py-0">Lot No.<b style="color:red;">*</b></label>
                                    <input class="form-control" type="text" id="device_serial_number" placeholder="Enter Lot No.">
                                </div>
                                <div class=" col-md-2">
                                    <div class="card px-3 py-1 mb-0 dashCardHov" style="border: 2px solid #9eefe8;text-align: center;background: #f3fdff;">
                                        <h6 class="f-14 mb-0">Amount</h6>
                                        <div class="input-group">
                                            <span class="input-group-text p-1"><i class="fa fa-inr"></i></span>
                                            <input class="form-control px-1 text-center py-1 number_filed" type="text" placeholder="Amount"  id="purchase_price">
                                        </div>
                                        {{-- <b class="f-20 text-info"><i class="fa fa-inr"></i> <input class="form-control" type="text" id="purchase_price"></b> --}}
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <button class="btn btn-primary px-2 py-1 addBtn2-item f-12 mt-4" type="button"> Add</button>
                                </div>
                            </div>
                            <div class="table-responsive mt-3 tableDiv mb-3" style="display: none;">
                                <table class="table addSlide2Tbody">
                                    <thead>
                                    <tr>
                                        <th>Sl. No.</th>
                                        <th>Item Category</th>
                                        <th>Item Name</th>
                                        <th>Lot No.</th>
                                        <th>Amount</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <div class="addSlide2" style="display: none;">
                                <div class="row">
                                    <div class="col-md-8 offset-md-4">
                                        <div class="row mb-2 ">
                                            <div class="col-md-7">
                                                <b class="f-14">Total Amount</b>
                                            </div>
                                            <div class="col-md-5 text-end">
                                                <b class="f-16"><i class="fa fa-inr"></i> <span id="display_total_amount"></span> </b>
                                                <input type="hidden" name="total_amount" id="total_amount" value="{{ old('total_amount',$purchase->total_amount) }}">
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-7">
                                                <b class="f-14">Taxable Amount</b>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fa fa-inr"></i></span>
                                                    <input class="form-control text-end number_filed" type="text" name="taxable_amount" id="taxable_amount" value="{{ old('taxable_amount',$purchase->tax_amount) }}" >
                                                </div>
                                            </div>
                                        </div>
                                        <span class="f-14 discount d-block mb-2 text-center">Your Payble Amount&nbsp;&nbsp;<b class="f-16"><i class="fa fa-inr"></i> <span id="display_final_payble_amount"></span> </b></span>
                                        <input type="hidden" name="final_payble_amount" id="final_payble_amount" value="{{ old('final_payble_amount',$purchase->total_payable_amount) }}" class="d-none">

                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
                <!-- card end-->
            </div>
            {{-- <div class="col-sm-12 col-md-1"></div> --}}
            <div class="card-footer text-end py-3 fxdFoot">
                <button class="btn btn-primary" type="submit">Submit</button>
                <input class="btn btn-light" type="reset" value="Cancel">
            </div>
        </div>
      </form>
   </div>
   <!-- Container-fluid Ends-->
</div>
@endsection
@push('scripts')
<script type="text/javascript">
$(function () {
    $("#vendor_id").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: "{{ route('vendor.autocomplete') }}",
                data: {
                    term: request.term
                },
                success: function (data) {
                    response(data);
                }
            });
        },
        minLength: 1,
    });
    $("#device_type_id").change(function () {
        var deviceTypeId = $(this).val();
        if (deviceTypeId) {
            $.ajax({
                url: "{{ route('device_model.getByType', ['type_id' => '__ID__']) }}".replace('__ID__',deviceTypeId ),
                type: "GET",
                success: function (data) {
                    $("#device_model_id").empty().append('<option value="">Select Device Model</option>');
                    $.each(data, function (key, value) {
                        $("#device_model_id").append('<option value="' + value.id + '">' + value.model_name + '</option>');
                    });
                }
            });
        } else {
            $("#device_model_id").empty().append('<option value="">Select</option>');
        }
    });
    $("#gst_invoice_date").datepicker({
        dateFormat: 'dd-mm-yy',
        changeMonth: true,
        changeYear: true,
        yearRange: "-100:+0",
        maxDate: 0
    });

    // Load existing sub-purchases on page load start here
    let purchaseId = {{ $purchase->id }}; // use from passed variable
    $.ajax({
        url: "{{ route('sub-purchases.get', ['purchase_id' => '__ID__']) }}".replace('__ID__',purchaseId ),
        method: 'GET',
        success: function (data) {
            if (data.length > 0) {
                $('.tableDiv').show(); // show the table container
                $.each(data, function (index, item) {
                        var rowCount = $(".addSlide2Tbody tbody tr").length;
                        var serialNo = rowCount + 1;

                        var newRow = `<tr>
                            <td>${serialNo}</td>
                            <td>${item.device_type_name}
                            <input type="hidden" name="devices[${rowCount}][device_type]" value="${item.device_type_id}">
                            </td>
                            <td>${item.device_model_name}
                            <input type="hidden" name="devices[${rowCount}][device_model]" value="${item.device_model_id}">
                            </td>
                            <td>${item.device_serial_number}
                            <input type="hidden" name="devices[${rowCount}][serial_number]" value="${item.device_serial_number}">
                            </td>
                            <td><i class="fa fa-inr"></i> ${item.purchase_price}
                            <input type="hidden" name="devices[${rowCount}][purchase_price]" value="${item.purchase_price}">
                            <input type="hidden" name="devices[${rowCount}][sale_price]" value="${item.sale_price}">
                            </td>`;
                            //<td><a href="#" class="btn btn-danger removeItems btn-xxs shadow py-1 px-2"><i class="fa fa-trash"></i></a></td>
                            if (parseFloat(item.sale_price) > 0) {
                                newRow += `<td><i class="fa fa-check-circle text-success" title="Item already sold" style="font-size: 1rem;"></i><b>Sold</b></td>`;
                            } else {
                                newRow += `<td><a href="#" class="btn btn-danger removeItems btn-xxs shadow py-1 px-2"><i class="fa fa-trash"></i></a></td>`;
                            }
                         newRow += `</tr>`;

                        $(".tableDiv,.addSlide2").show();
                        $(".addSlide2Tbody").find("tbody").append(newRow);
                        $(".addSlide2Tbody, .addSlide2").removeClass("hideall");
                        $(".addSlide2Tbody").find("tbody tr:last").hide().fadeIn(500);
                        $("#device_type_id").focus();
                        updateTotalAmount();

                        // Clear form fields
                        $("#device_type_id, #device_serial_number, #purchase_price").val('');
                        $("#device_model_id").html('');
                });
            }
        },
        error: function (xhr, status, error) {
            console.error("Error loading sub purchases:", error);
        }
    });
    // Load existing sub-purchases on page load end here

    $("#UpdatePurchaseForm").submit(function (e) {
        e.preventDefault();
        toastr.clear();
        $('span.error-text').remove();

        // Proceed to AJAX submission
        let formData = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: '{{ route("purchase.update",$purchase->id) }}',
            data: formData,
            success: function (response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Vendor Purchase updated successfully!',
                    timer: 2000,
                    showConfirmButton: false
                });
                setTimeout(function () {
                    window.location.href = '{{ route("purchase.list") }}'; // Redirect to purchase list
                }, 1500);
            },
            error: function (xhr) {
                console.log(xhr);
                if(xhr.status ===433) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Select at least one device detail.',
                    });
                }
                else if (xhr.status === 422) {
                    $('span.error-text').remove();
                    $('.form-control').removeClass('is-invalid is-valid'); // Reset all borders

                    let errors = xhr.responseJSON.errors;

                    // Loop over all form fields
                    $('#UpdatePurchaseForm .form-control').each(function () {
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
                            if(name!='notes')
                                input.removeClass('is-invalid');
                            else
                                input.removeClass('is-invalid').addClass('is-valid');

                        }
                    });
                } else {
                    toastr.error('An unexpected error occurred.', 'Error', toastrOption);
                }
            }
        });
    });
    // Toastr options
    let toastrOption = {
        showMethod: 'fadeIn',
        positionClass: 'toast-top-center',
        timeOut: 3000,
    };
    $(document).ready(function () {
        document.getElementById("device_serial_number").addEventListener("input", function () {
            this.value = this.value.replace(/[^a-zA-Z0-9]/g, "");
        });

        $("#device_serial_number").on("blur", function () {
            const serial = $(this).val();
            if (serial !== "") {
            $.ajax({
                url: "{{ url('/check-serial') }}",  // route in web.php
                method: "POST",
                data: {
                _token: "{{ csrf_token() }}",
                device_serial_number: serial
                },
                success: function (response) {
                if (response.exists) {
                    $("#device_serial_number").val('');
                    $("#device_serial_number").focus();
                    $("#device_serial_number").addClass('is-invalid');
                    $("#device_serial_number").after('<span class="text-danger error-text">Given serial number not already exists.</span>');
                    return;
                }
                },
                error: function () {
                    $("#device_serial_number").val('');
                    $("#device_serial_number").focus();
                    $("#device_serial_number").addClass('is-invalid');
                    $("#device_serial_number").after('<span class="text-danger error-text">Error checking serial number.</span>');
                    return;
                }
            });
            }
        });

        $(".addBtn2-item").click(function () {
            // Clear previous error messages
            $(".text-danger.error-text").remove();
            $("input, select").removeClass("is-invalid");

            var isValid = true;

            var deviceType = $("#device_type_id option:selected").text().trim();
            var deviceTypeVal = $("#device_type_id").val();
            var deviceModel = $("#device_model_id option:selected").text().trim();
            var deviceModelVal = $("#device_model_id").val();
            var serialNumber = $("#device_serial_number").val().trim();
            var purchasePrice = $("#purchase_price").val().trim();

            // Validate Device Type
            if (!deviceTypeVal) {
                isValid = false;
                $("#device_type_id").addClass('is-invalid');
                $("#device_type_id").after('<span class="text-danger error-text">Item Category is required.</span>');
            }

            // Validate Item Name
            if (!deviceModelVal) {
                isValid = false;
                $("#device_model_id").addClass('is-invalid');
                $("#device_model_id").after('<span class="text-danger error-text">Item Name is required.</span>');
            }

            // Validate Serial Number
            if (!serialNumber) {
                isValid = false;
                $("#device_serial_number").addClass('is-invalid');
                $("#device_serial_number").after('<span class="text-danger error-text">Serial number is required.</span>');
            }

            // Validate Purchase Price
            if (!purchasePrice) {
                isValid = false;
                $("#purchase_price").addClass('is-invalid');
                $("#purchase_price").after('<span class="text-danger error-text">Purchase price is required.</span>');
            }

            if (!isValid) {
                return; // Stop processing if validation fails
            }

            // Check for duplicate serial number
            var isDuplicate = false;
            $(".addSlide2Tbody tbody tr").each(function () {
                var existingSerial = $(this).find("td").eq(3).text().trim();
                if (existingSerial === serialNumber) {
                    isDuplicate = true;
                    return false;
                }
            });

            if (isDuplicate) {
                $("#device_serial_number").val('');
                $("#device_serial_number").focus();
                $("#device_serial_number").addClass('is-invalid');
                $("#device_serial_number").after('<span class="text-danger error-text">Duplicate serial number not allowed.</span>');
                return;
            }

            // Add new row
            var rowCount = $(".addSlide2Tbody tbody tr").length;
            var serialNo = rowCount + 1;

            var newRow = `<tr>
                <td>${serialNo}</td>
                <td>${deviceType}
                <input type="hidden" name="devices[${rowCount}][device_type]" value="${deviceTypeVal}">
                </td>
                <td>${deviceModel}
                <input type="hidden" name="devices[${rowCount}][device_model]" value="${deviceModelVal}">
                </td>
                <td>${serialNumber}
                <input type="hidden" name="devices[${rowCount}][serial_number]" value="${serialNumber}">
                </td>
                <td><i class="fa fa-inr"></i> ${purchasePrice}
                <input type="hidden" name="devices[${rowCount}][purchase_price]" value="${purchasePrice}">
                </td>
                <td><a href="#" class="btn btn-danger removeItems btn-xxs shadow py-1 px-2"><i class="fa fa-trash"></i></a></td>
            </tr>`;

            $(".tableDiv,.addSlide2").show();
            $(".addSlide2Tbody").find("tbody").append(newRow);
            $(".addSlide2Tbody, .addSlide2").removeClass("hideall");
            $(".addSlide2Tbody").find("tbody tr:last").hide().fadeIn(500);
            $("#device_type_id").focus();
            updateTotalAmount();

            // Clear form fields
            $("#device_type_id, #device_serial_number, #purchase_price").val('');
            $("#device_model_id").html('');
        });
        // Remove error state on input/select change
        $("#device_serial_number, #purchase_price").on('input', function () {
            $(this).removeClass('is-invalid');
            $(this).siblings('.error-text').remove();
        });

        $("#device_type_id, #device_model_id").on('change', function () {
            $(this).removeClass('is-invalid');
            $(this).siblings('.error-text').remove();
        });

        // Delete row and update serial numbers
        $(document).on('click', '.removeItems', function (e) {
            e.preventDefault();

            // Remove the row with SweetAlert2
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $(this).closest('tr').fadeOut(300, function () {
                        $(this).remove();
                        updateTotalAmount(); // Recalculate after deletion

                        // Recalculate and update serial numbers
                        $(".addSlide2Tbody tbody tr").each(function (index) {
                            $(this).find("td").eq(0).text(index + 1); // Update Sl. No. column
                        });
                    });

                    // Optional success alert
                    Swal.fire(
                        'Deleted!',
                        'Your item has been deleted.',
                        'success'
                    );
                    if ($('.addSlide2Tbody tbody tr').length === 0) {
                        $(".tableDiv,.addSlide2").hide();
                    }
                }
            });

        });

    });

    $("#taxable_amount").on("keyup", function () {
        calculateFinalPayableAmount();
    });

    function updateTotalAmount() {
    var total = 0;
        $(".addSlide2Tbody tbody tr").each(function () {
            var priceText = $(this).find("td").eq(4).text().replace(/[^\d.]/g, '').trim();
            var price = parseFloat(priceText);
            if (!isNaN(price)) {
                total += price;
            }
        });

        $("#display_total_amount,#display_final_payble_amount").text(total.toFixed(2));
        $("#total_amount,#final_payble_amount").val(total.toFixed(2));
        //$("#taxable_amount").val('0.00');
        // Call to update final amount as well
        calculateFinalPayableAmount();
    }

    function calculateFinalPayableAmount() {
        var purchaseTotal = 0;
        var taxableAmount = parseFloat($("#taxable_amount").val()) || 0;

        // Sum all device purchase prices
        $(".addSlide2Tbody tbody tr").each(function () {
            var priceText = $(this).find("td").eq(4).text().replace(/[^\d.]/g, '').trim();
            var price = parseFloat(priceText);
            if (!isNaN(price)) {
                purchaseTotal += price;
            }
        });

        var finalTotal = purchaseTotal + taxableAmount;
        $("#display_final_payble_amount").text(finalTotal.toFixed(2));
        $("#final_payble_amount").val(finalTotal.toFixed(2));
    }

});
function validateGST() {
    $(".text-danger.error-text").remove();
    $("input, select").removeClass("is-invalid");
    const gst = document.getElementById("gst_invoice_number").value.toUpperCase();
    const regex = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;
    const errorElement = document.getElementById("gstError");

    if (!regex.test(gst)) {
        $("#gst_invoice_number").addClass('is-invalid');
        $("#gst_invoice_number").val('');
        $("#gst_invoice_number").focus();
        $("#gst_invoice_number").after('<span class="text-danger error-text">Invalid GSTIN format.</span>');
    }
}
</script>
@endpush
