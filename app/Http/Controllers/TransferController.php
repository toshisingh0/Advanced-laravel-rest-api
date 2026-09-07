<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\DB;


class TransferController extends Controller
{
   public function transfer(Request $request){
    $request->validate([
      'receiver_id' => 'required|exists:users,id',
      'amount' => 'required|numeric|min:1',

    ]);

    $sender = Account::where('user_id', auth()->id())->first();
    $receiver = Account::where('user_id', $request->receiver_id)->first();

    if(!$sender || !$receiver){
        return response()->json([
         'message'=>'Sender or receiver account not found'
        ],404);
    }
    
    if($sender->user_id == $receiver->user_id){
        return response()->json([
         'message'=>'You cannot transfer money to yourself'
        ],422);
    }
    
    if($sender->balance < $receiver->amount){
        return response()->json([
         'message'=>'Insufficient balance'
        ],422);
    }

    DB::transaction( function() use($sender, $receiver, $request){
        $sender->decrement('balance', $request->amount);
        $receiver->increment('balance', $request->amount);
    });
      return response()->json([
            'message' => 'Money transferred successfully'
        ], 200);

   }
}
