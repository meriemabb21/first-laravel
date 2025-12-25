<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function() 
{ 
return 'accueil'; 
}); 
Route::get('login', function() 
{ 
return 'login'; 
}); 
Route::get('page/1', function() 
{ 
return 'page1'; 
});

Route::get('test/{param}', function ($param) { 
return view('Apprenant.inscription' , ['name' => $param]) ; 
}); 