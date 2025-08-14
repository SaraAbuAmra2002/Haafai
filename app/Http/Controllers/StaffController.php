<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index(){
        $staffs = Staff::all();
        return view('staffs.index',compact('staffs'));
    }
     public function show(Staff $staff)
    {
        $currentAssets = Asset::where('staff_id', $staff->id)
                              ->where('status', 'ASSIGNED')
                              ->get();


        $history = $staff->history_assignment_assets ?? [];

        return view('staffs.show', compact('staff', 'currentAssets', 'history'));
    }
}
