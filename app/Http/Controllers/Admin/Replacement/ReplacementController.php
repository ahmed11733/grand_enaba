<?php

namespace App\Http\Controllers\Admin\Replacement;

use App\DataTables\ReplacementDataTable;
use App\Http\Controllers\Controller;
use App\Models\Rate;
use App\Models\Replacement;
use App\Models\ReplacementStatus;
use Illuminate\Http\Request;


class ReplacementController extends Controller
{
    public function index(ReplacementDataTable $dataTable){
        return $dataTable->render('admin.pages.replacements.index');
    }

    public function show(Replacement $replacement)
    {
        $rate = Rate::where('replacement_id' , $replacement->id)->first();
        return view('admin.pages.replacements.show', compact('replacement' , 'rate'));
    }


    public function destroy(Replacement $replacement)
    {
        $replacement->delete();
        session()->flash('success', __('Deleted successfully'));
        return redirect()->back();

//        return redirect()->back()->with('success', __('Done successfully'));
    }


    public function changeStatus(Request $request)
    {
        ReplacementStatus::create([
            'replacement_id' => $request->id,
            'status' => $request->status,
        ]);

        return redirect()->back();
    }


}
