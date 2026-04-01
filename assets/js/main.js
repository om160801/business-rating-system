$(document).ready(function() {
    fetchBusinesses();

    // ================= ADD BUSINESS BUTTON =================
    $('#addBusinessBtn').click(function() {
        $('#businessForm')[0].reset();
        $('#business_id').val('');
        $('#businessModal').modal('show');
    });

    // ================= ADD + UPDATE BUSINESS =================
    $('#businessForm').submit(function(e) {
        e.preventDefault();

        let name = $('#name').val().trim();
        let email = $('#email').val().trim();
        let phone = $('#phone').val().trim();

        // 🔴 VALIDATION
        if (!name) {
            alert("Business name is required");
            return;
        }

        if (email && !/^\S+@\S+\.\S+$/.test(email)) {
            alert("Invalid email format");
            return;
        }

        if (phone && !/^[0-9]{10}$/.test(phone)) {
            alert("Phone must be 10 digits");
            return;
        }

        let id = $('#business_id').val();
        let url = id ? 'ajax/update_business.php' : 'ajax/add_business.php';

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                id: id,
                name: name,
                address: $('#address').val(),
                phone: phone,
                email: email
            },
            success: function(response) {
                let res = JSON.parse(response);

                if (res.status === "success") {
                    $('#businessModal').modal('hide');
                    fetchBusinesses();
                }
            }
        });
    });

    // ================= EDIT =================
    $(document).on('click', '.editBtn', function() {
        $('#business_id').val($(this).data('id'));
        $('#name').val($(this).data('name'));
        $('#address').val($(this).data('address'));
        $('#phone').val($(this).data('phone'));
        $('#email').val($(this).data('email'));

        $('#businessModal').modal('show');
    });

    // ================= DELETE =================
    $(document).on('click', '.deleteBtn', function() {
        let id = $(this).data('id');

        if (confirm("Are you sure you want to delete this business?")) {
            $.ajax({
                url: 'ajax/delete_business.php',
                type: 'POST',
                data: { id: id },
                success: function(response) {
                    let res = JSON.parse(response);

                    if (res.status === "success") {
                        fetchBusinesses();
                    }
                }
            });
        }
    });

    // ================= SUBMIT RATING =================
    $('#ratingForm').submit(function(e) {
        e.preventDefault();

        let name = $('#r_name').val().trim();
        let email = $('#r_email').val().trim();
        let phone = $('#r_phone').val().trim();
        let ratingValue = $('#ratingInput').raty('score');

        //       VALIDATION
        if (!name) {
            alert("Name is required");
            return;
        }

        if (!email && !phone) {
            alert("Either Email or Phone is required");
            return;
        }

        if (email && !/^\S+@\S+\.\S+$/.test(email)) {
            alert("Invalid email format");
            return;
        }

        if (phone && !/^[0-9]{10}$/.test(phone)) {
            alert("Phone must be 10 digits");
            return;
        }

        if (!ratingValue) {
            alert("Please select a rating");
            return;
        }

        $.ajax({
            url: 'ajax/submit_rating.php',
            type: 'POST',
            data: {
                business_id: $('#rating_business_id').val(),
                name: name,
                email: email,
                phone: phone,
                rating: ratingValue
            },
            success: function(response) {
                let res = JSON.parse(response);

                if (res.status === "success") {
                    alert("Rating submitted successfully!");

                    $('#ratingModal').modal('hide');

                    // Reset form
                    $('#ratingForm')[0].reset();
                    $('#ratingInput').raty('score', 0);

                    fetchBusinesses();
                }
            }
        });
    });

});


// ================= FETCH BUSINESSES =================
function fetchBusinesses() {
    $.ajax({
        url: 'ajax/fetch_business.php',
        type: 'GET',
        success: function(response) {
            let data = JSON.parse(response);
            let html = '';

            data.forEach(function(item) {
                html += `
                    <tr>
                        <td>${item.id}</td>
                        <td>${item.name}</td>
                        <td>${item.address}</td>
                        <td>${item.phone}</td>
                        <td>${item.email}</td>
                        <td>
                            <div class="rating" data-score="${item.avg_rating}" data-id="${item.id}"></div>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning editBtn" 
                                data-id="${item.id}"
                                data-name="${item.name}"
                                data-address="${item.address}"
                                data-phone="${item.phone}"
                                data-email="${item.email}">
                                Edit
                            </button>

                            <button class="btn btn-sm btn-danger deleteBtn" 
                                data-id="${item.id}">
                                Delete
                            </button>
                        </td>
                    </tr>
                `;
            });

            $('#businessTable').html(html);

            //  RATING DISPLAY + CLICK
            //  DISPLAY RATING (READ-ONLY AS PER REQUIREMENT)
            $('.rating').raty({
                readOnly: true, //  IMPORTANT (client requirement)
                half: true,
                path: 'https://cdnjs.cloudflare.com/ajax/libs/raty/2.7.1/images',
                score: function() {
                    return $(this).data('score');
                }
            });

            //  HANDLE CLICK SEPARATELY
            $(document).on('click', '.rating', function() {
                let businessId = $(this).data('id');

                // Set business ID
                $('#rating_business_id').val(businessId);

                // Open modal
                $('#ratingModal').modal('show');

                // Reset + initialize rating input
                $('#ratingInput').empty().raty({
                    half: true,
                    path: 'https://cdnjs.cloudflare.com/ajax/libs/raty/2.7.1/images'
                });
            });
        }
    });
}