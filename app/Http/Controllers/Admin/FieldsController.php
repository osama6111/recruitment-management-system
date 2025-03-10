<?php 

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\pages\StoreFieldsRequest;
use App\Models\Field;
use Exception;
use Illuminate\Http\Request;

class FieldsController extends Controller 
{

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {
    
    $fields = Field::all();

    return view('pages.fields.index', compact('fields'));


  }

  /**
   * Show the form for creating a new resource.
   *
   * @return Response
   */
  public function create()
  {
    
  }

  /**
   * Store a newly created resource in storage.
   *
   * @return Response
   */
  public function store(StoreFieldsRequest $request)
  {

    $Fields = new Field();

    $Fields ->field_name = $request ->field_name;

    try{

      if($Fields ->save())
      {
        toastr()->success(trans('pages/fields/message.message_create_success'));
        return redirect()->route('fields.index');
      }
      else
      {
        toastr()->error(trans('pages/fields/message.message_create_failed'));
        return redirect()->route('fields.index');
      }

    } catch(Exception $e)
    { 
      return redirect()->back()->withErrors(['error', $e->getMessage()]);
    }
    
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function show($id)
  {
    
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function edit($id)
  {
    
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function update($id, StoreFieldsRequest $request)
  {

    $Fields = Field::findOrFail($id);

    $Fields ->field_name = $request ->field_name;

    try{

      if($Fields ->save())
      {
        toastr()->success(trans('pages/fields/message.message_edit_success'));
        return redirect()->route('fields.index');
      }
      else
      {
        toastr()->error(trans('pages/fields/message.message_edit_failed'));
        return redirect()->route('fields.index');
      }

    } catch(Exception $e)
    { 
      return redirect()->back()->withErrors(['error', $e->getMessage()]);
    }
    
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function destroy($id)
  {

    $Fields = Field::findOrFail($id);

    try{

      if($Fields ->delete())
      {
        toastr()->success(trans('pages/fields/message.message_delete_success'));
        return redirect()->route('fields.index');
      }
      else
      {
        toastr()->error(trans('pages/fields/message.message_delete_failed'));
        return redirect()->route('fields.index');
      }

    } catch(Exception $e)
    { 
      return redirect()->back()->withErrors(['error', $e->getMessage()]);
    }
    
    
  }
  
}

?>