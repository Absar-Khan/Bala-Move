@php
    use App\Helper\BookingStatus;
    use App\Models\Booking;
@endphp
<nav id="sidebar" class="sidebar">
    <a class="sidebar-brand" href="{{ route('auth') }}">
        <x-logo />
    </a>
    <div class="sidebar-content">
        <div class="sidebar-user">
            @if (auth()->user()->hasRole(App\Constants\Constants::COMPANY))
                <img src="{{ auth()->user()->profile() }}"
                    style="width: auto; height: auto; max-width: 100%; max-height: 100%;"
                    alt="{{ auth()->user()->name }}" />
            @else
                <img src="{{ auth()->user()->profile() }}" class="img-responsive" alt="{{ auth()->user()->name }}" />
            @endif

            <div class="fw-bold">{{ auth()->user()->name }}</div>
            <small>{{ auth()->user()->email }}</small>
        </div>

        <ul class="sidebar-nav">
            <li class="sidebar-header">
                Main
            </li>

            <li class="sidebar-item {{ request()->route()->getName() == 'auth' ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('auth') }}">
                    <i class="align-middle me-2 fas fa-fw fa-home"></i> <span class="align-middle">Dashboard</span>
                </a>
            </li>

            <li class="sidebar-header">
                Menu
            </li>

            @if (auth()->user()->can('all_companies') || auth()->user()->can('add_company'))
                <li
                    class="sidebar-item {{ Str::startsWith(request()->route()->getName(), 'companies.') ? 'active' : '' }}">
                    <a data-bs-target="#users" data-bs-toggle="collapse" class="sidebar-link collapsed">
                        <i class="align-middle me-2 fas fa-fw fa-users"></i> <span class="align-middle">Company
                            Interface</span>
                    </a>
                    <ul id="users" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                        <li
                            class="sidebar-item {{ Str::startsWith(request()->route()->getName(), 'companies.') ? 'active' : '' }}">
                            <a class="sidebar-link" href="{{ route('companies.index') }}">All</a>
                        </li>
                        <li
                            class="sidebar-item {{ request()->route()->getName() == 'companies.create' ? 'active' : '' }}">
                            <a class="sidebar-link" href="{{ route('companies.create') }}">Create</a>
                        </li>
                    </ul>
                </li>
            @endif
            @if (auth()->user()->hasRole(App\Constants\Constants::COMPANY))
                <li class="sidebar-item {{ request()->route()->getName() == 'schedule' ? 'active' : '' }}">
                    <a class="sidebar-link" href="{{ route('schedule') }}">
                        <i class="align-middle me-2 fas fa-fw fa-building"></i> <span
                            class="align-middle">Schedule</span>
                    </a>
                </li>

                @if (auth()->user()->can('all_bookings') || auth()->user()->can('add_booking'))
                    <li
                        class="sidebar-item {{ request()->route()->getName() == 'bookings.confirm' ? 'active' : '' }} {{ request()->route()->getName() == 'bookings.confirm_date' ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('bookings.confirm') }}">
                            <i class="align-middle me-2 fas fa-fw fa-check"></i> <span
                                class="align-middle">Confirm</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->route()->getName() == 'bookings.index' ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('bookings.index', BookingStatus::ALL) }}">
                            <i class="align-middle me-2 fas fa-fw fa-bullhorn"></i> <span
                                class="align-middle">Enquiry</span>
                        </a>
                    </li>



                    <li class="sidebar-item {{ request()->route()->getName() == 'bookings.onsite' ? 'active' : '' }}">
                        <a class="sidebar-link" href="{{ route('bookings.onsite') }}">
                            <i class="align-middle me-2 fas fa-fw fa-sitemap"></i> <span class="align-middle">Onsite
                                Visit</span>
                        </a>
                    </li>
                @endif
            @endif

            @if (!auth()->user()->hasRole(App\Constants\Constants::SUPERADMIN))
                <li
                    class="sidebar-item {{ Str::startsWith(request()->route()->getName(), 'reminder.') == 'reminder' ? 'active' : '' }}">
                    <a class="sidebar-link" href="{{ route('reminder.index') }}">
                        <i class="align-middle me-2 fas fa-fw fa-bell"></i> <span
                            class="align-middle">Alert/Reminder</span>
                    </a>
                </li>

                <li
                    class="sidebar-item {{ Str::startsWith(request()->route()->getName(), 'reviews.') == 'reminder' ? 'active' : '' }}">
                    <a class="sidebar-link" href="{{ route('reviews.index') }}">
                        <i class="align-middle me-2 fas fa-fw fa-street-view"></i> <span
                            class="align-middle">Reviews</span>
                    </a>
                </li>
                @php
                // dd(auth()->user()->booking->status)
                    // $status=Booking::get();
                    // $status=$status->contains('status',BookingStatus::NEW->value);
                    // dd($status);
                @endphp
                <li class="sidebar-item">
                    <a data-bs-target="#users" data-bs-toggle="collapse" class="sidebar-link collapsed">
                        <i class="align-middle me-2 fas fa-fw fa-building"></i> <span class="align-middle">Bills &
                            Bilty</span>
                    </a>
                    <ul id="users" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="{{ route('moneyreceipts.index') }}">Money Receipt</a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="{{ route('bills.index', ['type' => 'bill']) }}">Bill</a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link"
                                href="{{ route('bills.index', ['type' => 'invoice']) }}">Invoice</a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="{{ route('bilties.index') }}">Bilty</a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="{{ route('carconditions.index') }}">Car Condition</a>
                        </li>
                        <li
                            class="sidebar-item {{ request()->route()->getName() == 'quotations.index' ? 'active' : '' }}">
                            <a class="sidebar-link" href="{{ route('quotations.index', BookingStatus::ALL) }}">
                                <span class="align-middle">Quotation</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endif

            <li class="sidebar-header">
                Configuration
            </li>

            @if (auth()->user()->can('roles'))
                <li
                    class="sidebar-item {{ Str::startsWith(request()->route()->getName(), 'roles.') ? 'active' : '' }}">
                    <a class="sidebar-link" href="{{ route('roles.index') }}">
                        <i class="align-middle me-2 fas fa-fw fa-book"></i> <span class="align-middle">Roles &
                            Permissions</span>
                    </a>
                </li>
            @endif

            @if (auth()->user()->can('site_setting'))
                <li
                    class="sidebar-item {{ Str::startsWith(request()->route()->getName(), 'settings.') ? 'active' : '' }}">
                    <a class="sidebar-link" href="{{ route('settings.index', 'basic-info') }}">
                        <i class="align-middle me-1 fas fa-fw fa-cogs"></i> <span class="align-middle">Site
                            Settings</span>
                    </a>
                </li>
            @endif
            @if (auth()->user()->hasRole(App\Constants\Constants::COMPANY))
                <li
                    class="sidebar-item {{ Str::startsWith(request()->route()->getName(), 'discount_setting') ? 'active' : '' }}">
                    <a class="sidebar-link" href="{{ route('discount_setting') }}">
                        <i class="align-middle me-1 fas fa-fw fa-cogs"></i> <span class="align-middle">Settings</span>
                    </a>
                </li>
            @endif

            @if (!auth()->user()->hasRole(App\Constants\Constants::SUPERADMIN))
                @if (auth()->user()->can('all_employees') || auth()->user()->can('add_employee'))
                    <li
                        class="sidebar-item {{ Str::startsWith(request()->route()->getName(), 'employee.') ? 'active' : '' }}">
                        <a data-bs-target="#employee" data-bs-toggle="collapse" class="sidebar-link collapsed">
                            <i class="align-middle me-2 fas fa-fw fa-users"></i> <span
                                class="align-middle">Employee</span>
                        </a>
                        <ul id="employee" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                            <li
                                class="sidebar-item {{ Str::startsWith(request()->route()->getName(), 'employee.') ? 'active' : '' }}">
                                <a class="sidebar-link" href="{{ route('employee.index') }}">My All Employees</a>
                            </li>
                            <li
                                class="sidebar-item {{ request()->route()->getName() == 'employee.create' ? 'active' : '' }}">
                                <a class="sidebar-link" href="{{ route('employee.create') }}">Add New
                                    Employee</a>
                            </li>
                        </ul>
                    </li>
                @endif
            @endif
        </ul>
    </div>
</nav>
