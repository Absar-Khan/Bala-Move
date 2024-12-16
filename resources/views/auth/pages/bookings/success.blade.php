  @php
      use App\Helper\BookingStatus;
  @endphp
  <!DOCTYPE html>
  <html lang="en">

  <head>
      <meta charset="utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/apple-icon.png') }}">
      <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
      <title>Balamove-Success</title>
      <!-- Fonts and icons -->
      <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
      <!-- Nucleo Icons -->
      <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
      <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
      <!-- Font Awesome Icons -->
      <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
      <!-- CSS Files -->
      <link id="pagestyle" href="{{ asset('assets/css/soft-ui-dashboard.css?v=1.0.3') }}" rel="stylesheet" />
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  </head>

  <body>

      <div class="container">
          <div class="row mb-2">
              <div class="col-md-12">
                  <div class="card mt-5">
                      <div class="card-header">
                      </div>
                      <div class="card-body">
                          <div class="row">
                              <div class="col-md-12">
                                  <div class="mb-3 text-center">
                                      <h3>Thank you for your booking. We appreciate your trust in our services. Our
                                          dedicated team will reach out to you shortly to confirm and finalize the
                                          details.</h3>
                                      <label style="color: #FA4216">
                                        Please close this window to <a
                                              href="{{ route('welcome') }}"
                                              style="color: #FA4216; text-decoration: underline;">exit</a>

                                      </label>

                                  </div>

                                  <!-- WhatsApp Share Button -->
                                  @if (isset($data?->tab10) &&
                                          isset($data?->tab10?->save_or_quote) &&
                                          $data->tab10?->save_or_quote == BookingStatus::QUOTED->value)

                                      <div class="text-center mt-4">
                                          <button id="shareButton" class="btn btn-success">
                                              <i class="fab fa-whatsapp"></i> Share on WhatsApp
                                          </button>

                                      </div>
                                  @endif
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>


      <script>


          document.getElementById('shareButton').addEventListener('click', async () => {
              const bookingId = "{{ $data->id }}";
              const fileUrl = `/quotation/${bookingId}/view-pdf`;

              const fileResponse = await fetch(fileUrl);
              const fileBlob = await fileResponse.blob();

              const file = new File([fileBlob], 'quotation.pdf', {
                  type: fileBlob.type
              });

              if (navigator.share) {
                  try {
                      await navigator.share({
                          title: 'Booking Confirmation',
                          text: 'Check out your booking details!',
                          files: [file],
                      });
                      console.log('File shared successfully!');
                  } catch (error) {
                      console.error('Error sharing file:', error);
                  }
              } else {
                  alert('Sharing is not supported on this browser.');
              }
          });














//                 document.getElementById('shareButton').addEventListener('click', async () => {
//     const bookingId = "{{ $data->id }}"; // Get the booking ID dynamically

//     try {
//         // Send a POST request to generate the PDF
//         const response = await fetch('/generate-pdf', {
//             method: 'POST',
//             headers: {
//                 'Content-Type': 'application/json',
//                 'X-CSRF-TOKEN': '{{ csrf_token() }}', // Include CSRF token for security
//             },
//             body: JSON.stringify({ booking_id: bookingId }),
//         });

//         if (!response.ok) {
//             throw new Error('Failed to generate PDF');
//         }

//         const fileBlob = await response.blob();
//         const file = new File([fileBlob], 'quotation.pdf', { type: fileBlob.type });

//         // Use the Share API to share the file
//         if (navigator.share) {
//             await navigator.share({
//                 title: 'Booking Confirmation',
//                 text: 'Check out your booking details!',
//                 files: [file],
//             });
//             console.log('File shared successfully!');
//         } else {
//             alert('Sharing is not supported on this browser.');
//         }
//     } catch (error) {
//         console.error('Error sharing file:', error);
//     }
// });
      </script>



  </body>

  </html>
