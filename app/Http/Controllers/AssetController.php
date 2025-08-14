<?php

namespace App\Http\Controllers;

use App\Enums\AssetStatusEnum;
use App\Http\Requests\StoreAssetRequest;
use App\Http\Requests\UpdateAssetRequest;
use App\Models\Asset;
use App\Models\Staff;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $assets = Asset::with('staff')->get();
        return view('assets.index', compact('assets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $staffs = Staff::all();
        return view('assets.create', compact('staffs'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAssetRequest $request)
    {
        Asset::create($request->validated());
        return redirect()->route('assets.index')->with('success', 'Asset created successfully');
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
    public function edit(Asset $asset)
    {
        $staffs = Staff::all();
        return view('assets.edit', compact('asset', 'staffs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAssetRequest $request, Asset $asset)
    {
        $data = $request->validated();

        if (
            $asset->status === AssetStatusEnum::ASSIGNED &&
            $asset->staff_id &&
            $asset->staff_id != ($data['staff_id'] ?? null)
        ) {
            return back()
                ->withErrors(['staff_id' => 'This asset is currently associated with another staff and cannot be assigned until it is unassigned or disposed of.'])
                ->withInput();
        }

        if ($data['status'] === AssetStatusEnum::DISCARDED) {
            if (empty($data['discarded_date'])) {
                $data['discarded_date'] = now()->toDateString();
            }
            $data['assigned_date'] = null;
        }

        if ($data['status'] === AssetStatusEnum::ASSIGNED) {
            if (empty($data['assigned_date'])) {
                $data['assigned_date'] = now()->toDateString();
            }
            $data['discarded_date'] = null;
        }

        if ($data['status'] === AssetStatusEnum::NOTASSIGNED) {
            $data['assigned_date'] = null;
            $data['discarded_date'] = null;
        }

        $asset->update($data);

        if (!empty($data['staff_id'])) {
            $staff = Staff::find($data['staff_id']);

            if ($staff) {
                $history = $staff->history_assignment_assets ?? [];

                $history[] = [
                    'asset_id' => $asset->id,
                    'date'     => now()->toDateString(),
                    'type'     => strtolower($data['status']),
                ];

                $staff->history_assignment_assets = $history;
                $staff->save();
            }
        }

        return redirect()->route('assets.index')->with('success', 'Asset updated successfully');
    }





    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
