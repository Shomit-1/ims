<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeviceModel;
use App\Models\DeviceType;
use Illuminate\Support\Facades\Validator;

class DeviceModelController extends Controller
{
    public function index(Request $request)
    {
        $query = DeviceModel::with('deviceType');
        if ($request->filled('model_name')) {
            $query->where('model_name', 'like', '%' . $request->model_name . '%');
        }
        if ($request->filled('device_type_id')) {
            $query->where('device_type_id', $request->device_type_id);
        }
        $deviceModels = $query->paginate(20)->withQueryString(); // Keep filters in pagination links
        $deviceTypes = DeviceType::orderBy('name','asc')->get();
        return view('master.device_model_list', compact('deviceModels', 'deviceTypes'));
    }
    public function add()
    {
        $deviceTypes = DeviceType::orderBy('name','asc')->get(); // Get all device types for the filter dropdown
        return view('master.device_model_add', compact('deviceTypes'));
    }
    public function store(Request $request)
    {
        // Validate input data
        $validator = Validator::make($request->all(), [
            'model_name' => 'required|string|unique:device_models,model_name',
            'device_type_id' => 'required|exists:device_types,id',
        ],
        [
            'model_name.required' => 'Item name is required',
            'model_name.string' => 'Item name must be a string',
            'model_name.unique' => 'This item name already exists',
            'device_type_id.required' => 'Item Category is required',
            'device_type_id.exists' => 'Selected Item Category does not exist',
        ]);

        // Return validation errors as JSON (for AJAX)
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Save device model to database
        $deviceModel = new DeviceModel();
        $deviceModel->model_name = $request->model_name;
        $deviceModel->device_type_id = $request->device_type_id;
        $deviceModel->save();

        return response()->json(['success' => 'Device model added successfully']);
    }
    public function edit($id)
    {
        $deviceModel = DeviceModel::findOrFail($id);
        $deviceTypes = DeviceType::orderBy('name','asc')->get(); // Get all device types for the filter dropdown
        return view('master.device_model_edit', compact('deviceModel', 'deviceTypes'));
    }
    public function update(Request $request, $id)
    {
        // Validate input data
        $validator = Validator::make($request->all(), [
            'model_name' => 'required|string|unique:device_models,model_name,' . $id,
            'device_type_id' => 'required|exists:device_types,id',
        ],
        [
            'model_name.required' => 'Item name is required',
            'model_name.string' => 'Item name must be a string',
            'model_name.unique' => 'This item name already exists',
            'device_type_id.required' => 'Item Category is required',
            'device_type_id.exists' => 'Selected Item Category does not exist',
        ]);

        // Return validation errors as JSON (for AJAX)
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Update device model in database
        $deviceModel = DeviceModel::findOrFail($id);
        $deviceModel->model_name = $request->model_name;
        $deviceModel->device_type_id = $request->device_type_id;
        $deviceModel->save();

        return response()->json(['success' => 'Device model updated successfully']);
    }
    public function getModelsByType($type_id)
    {
        $deviceModels = DeviceModel::where('device_type_id', $type_id)->get();
        return response()->json($deviceModels);
    }
}
