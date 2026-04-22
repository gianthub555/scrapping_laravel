<?php

namespace App\Http\Controllers;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Models\IpResource;
use App\Models\EmailTicket;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
    public function ipv4(Request $request)
    {
        if ($request->ajax()) {
            $data = IpResource::select([
                'id',      
                'rir',
                'country_code',
                'type',
                'prefix',
                // 'ip_count',
                'cidr_prefix',
                'allocation_date',
                'status',         
                'bgp_advertised',
                // 'info',
                'contact_emails',
            ])->where('type', 'ipv4')->get();
           return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('prefix', function ($row) {
                // Decode the JSON string
                // $emails = json_decode($row->contact_emails, true);
                // Extract only the email values (ignore keys)
                $prefix = $row->prefix . "/" . $row->cidr_prefix;
                return  $prefix;
            })
            ->editColumn('contact_emails', function ($row) {
                // Decode the JSON string
                $emails = json_decode($row->contact_emails, true);
                // Extract only the email values (ignore keys)
                return is_array($emails) ? implode(', ', array_values($emails)) : '';
            })
            ->editColumn('bgp_advertised', function ($row) {               
                return $row->bgp_advertised===0 ? "True" : 'False';
            })
            ->make(true);
        }
        return view('ip_resources.ipv4');
    }
     public function ipv6(Request $request)
    {
        if ($request->ajax()) {
            $data = IpResource::select([
                'id',
                'rir',
                'country_code',
                'type',
                'prefix',
                // 'ip_count',
                'cidr_prefix',
                'allocation_date',
                'status',
                'bgp_advertised',
                // 'info',
                'contact_emails',
             ])->where('type', 'ipv6')->get();
            return DataTables::of($data)
                ->addIndexColumn()               
                ->make(true);
        }
        return view('ip_resources.ipv6');
    }
      public function asn(Request $request)
    {
        if ($request->ajax()) {
            $data = IpResource::select([
                'id',
                // 'rir',
                // 'country_code',
                // 'type',
                // 'prefix',
                // 'ip_count',
                // 'cidr_prefix',
                // 'allocation_date',
                // 'status',
                'bgp_advertised',
                'info',
                'contact_emails',
             ])->where('type', 'asn')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">Edit</a>';
                    $btn .= ' <a href="javascript:void(0)" class="delete btn btn-danger btn-sm">Delete</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('ip_resources.asn');
    }
    public function ticket(Request $request)
    {
        if ($request->ajax()) {
            $data = EmailTicket::select([
                'id',
                // 'rir',
                // 'country_code',
                // 'type',
                // 'prefix',
                // 'ip_count',
                // 'cidr_prefix',
                // 'allocation_date',
                // 'status',
                'status',
                'sent_at',
                'contact_email',
                'content'
             ])->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('ip', function ($row) {
                    // Decode the JSON string
                    $content = json_decode($row->content, true);
                    // Extract only the email values (ignore keys)
                    // var_dump($content);
                    return $content['ipv4'];
                })
                ->make(true);
        }
        return view('ip_resources.ticket');
    }
}
