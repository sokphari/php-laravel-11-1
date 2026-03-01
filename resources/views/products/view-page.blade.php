@extends('layouts.app')

@section('content')
    <table border="2px">
        <thead>
            <tr>
                <th>PD-#</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Stock</th>
                <th>Image</th>
                <th>Created_at</th>
                <th>Updated_at</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category }}</td>
                    <td>{{ $item->unit_price }}</td>
                    <td>{{ $item->unit_qty }}</td>
                    <td>{{ $item->stock }}</td>
                    <td><img src="{{ asset('uploads/'.$item->image) }}" width="100" height="100" alt=""></td>
                    <td>{{ $item->created_at }}</td>
                    <td>{{ $item->updated_at }}</td>
                    <td></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection