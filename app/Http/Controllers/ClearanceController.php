<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClearanceRequest;
use App\Http\Requests\UpdateClearanceRequest;
use App\Http\Resources\ClearanceResource;
use App\Models\Clearance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClearanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //format
        return ClearanceResource::collection(
            Clearance::query()->with(
                ['createdBy:name,id', 'updatedBy:name,id']
            )
                ->select(DB::raw("clearance.*, DATE_FORMAT(clearance.datetime, '%Y-%m-%d') AS date"))
                ->where(function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request['searchKeyword'] . '%')
                        ->orWhere('age', 'LIKE', '%' . $request['searchKeyword'] . '%')
                        ->orWhere('sex', 'LIKE', $request['searchKeyword'] . '%')
                        ->orWhere('amount', 'LIKE', '%' . $request['searchKeyword'] . '%');
                })
                ->where(function ($query1) use ($request) {
                    if ($request['date_from'] && $request['date_to']) {
                        $query1->whereBetween('clearance.datetime', [$request['date_from'], $request['date_to']]);
                    }
                })
                ->where('is_active', 1)
                ->orderBy('id', 'desc')
                ->paginate($request->per_page)
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClearanceRequest $request)
    {
        $data = $request->validated();
        $clearance = Clearance::create(array_merge($data, [
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
            'datetime' => \Carbon\Carbon::now(),
        ]));

        return response(new ClearanceResource($clearance), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClearanceRequest $request, Clearance $clearance)
    {
        $data = $request->validated();
        $clearance->update(array_merge($data, [
            'updated_by' => Auth::user()->id,
            'datetime' => \Carbon\Carbon::parse($request['datetime'])->format('y-m-d H:i:s')
        ]));
        return new ClearanceResource($clearance);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Clearance $clearance)
    {
        $doctor = Clearance::where('id', $clearance->id)->update([
            'is_active' => 0
        ]);

        if ($doctor) {
            return response('', 204);
        }
    }
}
