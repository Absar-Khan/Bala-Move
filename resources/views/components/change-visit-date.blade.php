<div>
    @if (isset($changevisitdate))
    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
        data-bs-target="#changevisitDateModal-{{ $itemdata->id }}">
        {{ $itemdata->tab2?->visit_date }}
    </button>
    @endif
<x-auth.form  form-action="{{route('bookings.change_visit_date')}}">
    <div class="modal fade" id="changevisitDateModal-{{ $itemdata->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Change Visit Date</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <input type="hidden" name="booking_id" value="{{$itemdata->id}}">
                <div class="modal-body">
                    <input type="date" name="visit_date" value="{{ $itemdata->tab2?->visit_date }}"
                        class="form-control" onclick="this.showPicker()" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Change</button>
                </div>
            </div>
        </div>
    </div>
</div>
</x-auth.form>
