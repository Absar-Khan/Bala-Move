<x-new-bookings page-title="Tab 1">
    @if (session('messages'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('messages') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <h2 class="text-center mb-4">Signature Form</h2>

    <!-- Receipt Information Section -->
    <div class="mb-4">
        <h3 class="mb-2">Receipt Information</h3>
        <div class="mb-2">
            <strong>Receipt ID:</strong> {{ $receiptId?->receipt_number }}
        </div>
        <div class="mb-2">
            <strong>Name:</strong> {{ $receiptId?->name }}
        </div>
        <div class="mb-2">
            <strong>Total Amount:</strong> {{ $receiptId?->total }}
        </div>
    </div>

    <!-- Form Section -->
    <div class="form-section">
        <form action="{{ route('moneyreceipts.uploadSignature', ['id' => $receiptId?->id]) }}" method="POST"
            enctype="multipart/form-data" id="signatureForm">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <x-auth.input-field type="text" name="name" id="name" required="true"
                    place="{{ __('Name') }}" val="" label="{{ __('Your full name') }}" />
            </div>

            <!-- Email -->
            <div class="mb-3">
                <x-auth.input-field type="email" name="email" id="email" required="true"
                    place="{{ __('e-Mail') }}" val="" label="{{ __('Your email') }}" />
            </div>

            <!-- Phone Number -->
            <div class="mb-3">
                <x-auth.input-field type="text" name="phone" id="phone" required="true"
                    place="{{ __('Phone Number') }}" val="" label="{{ __('Your phone') }}" />
            </div>

            <!-- Hidden Signature Data -->
            <input type="hidden" id="signatureData" name="signatureData">

            <!-- Drawing Canvas for Signature -->
            <h6> <label for="drawingCanvas" class="form-label">Draw Signature</label></h6>

            <div class="mb-3">
                <canvas id="drawingCanvas" width="500" height="200" style="border:1px solid #000;"></canvas>
            </div>

            <!-- Submit Button -->
            {{-- <x-auth.input-button class="btn btn-primary mb-3"btn-type="submit" btn-value="{{ __('Submit') }}" /> --}}
            <div class="d-grid">
                <x-auth.input-button btn-class="mb-3" btn-type="submit" btn-value="{{ __('Submit') }}" />
            </div>
            {{-- <button type="submit" class="btn btn-success w-100">Submit</button> --}}
        </form>
    </div>

    <script>
        const canvas = document.getElementById('drawingCanvas');
        const ctx = canvas.getContext('2d');
        const signatureInput = document.getElementById('signatureData');
        const form = document.getElementById('signatureForm');

        let drawing = false;

        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseout', stopDrawing);

        function startDrawing(event) {
            drawing = true;
            ctx.beginPath();
            ctx.moveTo(event.offsetX, event.offsetY);
        }

        function draw(event) {
            if (!drawing) return;
            ctx.lineTo(event.offsetX, event.offsetY);
            ctx.stroke();
        }

        function stopDrawing() {
            drawing = false;
            ctx.closePath();
        }

        // Convert canvas data to base64 before submitting the form
        form.addEventListener('submit', (e) => {
            const dataURL = canvas.toDataURL('image/png'); // Get the base64 image
            signatureInput.value = dataURL; // Assign it to the hidden input
        });
    </script>
</x-new-bookings>
