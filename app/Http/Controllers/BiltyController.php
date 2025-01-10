<?php

namespace App\Http\Controllers;

use App\Dto\BiltyDto;
use App\Dto\SignatureDto;
use App\Events\ShareBilty;
use App\Repositories\BiltyRepository;
use App\Http\Requests\BiltyRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\SignatureRequest;
use App\Models\Bilty;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Barryvdh\DomPDF\Facade\Pdf;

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
        $type = "bilty";
        $data['all'] = $this->_repo->index();
        return view($this->_directory . '.all', compact('data','type'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $lr_number = 'LR-' . time();
        $data['all'] = $this->_repo->index();
        return view($this->_directory . '.create', compact('lr_number', 'data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(BiltyRequest $request)
    {
        // dd($request->validated());
        try {
            $this->_repo->store(BiltyDto::fromRequest($request->validated()));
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
    public function receipt($id, $billty, $type = null)
    {
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404);
        }
        return view($this->_directory . '.view_bilty_receipt', compact('data', 'type', 'billty'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $lr_number = 'LR-' . time();
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404);
        }
        return view($this->_directory . '.edit', compact('data', 'lr_number'));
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
    public function uploadSignature(SignatureRequest $request, $id)
    {

        try {
            $this->_repo->uploadSignature($id, SignatureDto::fromRequest($request->validated()));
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


    public function viewPdf($id, $type = null)
    {
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404, 'Bill not found');
        }
        $pdf = Pdf::loadView($this->_directory . '.pdf', compact('data', 'type'));
        return $pdf->stream(ucfirst($type). '.pdf');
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






    public function shareBiltyViaWhatsApp($id, $type = null)
    {
        try {
            $filePath = $this->generateBiltyPDF($id, $type);
            $url = env('APP_URL') . '/storage/bilties/' . basename($filePath);

            return response()->json([
                'status' => 'success',
                'url' => $url,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to generate PDF',
            ]);
        }
    }
    public function generateBiltyPDF($id, $type)
    {
        $data = $this->_repo->show($id, $type);

        if (!$data) {
            throw new \Exception('Booking not found');
        }
        try {
            $pdf = Pdf::loadView($this->_directory . '.share_bilty_pdf', compact('data', 'type'));
        } catch (\Exception $e) {
            throw new \Exception('Error loading PDF view: ' . $e->getMessage());
        }

        $fileName = 'bilty_' . $id . '.pdf';
        $filePath = storage_path('app/public/bilties/' . $fileName);
        if (!is_writable(storage_path('app/public/bilties'))) {
            throw new \Exception('Directory is not writable: ' . storage_path('app/public/bilties'));
        }

        try {
            $pdf->save($filePath);
        } catch (\Exception $e) {
            throw new \Exception('Error saving PDF file: ' . $e->getMessage());
        }

        return $filePath;
    }
    public function  quotation($id)
    {
        dd('jafkljlasj');
    }
}
