@extends('adminlte::page')

@section('title', 'IP Resources')

@section('content_header')
    <h1>IP Resources</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">IP Resources DataTable</h3>
        </div>
        <div class="card-body">
            <table id="ip-resources-table" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ip</th>
                        <th>Contact Email</th>
                        {{-- <th>RIR</th>
                        <th>Country Code</th>
                        <th>Type</th>
                        <th>Prefix</th>
                        <th>IP Count</th>
                        <th>CIDR Prefix</th>
                        <th>Allocation Date</th>
                        <th>Status</th> --}}
                        <th>Status</th>
                        <th>Sent At</th>
                       
                       
                    
                        {{-- <th>Action</th> --}}
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css">
@stop

@section('js')
    <!-- Ensure jQuery is loaded (AdminLTE includes it, but confirm) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables Core -->
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>
    <!-- DataTables Bootstrap 5 Integration -->
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#ip-resources-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('ticket') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    // { data: 'rir', name: 'rir' },
                    // { data: 'country_code', name: 'country_code' },
                    // { data: 'type', name: 'type' },
                    // { data: 'prefix', name: 'prefix' },
                    // { data: 'ip_count', name: 'ip_count' },
                    // { data: 'cidr_prefix', name: 'cidr_prefix' },
                    // { data: 'allocation_date', name: 'allocation_date' },
                    // { data: 'status', name: 'status' },
                    {data: 'ip', name: 'ip'},
                    { data: 'contact_email', name: 'contact_email' },
                    { data: 'status', name: 'status' },
                    { data: 'sent_at', name: 'sent_at' }
                   
                 
                   
                    // { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                responsive: true,
                order: [[0, 'asc']],
                pageLength: 10
            });
        });
    </script>
@stop