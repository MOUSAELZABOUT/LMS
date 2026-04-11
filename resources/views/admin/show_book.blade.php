<!DOCTYPE html>
<html>

<head>
    @include('admin.css')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <style type="text/css">
        .table-responsive {
            margin-top: 20px;
        }

        .table thead th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .table img {
            border-radius: 5px;
        }
    </style>
</head>

<body>
    @include('admin.header')
    <div class="d-flex align-items-stretch">
        @include('admin.sidebar')
        <div class="page-content">
            <div class="page-header">
                <div class="container-fluid">
                    <h2 class="h5 no-margin-bottom">Show Books</h2>
                    <a href="{{ url('deleted_books') }}" class="btn btn-warning">View Deleted Books</a>
                    @if (session()->has('message'))
                        <div class="alert alert-success">
                            {{ session()->get('message') }}
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x
                            </button>
                        </div>
                    @endif
                </div>
            </div>
            <section class="no-padding-top">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="block">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Book Title</th>
                                                <th>Author Name</th>
                                                <th>Price</th>
                                                <th>Description</th>
                                                <th>Quantity</th>
                                                <th>Book Image</th>
                                                <th>Author Image</th>
                                                <th>Category</th>
                                                <th>Delete</th>
                                                <th>Update</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($books as $book)
                                                <tr>
                                                    <td>{{ $book->title }}</td>
                                                    <td>{{ $book->author }}</td>
                                                    <td>{{ $book->price }}</td>
                                                    <td>{{ $book->description }}</td>
                                                    <td>{{ $book->quantity }}</td>
                                                    <td>
                                                        <img src="{{ asset('storage/' . $book->book_img) }}" width="100">
                                                    </td>

                                                    <td>
                                                        <img src="{{ asset('storage/' . $book->author_img) }}" width="100">
                                                    </td>
                                                    <td>{{ $categories->firstWhere('id', $book->category_id)?->cat_title ?? 'N/A' }}
                                                    </td>
                                                    <td>
                                                        <a onclick="confirmation(event)"
                                                            href="{{ url('/book_delete/' . $book->id) }}"
                                                            class="btn btn-danger">Delete</a>
                                                    </td>
                                                    <td>
                                                        <a href="{{ url('edit_book/' . $book->id) }}"
                                                            class="btn btn-info">Update</a>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            @include('admin.footer')
            <script type="text/javascript">
                function confirmation(e) {
                    e.preventDefault();
                    var urlToRedirect = e.currentTarget.getAttribute('href');
                    console.log(urlToRedirect);
                    swal({
                        title: "Are you sure you want to delete this book?",
                        text: "The book will be moved to deleted books and can be restored later.",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    }).then((willCancel) => {
                        if (willCancel) {
                            window.location.href = urlToRedirect;
                        }
                    });
                }
            </script>
</body>

</html>