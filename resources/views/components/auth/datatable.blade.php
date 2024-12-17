@if ($datatable == 'true')
    @section('auth_styles')
        {{-- <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.css" /> --}}
        <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.1.8/b-3.1.2/fc-5.0.3/r-3.0.3/datatables.min.css"
            rel="stylesheet">
    @endsection
@endif

<table id="{{ $tableId }}" class="table table-striped">
    {{ $slot }}
</table>

@if ($datatable == 'true')
    @section('auth_scripts')
        {{-- <script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script> --}}
        <script src="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.1.8/b-3.1.2/fc-5.0.3/r-3.0.3/datatables.min.js"></script>

        <script>
            // document.addEventListener("DOMContentLoaded", function() {
            let id = "{{ $tableId }}";
            $("#" + id).DataTable({
                responsive: true,
                // order: [
                //     [1, "asc"]
                // ]
            });
            // });
        </script>
    @endsection
@endif
