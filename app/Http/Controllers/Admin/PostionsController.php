<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Postion;
use Illuminate\Http\Request; 

class PostionsController extends Controller 
{

    public function __construct()
    {
        $this->middleware('permission:Postions', ['only' => ['index']]);
        $this->middleware('permission:Create Postions', ['only' => ['create', 'store']]);
        $this->middleware('permission:Edit Postions', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Delete Postions', ['only' => ['destroy']]);
  
    }


    public function index()
    {
        $postions = Postion::all();
        
        return view('pages.postions.index', compact('postions'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'postion_name' => 'required|string',
        ], [
            'postion_name.required' => __('validation.required', ['attribute' => trans('pages/positions.labels.postion_name')]),
            'postion_name.string' => __('validation.string', ['attribute' => trans('pages/positions.labels.postion_name')]),
        ]);
        try {
            $postion = new Postion();
            $postion->postion_name = $request->postion_name;
            $postion->save();
    
            toastr()->success(trans('pages/postions/message.message_create_success'));
            return redirect()->route('postions.index');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error', $e->getMessage()]);
        }
    }
    

    public function update(Request $request, $id)
    {
        $postion = Postion::findOrFail($id);
    
        $request->validate([
            'postion_name' => 'required|string|max:255|unique:postions,postion_name,' . $id,
        ], [
            'postion_name.required' => __('validation.required', ['attribute' => trans('pages/positions.labels.postion_name')]),
            'postion_name.string' => __('validation.string', ['attribute' => trans('pages/positions.labels.postion_name')]),
            'postion_name.unique' => __('validation.unique', ['attribute' => trans('pages/positions.labels.postion_name')]),
        ]);
    
        try {
            $postion->postion_name = $request->postion_name;
            $postion->save();
    
            toastr()->success(trans('pages/positions/message.message_edit_success'));
            return redirect()->route('postions.index');
        } catch (\Exception $e) {
            toastr()->error(trans('pages/positions/message.message_edit_failed'));
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    

    public function destroy($id)
    {
        try {
            $postion = Postion::findOrFail($id);
            $postion->delete();
    
            toastr()->success(trans('pages/positions/message.message_delete_success'));
            return redirect()->route('postions.index');
        } catch (\Exception $e) {
            toastr()->error(trans('pages/positions/message.message_delete_failed'));
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    

 
}
