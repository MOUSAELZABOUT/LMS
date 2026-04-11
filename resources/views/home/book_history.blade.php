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
                <h2 style="text-align: center; color: white; margin-top: 50px;">Book History</h2>
                <a href="{{ url('canceled_requests') }}" class="btn btn-warning" style="margin: 20px auto; display: block; width: 200px;">View Canceled Requests</a>

                <table class="table_design">
                    @if(session()->has('message'))
                        <div style="margin-top:100px;" class="alert alert-success">
                            <button type="button" class="close" data-bs-dismiss="alert" aria-hidden="true">x</button>
                            {{session()->get('message')}}
                        </div>
                    @endif
                    <tr class="th_st">
                        <th>Book Name</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Image</th>
                        <th>Cancel Request</th>

                    </tr>

                    @foreach($data as $data)
                        <tr>
                            <td>{{$data->book->title}}</td>
                            <td>{{$data->book->author}}</td>
                            <td>{{$data->status}}</td>
                            <td>
                                <img src="{{ asset('storage/' . $data->book->book_img) }}" alt="" class="book_img">
                            </td>
                            <td>
                                @if($data->status == 'Applied')
                                    <a class="btn btn-danger" href="{{url('cancel_req', $data->id)}}">Cancel</a>
                                @else
                                    <p style="color:white; font-weight:bold;">Not Allowed</p>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</body>

@include('home.footer')

</html>