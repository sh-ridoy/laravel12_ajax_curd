<!DOCTYPE html>
<html lang="en">

<head>
    <title>Laravel 12 Ajax Product CRUD</title>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
</head>

<body>

    <div class="p-5 bg-primary text-white text-center">
        <h1>Product Management</h1>
       
    </div>

    <div class="container mt-5">
        <div class="row">
            <div class="col-12">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>Products</h3>
                    <button class="btn btn-success btn-add" data-bs-toggle="modal" data-bs-target="#productModal">
                        <i class="bi bi-plus-circle"></i> Add Product
                    </button>
                </div>

                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="product-table-body">
                        @include('products.table')
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <div class="mt-5 p-4 bg-dark text-white text-center">
        <p>Footer</p>
    </div>

    @include('products.entry')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>

    <script>
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-top-right",
            timeOut: 3000
        };

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let productModal = new bootstrap.Modal(document.getElementById('productModal'));

        function reloadProductTable() {
            $.get("{{ route('products.list') }}", function(response) {
                $('#product-table-body').html(response);
            });
        }

        function resetProductForm() {
            $('#ProductEntry')[0].reset();
            $('#product_id').val('');
            $('.error_text').text('');
            $('#productModalTitle').text('Add Product');
        }

        $(document).ready(function() {

            // Open modal for ADD
            $(document).on('click', '.btn-add', function() {
                resetProductForm();
            });

            // Open modal for EDIT -> fetch product data
            $(document).on('click', '.btn-edit', function() {
                let id = $(this).data('id');

                $.get("/products/" + id + "/edit", function(product) {
                    resetProductForm();
                    $('#productModalTitle').text('Edit Product');
                    $('#product_id').val(product.id);
                    $('#name').val(product.name);
                    $('#price').val(product.price);
                    $('#description').val(product.description);

                    productModal.show();
                }).fail(function() {
                    toastr.error('Unable to load product details.', 'Error');
                });
            });

            // ADD / UPDATE submit
            $(document).on('submit', '#ProductEntry', function(e) {
                e.preventDefault();

                let id = $('#product_id').val();
                let url = id ? "/products/" + id : "{{ route('products.store') }}";
                let method = id ? 'PUT' : 'POST';

                let formData = new FormData(this);
                if (id) {
                    formData.append('_method', 'PUT');
                }

                $('.error_text').text('');

                $.ajax({
                    url: url,
                    method: 'POST', // always POST, spoofed with _method for update
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        productModal.hide();

                        if (response.status === 'success') {
                            toastr.success(response.msg, id ? 'Updated' : 'Added');
                            resetProductForm();
                            reloadProductTable();
                        }
                    },
                    error: function(err) {
                        if (err.status === 422) {
                            let errors = err.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $('.' + key + '_error').text(value[0]);
                            });
                        } else {
                            toastr.error('Something went wrong. Please try again.', 'Error');
                        }
                    }
                });
            });

            // DELETE
            $(document).on('click', '.btn-delete', function() {
                let id = $(this).data('id');

                if (!confirm('Are you sure you want to delete this product?')) {
                    return;
                }

                $.ajax({
                    url: "/products/" + id,
                    method: 'POST',
                    data: {
                        _method: 'DELETE'
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            toastr.success(response.msg, 'Deleted');
                            reloadProductTable();
                        }
                    },
                    error: function() {
                        toastr.error('Unable to delete this product.', 'Error');
                    }
                });
            });

        });
    </script>

</body>

</html>
