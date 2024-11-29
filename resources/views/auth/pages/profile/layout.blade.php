<x-layouts.auth page-title="{{ $title }}" sub-title="{{ $subTitle }}">
    <div class="row">
        <div class="col-md-4 col-xl-3">
            <x-auth.card extra-body-class="p-0">
                <x-slot:card-header>
                    <i class="align-middle me-1 fas fa-fw fa-user-edit"></i> Profile Settings
                </x-slot>

                <div class="list-group list-group-flush" role="tablist">
                    <a class="list-group-item list-group-item-action {{ request()->route()->getName() == 'myprofile' ? 'active' : '' }}"
                        href="{{ route('myprofile') }}">
                        <i class="align-middle me-1 fas fa-fw fa-id-card"></i> My Profile
                    </a>
                    <a class="list-group-item list-group-item-action {{ request()->route()->getName() == 'change_password' ? 'active' : '' }}"
                        href="{{ route('change_password') }}">
                        <i class="align-middle me-1 fas fa-fw fa-lock"></i> Password
                    </a>
                    <a class="list-group-item list-group-item-action {{request()->route()->getName() == 'discountdates.create' ? 'active' : '' }}"
                        href="{{ route('discountdates.create') }}">
                        <i class="align-middle me-2 fas fa-fw fa-calendar-alt"></i> Date of Discount
                    </a>
                    <a class="list-group-item list-group-item-action {{ request()->route()->getName() == 'discount_setting' ? 'active' : '' }}"
                        href="{{ route('discount_setting') }}">
                        <i class="align-middle me-2 fas fa-fw fa-cogs"></i> Set starting values
                    </a>
                    <a class="list-group-item list-group-item-action {{ request()->route()->getName() == 'companypolicies.edit_terms' ? 'active' : '' }}"
                        href="{{ route('companypolicies.edit_terms') }}">
                        <i class="align-middle me-2 fas fa-fw fa-file-contract"></i> Terms & Conditions
                    </a>
                    <a class="list-group-item list-group-item-action {{ request()->route()->getName() == 'companypolicies.edit_privacy' ? 'active' : '' }}"
                        href="{{ route('companypolicies.edit_privacy') }}">
                        <i class="align-middle me-2 fas fa-fw fa-shield-alt"></i> Privacy & Policy
                    </a>
                </div>
            </x-auth.card>
        </div>

        <div class="col-md-8 col-xl-9">
            {{ $slot }}
        </div>
    </div>
</x-layouts.auth>
