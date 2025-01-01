<x-layouts.auth page-title="Employee detail">
    <x-auth.card card-header="Employee Detail">
        <div class="row g-0">
            <div class="col-sm-3 col-xl-12 col-xxl-4 text-center">
                <img src="{{ $data?->profile() }}" width="64" height="64" class="rounded-circle mt-2"
                    alt="{{ $data?->name }}">
            </div>
            <div class="col-sm-9 col-xl-12 col-xxl-8">
                <strong>About me</strong>
                <p>{{ $data?->about }}</p>
            </div>
        </div>

        <table class="table border border-1">
            <tbody>
                <tr>
                    <th>Full Name</th>
                    <td>{{ $data?->name }}</td>

                    <th>Email</th>
                    <td>{{ $data?->email }}</td>

                    <th>Contact</th>
                    <td>{{ json_decode($data?->mobile_number)[0] ?? '' }}</td>
                </tr>
            </tbody>
        </table>
    </x-auth.card>
</x-layouts.auth>
