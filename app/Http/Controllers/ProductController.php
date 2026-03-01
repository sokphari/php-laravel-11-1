<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(){
        return view('layouts.app');
    }
    public function create(){
        return view('products.create-page');
    }
    public function store(Request $request){
        $validate = Validator::make($request->all(),[
            'name' => 'required|string|max:120',
            'category' => 'required',
            'unit_price' => 'required|numeric',
            'unit_qty' => 'required|integer',
            'stock' => 'reqiured|integer',
            'image' => 'required|nullable|image|mimes:jpg,png,jpeg|max:2048' //2048=2MB
        ]);
        $fileName = null;
        if($request->hasFile('image')){
            $image = $request->file('image');
            $fileName = time().'.'.$image->extension();  //123456789.png,jpg,jpeg
            $image->move(public_path('uploads'),$fileName);
        }
        Product::create([
            'name'=>$request->name,
            'category'=>$request->category,
            'unit_price' => $request->unit_price,
            'unit_qty' =>$request->unit_qty,
            'stock'=>$request->stock,
            'image'=>$fileName,
        ]);
        return redirect()->back();
    }

    public function show(){
        $products = Product::all();
        return view('products.view-page',compact('products'));
    }
}
