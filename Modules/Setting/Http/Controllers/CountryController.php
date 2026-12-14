<?php

namespace Modules\Setting\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Modules\Setting\Entities\Country;
use Modules\Setting\Http\DataTables\CountryDataTable;
use Illuminate\Contracts\Support\Renderable;

class CountryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read_country')->only('index', 'show');
        $this->middleware('permission:create_country')->only(['create', 'store']);
        $this->middleware('permission:update_country')->only(['edit', 'update']);
        $this->middleware('permission:delete_country')->only('destroy');
    }
    
    
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(CountryDataTable $dataTable)
    {
        return $dataTable->render('setting::country.index');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $request->validate([
            'country_name' => 'required',
            'country_code' => 'required'
        ]);
        Country::create($request->only('country_name', 'country_code', 'is_active'));
        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => __('Country added successfully')]);
        }
        Toastr::success('Country added successfully :)','Success');
        return redirect()->route('countries.index');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return redirect()->route('countries.index');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        // Countries are edited in a modal on the list
        return redirect()->route('countries.index');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $uuid)
    {
        $request->validate([
            'country_name' => 'required',
            'country_code' => 'required'
        ]);
        $country = Country::where('uuid', $uuid)->firstOrFail();
        $country->update($request->only('country_name', 'country_code', 'is_active'));
        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => __('Country updated successfully')]);
        }
        Toastr::success('Country updated successfully :)','Success');
        return redirect()->route('countries.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($uuid)
    {        
        Country::where('uuid', $uuid)->firstOrFail()->delete();
        return response()->json(['status' => 'success', 'message' => __('Country deleted successfully')]);
    }
}
