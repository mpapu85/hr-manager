<?php

namespace App\Http\Controllers;

use App\Models\Odeljenje;
use App\Models\Poslovnica;
use App\Models\Radnik;
use Illuminate\Http\Request;

class RadnikController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('manage-users', Radnik::class);
        // dd(Poslovnica::select('ID', 'SEDISTE')->get());
        $podaci = [
            'poslovnica' => !is_null($request->get('poslovnica')) ? (int)$request->get('poslovnica') : null,
            'idodeljenje' => !is_null($request->get('idodeljenje')) ? (int)$request->get('idodeljenje') : null
        ];

        return view('laravel.users.index', ['radnici' => Radnik::zaposleni($request)->get(),
                                            'poslovnice' =>  Poslovnica::select('ID', 'SEDISTE')->get(),
                                            'odeljenja' => Odeljenje::select('IDODELJENJA', 'NAZIV')->where('JE_AKTIVNO', 1)->where('KADROVSKO', 1)->get(),
                                            'podaci' => $podaci]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }


}
