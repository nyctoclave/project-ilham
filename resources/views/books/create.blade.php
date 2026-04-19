@extends('layout.app')
    


@section('content')


<form action="{{ route('book.store') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <div>
        <label>Your book tittle</label>
        <input type="text" placeholder="title" name="title" required>
        <label>author</label>
        <input type="text" placeholder="author" name="author" required>
        <label for="file">your book cover</label>
        <input type="file" placeholder="your book cover" name="cover" required alt="cover should be shown">
        <button type="submit">save</button>
        

    </div>




</form>
@endsection