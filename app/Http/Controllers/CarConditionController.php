<?php

namespace App\Http\Controllers;

use App\Dto\CarConditionDto;
use App\Repositories\CarConditionRepository;
use App\Http\Requests\CarConditionRequest;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CarConditionController extends Controller
{
    private $_repo = null;
    private $_directory = 'auth/pages/car_conditions';
    private $_route = 'carconditions';

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(CarConditionRepository $repo)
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
        $type = "carcondition";
        $data['all'] = $this->_repo->index();
        return view($this->_directory . '.all', compact('data', 'type'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($bookingid = null)
    {
        return view($this->_directory . '.create', compact('bookingid'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CarConditionRequest $request)
    {
        // dd($request->validated());
        try {
            $this->_repo->store(CarConditionDto::fromRequest($request->validated()));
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
    public function update(CarConditionRequest $request, $id)
    {
        // dd($request->all());
        try {
            $this->_repo->update($id, CarConditionDto::fromRequest($request->validated()));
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
    public function downloadPdf($id)
    {
        $data = $this->_repo->show($id);

        if (!$data) {
            abort(404, 'Car Condition not found');
        }
        $type = "CarCondition";
        $pdf = Pdf::loadView($this->_directory . '.pdf', compact('data'));
        return $pdf->download(ucfirst($type) . '.pdf');
    }
    public function viewPdf($id)
    {
        $data = $this->_repo->show($id);

        if (!$data) {
            abort(404, 'Car Condition not found');
        }
        $type = "CarCondition";

        $pdf = Pdf::loadView($this->_directory . '.pdf', compact('data'));
        return $pdf->stream(ucfirst($type) . '.pdf');
    }
}
