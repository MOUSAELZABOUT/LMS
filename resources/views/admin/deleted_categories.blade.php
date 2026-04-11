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

                        <h1 class="cat_label">Deleted Categories</h1>

                        <a href="{{ url('category_page') }}" class="btn btn-primary">Back to Categories</a>

                        <div>
                            <table class="center">
                                <tr>
                                    <th>Category Name</th>
                                    <th>Deleted At</th>
                                    <th>Action</th>
                                </tr>
                                @forelse ($data as $category)
                                    <tr>
                                        <td>{{ $category->cat_title }}</td>
                                        <td>{{ $category->deleted_at ? $category->deleted_at->format('Y-m-d H:i:s') : 'N/A' }}</td>
                                        <td>
                                            <a class="btn btn-success" href="{{ url('restore_category', $category->id) }}">Restore</a>
                                            <a class="btn btn-danger" href="{{ url('force_delete_category', $category->id) }}" style="margin-left: 8px;">Delete Forever</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3">No deleted categories found.</td>
                                    </tr>
                                @endforelse
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('admin.footer')
</body>

</html>