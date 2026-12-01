<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductsController extends Controller
{
function productList(){
    $products=Product::all();
    return view('products/products' ,compact('products'));

}
function product($id){
    $product=Product::findOrFail($id);
    return View('products/product' ,compact('product'));
}


function productAdd(){
    return View('products/product-add');
}

function store(Request $form){
    //recuperer data depuis form
    Product::create([
        'titre'=>$form->input('article'),
        'prix'=>$form->prix
    ]);
    return redirect()->route('prod')
    ->with('success',"le produit a été ajouter avec succes");
}

function productEdit($id){
    $prod=Product::findOrFail($id);

    return View('products/product-edit' ,compact('prod'));
}



function update(Request $data,$id){
    //after submit
    //recuperer id
    // $id= $data->input('id');

    $prod = Product::findOrFail($id);

    $prod->update([
        'titre' => $data->input('article'),
        'prix'  => $data->prix,
    ]);

    return redirect()->route('prod')
    ->with('success',"le produit a été modifier avec succes");
}

 function delete($id){
        Product::findOrFail($id)->delete();
        return redirect()->route('prod')
        ->with('success', 'Produit supprimé');
    }


























}
