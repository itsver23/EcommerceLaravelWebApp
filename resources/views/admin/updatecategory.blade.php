@extends('admin.maindesign')

<base href="/public">
@section('update_category')

    @if(session('category_update_message'))
        <div style="color:green; border-radius: 4px rounded; padding: 10px
            background-color: green; margin-bottom: 10px;">
                    {{ session('category_update_message') }}
        </div>

    @endif
    <div class="container-fluid">

        <form action="{{route('admin.postupdatecategory',$category->id)}}" method="POST">
            @csrf
            <input type="text" name="category" value="{{$category->category}}">
            <input type="submit" value="Update Category">
        </form>
    </div>

@endsection
