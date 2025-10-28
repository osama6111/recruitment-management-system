<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderRejection;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderRejectionsController extends Controller 
{

  public function __construct()
  {

      $this->middleware('permission:Order Refunds', ['only' => ['index']]);
      $this->middleware('permission:Order Refunds Change Status', ['only' => ['edit', 'update']]);
      
  }


  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {
      // $orderrejections = OrderRejection::all();
      $orderrejections = OrderRejection::with([
        'order:id,serial_number,client_nationality,client_id', // تأكد من تضمين client_id
        'order.client:id,client_name,company'
      ])->paginate(10);

    return view('pages.orderrejections.index', compact('orderrejections'));
    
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
    $orderrejections = OrderRejection::findOrFail($id);
    $order = Order::findOrFail($orderrejections ->order_id);

    try{
      
      $order ->order_status_id = 1;
      $order ->save();

      if($order ->save())
      {
          $orderrejections ->delete();

          toastr()->success('تم استرجاع الطلب بنجاح');
          return redirect()->route('orders.index');
          
      }
      else
      {
        toastr()->error('خطا في استرجاع الطلب');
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
  public function rejection_file_download($id)
  {
      $orderrejections = OrderRejection::findOrFail($id);
      $filePath = $orderrejections->rejection_file;

      if (!Storage::disk('public')->exists($filePath)) {
          return response()->json([
              'success' => false,
              'message' => 'File Not Exsist'
          ], 404);
      }

      return response()->download(storage_path("app/public/{$filePath}"));
  }
  
}

?>