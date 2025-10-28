<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Residence;
use Illuminate\Http\Request; // تأكد من استيراد هذا
use Illuminate\Support\Facades\Log;


class ResidenceStatusController extends Controller 
{

    public function __construct()
    {
        $this->middleware('permission:Igama', ['only' => ['index']]);
        $this->middleware('permission:Create Igama', ['only' => ['create', 'store']]);
        $this->middleware('permission:Edit Igama', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Delete Igama', ['only' => ['destroy']]);
  
    }


    public function index()
    {
        $residences = Residence::all();
        
        return view('pages.residences.index', compact('residences'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'residence_status_name' => 'required',
        ], [
            'residence_status_name.required' => __('validation.required', ['attribute' => trans('pages/residences.labels.residence_name')]),
        ]);
        try {
            $residences = new Residence();
            $residences->residence_status_name = $request->residence_status_name;
            $residences->save();
    
            toastr()->success(trans('pages/residences/message.message_create_success'));
            return redirect()->route('residences.index');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return redirect()->back()->withErrors(['error', $e->getMessage()]);
        }
    }
    

    public function update(Request $request, $id)
    {
        $residences = Residence::findOrFail($id);
    
        $request->validate([
            'residence_status_name' => 'required',
        ], [
            'residence_status_name.required' => __('validation.required', ['attribute' => trans('pages/residences.labels.residence_name')]),
        ]);
    
        try {
            $residences->residence_status_name = $request->residence_status_name;
            $residences->save();
    
            toastr()->success(trans('pages/residences/message.message_edit_success'));
            return redirect()->route('residences.index');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            toastr()->error(trans('pages/residences/message.message_edit_failed'));
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    

    public function destroy($id)
    {
        try {
            $residences = Residence::findOrFail($id);
            $residences->delete();
    
            toastr()->success(trans('pages/residences/message.message_delete_success'));
            return redirect()->route('residences.index');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            toastr()->error(trans('pages/residences/message.message_delete_failed'));
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    

 
}
