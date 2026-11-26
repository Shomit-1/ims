<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SubSale;
use App\Models\Client;
use App\Models\SubPurchase;
use App\Models\DeviceType;
use App\Models\DeviceModel;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;


class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::query();
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('work_order_from_date') && $request->filled('work_order_to_date')) {
            $query->whereBetween('work_order_date', [$request->work_order_from_date, $request->work_order_to_date]);
        } elseif ($request->filled('work_order_from_date')) {
            $query->whereDate('work_order_date', '>=', $request->work_order_from_date);
        } elseif ($request->filled('work_order_to_date')) {
            $query->whereDate('work_order_date', '<=', $request->work_order_to_date);
        }

        $sales = $query->paginate(20)->withQueryString(); // Keep filters in pagination links
        $clients = Client::orderBy('name')->get(); // Fetch all clients for dropdown or other purposes
        return view('sales.list', compact('sales','clients'));
    }

    public function create()
    {
        // Logic to show form for creating a new sale
        return view('sales.create');
    }

    public function store(Request $request)
    {
        // If client name is provided, convert it to client_id
        if ($request->has('client_id') && !empty($request->client_id)) {
            $client = client::where('name', $request->client_id)->first();
            if (!$client) {
                $errors =new MessageBag();
                $errors->add('client_id', 'client not found with the given name');
                return response()->json([
                    'errors' => $errors
                ], 422);
            }
            // Overwrite or set client_id from found client
            $request->merge(['client_id' => $client->id]);
        }

        // Validate input data
        $validator = Validator::make($request->all(), [
            'client_id' => 'required|exists:clients,id',
            'work_order_number' => 'required|string|max:50|unique:sales,work_order_number',
            'work_order_date' => 'required|date',
            'payment_method' => 'required|in:bank_transfer,credit,cash',
            'notes' => 'nullable|string|max:500',
            'total_amount' => 'required|numeric|min:0',
            'taxable_amount' => 'required|numeric|min:0',
            'final_payble_amount' => 'required|numeric|min:0'
        ],
        [
            'client_id.required' => 'Client is required',
            'client_id.exists' => 'Selected Client does not exist',
            'work_order_number.required' => 'Work Order Number is required',
            'work_order_number.unique' => 'Work Order Number must be unique',
            'work_order_date.required' => 'Work Order Date is required',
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

        // Save sale
        $sale = new Sale();
        $sale->client_id = $request->client_id;
        $sale->work_order_number = $request->work_order_number;
        $sale->work_order_date = $request->work_order_date;
        $sale->payment_method = $request->payment_method;
        $sale->notes = $request->notes;
        $sale->total_amount = $request->total_amount;
        $sale->tax_amount = $request->taxable_amount;
        $sale->total_payable_amount = $request->final_payble_amount;
        $sale->save();

        // Save sub-sales
        $subSales = [];
        foreach ($request->devices as $subSaleData) {
            $subSales[] = [
                'sale_id' => $sale->id,
                'device_type_id' => $subSaleData['device_type_id'],
                'device_model_id' => $subSaleData['device_model_id'],
                'device_serial_number' => $subSaleData['serial_number'],
                'sale_price' => $subSaleData['sale_price'],
                'created_at' => now(),
                'updated_at' => now()
            ];
            SubPurchase::where('device_serial_number', $subSaleData['serial_number'])
            ->update(['sale_price' => $subSaleData['sale_price']]);
        }
        SubSale::insert($subSales);
        return response()->json(['success' => 'Sale added successfully']);
    }

    public function edit($id)
    {
        $sales = Sale::findOrFail($id);
        $subSaleData = SubSale::where('sale_id', $id)->get();
        return view('sales.edit', compact('id', 'sales', 'subSaleData'));
    }

    public function getSubSales($sale_id)
    {
        $subSales = SubSale::with(['deviceType', 'deviceModel'])
            ->where('sale_id', $sale_id)
            ->get()
            ->map(function ($subSale) {
                return [
                    'id' => $subSale->id,
                    'device_type_id' => $subSale->deviceType->id,
                    'device_type_name' => $subSale->deviceType->name,
                    'device_model_id' => $subSale->deviceModel->id,
                    'device_model_name' => $subSale->deviceModel->model_name,
                    'serial_number' => $subSale->device_serial_number,
                    'sale_price' => $subSale->sale_price
                ];
            });
        return response()->json($subSales);
    }

    public function update(Request $request, $id)
    {
        try {
            // If client name is provided, convert it to client_id
            if ($request->has('client_id') && !empty($request->client_id)) {
                $client = client::where('name', $request->client_id)->first();
                if (!$client) {
                    $errors = new MessageBag();
                    $errors->add('client_id', 'Client not found with the given name');
                    return response()->json([
                        'errors' => $errors
                    ], 422);
                }
                $request->merge(['client_id' => $client->id]);
            }

            // Validate input data
            $validator = Validator::make($request->all(), [
                'client_id' => 'required|exists:clients,id',
                'work_order_number' => 'required|string|max:50|unique:sales,work_order_number,' . $id,
                'work_order_date' => 'required|date',
                'payment_method' => 'required|in:bank_transfer,credit,cash',
                'notes' => 'nullable|string|max:500',
                'total_amount' => 'required|numeric|min:0',
                'taxable_amount' => 'required|numeric|min:0',
                'final_payble_amount' => 'required|numeric|min:0'
            ], [
                'client_id.required' => 'Client is required',
                'client_id.exists' => 'Selected Client does not exist',
                'work_order_number.required' => 'Work Order Number is required',
                'work_order_number.unique' => 'Work Order Number must be unique',
                'work_order_date.required' => 'Work Order Date is required',
                'payment_method.required' => 'Payment Method is required',
                'payment_method.in' => 'Invalid Payment Method selected',
                'total_amount.required' => 'Total Amount is required',
                'taxable_amount.required' => 'Taxable Amount is required',
                'final_payble_amount.required' => 'Final Payable Amount is required'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors()
                ], 422);
            }

            if (empty($request->devices) || !is_array($request->devices)) {
                $errors = new MessageBag();
                $errors->add('device_type_id', 'Select at least one device detail');
                return response()->json([
                    'errors' => $errors
                ], 433);
            }

            // Update sale
            $sale = Sale::findOrFail($id);
            $sale->client_id = $request->client_id;
            $sale->work_order_number = $request->work_order_number;
            $sale->work_order_date = $request->work_order_date;
            $sale->payment_method = $request->payment_method;
            $sale->notes = $request->notes;
            $sale->total_amount = $request->total_amount;
            $sale->tax_amount = $request->taxable_amount;
            $sale->total_payable_amount = $request->final_payble_amount;
            $sale->save();

            // Reset sale_price to 0 for previous devices
            $previousSubSales = SubSale::where('sale_id', $id)->get();
            $serialNumbers = $previousSubSales->pluck('device_serial_number')->toArray();
            SubPurchase::whereIn('device_serial_number', $serialNumbers)
                ->update(['sale_price' => 0]);

            // Prepare new sub-sales and update corresponding SubPurchase sale prices
            $subSales = [];
            foreach ($request->devices as $subSaleData) {
                $subSales[] = [
                    'sale_id' => $sale->id,
                    'device_type_id' => $subSaleData['device_type_id'],
                    'device_model_id' => $subSaleData['device_model_id'],
                    'device_serial_number' => $subSaleData['serial_number'],
                    'sale_price' => $subSaleData['sale_price'],
                    'created_at' => now(),
                    'updated_at' => now()
                ];

                SubPurchase::where('device_serial_number', $subSaleData['serial_number'])
                    ->update(['sale_price' => $subSaleData['sale_price']]);
            }

            // Replace sub-sales entries
            SubSale::where('sale_id', $id)->delete();
            SubSale::insert($subSales);

            return response()->json(['success' => 'Sale updated successfully']);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An unexpected error occurred.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

}
