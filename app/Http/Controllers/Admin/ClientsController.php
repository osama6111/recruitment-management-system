<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\pages\StoreClientsRequest;
use Illuminate\Support\Str;
use App\Models\Client;
use App\Models\Company;
use App\Models\Field;
use App\Models\Order;
use App\Models\OrderPayment;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class ClientsController extends Controller 
{

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {
    $companies = Company::all();
    $fields = Field::all();
    $clients = Client::paginate(1);

    
    return view('pages.clients.index', compact('clients', 'companies', 'fields'));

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
  public function store(StoreClientsRequest $request)
  {
    
    $Clients = new Client();

    $Clients ->client_name = $request ->client_name;
    $Clients ->company = $request ->company;
    $Clients ->phone_number = $request ->phone_number;
    $Clients ->field = $request ->field;
    $Clients ->VAT_number = $request ->VAT_number;

    
    $file = $request->hasFile('CR_upoad');


    if($file)
    {
        $FileUpload = $request ->file('CR_upoad');
        
        $filename = Str::random(40);


        $path = $FileUpload ->store('uploads/clients/', 
        [
            'disk' => 'public',
        ]);

        if($path)
        {
            $Clients ->CR_upoad = $path;
        }
    }



    try{

      if($Clients ->save())
      {
        toastr()->success(trans('pages/clients/message.message_create_success'));
        return redirect()->route('clients.index');
      }
      else
      {
        toastr()->error(trans('pages/clients/message.message_create_failed'));
        return redirect()->route('clients.index');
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
    
    $companies = Company::all();
    $fields = Field::all();
    $clients = Client::findOrFail($id);
    $order_count = Order::where('client_id', '=', $clients ->id)->count();
    $payments = OrderPayment::where('client_id', '=', $clients ->id)->paginate(10);
    return view('pages.clients.show', compact('clients', 'companies', 'fields', 'order_count', 'payments'));
    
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
  public function update($id, StoreClientsRequest $request)
  {

    $Clients = Client::findOrFail($id);

    $Clients ->client_name = $request ->client_name;
    $Clients ->company = $request ->company;
    $Clients ->phone_number = $request ->phone_number;
    $Clients ->field = $request ->field;
    $Clients ->VAT_number = $request ->VAT_number;

    
    $file = $request->hasFile('CR_upoad');

    if($file)
    {
        $old_file = $Clients ->CR_upoad;

        if($old_file)
        {
            Storage::disk('public')->delete($old_file);
        }
        
        $FileUpload = $request ->file('CR_upoad');

        $path = $FileUpload ->store('uploads/clients/', 
        [
            'disk' => 'public',
        ]);

        if($path)
        {
            $Clients ->CR_upoad = $path;
        }

    }



    try{

      if($Clients ->save())
      {
        toastr()->success(trans('pages/clients/message.message_create_success'));
        return redirect()->route('clients.index');
      }
      else
      {
        toastr()->error(trans('pages/clients/message.message_create_failed'));
        return redirect()->route('clients.index');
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
    $Clients = Client::findOrFail($id);


      $old_file = $Clients ->CR_upoad;

    try{

      if($Clients ->delete())
      {
        if($old_file)
        {
            Storage::disk('public')->delete($old_file);
        }
        toastr()->success(trans('pages/clients/message.message_create_success'));
        return redirect()->route('clients.index');
      }
      else
      {
        toastr()->error(trans('pages/clients/message.message_create_failed'));
        return redirect()->route('clients.index');
      }

    } catch(Exception $e)
    { 
      return redirect()->back()->withErrors(['error', $e->getMessage()]);
    }
    
  }
  
}

?>