<!DOCTYPE html>
<html lang="en">

<head>
    @include('home.css')
    <style type="text/css">
        .table_design {
            border: 1px solid white;
            margin: auto;
            text-align: center;
            margin-top: 100px;
        }

        .th_st {
            background-color: skyblue;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }

        .book_img {
            height: 100px;
            width: 80px;
            margin: auto;
            padding: 10px;
        }

        td {
            padding: 10px;
            color: white;
            background-color: black;
            border: 1px solid white;
        }
    </style>
</head>

<body>
    @include('home.header')
    <div class="main-banner">
        <div class="container">
            <div class="row">
                <h2 style="text-align: center; color: white; margin-top: 50px;">Canceled Requests</h2>
                <a href="{{ url('book_history') }}" class="btn btn-primary" style="margin: 20px auto; display: block; width: 200px;">Back to Book History</a>

                @if(session()->has('message'))
                    <div style="margin-top:20px;" class="alert alert-success">
                        <button type="button" class="close" data-bs-dismiss="alert" aria-hidden="true">x</button>
                        {{session()->get('message')}}
                    </div>
                @endif

                <table class="table_design">
                    <tr class="th_st">
                        <th>Book Name</th>
                        <th>Author</th>
                        <th>Canceled At</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>

                    @forelse($data as $request)
                        <tr>
                            <td>{{$request->book->title}}</td>
                            <td>{{$request->book->author}}</td>
                            <td>{{$request->deleted_at ? $request->deleted_at->format('Y-m-d H:i:s') : 'N/A'}}</td>
                            <td>
                                <img src="{{ asset('storage/' . $request->book->book_img) }}" alt="" class="book_img">
                            </td>
                            <td>
                                <a class="btn btn-success" href="{{url('restore_request', $request->id)}}">Restore Request</a>
                                <a class="btn btn-danger" href="{{url('force_delete_request', $request->id)}}" style="margin-left: 10px;">Delete Forever</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No canceled requests found.</td>
                        </tr>
                    @endforelse
                </table>
            </div>
        </div>
    </div>
</body>

@include('home.footer')

</html>