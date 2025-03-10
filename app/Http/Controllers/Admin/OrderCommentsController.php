<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderComment;
use Exception;
use Illuminate\Http\Request;

class OrderCommentsController extends Controller 
{

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {

      $ordercomments = OrderComment::paginate(10);

      return view('pages.ordercomments.index', compact('ordercomments'));


    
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
  public function edit(Request $request, $id)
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

    $commit = OrderComment::findOrFail($id);

    $order = Order::findOrFail($commit ->order_id);

    try{
      
      $order ->order_status_id = 1;
      $order ->save();

      if($order ->save())
      {
          $commit ->delete();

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
  
}

?>