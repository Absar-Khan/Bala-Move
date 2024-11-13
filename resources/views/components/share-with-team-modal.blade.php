<button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#teamModal-{{ $itemdatateam->id }}">
    Share With Team
</button>

<div class="modal fade" id="teamModal-{{ $itemdatateam->id }}" tabindex="-1" aria-labelledby="teamModalLabel-{{ $itemdatateam->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="teamModalLabel-{{ $itemdatateam->id }}">Share With Team</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="POST">
                    @csrf
                    <input type="hidden" name="booking_id" value="{{ $itemdatateam->id }}">
                    <div class="form-group">
                        <label for="share_option_team">Share via:</label>
                        <select name="share_option_team" id="share_option_team" class="form-control">
                            <option value="" selected disabled>Select an option</option>
                            <option value="email">📧 Email</option>
                            <option value="slack">💼 Slack</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-secondary mt-3">Send</button>
                </form>
            </div>
        </div>
    </div>
</div>
