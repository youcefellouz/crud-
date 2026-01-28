<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
      public function index(){ 
        $categories=category::all();
        return response()->json($categories);
    }


    public function store(StoreCategoryRequest $request){ 
       $category=category::create($request->validated()); 
       return response()->json($category,201); 
 }


    public function update(UpdateCategoryRequest $request, $id ){ 
       $category=category::findOrFail($id); 
       $category->update($request->validated()); 
       return response()->json($category,202); 
  }

  public function show ($id){ 
        $category=category::findOrFail($id);
        return response()->json($category,200); 
    }

    public function destroy($id){ 
       $category=category::findOrFail($id);
      $category->delete();
        return response()->json(null,204); 
    }
    function get_category_books($id){
        $category=category::find($id)->books;
        return response()->json($category,200);
    }
}
