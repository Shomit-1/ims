<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use Illuminate\Support\Facades\Validator;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $query = Vendor::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('gst_no')) {
            $query->where('gst_no', 'like', '%' . $request->gst_no . '%');
        }

        if ($request->filled('contact_no')) {
            $query->where('contact_no', 'like', '%' . $request->contact_no . '%');
        }

        $vendors = $query->paginate(20)->withQueryString(); // Keep filters in pagination links
        return view('master.vendor_list', compact('vendors'));
    }
    public function add()
    {
        return view('master.vendor_add');
    }
    public function store(Request $request)
    {
        // Validate input data
        $validator = Validator::make($request->all(), [
            'name'       => 'required|string|unique:vendors,name',
            'contact_no' => 'required|string|digits:10|unique:vendors,contact_no',
            'gst_no'     => [
                'required',
                'string',
                'max:15',
                'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
                'unique:vendors,gst_no'
            ],
            'address'    => 'nullable|string|max:500',
        ]);

        // Return validation errors as JSON (for AJAX)
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Save vendor to database
        $vendor = new Vendor();
        $vendor->name       = $request->name;
        $vendor->contact_no = $request->contact_no;
        $vendor->gst_no     = $request->gst_no;
        $vendor->address    = $request->address;
        $vendor->save();

        return response()->json(['success' => true, 'message' => 'Vendor added successfully']);
    }
    public function edit($id)
    {
        $vendors = Vendor::findOrFail($id);
        return view('master.vendor_edit', compact('vendors'));
    }
    public function update(Request $request, $id)
    {
        // Validate input data
        $validator = Validator::make($request->all(), [
            'name'       => 'required|string|unique:vendors,name,' . $id,
            'contact_no' => 'required|string|digits:10|unique:vendors,contact_no,' . $id,
            'gst_no'     => [
                'required',
                'string',
                'max:15',
                'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
                'unique:vendors,gst_no,' . $id
            ],
            'address'    => 'nullable|string|max:500',
        ]);

        // Return validation errors as JSON (for AJAX)
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Update vendor in database
        $vendor = Vendor::findOrFail($id);
        $vendor->name       = $request->name;
        $vendor->contact_no = $request->contact_no;
        $vendor->gst_no     = $request->gst_no;
        $vendor->address    = $request->address;
        $vendor->save();

        return response()->json(['success' => true, 'message' => 'Vendor updated successfully']);
    }
}
