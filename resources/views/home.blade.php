@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Dashboard</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                  
                    <a class="btn btn-primary" href="/post/create">Create Post</a>
                    @if(count($posts)>0)
                    <h3>Your blog post here</h3>
                    
                    <table class="table table-striped">
                        <tr>
                            <th>Title</th>
                            <th></th>
                             <th></th>
                        </tr>
                        @foreach($posts as $post)
                           <tr>
                               <td>{{$post->title}}</td>
                               <td><a href="post/{{$post->postid}}/edit" class="btn btn-primary">Edit</td>
                               <td>
                                  {!! Form::open (['action'=>['PostController@destroy',$post->postid],'method'=>'POST']) !!}
                                  {{ Form::hidden('_method','DELETE')}}
                                  {{ Form::submit('Delete',['class'=>('btn btn-danger float-end')])}}
                                  {!! Form::close() !!}

                               </td>
                           </tr>
                        @endforeach
                    </table>
                     @else
                        <p>You Have No Post</p>
                     @endif

                  
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
