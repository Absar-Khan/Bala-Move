<?php

namespace App\Http\Controllers;

use App\Dto\BiltyDto;
use App\Repositories\BiltyRepository;
use App\Http\Requests\BiltyRequest;
use App\Http\Controllers\Controller;
use App\Models\Bilty;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BiltyController extends Controller
{
    private $_repo = null;
    private $_directory = 'auth/pages/billty';
    private $_route = 'bilties';

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(BiltyRepository $repo)
    {
        $this->_repo = $repo;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['all'] = $this->_repo->index();
        return view($this->_directory . '.all', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $lr_number = 'LR-' . time();
        return view($this->_directory . '.create', compact('lr_number'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Request $request)
    // {
    //     dd($request->all());
    //     // Define validation rules
    //     $request->validate([
    //         'booking_id' => 'required|string',
    //         'lr_number' => 'required|string',
    //         'lr_date' => 'required|date',
    //         'from_location' => 'required|string',
    //         'to_location' => 'required|string',
    //         'vehicle_number' => 'required|string',
    //         'mobile_number' => 'required|string',
    //         'risk_carrier' => 'required|string',
    //         'consignor_name' => 'required|string',
    //         'consignor_pincode' => 'required|string',
    //         'consignor_address' => 'required|string',
    //         'consignor_mobile' => 'required|string',
    //         'consignor_gst' => 'nullable|string',
    //         'consignee_name' => 'required|string',
    //         'consignee_pincode' => 'required|string',
    //         'consignee_address' => 'required|string',
    //         'consignee_city' => 'required|string',
    //         'consignee_mobile' => 'required|string',
    //         'consignee_gst' => 'nullable|string',
    //         'goods_description' => 'required|string',
    //         'actual_weight' => 'required|numeric',
    //         'charged_weight' => 'required|numeric',
    //         'weight_unit' => 'required|string',
    //         'private_marks' => 'nullable|string',
    //         'insurance_company' => 'required|string',
    //         'policy_number' => 'required|string',
    //         'policy_date' => 'required|date',
    //         'insurance_amount' => 'required|numeric',
    //         'halting_amount' => 'required|numeric',
    //         'halting_per_day' => 'required|numeric',
    //         'freight' => 'required|numeric',
    //         'to_pay' => 'required|numeric',
    //         'payable_at' => 'required|string',
    //         'packing' => 'required|numeric',
    //         'loading' => 'required|numeric',
    //         'unloading' => 'required|numeric',
    //         'other_charges' => 'required|numeric',
    //         'gst_payable' => 'required|string',
    //     ]);

    //     // Create a new bill instance
    //     $bill = new Bilty();

    //     // Fill the bill fields
    //     $bill->booking_id = $request->input('booking_id');
    //     $bill->lr_number = $request->input('lr_number');
    //     $bill->lr_date = $request->input('lr_date');
    //     $bill->from_location = $request->input('from_location');
    //     $bill->to_location = $request->input('to_location');
    //     $bill->vehicle_number = $request->input('vehicle_number');
    //     $bill->mobile_number = $request->input('mobile_number');
    //     $bill->risk_carrier = $request->input('risk_carrier');
    //     $bill->consignor_name = $request->input('consignor_name');
    //     $bill->consignor_pincode = $request->input('consignor_pincode');
    //     $bill->consignor_address = $request->input('consignor_address');
    //     $bill->consignor_mobile = $request->input('consignor_mobile');
    //     $bill->consignor_gst = $request->input('consignor_gst');
    //     $bill->consignee_name = $request->input('consignee_name');
    //     $bill->consignee_pincode = $request->input('consignee_pincode');
    //     $bill->consignee_address = $request->input('consignee_address');
    //     $bill->consignee_city = $request->input('consignee_city');
    //     $bill->consignee_mobile = $request->input('consignee_mobile');
    //     $bill->consignee_gst = $request->input('consignee_gst');
    //     $bill->goods_description = $request->input('goods_description');
    //     $bill->actual_weight = $request->input('actual_weight');
    //     $bill->charged_weight = $request->input('charged_weight');
    //     $bill->weight_unit = $request->input('weight_unit');
    //     $bill->private_marks = $request->input('private_marks');
    //     $bill->insurance_company = $request->input('insurance_company');
    //     $bill->policy_number = $request->input('policy_number');
    //     $bill->policy_date = $request->input('policy_date');
    //     $bill->insurance_amount = $request->input('insurance_amount');
    //     $bill->halting_amount = $request->input('halting_amount');
    //     $bill->halting_per_day = $request->input('halting_per_day');
    //     $bill->freight = $request->input('freight');
    //     $bill->to_pay = $request->input('to_pay');
    //     $bill->payable_at = $request->input('payable_at');
    //     $bill->packing = $request->input('packing');
    //     $bill->loading = $request->input('loading');
    //     $bill->unloading = $request->input('unloading');
    //     $bill->other_charges = $request->input('other_charges');
    //     $bill->gst_payable = $request->input('gst_payable');

    //     // Save the bill instance
    //     $bill->save();

    //     return redirect()->back()->with('success', 'Bill stored successfully!');
    // }
    public function store(BiltyRequest $request)
    {
        // dd($request->all());
        try {
            $this->_repo->store(BiltyDto::fromRequest($request->validated()));
            return redirect()->route($this->_route . '.index')->with('success', 'Successfully created.');
        } catch (\Throwable $th) {
            dd($th);
            return redirect()->route($this->_route . '.index')->with('error', 'Something went wrong..');
        }
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404);
        }

        return view($this->_directory . '.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404);
        }

        return view($this->_directory . '.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request Validation $validation
     * @return \Illuminate\Http\Response
     */
    public function update(BiltyRequest $request, $id)
    {
        try {
            $this->_repo->update($id, BiltyDto::fromRequest($request->validated()));
            return redirect()->route($this->_route . '.index')->with('success', 'Updated succesfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage(); // Get the exception message
                return redirect()->route($this->_route . '.index')->with('error', $message);
            } else {
                return redirect()->route($this->_route . '.index')->with('error', 'Something went wrong..');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $this->_repo->destroy($id);
            return redirect()->route($this->_route . '.index')->with('success', 'Deleted succesfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage(); // Get the exception message
                return redirect()->route($this->_route . '.index')->with('error', $message);
            } else {
                return redirect()->route($this->_route . '.index')->with('error', 'Something went wrong..');
            }
        }
    }
}
