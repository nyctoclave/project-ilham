@extends('layout.app')  {{--layout itu foldernya,kalo app itu file di dalamnya,biar inget lu--}}

@section('content')

    <style>
        .main{
            list-style-type: none;
            display: flex;
            flex-direction: column
            gap; 25px;
        }

        .bio{
            list-style-type: none;
            display: flex;
            flex-direction: row
        }
    </style>
    <h1>books list</h1>

    @if(session('success'))

    <div>{{session('success')}}</div>

    @endif

    <a href="{{route('book.create')}}">ADD BOOK</a>
     

         
    {{--@foreach ($collection(induk) as $item(cabang))--}}
    <ul class="main">
        @foreach ($books as $Book)
        <ul class="bio">
            <li>{{ $Book->title}}</li>
            <li>{{ $Book->author}}</li>
        </ul>
        <li>{{ $Book->cover}}</li>
            
        @endforeach

    </ul>
    
    @endsection 