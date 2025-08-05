
 @extends('layouts.app')

 @section('content')
     
        <div class="jumbotron text-center">
            
                <h1 class="text-body-emphasis">Listing APP WITH LARAVEL</h1>
                 <p class="col-lg-8 mx-auto fs-5 text-muted">
                       This is the laravel listing app .with some basic routing and its a simple app . This created for understanding of laravel basics.
                </p> 
                <div class="d-inline-flex gap-2 mb-5">

                   <a class="d-inline-flex align-items-center btn btn-primary btn-lg px-4 rounded-pill" href="{{ route('login') }}">{{ __('Login') }}</a>
                    
                                      
               
                   @if (Route::has('register'))
                                
                                    <a class="btn btn-outline-secondary btn-lg px-4 rounded-pill" href="{{ route('register') }}">{{ __('Register') }}</a>
                                
                            @endif
                     
                             
                </div> 
            </div> 
        
 @endsection
       
