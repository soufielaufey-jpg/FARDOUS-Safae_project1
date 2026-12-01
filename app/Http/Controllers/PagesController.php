<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PagesController extends Controller
{
    function bonjourGender($gender,$nom) {
    if($gender=='h'){
        $nom='Mr '.$nom;
    }elseif($gender=='f'){
        $nom='Miss '.$nom;
    }else{
        $nom=$nom;
    }
    return view('hello',data:compact('nom','gender'));
}



function bonjourNom($nom) {
    return view('hello',compact('nom'));
}

function aboutUs() {
    return view('about-us');
}
function hello() {
    return view(view: 'hello');}


function usersList(){
    $users=User::all();                  //users=>User               //products=>Product
    return view('users',compact('users'));
}

































































}
