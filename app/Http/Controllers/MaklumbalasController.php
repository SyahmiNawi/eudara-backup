<?php

namespace App\Http\Controllers;

use App\Models\Maklumbalas;
use Illuminate\Http\Request;
use App\Models\Repository\PermohonanRepository;
use App\Models\Repository\MaklumbalasRepository;

class MaklumbalasController extends Controller
{
	protected $permohonan;
	protected $maklumbalas;

	public function __construct(
    	PermohonanRepository $permohonan,
    	MaklumbalasRepository $maklumbalas
    ){
        $this->maklumbalas = $maklumbalas;
        $this->permohonan = $permohonan;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	if ($request->wantsJson()) {
            return $this->permohonan->jsGrid2($request);
        }

        return view('maklumbalas.v2.index');
    }

    public function list(Request $request)
    {
        $data = $request->all();
        $data['permohonan_id'] = $request->route('id');
        if ($request->wantsJson()) {
            return $this->maklumbalas->jsGrid($data);
        }
        $permohonan = $this->permohonan->where('id', $request->route('id'))->first();

    	return view('maklumbalas.v2.index_sub', compact('permohonan'));
    }

    public function chart(Request $request)
    {
    	$permohonan = $this->permohonan->where('id', $request->route('id'))->first();
    	$maklumbalas = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->get();

    	return view('maklumbalas.v2.ringkasan', compact('permohonan', 'maklumbalas'));
    }

    public function chartFull()
    {
    	$maklumbalas = $this->maklumbalas->getQuery()->take(20)->get();

    	return view('maklumbalas.v2.ringkasan_full', compact('maklumbalas'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
    	$id = $request->route('id');
        return view('maklumbalas.v2.form', compact('id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
    	$permohonan = $this->permohonan->getQuery()->where('id', $request->permohonan_id)->where('status', 8)->with('maklumbalas', 'penumpang')->first();

    	if(!isset($permohonan))
    	{
    		return redirect()->route('maklumbalas.thanks')->withErrors('Maklumbalas ini tidak sah.');
    	}

    	$penumpang = $permohonan->penumpang->count();
    	$maklumbalas = $permohonan->maklumbalas->count();

    	if($penumpang == 0) {
    		return redirect()->route('maklumbalas.thanks')->withErrors('Maklumbalas ini tidak sah.');
    	}

    	if($maklumbalas < $penumpang)
    	{
    		Maklumbalas::create($request->all());
    		return redirect()->route('maklumbalas.thanks')->withMessage('Maklumbalas berjaya direkod.');
    	} else
    	{
    		return redirect()->route('maklumbalas.thanks')->withErrors('Maklumbalas telah mencapai had maksima.');
    	}
    }


    public function thanks()
    {
    	return view('maklumbalas.thank');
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
