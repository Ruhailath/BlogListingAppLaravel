@extends('layouts.app')

@section('content')
    <a href="/post" class="btn btn-default">GO BACK</a>
    <img style="width:100%" src="storage/cover_images/{{$post->cover_image}}">
    <h1>{{$post->title}}</h1>
    <div>
        {!!$post->body!!}
    </div>
    <hr>
    <small>{{$post->created_at}} by {{ $post->user ? $post->user->name : 'Unknown Author' }}</small>
    <br/>
    @if(!Auth::guest())
     @if(Auth::user()->id == $post->user_id)
            <a href="/post/{{$post->postid}}/edit " class="btn btn-primary">Edit</a>
             {!! Form::open (['action'=>['PostController@destroy',$post->postid],'method'=>'POST']) !!}
             {{ Form::hidden('_method','DELETE')}}
             {{ Form::submit('Delete',['class'=>('btn btn-danger float-end')])}}
             {!! Form::close() !!}
      @endif       
    @endif

        
                       
@endsection