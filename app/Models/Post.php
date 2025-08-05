<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Post extends Model
{
    protected $table='posts';//tbale name
     protected $primaryKey = 'postid';//primary key 

     protected $fillable = ['title', 'body'];

     public function user(){
        return $this->belongsTo('App\User');
     }
  
}
