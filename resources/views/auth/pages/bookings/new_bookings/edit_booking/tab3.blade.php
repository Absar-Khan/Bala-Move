<x-auth.form form-action="{{ route('booking.success') }}" enctype="">
<br>
<x-auth.card card-header="Inventory">
    <x-slot:header-custom>
        <a href="#" class="btn btn-white m-2 text-black"
            rel="noopener noreferrer"><i class="align-middle me-1 fas fa-plus"></i> Edit</a>
    </x-slot>
    <div class="text-center py-5">
        <h4 class="text-muted">{{ __('Coming Soon') }}</h4>
        <p class="text-muted">{{ __('This feature will be available shortly. Please check back later.') }}</p>
    </div>
</x-auth.card>
</x-auth.form>
