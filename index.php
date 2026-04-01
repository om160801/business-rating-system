<!DOCTYPE html>
<html>
<head>
    <title>Business Listing</title>

    <!--  jQuery FIRST -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Raty AFTER jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/raty/2.7.1/jquery.raty.min.js"></script>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>


<body class="p-4">
    

<div class="container">
    <h2>Business Listing</h2>

    <button class="btn btn-primary mb-3" id="addBusinessBtn">Add Business</button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Address</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Average Rating</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="businessTable"></tbody>
    </table>
</div>

<!-- ================= ADD BUSINESS MODAL ================= -->
<div class="modal fade" id="businessModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add Business</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="businessForm">
            <input type="hidden" id="business_id">

            <div class="mb-2">
                <input type="text" id="name" class="form-control" placeholder="Name" required>
            </div>

            <div class="mb-2">
                <input type="text" id="address" class="form-control" placeholder="Address">
            </div>

            <div class="mb-2">
                <input type="text" id="phone" class="form-control" placeholder="Phone">
            </div>

            <div class="mb-2">
                <input type="email" id="email" class="form-control" placeholder="Email">
            </div>

            <button type="submit" class="btn btn-success w-100">Save</button>
        </form>
      </div>

    </div>
  </div>
</div>

<!-- ================= RATING MODAL ================= -->
<div class="modal fade" id="ratingModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Submit Rating</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="ratingForm">
            <input type="hidden" id="rating_business_id">

            <div class="mb-2">
                <input type="text" id="r_name" class="form-control" placeholder="Name" required>
            </div>

            <div class="mb-2">
                <input type="email" id="r_email" class="form-control" placeholder="Email">
            </div>

            <div class="mb-2">
                <input type="text" id="r_phone" class="form-control" placeholder="Phone">
            </div>

            <div class="mb-2">
                <div id="ratingInput"></div>
            </div>

            <button type="submit" class="btn btn-success w-100">Submit Rating</button>
        </form>
      </div>

    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Main js -->
   <script src="assets/js/main.js"></script> 

   
</body>
</html>