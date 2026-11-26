<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\SubPurchase;
use App\Models\DeviceType;
use App\Models\DeviceModel;
use App\Models\Vendor;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::query();

        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('gst_invoice_from_date') && $request->filled('gst_invoice_to_date')) {
            $query->whereBetween('gst_invoice_date', [$request->gst_invoice_from_date, $request->gst_invoice_to_date]);
        } elseif ($request->filled('gst_invoice_from_date')) {
            $query->whereDate('gst_invoice_date', '>=', $request->gst_invoice_from_date);
        } elseif ($request->filled('gst_invoice_to_date')) {
            $query->whereDate('gst_invoice_date', '<=', $request->gst_invoice_to_date);
        }

        $purchases = $query->paginate(20)->withQueryString(); // Keep filters in pagination links
        $vendors = Vendor::orderBy('name')->get();
        return view('master.purchase_list', compact('purchases','vendors'));
    }
    public function add()
    {
        $deviceTypes = DeviceType::orderBy('name')->get();
        return view('master.purchase_add', compact('deviceTypes'));
    }
    public function checkSerial(Request $request)
    {
        $exists = DB::table('sub_purchases') // replace with your actual table name
            ->where('device_serial_number', $request->device_serial_number)
            ->exists();

        return response()->json(['exists' => $exists]);
    }
    public function store(Request $request)
    {
        // If vendor name is provided, convert it to vendor_id
        if ($request->has('vendor_id') && !empty($request->vendor_id)) {
            $vendor = Vendor::where('name', $request->vendor_id)->first();
            if (!$vendor) {
                $errors =new MessageBag();
                $errors->add('vendor_id', 'Vendor not found with the given name');
                return response()->json([
                    'errors' => $errors
                ], 422);
            }
            // Overwrite or set vendor_id from found vendor
            $request->merge(['vendor_id' => $vendor->id]);
        }

        // Validate input data
        $validator = Validator::make($request->all(), [
            'vendor_id' => 'required|exists:vendors,id',
            'gst_invoice_number' => 'required|string|max:50|unique:purchases,gst_invoice_number',
            'gst_invoice_date' => 'required|date',
            'payment_method' => 'required|in:bank_transfer,credit,cash',
            'notes' => 'nullable|string|max:500',
            'total_amount' => 'required|numeric|min:0',
            'taxable_amount' => 'required|numeric|min:0',
            'final_payble_amount' => 'required|numeric|min:0'
        ],
        [
            'vendor_id.required' => 'Vendor is required',
            'vendor_id.exists' => 'Selected vendor does not exist',
            'gst_invoice_number.required' => 'GST Invoice Number is required',
            'gst_invoice_number.unique' => 'GST Invoice Number must be unique',
            'gst_invoice_date.required' => 'GST Invoice Date is required',
            'payment_method.required' => 'Payment Method is required',
            'payment_method.in' => 'Invalid Payment Method selected',
            'total_amount.required' => 'Total Amount is required',
            'taxable_amount.required' => 'Taxable Amount is required',
            'final_payble_amount.required' => 'Final Payable Amount is required'
        ]);

        // Return validation errors as JSON (for AJAX)
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        if (empty($request->devices) || !is_array($request->devices)) {
            $errors =new MessageBag();
            $errors->add('device_type_id', 'Select at least one device detail');
            return response()->json([
                'errors' => $errors
            ], 433);
        }

        // Save purchase
        $purchase = new Purchase();
        $purchase->vendor_id = $request->vendor_id;
        $purchase->gst_invoice_number = $request->gst_invoice_number;
        $purchase->gst_invoice_date = $request->gst_invoice_date;
        $purchase->payment_method = $request->payment_method;
        $purchase->notes = $request->notes;
        $purchase->total_amount = $request->total_amount;
        $purchase->tax_amount = $request->taxable_amount;
        $purchase->total_payable_amount = $request->final_payble_amount;
        $purchase->save();

        // Save sub-purchases
        $subPurchases = [];
        foreach ($request->devices as $subPurchaseData) {
            $subPurchases[] = [
                'purchase_id' => $purchase->id,
                'device_type_id' => $subPurchaseData['device_type'],
                'device_model_id' => $subPurchaseData['device_model'],
                'device_serial_number' => $subPurchaseData['serial_number'],
                'purchase_price' => $subPurchaseData['purchase_price'],
                'sale_price' => '0',
                'created_at' => now(),
                'updated_at' => now()
            ];
        }
        SubPurchase::insert($subPurchases);

        return response()->json(['success' => 'Purchase added successfully']);
    }

    public function edit($id)
    {
        $purchase = Purchase::findOrFail($id);
        $deviceTypes = DeviceType::orderBy('name')->get();
        $subPurchases = SubPurchase::where('purchase_id', $id)->get();
        return view('master.purchase_edit', compact('purchase','deviceTypes', 'subPurchases'));
    }
    public function getSubPurchases($purchase_id)
    {
        $subPurchases = SubPurchase::with(['deviceType', 'deviceModel'])
        ->where('purchase_id', $purchase_id)
        ->get()
        ->map(function ($subPurchase) {
            return [
                'id' => $subPurchase->id,
                'device_type_id' => $subPurchase->device_type_id,
                'device_type_name' => $subPurchase->deviceType->name,
                'device_model_id' => $subPurchase->device_model_id,
                'device_model_name' => $subPurchase->deviceModel->model_name,
                'device_serial_number' => $subPurchase->device_serial_number,
                'purchase_price' => $subPurchase->purchase_price,
                'sale_price' => $subPurchase->sale_price,
            ];
        });
        return response()->json($subPurchases);
    }
    public function update(Request $request, $id)
    {
        // If vendor name is provided, convert it to vendor_id
        if ($request->has('vendor_id') && !empty($request->vendor_id)) {
            $vendor = Vendor::where('name', $request->vendor_id)->first();
            if (!$vendor) {
                $errors =new MessageBag();
                $errors->add('vendor_id', 'Vendor not found with the given name');
                return response()->json([
                    'errors' => $errors
                ], 422);
            }
            // Overwrite or set vendor_id from found vendor
            $request->merge(['vendor_id' => $vendor->id]);
        }
        // Validate input data
        $validator = Validator::make($request->all(), [
            'vendor_id' => 'required|exists:vendors,id',
            'gst_invoice_number' => 'required|string|max:50|unique:purchases,gst_invoice_number,' . $id,
            'gst_invoice_date' => 'required|date',
            'payment_method' => 'required|in:bank_transfer,credit,cash',
            'notes' => 'nullable|string|max:500',
            'total_amount' => 'required|numeric|min:0',
            'taxable_amount' => 'required|numeric|min:0',
            'final_payble_amount' => 'required|numeric|min:0'
        ],
        [
            'vendor_id.required' => 'Vendor is required',
            'vendor_id.exists' => 'Selected vendor does not exist',
            'gst_invoice_number.required' => 'GST Invoice Number is required',
            'gst_invoice_number.unique' => 'GST Invoice Number must be unique',
            'gst_invoice_date.required' => 'GST Invoice Date is required',
            'payment_method.required' => 'Payment Method is required',
            'payment_method.in' => 'Invalid Payment Method selected',
            'total_amount.required' => 'Total Amount is required',
            'taxable_amount.required' => 'Taxable Amount is required',
            'final_payble_amount.required' => 'Final Payable Amount is required'
        ]);

        // Return validation errors as JSON (for AJAX)
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        if (empty($request->devices) || !is_array($request->devices)) {
            $errors =new MessageBag();
            $errors->add('device_type_id', 'Select at least one device detail');
            return response()->json([
                'errors' => $errors
            ], 433);
        }

        // Update purchase
        $purchase = Purchase::findOrFail($id);
        $purchase->vendor_id = $request->vendor_id;
        $purchase->gst_invoice_number = $request->gst_invoice_number;
        $purchase->gst_invoice_date = $request->gst_invoice_date;
        $purchase->payment_method = $request->payment_method;
        $purchase->notes = $request->notes;
        $purchase->total_amount = $request->total_amount;
        $purchase->tax_amount = $request->taxable_amount;
        $purchase->total_payable_amount = $request->final_payble_amount;
        $purchase->save();
        // Delete existing sub-purchases
        SubPurchase::where('purchase_id', $id)->delete();
        // Save new sub-purchases
        $subPurchases = [];
        foreach ($request->devices as $subPurchaseData) {
            $subPurchases[] = [
                'purchase_id' => $purchase->id,
                'device_type_id' => $subPurchaseData['device_type'],
                'device_model_id' => $subPurchaseData['device_model'],
                'device_serial_number' => $subPurchaseData['serial_number'],
                'purchase_price' => $subPurchaseData['purchase_price'],
                'sale_price' => $subPurchaseData['sale_price'] ?? '0',
                'created_at' => now(),
                'updated_at' => now()
            ];
        }
        SubPurchase::insert($subPurchases);
        return response()->json(['success' => 'Purchase updated successfully']);
    }
    public function getDeviceDetails(Request $request)
    {
        $serial = $request->query('serial_number');

        // First, check if device exists
        $device = SubPurchase::with(['deviceType', 'deviceModel'])
                    ->where('device_serial_number', $serial)
                    ->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'No device found with this serial number.'
            ]);
        }

        // Check if device is already sold
        if ($device->sale_price > 0) {
            return response()->json([
                'success' => false,
                'message' => 'This device has already been sold.'
            ]);
        }

        // Return device details if unsold
        return response()->json([
            'success' => true,
            'data' => [
                'device_type' => $device->deviceType->name ?? '',
                'device_type_id' => $device->device_type_id ?? '',
                'device_model' => $device->deviceModel->model_name ?? '',
                'device_model_id' => $device->device_model_id ?? '',
                'purchase_price' => $device->purchase_price ?? ''
            ]
        ]);
    }

}
