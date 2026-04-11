<html>

<head>
    @include('admin.css')

    <style type="text/css">
        .div_deg {
            text-align: center;
            margin: auto;
        }

        .title_deg {
            color: white;
            padding: 40px;
            font-weight: bold;
            padding: 30px;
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

                    <div class="div_deg">
                        <h1 class="title_deg">Update Category</h1>
                        <form action="{{ url('update_category', $data->id) }}" method="Post">
                            @csrf
                            <!-- <div class="form-group"> -->
                                <label>Category Name:</label>
                                <input type="text" name="cat_name" value="{{ $data->cat_title }}" required>
                            <!-- </div> -->
                            <input type="submit" class="btn btn-info" value="Update">
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
    @include('admin.footer')
</body>

</html>