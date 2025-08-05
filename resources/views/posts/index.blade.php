@extends('layouts.app')

@section('content')
    <h1>POSTs</h1>
     @if(count($posts)>0)
        @foreach ($posts as $post)
          <div class="list-group">
             <div class="list-group-item d-flex w-100 justify-content-between">
               <div class="row">
                  <div class="col-md-4 col-sm-4">
                    <img style="width:100%" src="storage/cover_images/{{$post->cover_image}}">
                  </div>
                   <div class="col-md-8 col-sm-8">
                     
                         <a href="/post/{{$post->postid}}" class="link-offset-2 link-offset-3-hover link-underline link-underline-opacity-0 link-underline-opacity-75-hover"><h3>{{$post->title}}</h3></a>
                         <small>{{$post->created_at}} by {{ $post->user ? $post->user->name : 'Unknown Author' }}</small>
                      </div>
                  </div>
               </div>
            
                
          
          </div>  
        @endforeach
        {{ $posts->links() }}
     @else
        <p>No posts found!!</p>
     @endif
@endsection