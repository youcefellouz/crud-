<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\author;
use App\Http\Requests\StoreAuthorRequest;
use App\Http\Requests\UpdateAuthorRequest;

class AuthorController extends Controller
{
    public function index(){ 
        $authors=author::all();
        return response()->json($authors);
    }


    public function store(StoreAuthorRequest $request){ 
       $author=author::create($request->validated()); 
       return response()->json($author,201); 
 }


    public function update(UpdateAuthorRequest $request, $id ){ 
       $author=author::findOrFail($id); 
       $author->update($request->validated()); 
       return response()->json($author,202); 
  }

  public function show ($id){ 
        $author=author::findOrFail($id);
        return response()->json($author,200); 
    }

    public function destroy($id){ 
       $author=author::findOrFail($id);
      $author->delete();
        return response()->json(null,204); 
    }
    function get_author_books($id){
        $author=author::find($id)->user;
        return response()->json($author,200);
    }
}
