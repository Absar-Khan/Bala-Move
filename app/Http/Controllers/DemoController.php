<?php

namespace App\Http\Controllers;

use App\Models\DemoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DemoController extends Controller
{
    public function bookdemo(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'name' => 'required',
                'email' => 'required',
                'contact' => 'required',
            ]);

            DemoRequest::create([
                'name' => $request->name,
                'email' => $request->email,
                'company_name' => $request->company_name ?? null,
                'contact' => $request->contact,
            ]);
            DB::commit();
            return redirect()->back()->with('success', 'Demo Request Sent Successfully!.');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error', $th->getMessage());
        }
    }
}
