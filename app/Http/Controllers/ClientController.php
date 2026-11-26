<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Validator;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('gst_no')) {
            $query->where('gst_no', 'like', '%' . $request->gst_no . '%');
        }

        if ($request->filled('contact_no')) {
            $query->where('contact_no', 'like', '%' . $request->contact_no . '%');
        }

        $clients = $query->paginate(20)->withQueryString(); // Keep filters in pagination links
        return view('master.client_list', compact('clients'));
    }
    public function add(){
        return view('master.client_add');
    }
    public function store(Request $request)
    {
        // Validate input data
        $validator = Validator::make($request->all(), [
            'name'       => 'required|string|unique:clients,name',
            'contact_no' => 'required|string|digits:10|unique:clients,contact_no',
            'gst_no'     => [
                'required',
                'string',
                'max:15',
                'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
                'unique:clients,gst_no'
            ],
            'address'=> 'nullable|string|max:500',
        ]);

        // Return validation errors as JSON (for AJAX)
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Save client to database
        $client = new Client();
        $client->name       = $request->name;
        $client->contact_no = $request->contact_no;
        $client->gst_no     = $request->gst_no;
        $client->address    = $request->address;
        $client->save();

        // Return success response
        return response()->json([
            'message' => 'Client added successfully',
            'client'  => $client
        ], 200);
    }
    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('master.client_edit', compact('client'));
    }
    public function update(Request $request, $id)
    {
        // Validate input data
        $validator = Validator::make($request->all(), [
            'name'       => 'required|string|unique:clients,name,'.$id,
            'contact_no' => 'required|string|digits:10|unique:clients,contact_no,'.$id,
            'gst_no'     => [
                'required',
                'string',
                'max:15',
                'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
                'unique:clients,gst_no,'.$id
            ],
            'address'=> 'nullable|string|max:500',
        ]);

        // Return validation errors as JSON (for AJAX)
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $client = Client::findOrFail($id);
        $client->name = $request->name;
        $client->contact_no = $request->contact_no;
        $client->gst_no = $request->gst_no;
        $client->address = $request->address;
        $client->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Client updated successfully.',
        ]);
    }

}
