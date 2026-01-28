<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\loan;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;

class LoanController extends Controller
{
      public function index(){ 
        $loans=loan::all();
        return response()->json($loans);
    }


    public function store(StoreLoanRequest $request){ 
       $loan=loan::create($request->validated()); 
       return response()->json($loan,201); 
 }


    public function update(UpdateLoanRequest $request, $id ){ 
       $loan=loan::findOrFail($id); 
       $loan->update($request->validated()); 
       return response()->json($loan,202); 
  }

  public function show ($id){ 
        $loan=loan::findOrFail($id);
        return response()->json($loan,200); 
    }

    public function destroy($id){ 
       $loan=loan::findOrFail($id);
      $loan->delete();
        return response()->json(null,204);
    }
    function get_loan_book($id){
        $loan=loan::find($id)->book;
        return response()->json($loan,200);
    }
}
