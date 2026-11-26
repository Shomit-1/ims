<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Client;

class SearchController extends Controller
{
    public function vendor_autocomplete(Request $request)
    {
        $term = $request->get('term');
        $results = Vendor::where('name', 'LIKE', '%' . $term . '%')->pluck('name');
        return response()->json($results);
    }
    public function client_autocomplete(Request $request)
    {
        $term = trim($request->get('term', ''));

        if (strlen($term) === 0) {
            return response()->json([]);
        }

        $results = Client::where('name', 'LIKE', '%' . $term . '%')
            ->orderBy('name')
            ->limit(10)
            ->pluck('name');

        return response()->json($results);
    }
}
