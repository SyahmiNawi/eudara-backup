<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AircraftStatus;
use Illuminate\Support\Facades\Auth;
use App\Models\Repository\PesawatRepository;
use App\Models\Repository\AircraftStatusRepository;
use App\Models\Repository\AircraftStatusHistoryRepository;

class AircraftStatusController extends Controller
{
    protected $status;
    protected $pesawat;
    protected $history;

    public function __construct(
        AircraftStatusRepository $status,
        AircraftStatusHistoryRepository $history,
        PesawatRepository $pesawat
    ) {
        $this->status = $status;
        $this->pesawat = $pesawat;
        $this->history = $history;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->status->jsGrid($request);
        }

        $pesawats = $this->pesawat->getJsGridCategory();

        return view('aircraft_status.index', compact('pesawats'));
    }

    public function indexHistory(Request $request, $id)
    {
        $request->request->add(['aircraft_status_id' => $id]);
        if ($request->wantsJson()) {
            return $this->history->jsGrid($request);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('aircraft_status.form', compact('pesawats'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $status = new AircraftStatus();
        $status->pesawat_id = $request->pesawat_id;
        $status->status = $request->status;
        $status->created_by = $user->id;
        $status->description = $request->description;
        if ($request->hasFile('status_image')) {
            $file = $request->file('status_image');

            // create image and store locally
            $imageName = 'status_image_' . time() . '.' . $file->getClientOriginalExtension();
            $path = public_path() . '/images/';
            $file->move($path, $imageName);

            // save to table
            $status->url_path = '/images/' . $imageName;
        } else {
            $status->url_path = null;
        }

        if ($request->hasFile('status_image2')) {
            $file2 = $request->file('status_image2');

            // create image and store locally
            $imageName2 = 'status_image2_' . time() . '.' . $file2->getClientOriginalExtension();
            $path2 = public_path() . '/images/';
            $file2->move($path2, $imageName2);

            // save to table
            $status->url_path2 = '/images/' . $imageName2;
        } else {
            $status->url_path2 = null;
        }

        if ($request->hasFile('status_image3')) {
            $file3 = $request->file('status_image3');

            // create image and store locally
            $imageName3 = 'status_image3_' . time() . '.' . $file3->getClientOriginalExtension();
            $path3 = public_path() . '/images/';
            $file3->move($path3, $imageName3);

            // save to table
            $status->url_path3 = '/images/' . $imageName3;
        } else {
            $status->url_path3 = null;
        }

        if ($request->hasFile('status_image4')) {
            $file4 = $request->file('status_image4');

            // create image and store locally
            $imageName4 = 'status_image4_' . time() . '.' . $file4->getClientOriginalExtension();
            $path4 = public_path() . '/images/';
            $file4->move($path4, $imageName4);

            // save to table
            $status->url_path4 = '/images/' . $imageName4;
        } else {
            $status->url_path4 = null;
        }

        if ($request->hasFile('status_image5')) {
            $file5 = $request->file('status_image5');

            // create image and store locally
            $imageName5 = 'status_image5_' . time() . '.' . $file5->getClientOriginalExtension();
            $path5 = public_path() . '/images/';
            $file5->move($path5, $imageName5);

            // save to table
            $status->url_path5 = '/images/' . $imageName5;
        } else {
            $status->url_path5 = null;
        }

        $status->save();

        $input = $status->toArray();
        $input['aircraft_status_id'] = $status->id;
        $history = $this->history->create($input);

        return redirect()->action('AircraftStatusController@index')->withMessage('Aircraft Status berjaya dicipta.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\AircraftStatus  $aircraftStatus
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $data = $this->status->getQuery()->where('id', $id)->with('pesawat')->first();
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('aircraft_status.show', compact('data', 'pesawats'));
    }

    public function showHistory(Request $request, $id)
    {
        $data = $this->history->getQuery()->where('id', $id)->with('updatedBy', 'pesawat')->first();
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('aircraft_status.show_history', compact('data', 'pesawats'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\AircraftStatus  $aircraftStatus
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $data = $this->status->getQuery()->where('id', $id)->first();
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('aircraft_status.form', compact('pesawats', 'data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\AircraftStatus  $aircraftStatus
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $status = $this->status->getQuery()->where('id', $id)->first();
        $status->updated_by = $user->id;
        $status->pesawat_id = $request->pesawat_id;
        $status->status = $request->status;
        $status->description = $request->description;
        if ($request->hasFile('status_image')) {
            $file = $request->file('status_image');

            // create image and store locally
            $imageName = 'status_image_' . time() . '.' . $file->getClientOriginalExtension();
            $path = public_path() . '/images/';
            $file->move($path, $imageName);

            // save to table
            $status->url_path = '/images/' . $imageName;
        }

        if ($request->hasFile('status_image2')) {
            $file2 = $request->file('status_image2');

            // create image and store locally
            $imageName2 = 'status_image2_' . time() . '.' . $file2->getClientOriginalExtension();
            $path2 = public_path() . '/images/';
            $file2->move($path2, $imageName2);

            // save to table
            $status->url_path2 = '/images/' . $imageName2;
        }

        if ($request->hasFile('status_image3')) {
            $file3 = $request->file('status_image3');

            // create image and store locally
            $imageName3 = 'status_image3_' . time() . '.' . $file3->getClientOriginalExtension();
            $path3 = public_path() . '/images/';
            $file3->move($path3, $imageName3);

            // save to table
            $status->url_path3 = '/images/' . $imageName3;
        }

        if ($request->hasFile('status_image4')) {
            $file4 = $request->file('status_image4');

            // create image and store locally
            $imageName4 = 'status_image4_' . time() . '.' . $file4->getClientOriginalExtension();
            $path4 = public_path() . '/images/';
            $file4->move($path4, $imageName4);

            // save to table
            $status->url_path4 = '/images/' . $imageName4;
        }

        if ($request->hasFile('status_image5')) {
            $file5 = $request->file('status_image5');

            // create image and store locally
            $imageName5 = 'status_image5_' . time() . '.' . $file5->getClientOriginalExtension();
            $path5 = public_path() . '/images/';
            $file5->move($path5, $imageName5);

            // save to table
            $status->url_path5 = '/images/' . $imageName5;
        }

        $status->save();

        $input = $status->toArray();
        $input['aircraft_status_id'] = $status->id;
        $history = $this->history->create($input);

        return redirect()->action('AircraftStatusController@index')->withMessage('Aircraft Status berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\AircraftStatus  $aircraftStatus
     * @return \Illuminate\Http\Response
     */

    public function deleteImage(Request $request)
    {
        $status = $this->status->getQuery()->where('id', $request->id)->first();
        $name = 'url_path'.$request->image;
        $image_path = public_path().'/'.$status->$name;
        // unlink($image_path);
        $status->$name = '';
        $status->save();

        return $status;
    }

    public function destroy(Request $request, $id)
    {
        $this->status->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Aircraft Status berjaya dipadam.');
        }
    }
}
