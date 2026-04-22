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
            <table id="state-resources-table" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Country</th>
                        <th>State Id</th>
                        <th>State Name</th>
                        <th>Cand Cnt</th>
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
            $('#state-resources-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('states') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'country', name: 'country' },
                    { data: 'state_id', name: 'state_id' },
                    { data: 'state_name', name: 'state_name' },
                    { data: 'total_cnt', name: 'count' },
                ],
                responsive: true,
                order: [[0, 'asc']],
                pageLength: 10
            });
        });
    </script>
@stop