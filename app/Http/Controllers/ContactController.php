<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Models\ContactRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function contact(Request $request){
        DB::beginTransaction();
        try { 
            $request->validate([
                'name' => 'required',
                'email' => 'required',
                'contact' => 'required',
            ]);
            
            $contact=ContactRequest::create([
                'name' => $request->name,
                'email' => $request->email,
                'company_name' => $request->company_name ?? null,
                'contact' => $request->contact,
                'message' => $request->message,
            ]);
            DB::commit();
            Mail::to('contact@balamove.in')->send(new ContactMail($contact));
            return redirect()->back()->with('success', 'Contact Request Sent Successfully!.');
 
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error', $th->getMessage());
        }
    }
}
