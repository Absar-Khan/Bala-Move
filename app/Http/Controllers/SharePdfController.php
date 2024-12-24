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

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="quotation.pdf"',
        ]);
    }
    public function  share_data_on_whatsapp($type, $id)
    {
        $data = Booking::findOrFail($id);

        if ($type == 'moneyreceipt') {

            $pdf = PDF::loadView('share_pdf.money-receipt-pdf', compact('data','type'));

            $path = storage_path('app/public/money_receipt/' . $id . '-money_receipt.pdf');
            $pdf->save($path);

            return response()->file($path, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="money_receipt.pdf"',
            ]);

        } elseif ($type == 'bill') {
            $pdf = PDF::loadView('share_pdf.bill-pdf', compact('data','type'));

            $path = storage_path('app/public/bills/' . $id . '-bill.pdf');
            $pdf->save($path);

            return response()->file($path, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="bill.pdf"',
            ]);

        } elseif ($type == 'invoice') {
            $pdf = PDF::loadView('share_pdf.bill-pdf', compact('data','type'));

            $path = storage_path('app/public/invoices/' . $id . '-invoice.pdf');
            $pdf->save($path);

            return response()->file($path, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="invoice.pdf"',
            ]);
        } elseif ($type == 'bilty') {
            $pdf = PDF::loadView('share_pdf.bilty-pdf', compact('data'));

            $path = storage_path('app/public/bilty/' . $id . '-bilty.pdf');
            $pdf->save($path);

            return response()->file($path, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="bilty.pdf"',
            ]);
        }elseif($type== 'carcondition'){
            $pdf = PDF::loadView('share_pdf.car-condition', compact('data'));

            $path = storage_path('app/public/carconditions/' . $id . '-carcondition.pdf');
            $pdf->save($path);

            return response()->file($path, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="carcondition.pdf"',
            ]);

        }



    }
}
