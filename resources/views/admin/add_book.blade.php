<!DOCTYPE html>
<html>

<head>
    @include('admin.css')
    <style>
        .form-label {
            font-size: 20px;
            font-weight: bold;
        }

        .mb-3 {
            margin-bottom: 20px;
        }

        /* 
        .div_center {
            text-align: center;
            margin: auto;
            width: 50%;
            padding: 20px;
            border: 3px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;
        }
        .div_center h1 {
            margin-bottom: 20px;
            color: #333;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        } */
    </style>
</head>

<body>
    @include('admin.header')
    <div class="d-flex align-items-stretch">
        @include('admin.sidebar')
        <div class="page-content">
            <div class="page-header">
                <div class="container-fluid">
                    <div class="div_center">
                        <h1>Add Book</h1>
                        <form action="{{ url('store_book')}}" method="Post" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="bookTitle" class="form-label">Book Title</label>
                                <input type="text" class="form-control" id="bookTitle" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="authorName" class="form-label">Author Name</label>
                                <input type="text" class="form-control" id="authorName" name="author" required>
                            </div>
                            <div class="mb-3">
                                <label for="Price" class="form-label">Price</label>
                                <input type="text" class="form-control" id="Price" name="price" required>
                            </div>
                            <div class="mb-3">
                                <label for="Description" class="form-label">Description</label>
                                <textarea class="form-control" id="Description" name="description" rows="3"></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="Category" class="form-label">Category</label>
                                <select class="form-control" id="Category" name="category" required>
                                    <option value="">Select Category</option>
                                    @foreach($data as $item)
                                        <option value="{{ $item->id }}">{{ $item->cat_title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="Quantity" class="form-label">Quantity</label>
                                <input type="text" class="form-control" id="Quantity" name="quantity" required>
                            </div>
                            <div class="mb-3">
                                <label for="BookImage" class="form-label">Book Image</label>
                                <input type="file" class="form-control" id="BookImage" name="book_img">
                            </div>
                            <div class="mb-3">
                                <label for="AuthorImage" class="form-label">Author Image</label>
                                <input type="file" class="form-control" id="AuthorImage" name="author_img">
                            </div>

                            <button type="submit" class="btn btn-primary">Add Book</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>



        @include('admin.footer')
</body>

</html>s