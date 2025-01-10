<?php

namespace App\Http\Controllers;

use Maatwebsite\Excel\Facades\Excel;
use App\Dto\BillDto;
use App\Exports\BillExport;
use App\Exports\BiltyExport;
use App\Repositories\BillRepository;
use App\Http\Requests\BillRequest;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Exports\CADataExport;
use App\Models\Bill;
use Carbon\Carbon;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BillController extends Controller
{
    private $_repo = null;
    private $_directory = 'auth/pages/bill';
    private $_route = 'bills';

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(BillRepository $repo)
    {
        $this->_repo = $repo;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($type = null)
    {
        $data['all'] = $this->_repo->index($type);
        return view($this->_directory . '.all', compact('data', 'type'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($type)
    {
        return view($this->_directory . '.create', compact('type'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(BillRequest $request)
    {
        // dd($request->validated());
        try {
            $dataResult = $this->_repo->store(BillDto::fromRequest($request->validated()));
            return redirect()->route($this->_route . '.index', ['type' => $request->type])->with('success', 'Successfully created.');
        } catch (\Throwable $th) {
            return redirect()->route($this->_route . '.index', ['type' => $request->type])->with('error', 'Something went wrong..');
        }
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show($id, $type = null)
    {
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404);
        }

        return view($this->_directory . '.show', compact('data', 'type'));
    }
    public function receipt($id, $type = null)
    {
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404);
        }
        return view($this->_directory . '.view_receipt', compact('data', 'type'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id, $type = null)
    {
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404);
        }

        return view($this->_directory . '.edit', compact('data', 'type'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request Validation $validation
     * @return \Illuminate\Http\Response
     */
    public function update(BillRequest $request, $id, $type)
    {
        // dd($type,$request->all());
        try {
            $this->_repo->update($id, BillDto::fromRequest($request->validated()));
            return redirect()->route($this->_route . '.index', ['type' => $request->type])->with('success', 'Updated succesfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage(); // Get the exception message
                return redirect()->route($this->_route . '.index', ['type' => $request->type])->with('error', $message);
            } else {
                return redirect()->route($this->_route . '.index', ['type' => $request->type])->with('error', 'Something went wrong..');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, $type = null)
    {
        try {
            $this->_repo->destroy($id);
            return redirect()->route($this->_route . '.index', ['type' => $type])->with('success', 'Deleted succesfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage();
                return redirect()->route($this->_route . '.index', ['type' => $type])->with('error', $message);
            } else {
                return redirect()->route($this->_route . '.index', ['type' => $type])->with('error', 'Something went wrong..');
            }
        }
    }
    public function downloadPdf($id, $type = null)
    {
        $data = $this->_repo->show($id);

        if (!$data) {
            abort(404, 'Bill not found');
        }

        $pdf = Pdf::loadView($this->_directory . '.pdf', compact('data', 'type'));
        return $pdf->download(ucfirst($type) . '.pdf');
    }
    public function viewPdf($id, $type = null)
    {
        $data = $this->_repo->show($id);

        if (!$data) {
            abort(404, 'Bill not found');
        }
        $pdf = Pdf::loadView($this->_directory . '.pdf', compact('data', 'type'));
        return $pdf->stream(ucfirst($type) . '.pdf');
    }
    public function exportToCA(Request $request, $type)
    {
        // dd($type);
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s');
        $endDate = Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s');

        $records = $this->_repo->getRecordsByDateRangeAndType($type, $startDate, $endDate);

        if ($records->isEmpty()) {
            return back()->with('error', 'No records found for the selected type and date range.');
        }

        $fileName = $type . '_records_' . Carbon::parse($request->start_date)->format('m_d_y') . '_to_' . Carbon::parse($request->end_date)->format('m_d_y') . '.xlsx';

        if($type=='bilty')
        {
          return Excel::download(new BiltyExport($records), $fileName);

        }
        else
        {
            return Excel::download(new BillExport($records), $fileName);
        }

    }
}
