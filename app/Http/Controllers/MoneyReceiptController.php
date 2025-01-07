<?php

namespace App\Http\Controllers;

use App\Dto\MoneyReceiptDto;
use App\Dto\SignatureDto;
use App\Repositories\MoneyReceiptRepository;
use App\Http\Requests\MoneyReceiptRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\SignatureRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class MoneyReceiptController extends Controller
{
    private $_repo = null;
    private $_directory = 'auth/pages/money_receipt';
    private $_route = 'moneyreceipts';

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(MoneyReceiptRepository $repo)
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
        $type = 'moneyreceipt';
        $data['all'] = $this->_repo->index();
        return view($this->_directory . '.all', compact('data', 'type'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['all'] = $this->_repo->index();
        return view($this->_directory .
            '.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MoneyReceiptRequest $request)
    {

        try {
            $this->_repo->store(MoneyReceiptDto::fromRequest($request->validated()));
            return redirect()->route($this->_route . '.index')->with('success', 'Successfully created.');
        } catch (\Throwable $th) {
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
    public function receipt($id)
    {
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404);
        }

        return view($this->_directory . '.view_receipt', compact('data'));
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
    public function update(MoneyReceiptRequest $request, $id)
    {
        try {
            $data = $this->_repo->update($id, MoneyReceiptDto::fromRequest($request->validated()));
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
    public function uploadSignature(SignatureRequest $request, $id)
    {
        try {
            $this->_repo->uploadSignature($id, SignatureDto::fromRequest($request->validated()));
            // return redirect()->back()->with('messages', 'successfully stored signature');
            return redirect()->route($this->_route . '.index')->with('success', 'Updated succesfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage();
                return redirect()->route($this->_route . '.index')->with('error', $message);
            } else {
                return redirect()->route($this->_route . '.index')->with('error', 'Something went wrong..');
            }
        }
    }

    public function uploadSignatureBill(SignatureRequest $request, $id)
    {
        try {
            $this->_repo->uploadSignatureBill($id, SignatureDto::fromRequest($request->validated()));
            return redirect()->back()->with('messages', ' signature  sent to company  successfully');
            // return redirect()->route($this->_route . '.index')->with('success', 'Updated succesfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage();
                return redirect()->route($this->_route . '.index')->with('error', $message);
            } else {
                return redirect()->route($this->_route . '.index')->with('error', 'Something went wrong..');
            }
        }
    }
    public function downloadPdf($id)
    {
        $data = $this->_repo->show($id);

        if (!$data) {
            abort(404, 'Bill not found');
        }
        $type = "MoneyReceipt";

        $pdf = Pdf::loadView($this->_directory . '.pdf', compact('data'));
        return $pdf->download(ucfirst($type) . '.pdf');
    }
    public function viewPdf($id)
    {

        $data = $this->_repo->show($id);
        if (!$data) {
            abort(404, 'Bill not found');
        }
        $type = "MoneyReceipt";
        $pdf = Pdf::loadView($this->_directory . '.pdf', compact('data'));
        return $pdf->stream(ucfirst($type) . '.pdf');
    }
    public function getRecipt()
    {
        $receiptId = DB::table('money_receipts')->latest()->first();


        return view('auth.pages.signature.form', compact('receiptId'));
    }
}
