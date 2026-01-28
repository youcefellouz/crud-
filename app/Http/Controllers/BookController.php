<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\book;
use Illuminate\Http\Request;

class BookController extends Controller
{
     public function index(){ /* read fn */
        $books=book::all();
        return response()->json($books);
    }


    public function store(StoreBookRequest $request){  
       $book=book::create($request->validated()); 
       return response()->json($book,201); 
 }


    public function update(UpdateBookRequest $request, $id ){
       $book=book::findOrFail($id); 
       $book->update($request->validated()); 
       return response()->json($book,202); 
  }

  public function show ($id){ 
        $book=book::findOrFail($id);
        return response()->json($book,200); 
    }

    public function destroy($id){ 
       $book=book::findOrFail($id);
      $book->delete();
        return response()->json(null,204); 
    }
    function get_book_author($id){
        $book=book::find($id)->author;
        return response()->json($book,200);
    }
    function get_book_category($id){
        $book=book::find($id)->category;
        return response()->json($book,200);
    }
    function get_book_loans($id){
        $book=book::find($id)->loans;
        return response()->json($book,200);
    }
}
