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
    public function store(BiltyRequest $request)
    {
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
        // dd($request->all());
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
            abort(404, 'Bill not found');
        }
        $pdf = Pdf::loadView($this->_directory . '.pdf', compact('data'));
        return $pdf->stream('bill_' . $id . '.pdf');
    }


    public function generateBiltyPDF($id)
    {
        $data = $this->_repo->show($id);

        if (!$data) {
            throw new \Exception('Booking not found');
        }
        try {
            $pdf = Pdf::loadView($this->_directory . '.bilty_pdf', compact('data'));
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


    public function shareBiltyViaWhatsApp($id,$option = null)
    {
        try {
            $filePath = $this->generateBiltyPDF($id);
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
    // public function bilty_details()
    // {
    //     dd('dfdg');
    //     try {
    //         $data = $this->_repo->show($id);
    //         dd($data);
    //         if (!$data) {
    //             return redirect()->route('welcome')->with('error', 'Bilty not found');
    //         }
    //         return view('auth.pages.bookings.team_details', compact('data'));
    //     } catch (\Throwable $th) {
    //         return redirect()->route('welcome')->with('error', 'Something went wrong..');
    //     }
    // }

    // public function share_bilty($id){
    //     // dd($id);
    //     try {
    //         $bilty = $this->_repo->show($id);
    //         if (!$bilty) {
    //             return redirect()->back()->with('error', 'Bilty not found.');
    //         }
    //         event(new share_bilty($bilty));
    //             return redirect()->back()->with('success', 'Bilty shared successfully via email');

    //     } catch (\Throwable $th) {
    //         dd($th);
    //         return redirect()->back()->with('error', 'Something went wrong');
    //     }
    // }

}
