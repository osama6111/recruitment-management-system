<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdsGate;
use Illuminate\Http\Request;

class AdsGatesController extends Controller 
{

    public function __construct()
    {
        $this->middleware('permission:How Know Us', ['only' => ['index']]);
        $this->middleware('permission:Create How Know Us', ['only' => ['create', 'store']]);
        $this->middleware('permission:Edit How Know Us', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Delete How Know Us', ['only' => ['destroy']]);
  
    }

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {
      $adsgates = AdsGate::all();
      return view('pages.adsgates.index', compact('adsgates'));
  }
  public function store(Request $request)
  {
      $request->validate([
          'ads_gate_name' => 'required|string',
      ], [
          'ads_gate_name.required' => __('validation.required', ['attribute' => trans('pages/adsgates.labels.ads_gate_name')]),
          'ads_gate_name.string' => __('validation.string', ['attribute' => trans('pages/adsgates.labels.ads_gate_name')]),
      ]);
      try {
          $adsgates = new AdsGate();
          $adsgates->ads_gate_name = $request->ads_gate_name;
          $adsgates->save();
  
          toastr()->success(trans('pages/adsgates/message.message_create_success'));
          return redirect()->route('adsgates.index');
      } catch (\Exception $e) {
          return redirect()->back()->withErrors(['error', $e->getMessage()]);
      }
  }
  

  public function update(Request $request, $id)
  {
      $adsgates = AdsGate::findOrFail($id);
  
      $request->validate([
          'ads_gate_name' => 'required',
      ], [
          'ads_gate_name.required' => __('validation.required', ['attribute' => trans('pages/adsgates.labels.ads_gate_name')]),
      ]);
  
      try {
          $adsgates->ads_gate_name = $request->ads_gate_name;
          $adsgates->save();
  
          toastr()->success(trans('pages/adsgates/message.message_edit_success'));
          return redirect()->route('adsgates.index');
      } catch (\Exception $e) {
          toastr()->error(trans('pages/adsgates/message.message_edit_failed'));
          return redirect()->back()->withErrors(['error' => $e->getMessage()]);
      }
  }
  

  public function destroy($id)
  {
      try {
          $adsgates = AdsGate::findOrFail($id);
          $adsgates->delete();
  
          toastr()->success(trans('pages/adsgates/message.message_delete_success'));
          return redirect()->route('adsgates.index');
      } catch (\Exception $e) {
          toastr()->error(trans('pages/adsgates/message.message_delete_failed'));
          return redirect()->back()->withErrors(['error' => $e->getMessage()]);
      }
  }
  
  
}

?>