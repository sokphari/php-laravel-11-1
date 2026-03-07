<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(){
        $product = Product::all();
        return view('table.product',compact('product'));
    }
    public function store(Request $request){
        $validate = Validator::make($request->all(),[
            'name' => 'required|string|max:60',
            'category' => 'required',
            'price' => 'required|numberic',
            'qty' => 'required|integer',
            'stock' => 'required|integer',
            'image' => 'nullable|image|max:2048', //2MB
        ]);
        $filename = null;
        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time().'.'.$file->extension();
            $file->move(public_path('uploads'),$filename);
        }
        Product::create([
            'name'=>$request->name,
            'category'=>$request->category,
            'price'=>$request->price,
            'qty'=>$request->qty,
            'stock'=>$request->stock,
            'image'=>$filename,
        ]);
        return redirect()->back();
    }
    public function destroy($id){
        $product = Product::FindOrFail($id);  //-> 1 = 1
        if($product->image && file_exists(public_path('uploads/'.$product->image))){
            unlink(public_path('uploads/'.$product->image));
        }
        $product->delete();
        return redirect()->back()->with('success','Delete Product Success');
    }
    public function edit($id){
        $product = Product::FindOrFail($id);
        return view('table.product',compact('product'));
    }
    public function update(Request $request, $id){
        $validate = Validator::make($request->all(),[
            'name' => 'required|string|max:60',
            'category' => 'required',
            'price' => 'required|numeric',
            'qty' => 'required|integer',
            'stock' => 'required|integer',
            'image' => 'nullable|image|max:2048',
        ]);
        
        if($validate->fails()){
            return redirect()->back()->withErrors($validate)->withInput();
        }
        
        $product = Product::FindOrFail($id);
        
        $filename = $product->image;
        if($request->hasFile('image')){
            if($product->image && file_exists(public_path('uploads/'.$product->image))){
                unlink(public_path('uploads/'.$product->image));
            }
            $file = $request->file('image');
            $filename = time().'.'.$file->extension();
            $file->move(public_path('uploads'), $filename);
        }
        
        $product->update([
            'name'=>$request->name,
            'category'=>$request->category,
            'price'=>$request->price,
            'qty'=>$request->qty,
            'stock'=>$request->stock,
            'image'=>$filename,
        ]);
        
        return redirect()->back()->with('success','Product updated successfully');
    }
}
