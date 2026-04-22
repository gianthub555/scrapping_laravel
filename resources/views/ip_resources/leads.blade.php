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
            <table id="lead-resources-table" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>talent_id</th>
                        <th>location</th>
                        <th>ability</th>
                        <th>fullname</th>
                        <th>avatar</th>
                        <th>approved</th>
                        <th>available for work</th>
                        <th>external profiles</th>
                        <th>role</th>
                        <th>joined</th>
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
            $('#lead-resources-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('leads') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    {
                        data: 'talent_id',
                        name: 'talent_id',
                        render: function(data) {
                            return `<a href="https://app.usebraintrust.com/talent/${data}" target="_blank" class="text-primary me-2">${data}</a><br/>`;
                        }
                    },
                    { data: 'location', name: 'location' },
                    {
                        data: 'superpowers',
                        name: 'ability',
                        render: function (data) {
                            if (!data || data.length === 0) {
                                return '<span class="text-muted">No Name</span>';
                            }

                            let abilities = '';

                            for (const item of data) {
                                const name = item?.name || 'unknown';

                                abilities += `<span class="badge bg-secondary">${name}</span><br/>`;
                            }

                            return abilities;
                        }
                    },
                    { data: 'public_name', name: 'fullname' },
                    {
                        data: 'avatar',
                        name: 'avatar',
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row) {
                            if (!data) return '<span class="text-muted">No Image</span>';
                            return `<img src="${data}" alt="Avatar" class="rounded-circle" width="40" height="40" />`;
                        }
                    },
                    { 
                        data: 'approved',
                        name: 'approved',
                        render: function (data) {
                            return data ? '<span class="badge bg-success">Approved</span>'
                                        : '<span class="badge bg-secondary">Pending</span>';
                        }
                    },
                    {
                        data: 'availability_for_work',
                        name: 'availability_for_work',
                        render: function (data) {
                            return data ? 'Available' : 'Not Available';
                        }
                    },
                    {
                        data: 'external_profiles',
                        name: 'external_profiles',
                        render: function (data) {
                            if (!data || data.length === 0) {
                                return '<span class="text-muted">No Links</span>';
                            }

                            let links = ''; // Initialize properly

                            for (const item of data) {
                                const siteName = item.site?.name || 'Profile';
                                const url = item.public_url || '#';

                                links += `<a href="${url}" target="_blank" class="text-primary me-2">${siteName}</a><br/>`;
                            }

                            return links;
                        }
                    },
                    {
                        data: 'role',
                        name: 'role',
                        render: function (data) {
                            return `<span class="badge bg-secondary">${data.name}</span>`;
                        }
                    },
                    {
                        data: 'joined_date',
                        name: 'joined_date',
                    },
                ],
                responsive: true,
                order: [[0, 'asc']],
                pageLength: 10
            });
        });
    </script>
@stop