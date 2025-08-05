<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Post;
use DB;

class PostController extends Controller
{

     /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth',['except'=>['index','show']]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       $posts=POST::orderBy('created_at','desc')->paginate(6);
       //$posts=POST::orderBy('title','asc')->get();
        //return $post=POST::where('postid','5')->get();
        //$posts=DB::select('select * from posts');
        return view('posts.index')->with('posts',$posts);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'title'=>'required',
            'body'=>'required',
            'cover_image'=>'image|nullable|max:1999'
        ]);
        //Handlefile upload
       if($request->hasFile('cover_image')){
            // Get filename with the extension
        $filenameWithExt = $request->file('cover_image')->getClientOriginalName();

        // Get just filename
        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);

        // Get just extension
        $extension = $request->file('cover_image')->getClientOriginalExtension();

        // Filename to store
        $fileNameToStore = $filename.'_'.time().'.'.$extension;

        // Store file
        $path = $request->file('cover_image')->storeAs('public/cover_images', $fileNameToStore);
        }
        else{
            $fileNameToStore='noimage.jpg';
        }

        //create new post
        $post=new Post;
        $post->title=$request->input('title');
        $post->body=$request->input('body');
        $post->user_id=auth()->user()->id;//taking user id from user table after setting reltn 
        $post->cover_image =$fileNameToStore;
        $post->save();

        return redirect('/post')->with('success','Post created successfully');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $post=Post::find($id);
        if(auth()->user()->id !== $post->user_id){//setting only the post that created by a user can view only that posts
            return redirect('/post')->with('error','unautherized page');
        }
        return view('posts.show')->with('post',$post);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
         $post=Post::find($id);
        return view('posts.edit')->with('post',$post);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        
        $this->validate($request,[
            'title'=>'required',
            'body'=>'required',
            'cover_image'=>'image|nullable|max:1999'
        ]);
        //Handlefile upload
       if($request->hasFile('cover_image')){
            // Get filename with the extension
        $filenameWithExt = $request->file('cover_image')->getClientOriginalName();

        // Get just filename
        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);

        // Get just extension
        $extension = $request->file('cover_image')->getClientOriginalExtension();

        // Filename to store
        $fileNameToStore = $filename.'_'.time().'.'.$extension;

        // Store file
        $path = $request->file('cover_image')->storeAs('public/cover_images', $fileNameToStore);
        }
        //create new post
        $post=Post::find($id);
         if(auth()->user()->id !== $post->user_id){
            return redirect('/post')->with('error','unautherized page');
        }
        $post->title=$request->input('title');
        $post->body=$request->input('body');
        if($request->hasFile('cover_image')){
            $post->cover_image=$fileNameToStore;
        }
        $post->save();

        return redirect('/post')->with('success','Post updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post=Post::find($id);
         if(auth()->user()->id !== $post->user_id){
            return redirect('/post')->with('error','unautherized page');
        }
        if($post->cover_image != 'noimage.jpg'){
            //Delete the image
            Storage::delete('/public/cover_images/'.$post->cover_image);
        }
        $post->delete();
        return redirect('/post')->with('success','Deleted successfully');

    }
}
