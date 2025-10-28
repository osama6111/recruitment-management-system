<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderCompletion;
use Exception;
use Illuminate\Http\Request;

class OrderCompletionsController extends Controller 
{

  public function __construct()
  {

    $this->middleware('permission:Order Completions', ['only' => ['index']]);
    $this->middleware('permission:Order Completions Change Status', ['only' => ['edit', 'update']]);
 
  }

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {
    // $ordercompletions = OrderCompletion::all();

    $ordercompletions = OrderCompletion::with([
      'order:id,serial_number,client_id', // تأكد من تضمين client_id
      'order.client:id,client_name,company'
    ])->paginate(10);


    return view('pages.ordercompletions.index', compact('ordercompletions'));

    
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
  public function store(Request $request)
  {
    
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
  public function update(Request $request, $id)
  {
    $ordercompletions = OrderCompletion::findOrFail($id);

    $order = Order::findOrFail($ordercompletions ->order_id);

    try{
      
      $order ->order_status_id = 1;
      $order ->save();

      if($order ->save())
      {
          $ordercompletions ->delete();

          toastr()->success('The request has been successfully retrieved.');
          return redirect()->route('orders.index');
          
      }
      else
      {
        toastr()->error('Error retrieving the request.');
        return redirect()->route('orders.index');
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
    
  }
  
}

?>