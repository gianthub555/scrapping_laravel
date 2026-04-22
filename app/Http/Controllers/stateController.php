<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\states;

class stateController extends Controller
{
    public function getStates(Request $request)
    {
        $offset = $request->input('start');
        $limit = $request->input('length');
        $search = $request->input('search.value');

        if ($request->ajax()) {
            $data = states::select([
                'id',
                'country',
                'state_id',
                'state_name',
                'total_cnt'
            ])
            ->where('state_name', 'like', "%{$search}%")
            ->get();
            
            return DataTables::of($data)
                ->addIndexColumn()               
                ->make(true);
        }
        return view('ip_resources.states');
    }
}
