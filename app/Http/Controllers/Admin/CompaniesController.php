<?php 

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\pages\StoreCompaniesRequest;
use App\Models\Company;
use Exception;
use Illuminate\Http\Request;

class CompaniesController extends Controller 
{

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {
    $companies = Company::all();

    return view('pages.companies.index', compact('companies'));
    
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
  public function store(StoreCompaniesRequest $request)
  {

    $Companies = new Company();

    $Companies ->company_name = $request ->company_name;

    try{

      if($Companies ->save())
      {
        toastr()->success(trans('pages/companies/message.message_create_success'));
        return redirect()->route('companies.index');
      }
      else
      {
        toastr()->error(trans('pages/companies/message.message_create_failed'));
        return redirect()->route('companies.index');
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
  public function update($id, StoreCompaniesRequest $request)
  {
    $Companies = Company::findOrFail($id);

    $Companies ->company_name = $request ->company_name;

    try{

      if($Companies ->save())
      {
        toastr()->success(trans('pages/companies/message.message_edit_success'));
        return redirect()->route('companies.index');
      }
      else
      {
        toastr()->error(trans('pages/companies/message.message_edit_failed'));
        return redirect()->route('companies.index');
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
    $Companies = Company::findOrFail($id);

    try{

      if($Companies ->delete())
      {
        toastr()->success(trans('pages/companies/message.message_delete_success'));
        return redirect()->route('companies.index');
      }
      else
      {
        toastr()->error(trans('pages/companies/message.message_delete_failed'));
        return redirect()->route('companies.index');
      }

    } catch(Exception $e)
    { 
      return redirect()->back()->withErrors(['error', $e->getMessage()]);
    }
    
    
  }
  
}

?>