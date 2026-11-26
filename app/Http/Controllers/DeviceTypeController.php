<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeviceType;
use Illuminate\Support\Facades\Validator;

class DeviceTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = DeviceType::query();
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->filled('abbreviation')) {
            $query->where('abbreviation', 'like', '%' . $request->abbreviation . '%');
        }
        $deviceTypes = $query->paginate(20)->withQueryString(); // Keep filters in pagination links
        return view('master.device_type_list', compact('deviceTypes'));
    }
    public function add()
    {
        return view('master.device_type_add');
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:device_types,name',
            'abbreviation' => 'required|string|max:10|unique:device_types,abbreviation',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Save vendor to database
        $DeviceType = new DeviceType();
        $DeviceType->name       = $request->name;
        $DeviceType->abbreviation = $request->abbreviation;
        $DeviceType->save();

        return response()->json(['success' => true, 'message' => 'Device Type added successfully']);
    }
    public function edit($id)
    {
        $deviceType = DeviceType::findOrFail($id);
        return view('master.device_type_edit', compact('deviceType'));
    }
    public function update(Request $request, $id)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:device_types,name,' . $id,
            'abbreviation' => 'required|string|max:10|unique:device_types,abbreviation,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Update device type in database
        $deviceType = DeviceType::findOrFail($id);
        $deviceType->name = $request->name;
        $deviceType->abbreviation = $request->abbreviation;
        $deviceType->save();

        return response()->json(['success' => true, 'message' => 'Device Type updated successfully']);
    }
}
