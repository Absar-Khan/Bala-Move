@include('layouts.guest.links')

<div class="container mt-4">

    <div class="row">
        <div class="col-md-9 mx-auto">
            <x-auth.card>

                <div class="text-center">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($company)
                        <img src="{{ auth()->user()->profile() }}"
                            style="width: auto; height: auto; max-width: 100%; max-height: 100%;"
                            alt="{{ auth()->user()->name }}" />
                        <h4 class="mt-3" style="color: #ed1c24;">{{ $company->name }}</h4>
                        <p class="mt-2">{{ $company->tag_line }}</p>
                    @else
                        <p>Company data is missing!</p>
                    @endif
                </div>

                {{ $slot }}

            </x-auth.card>
        </div>

    </div>
</div>

@include('layouts.guest.scripts')

@yield('scripts')

</body>

</html>
