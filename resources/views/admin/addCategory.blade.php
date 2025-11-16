@extends('admin.maindesign')

@section('add_category')

    @if(session('category_message'))
        <div style="color:green; border-radius: 4px rounded; padding: 10px
            background-color: green; margin-bottom: 10px;">
                    {{ session('category_message') }}
        </div>

    @endif
    <div class="container-fluid">

        <form action="{{route('admin.postaddcategory')}}" method="POST">
            @csrf
            <input type="text" name="category" placeholder="Enter Category">
            <input type="submit" value="Add Category">
        </form>
    </div>

@endsection
