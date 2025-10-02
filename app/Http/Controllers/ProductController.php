<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

     public function productpage($id){
        $product=Product::findOrFail($id);
        return view('components.singleproductpage',compact('product'));
    }
    public function deleteproduct($id){
        $product=Product::FindorFail($id);
        if($product){
            $product->delete();
        }
        return redirect()->back()->with('success', 'Product deleted successfully!');


    }

public function updateproduct(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $product->name = $request->name;
    $product->description = $request->description;
    $product->category_id = $request->category_id;
    $product->stock = $request->stock;
    $product->price = $request->price;
    $product->sale = $request->sale;


    // Only update image if a new file is uploaded
    if ($request->hasFile('MainImage')) {
        $mainImage = $request->file('MainImage');
        $filename = time() . '_' . $mainImage->getClientOriginalName();
        $mainImage->move(public_path('images/products'), $filename);
        $product->image = $filename; // update image column
    }
    if ($request->filled('colors')) {
        $colorsArray = array_map('trim', explode(',', $request->colors));
        $product->color = json_encode($colorsArray);
    } else {
        $product->color = null; // if no colors provided
    }
    if($request->filled('storages')){
        $storagess=array_map('trim', explode(',', $request->storages));
        $product->storage= json_encode($storagess);
    }
    else {
        $product->storage = null; // if no colors provided
    }

    // Save all changes
    $product->save();

    return redirect()->back()->with('success', 'Product updated successfully!');
}



    public function editproductpage($id){
         $product = Product::findOrFail($id);
         $categories=Category::all();
    return view('admin.editproduct', compact('product'),compact('categories'));



    }
public function showproducts(){
    $products=Product::all();
    return view('admin.showproducts',compact('products'));
}

    public function addproductpage(){
        $categories=Category::all();
        return view('admin.Addproduct',compact('categories'));
    }
    public function addproduct(Request $request){
         $fields=$request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale'=>'numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'MainImage'=>'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'colors.*' => 'nullable|string|max:50',
            'storages.*'=>'nullable|string|max:50',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', //ashen n7na ba3atna array lezm nest3ml * ashen yfoot alyhon kelon
        ]);


         if ($request->hasFile('MainImage')) {
    $mainImage = $request->file('MainImage');
    $filename = time().'_'.$mainImage->getClientOriginalName();
    $mainImage->move(public_path('images/products'), $filename);
    $fields['image'] = $filename; // map to DB column
}
if ($request->filled('colors')) {
    $colorsArray = array_map('trim', explode(',', $request->colors));
    $fields['color'] = json_encode($colorsArray);
}
if($request->filled('storages')){
    $storagearray=array_map('trim',explode(',',$request->storages)); // explode bet7awel inputes la array
    $fields['storage']=json_encode($storagearray); // ben7awlon la json la nsayevon bel databse

}

 $product=Product::create($fields);




      if($request->hasFile('images')){
    foreach($request->file('images') as $file){
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('images/products'), $filename);
        $product->images()->create(['image' => $filename]);
    }
}



        return redirect()->back()->with('success', 'Product added successfully!');
    }


}



