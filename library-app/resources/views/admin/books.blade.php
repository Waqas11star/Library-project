@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Book Inventory</h3>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addBookModal">+ Add New Book</button>
        </div>

        <!-- Search Bar for jQuery AJAX/Filtering -->
        <div class="mb-3">
            <input type="text" id="bookSearch" class="form-control" placeholder="Search by title, author or ISBN...">
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ISBN</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Qty</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="bookTable">
                        <!-- Dummy Data for Now -->
                        <tr>
                            <td>123-456</td>
                            <td>Mastering Laravel</td>
                            <td>Ahmad Khan</td>
                            <td>Technology</td>
                            <td>10</td>
                            <td>
                                <button class="btn btn-sm btn-primary">Edit</button>
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>789-012</td>
                            <td>Web Design Basics</td>
                            <td>Zain Ali</td>
                            <td>Design</td>
                            <td>5</td>
                            <td>
                                <button class="btn btn-sm btn-primary">Edit</button>
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Adding Book -->
<div class="modal fade" id="addBookModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Book</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form>
            <div class="mb-2">
                <label>Title</label>
                <input type="text" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Author</label>
                <input type="text" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>ISBN</label>
                <input type="text" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Save Book</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        // jQuery Search Logic
        $("#bookSearch").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#bookTable tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });
</script>
@endsection