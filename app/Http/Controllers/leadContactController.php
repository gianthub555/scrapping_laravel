<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\leadCollections;

class leadContactController extends Controller
{
    public function getLeads(Request $request)
    {
        $order = $request->input('order');
        $search = $request->input('search.value');
        // $state_id = "ChIJ_87aSGzctEwRtGtUNnSJTSY"; //Moldova
        $state_id = "ChIJVTPokywQkFQRmtVEaUZlJRA";

        if ($request->ajax()) {
            $data = leadCollections::select([
                'id',
                'talent_id',
                'location',
                'superpowers',
                'public_name',
                'avatar',
                'approved',
                'availability_for_work',
                'external_profiles',
                'role',
                'joined_date',
            ])
            ->whereRaw("JSON_LENGTH(external_profiles) > 0")
            ->where('state_id', $state_id)
            ->orderby('joined_date', 'desc')
            ->get();

            // Decode JSON for each record
            foreach ($data as $item) {
                if (!empty($item->external_profiles)) {
                    $decoded = json_decode(html_entity_decode($item->external_profiles), true);
                    $item->external_profiles = $decoded ?: [];
                } else {
                    $item->external_profiles = [];
                }

                if (!empty($item->superpowers)) {
                    $decoded = json_decode(html_entity_decode($item->superpowers), true);
                    $item->superpowers = $decoded ?: [];
                } else {
                    $item->superpowers = [];
                }

                if (!empty($item->role)) {
                    $decoded = json_decode(html_entity_decode($item->role), true);
                    $item->role = $decoded ?: [];
                } else {
                    $item->role = [];
                }
            }
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
        return view('ip_resources.leads');
    }
}
