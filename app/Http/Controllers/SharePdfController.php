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
use App\Models\Booking;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Barryvdh\DomPDF\Facade\Pdf;

class SharePdfController extends Controller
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
        $data = Booking::findOrFail($id);

        $pdf = PDF::loadView('share_pdf.quotation-pdf', compact('data'));

        $path = storage_path('app/public/quotations/' . $id . '-quotation.pdf');
        // dd($path);
        $pdf->save($path);
        // dd(response()->file($path));

    // return response()->file($path, [
    //     'Content-Type' => 'application/pdf',
    //     'Content-Disposition' => 'inline; filename="quotation.pdf"',
    // ]);
    // return response()->file($path);
    return response()->json([
        'fileUrl' => url('storage/quotations/' . $id . '-quotation.pdf')
    ]);
    }
}
