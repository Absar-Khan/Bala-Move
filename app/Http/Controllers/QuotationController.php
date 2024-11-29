<?php

namespace App\Http\Controllers;

use App\Dto\BookingDto;
use App\Helper\BookingStatus;
use App\Repositories\BookingRepository;
use App\Http\Requests\BookingRequest;
use App\Http\Controllers\Controller;
use App\PDF\MyPdf;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class QuotationController extends Controller
{
    private $_repo = null;
    private $_directory = 'auth.pages.quotation';
    private $_route = 'quotations';

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(BookingRepository $repo)
    {
        $this->_repo = $repo;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($booking)
    {
        try {
            $data['all'] = $this->_repo->index($booking);
            return view($this->_directory . '.index', compact('data'));
        } catch (\Throwable $th) {
            return redirect()->route($this->_route . '.index', BookingStatus::NEW)->with('error', 'Something went wrong..');
        }
    }

    public function downloadPdf($id)
    {
        $data = $this->_repo->show($id);

        if (!$data) {
            abort(404, 'Bill not found');
        }

        $pdf = Pdf::loadView($this->_directory . '.pdf', compact('data'));
        return $pdf->download('bill_' . $id . '.pdf');
    }

    public function viewPdf($id)
    {
        $data = $this->_repo->show($id);

        if (!$data) {
            abort(404, 'Quotation not found');
        }

        $pdf = new MyPdf($data);

        $pdf->setHeaderText(['logo' => $data->company->logo(), 'name' => $data->company->name, 'address' => 'E-1/7/C-9,Nandanvan Apt,Sec-10,Nerul(W),Navi Mumbai-400706', 'gst' => '27BDEPK1758D1ZP', 'website' =>  $data->company->website, 'email' =>  $data->company->name, 'phone' =>  $data->company->name]);

        $pdf->SetCreator(config('app.name'));
        $pdf->SetAuthor(config('app.name'));
        $pdf->SetTitle('Quotation Report');
        $pdf->SetSubject($data->company->name);
        $pdf->SetMargins(12, 70, 12);
        $pdf->AddPage();

        $html = View($this->_directory . '.pdf', compact('data'))->render();

        $pdf->writeHTML($html);

        $totalPages = $pdf->getNumPages();

        for ($i = 1; $i <= $totalPages; $i++) {
            if ($i == $totalPages) {
                $pdf->setTermsCondition(true, "These are the terms and conditions for the document. Please read them carefully.");
            }
        }

        $pdf->Output('example_001.pdf', 'I');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view($this->_directory . '.create');
    }





    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(BookingRequest $request, $company_id)
    {
        try {
            $bookingId = $this->_repo->store(BookingDto::fromRequest($request->validated()));
            return redirect()->route('create_booking', ['tab' => '2', 'company_id' => $company_id, 'booking_id' => $bookingId->id])->with('success', 'Booking successfully created.');
        } catch (\Throwable $th) {
            return redirect()->route('create_booking', ['tab' => "1", 'company_id' => $company_id])->with('error', 'Something went wrong. Please try again.');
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
        $data = $this->_repo->show($id, ['company']);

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
    public function update(BookingRequest $request, $id)
    {
        try {
            $this->_repo->update($id, BookingDto::fromRequest($request->validated()));
            return redirect()->route('bookings.preview', ['company_id' => $request->company_id, 'booking_id' => $request->booking_id])->with('success', 'Updated succesfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage();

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
