<!DOCTYPE html>
<html>

<head>
    @include('admin.css')
    <style type="text/css">
        .center {
            text-align: center;
            margin: auto;
            width: 80%;
            border: 1px solid white;
            margin-top: 60px;
        }

        th {
            background-color: skyblue;
            text-align: center;
            color: white;
            font-size: 15px;
            font-weight: bold;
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
                    <table class="center">
                        <tr>
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Book Title</th>
                            <th>Quantity</th>
                            <th>Borrow Status</th>
                            <th>Book Image</th>
                            <th>Change Status</th>
                        </tr>

                        @foreach($borrows as $borrow)
                            <tr>
                                <td>{{$borrow->user->name}}</td>
                                <td>{{$borrow->user->email}}</td>
                                <td>{{$borrow->user->phone}}</td>
                                <td>{{ optional($borrow->book)->title ?? 'Book deleted' }}</td>
                                <td>{{ optional($borrow->book)->quantity ?? '-' }}</td>
                                <td>
                                    @if($borrow->status == 'Approved')
                                        <span style="color: skyblue;">{{$borrow->status}}</span>
                                    @elseif($borrow->status == 'Rejected')
                                        <span style="color: red;">{{$borrow->status}}</span>
                                    @elseif($borrow->status == 'Returned')
                                        <span style="color: yellow;">{{$borrow->status}}</span>
                                    @else
                                        <span style="color: white;">{{$borrow->status}}</span>
                                    @endif
                                </td>
                                <td>
                                    @if(optional($borrow->book)->book_img)
                                        <img src="{{ asset('storage/' . $borrow->book->book_img) }}"
                                            style="height:150px; width:90px;">
                                    @else
                                        <span style="color:white;">No Image</span>
                                    @endif
                                </td>
                                <td>
                                    <a class="btn btn-warning" href="{{url('approve_book', $borrow->id)}}">Approve</a>
                                    <a class="btn btn-danger" href="{{url('rejected_book', $borrow->id)}}">Rejected</a>
                                    <a class="btn btn-info" href="{{url('return_book', $borrow->id)}}">Return</a>
                                </td>




                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>



        @include('admin.footer')

</body>

</html>