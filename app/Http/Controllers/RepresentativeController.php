<?php

namespace App\Http\Controllers;

use App\Dto\RepresentativeDto;
use App\Repositories\RepresentativeRepository;
use App\Http\Requests\RepresentativeRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class RepresentativeController extends Controller
{
    private $_repo = null;
    private $_directory = 'auth/pages/booking';
    private $_route = 'representatives';

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(RepresentativeRepository $repo)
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
        return view($this->_directory . '.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(RepresentativeRequest $request)
    {
        // dd($request->all());
        try {
           $data= $this->_repo->store(RepresentativeDto::fromRequest($request->validated()));

           return response()->json([
    'success' => true,
    'message' => 'User assigned successfully.',
    'data' => $data,
], 200, ['Content-Type' => 'application/json']);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong.',
            ], 500);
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
    public function update(RepresentativeRequest $request, $id)
    {
        try {
            $this->_repo->update($id, RepresentativeDto::fromRequest($request->validated()));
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

            return response()->json([
                'success' => true,
                'message' => 'Deleted successfully.',
            ]);
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                return response()->json([
                    'success' => false,
                    'message' => $th->getMessage(),
                ], 404);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong.',
                ], 500);
            }
        }
    }
}
