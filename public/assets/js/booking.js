
$(document).ready(function () {
    $('.js-example-basic-multiple').select2();
});

$(function () {
    $("#chkPassport").click(function () {
        if ($(this).is(":checked")) {
            $("#dvPassport").show();
            $("#AddPassport").hide();
        } else {
            $("#dvPassport").hide();
            $("#AddPassport").show();
        }
    });
});

// End OpenDivs Script
document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('#name, #mobile_number, #whatsaap, #email');

    inputs.forEach(input => {
        input.addEventListener('blur', function () {
            checkBooking();
        });
    });

    function checkBooking() {
        const name = document.getElementById('name').value;
        const mobile_number = document.getElementById('mobile_number').value;
        const whatsaap = document.getElementById('whatsaap').value;
        const email = document.getElementById('email').value;

        fetch(`{{ route('check.booking') }}`, { // Ensure backticks are used here
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': `{{ csrf_token() }}` // Ensure backticks are used here
            },
            body: JSON.stringify({
                name: name,
                mobile_number: mobile_number,
                whatsaap: whatsaap,
                email: email
            })
        })
            .then(response => response.json())
            .then(data => {
                clearErrorMessages();
                if (data.exists) {
                    for (const field in data.errors) {
                        displayErrorMessage(field, data.errors[field]);
                    }
                }
            })
            .catch(error => console.error('Error:', error));
    }



    function clearErrorMessages() {
        document.querySelectorAll('.field-error').forEach(el => {
            el.textContent = '';
        });
    }

    function displayErrorMessage(field, message) {
        const errorElement = document.getElementById(`${field}-error`);
        if (errorElement) {
            errorElement.textContent = message;
        }
    }

    // New validateForm function to check if any errors exist
    function validateForm() {
        let isValid = true;
        document.querySelectorAll('.field-error').forEach(el => {
            if (el.textContent !== '') {
                isValid = false;
            }
        });
        return isValid;
    }

    window.nextPrev = function (n) {
        var x = document.getElementsByClassName("tab");

        if (n == 1 && !validateForm()) return false;
        x[currentTab].style.display = "none";

        currentTab = currentTab + n;
        if (currentTab >= x.length) {
            $('#exampleModalLong').modal('show');
            return false;
        }
        showTab(currentTab);
    }
});

function populateField(fieldIdentifier, previewFieldIds) {
    // Ensure previewFieldIds is treated as an array
    if (!Array.isArray(previewFieldIds)) {
        previewFieldIds = [previewFieldIds];
    }

    // Handle checkboxes
    const checkboxes = document.querySelectorAll(`input[name="${fieldIdentifier}"]:checked`);
    const checkboxValues = Array.from(checkboxes).map(cb => cb.value).join(', ');

    previewFieldIds.forEach(id => {
        const previewField = document.getElementById(id);
        if (previewField) {
            previewField.value = checkboxValues;
        }
    });

    // Handle other input types if no checkboxes are checked
    if (!checkboxValues) {
        const field = document.getElementById(fieldIdentifier) || document.querySelector(`[name="${fieldIdentifier}"]`);
        if (field) {
            let value = field.value;
            if (field.type === 'select-multiple') {
                value = Array.from(field.selectedOptions).map(option => option.text).join(', ');
            }
            previewFieldIds.forEach(id => {
                const previewField = document.getElementById(id);
                if (previewField) {
                    previewField.value = value;
                }
            });
        }
    }
}

// GOTO TAb
// Get all elements with class "goto-tab-btn"
const tabButtons = document.querySelectorAll('.goto-tab-btn');

// Add click event listeners to each button
tabButtons.forEach(button => {
    button.addEventListener('click', function (event) {
        event.preventDefault(); // Prevent default link behavior
        const targetTabIndex = parseInt(this.getAttribute('data-tab-index')); // Get target tab index from data attribute
        currentTab = targetTabIndex;
        showTab(targetTabIndex); // Show the target tab
        $('#exampleModalLong').modal('hide'); // Hide the modal
    });
});




document.getElementById('submit-button').addEventListener('click', function () {

    // Form submission
    document.getElementById("regForm").submit();
    // Display success message
    swal("Success", "Booking Added Successfully!", "success").then(() => {
        // Redirect user to '/'
        window.location.href = '/';
    });
});




function validateForm() {
    // This function deals with validation of the form fields
    var x, y, i, valid = true;
    x = document.getElementsByClassName("tab");
    y = x[currentTab].getElementsByTagName("input");
    // A loop that checks every input field in the current tab:
    for (i = 0; i < y.length; i++) {
        // If a field is empty...
        if (y[i].value == "") {
            // add an "invalid" class to the field:
            y[i].className += " invalid";
            // and set the current valid status to false
            valid = false;
        }
    }
    // If the valid status is true, mark the step as finished and valid:
    if (valid) {
        document.getElementsByClassName("step")[currentTab].className += " finish";
    }
    return valid; // return the valid status
}

function fixStepIndicator(n) {
    // This function removes the "active" class of all steps...
    var i, x = document.getElementsByClassName("step");
    for (i = 0; i < x.length; i++) {
        x[i].className = x[i].className.replace(" active", "");
    }
    //... and adds the "active" class on the current step:
    x[n].className += " active";
}


// 


$('#myTab a[data-bs-toggle="tab"]').on('show.bs.tab', function (e) {
    let target = $(e.target).data('bs-target')
    $(target)
        .addClass('active show')
        .siblings('.tab-pane.active')
        .removeClass('active show')
})
