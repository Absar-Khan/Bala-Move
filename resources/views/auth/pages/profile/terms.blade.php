<x-my-profile title="Terms and Condition" sub-title="Terms and Condition">
    <x-auth.card card-header="Terms and Condition" header-button="true">
        <x-auth.form form-action="{{ route('companypolicies.update_terms') }}" enctype="true">
            @method('PUT')

            @if (auth()->check())
                <input type="hidden" value="{{ auth()->user()->id }}" name="user_id">
                <input type="hidden" name="company_id" value="{{ auth()->user()->company->id }}" />
            @endif

            <!-- Add Terms Dynamically -->
            <div id="terms-container">
                @if (isset($terms) && count($terms) > 0)
                    @foreach ($terms as $index => $term)
                        <div class="term-item mb-2" data-term-id="{{ $index }}">
                            <label for="term_{{ $index }}">Term {{ $index }}</label>
                            <div class="d-flex align-items-center">
                                <input type="text" name="content[]" id="term_{{ $index }}"
                                    class="form-control me-2"
                                    value="{{ $term }}"
                                    placeholder="Enter a term or condition">
                                <button type="button" class="btn btn-danger remove-term" onclick="removeTerm(this)">Remove</button>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <button type="button" class="btn  mt-2" style="background-color: #01054C" onclick="addNewTerm()"><span class="text-white">Add New Term</span></button>

            <x-auth.input-button btn-class="btn btn-primary w-100 mb-3 mt-2" btn-type="submit"
                btn-value="{{ __('Save') }}" />
        </x-auth.form>
    </x-auth.card>
</x-my-profile>

<script>
    // JavaScript for adding/removing terms dynamically
    let termIndex = document.querySelectorAll('.term-item').length || 0;

   function addNewTerm() {
    const container = document.getElementById('terms-container');
    const currentItems = container.querySelectorAll('.term-item');
    const newIndex = currentItems.length; // Calculate new index based on current items

    const termHTML = `
        <div class="term-item mb-2" data-term-id="${newIndex}">
            <label for="term_${newIndex}">Term ${newIndex + 1}</label>
            <div class="d-flex align-items-center">
                <input type="text" name="content[]" id="term_${newIndex}" class="form-control me-2" placeholder="Enter a term or condition">
                <button type="button" class="btn btn-danger remove-term" onclick="removeTerm(this)">Remove</button>
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', termHTML);
    updateTermLabels();
}

function removeTerm(button) {
    button.closest('.term-item').remove();
    updateTermLabels();
}

function updateTermLabels() {
    const items = document.querySelectorAll('.term-item');
    items.forEach((item, index) => {
        const label = item.querySelector('label');
        const input = item.querySelector('input');
        label.textContent = `Term ${index + 1}`;
        input.id = `term_${index}`;
    });
}

</script>
