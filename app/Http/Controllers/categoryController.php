<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class categoryController extends Controller
{

public function deletecategory($id){
    $category = Category::findOrFail($id);
    if($category->products()->count()>0){
         return redirect()->route('showcategories')
                     ->with('error', 'Cannot delete category with products.');

    }
    $category->delete();
    return redirect()->route('showcategories')
                     ->with('success', 'Category deleted successfully');
}

    public function showcategories(){
        $categories=Category::all();
        return view('admin.showcategories',compact('categories'));
    }

   public function addcategorypage(){
        return view('admin.addcategory');
    }
     public function addCat(Request $request){
        $fields=$request->validate([
            'name' => 'required|string|max:255'
        ]);
        Category::create($fields);
         return redirect()->route('addcategorypage')->with('success', 'Category added successfully!');

    }
}
