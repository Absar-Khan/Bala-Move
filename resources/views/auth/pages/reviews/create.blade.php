<x-new-bookings page-title="Rreviews">
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Star Rating Form</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            .star-rating .star {
                font-size: 1.5rem;
                cursor: pointer;
                color: gray;
            }

            .star-rating .star.checked {
                color: gold;
            }
        </style>
    </head>
    @php
        $booking_id = App\Models\Booking::first()?->id;
    @endphp

    <body>
        <div class="container mt-5">
            <x-auth.form form-action="{{ route('reviews.store') }}" enctype="true">
                @if (auth()->check())
                    <input type="hidden" value="{{ auth()->user()->id }}" name="user_id">
                @endif
                <input type="hidden" name="booking_id" value="{{ $booking_id }}">
                <div class="mb-3">
                    <label for="rating" class="form-label">Rate Us</label>
                    <div id="starRating" class="star-rating">
                        <span class="star" data-value="1">&#9733;</span>
                        <span class="star" data-value="2">&#9733;</span>
                        <span class="star" data-value="3">&#9733;</span>
                        <span class="star" data-value="4">&#9733;</span>
                        <span class="star" data-value="5">&#9733;</span>
                    </div>
                    <input type="hidden" id="rating" name="star" value="0">
                </div>

                <div class="mb-3">
                    <label for="comment" class="form-label">Your Comments</label>
                    <input type="text" class="form-control" id="comment" name="message"
                        placeholder="Enter your comments">
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>
            </x-auth.form>
        </div>

        <script>
            const stars = document.querySelectorAll('.star');
            const ratingInput = document.getElementById('rating');

            stars.forEach(star => {
                star.addEventListener('click', () => {
                    const rating = star.getAttribute('data-value');
                    ratingInput.value = rating;
                    stars.forEach(s => s.classList.toggle('checked', s.getAttribute('data-value') <= rating));
                });
            });
        </script>
    </body>

    </html>

</x-new-bookings>
