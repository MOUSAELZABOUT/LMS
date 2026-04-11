<!DOCTYPE html>
<html>

<head>
    @include('admin.css')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <style type="text/css">
        .div-center {
            text-align: center;
            margin: auto;
        }

        .cat_label {
            font-size: 30px;
            font-weight: bold;
            padding: 30px;
            color: white;
        }

        .center {
            margin: auto;
            width: 50%;
            text-align: center;
            margin-top: 50px;
            border: 3px solid white;
        }

        th {
            background-color: skyblue;
            padding: 10px;
        }

        tr {
            border: 1px solid white;
            padding: 10px;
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
                    <div class="div-center">

                        <div>
                            @if (session()->has('message'))
                                <div class="alert alert-success">
                                    {{ session()->get('message') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x
                                    </button>
                                </div>
                            @endif


                        </div>
                        <h1 class="cat_label">Add Category</h1>
                        <a href="{{ url('deleted_categories') }}" class="btn btn-warning">View Deleted Categories</a>
                        <form action="{{ url('add_category') }}" method="Post">
                            @csrf
                            <span style="padding-right: 15 px;">
                                <label>
                                    Category Name:
                                </label>
                                <input type="text" name="category" required>
                            </span>
                            <input class="btn btn-primary" type="submit" value="Add Category">
                        </form>
                        <div>
                            <table class="center">
                                <tr>
                                    <th>Category Name</th>
                                    <th>Action</th>
                                </tr>
                                @foreach ($data as $data)
                                    <tr>
                                        <td>{{ $data->cat_title }}</td>
                                        <td>

                                            <a class="btn btn-info" href="{{ url('edit_category', $data->id) }}">Edit</a>
                                            <a class="btn btn-danger" href="{{url('cat_delete', $data->id) }}"
                                                onclick="confirmation(event)">Delete</a>
                                        </td>
                                    </tr>
                                @endforeach

                            </table>


                        </div>

                    </div>
                </div>
            </div>
        </div>
        @include('admin.footer')
        <script type="text/javascript">
            function confirmation(e) {
                e.preventDefault();
                var urlToRedirect = e.currentTarget.getAttribute('href');
                console.log(urlToRedirect);
                swal({
                    title: "Are you sure you want to delete this category?",
                    text: "The category will be moved to deleted categories and can be restored later.",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }).then((willCancel) => {
                    if (willCancel) {
                        window.location.href = urlToRedirect;
                    }
                });}
        </script>


</body>

</html>