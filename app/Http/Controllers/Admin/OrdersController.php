<?php 

namespace App\Http\Controllers\Admin;

use App\Helpers\SerialNumberGenerator;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\StoreorderCommentRequest;
use App\Http\Requests\Pages\StoreorderCompleteRequest;
use App\Http\Requests\Pages\StoreorderRejectionsRequest;
use App\Http\Requests\Pages\StoreOrdersRequest;
use App\Models\Acceptance;
use App\Models\Client;
use App\Models\InterviewWorker;
use App\Models\Order;
use App\Models\OrderComment;
use App\Models\OrderCompletion;
use App\Models\OrderDetail;
use App\Models\OrderPayment;
use App\Models\OrderRejection;
use App\Models\OrderStatus;
use App\Models\Rating;
use App\Models\Rejection;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Storage;


class OrdersController extends Controller 
{


  public function __construct()
  {

      $this->middleware('permission:Orders', ['only' => ['index']]);
      $this->middleware('permission:Create Order', ['only' => ['create', 'store']]);
      $this->middleware('permission:Edit Order', ['only' => ['edit', 'update']]);
      $this->middleware('permission:Show Order', ['only' => ['show']]);
      $this->middleware('permission:Delete Order', ['only' => ['destroy']]);

  }
  
  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {

    // $orders = Order::with(['detail', 'client', 'sataus'])->working()->paginate(10);
    $orders = Order::working()
    
      ->with([
      'detail:order_id,order_id,order_qty,nationalities,order_salary_total,postions',
      'client:id,client_name,company',
      'sataus:id,status_name' // ✅ جلب الحالة بشكل صحيح
      ])->paginate(10);
  
    return view('pages.orders.index', compact('orders'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return Response
   */
  public function create()
  {
    $clients = Client::all();
    return view('pages.orders.create', compact( 'clients'));
  }

  public function contract($order_id)
  {
    $workers = InterviewWorker::where('order_id', $order_id)->where('accepts_status', '=', 1)->get();
    return view('pages.orders.contract', compact( 'workers', 'order_id'));
  }


  /**
   * Store a newly created resource in storage.
   *
   * @return Response
   */
  public function store(StoreOrdersRequest $request)
  {
    $worker_counter = Order::getTotalOrderWorkers($request ->order_qty);
    $sum_price = Order::getSumTotalPrice($request ->order_price_total);

    $Orders = new Order();

    $Orders ->client_id = $request ->client_id;
    $Orders ->client_nationality = $request ->client_nationality;
    $Orders->serial_number = SerialNumberGenerator::generateOrderSerial();
    $Orders ->order_status_id = 1;
    $Orders ->interview_counter = 0;
    $Orders ->worker_counter = $worker_counter;
    $Orders ->sharing_status = 0;
    $Orders ->price_total = $sum_price;

    $Orders ->order_date = date('Y-m-d');

    if ($request->hasFile('order_transfer_file')) {
      $file = $request->file('order_transfer_file');
      $path = $file->store('uploads/orders', 'public');
  
      if ($path) {
          $Orders->order_transfer_file = $path;
      }
  }
    try{

      if($Orders ->save())
      {

        for ( $i = 0, $ii = count($request ->order_qty); $i < $ii; $i++ )
        {
          OrderDetail::create([
            'order_id'           => $Orders ->id,
            'order_qty'          => $request ->order_qty[$i],
            'nationalities'            =>  $request->nationalities[$i], 
            'postions'            =>  $request->postions[$i], 
            'hours_duty'            =>  $request->hours_duty[$i], 
            'salary'             => $request->salary[0],
            'order_salary_total' => $request->order_qty[0] * $request->salary[0],
            'order_price_total'  => $request->order_price_total[0],
        ]);

            
        }

        $rating = new Rating();


        $rating ->order_id = $Orders ->id;
        $rating ->required_number = $Orders ->worker_counter;
        $rating ->accepted = 0;
        $rating ->rejected = 0;
        $rating ->waiting = 0;

        if($rating ->save())
        {

            $acceptance = new Acceptance();

            $acceptance ->order_id = $Orders ->id;
            $acceptance ->rating_id = $rating ->id;
            $acceptance ->acceptance_count = 0;
            $acceptance ->save();

            
            $rejection = new Rejection();

            $rejection ->order_id = $Orders ->id;
            $rejection ->rating_id = $rating ->id;
            $rejection ->rejection_count = 0;
            $rejection ->save();
          
        }


        toastr()->success(trans('pages/orders/message.message_create_success'));
        return redirect()->route('orders.index');
      }
      else
      {
        toastr()->error(trans('pages/orders/message.message_create_failed'));
        return redirect()->route('orders.index');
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

        $orders = Order::findOrFail($id);

        $order_price_total =  OrderDetail::where('order_id', '=', $orders ->id)->sum('order_price_total');

        // مقارنة مع المبلغ المدفوع
        $isPaidInFull = $orders->payment_total >= $order_price_total; // True إذا كان الدفع مكتمل، False إذا لم يكتمل
        // $isPaidInFull = true; // True إذا كان الدفع مكتمل، False إذا لم يكتمل


        $clients = Client::all();
        $orderStatus = OrderStatus::all();
        $payments = OrderPayment::where('order_id', '=', $orders ->id)->paginate(10);
  
        return view('pages.orders.show', compact( 'orders', 'clients', 'orderStatus', 'payments', 'isPaidInFull'));
        
    
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function edit($id)
  {
        $orders = Order::findOrFail($id);
        $clients = Client::all();
        $detils = OrderDetail::select('*')->where('order_id', '=', $orders ->id)->get();

        return view('pages.orders.edit', compact(  'clients', 'orders', 'detils'));
    
  }

  public function show_order($id)
  {
    $orders = Order::findOrFail($id);
    $clients = Client::all();
    $detils = OrderDetail::select('*')->where('order_id', '=', $orders ->id)->get();
    return view('pages.orders.show_order', compact(  'clients', 'orders', 'detils'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function update($id, StoreOrdersRequest $request)
  {
      try {
          DB::beginTransaction(); // ✅ بدء معاملة قاعدة البيانات
  
          // ✅ العثور على الطلب المطلوب تحديثه
          $order = Order::findOrFail($id);
          $order->client_id = $request->client_id;
          $order->client_nationality = $request ->client_nationality;
          $order->order_status_id = 1;
          $order->interview_counter = 0;
          $order->worker_counter = Order::getTotalOrderWorkers($request->order_qty);
          $order->sharing_status = 0;
          $order->order_date = now()->format('Y-m-d');
  
          // ✅ رفع الملف الجديد وحذف القديم إن وجد
          if ($request->hasFile('order_transfer_file')) {
              if (!empty($order->order_transfer_file) && Storage::disk('public')->exists($order->order_transfer_file)) {
                  Storage::disk('public')->delete($order->order_transfer_file);
              }
              $order->order_transfer_file = $request->file('order_transfer_file')->store('uploads/orders', 'public');
          }
  
          // ✅ تعيين رقم تسلسلي إذا لم يكن موجودًا
          if (!$order->serial_number) {
              $order->serial_number = SerialNumberGenerator::generateOrderSerial();
          }
  
          if (!$order->save()) {
              throw new Exception(trans('pages/orders/message.message_edit_failed'));
          }
  
          // ✅ حذف جميع تفاصيل الطلب القديمة
          OrderDetail::where('order_id', $order->id)->delete();
            // ✅ إضافة تفاصيل الطلب الجديدة
          foreach ($request->order_qty as $index => $qty) {
              OrderDetail::create([
                  'order_id' => $order->id,
                  'order_qty' => $request ->order_qty[$index],
                  'hours_duty'    =>  $request->hours_duty[$index], 
                  'nationalities' => $request->nationalities[$index], // ✅ تصحيح المفتاح
                  'postions' => $request->postions[$index], // ✅ تصحيح المفتاح
                  'salary' => $request->salary[$index],
                  'order_price_total' => $request->order_price_total[$index],
                  'order_salary_total' => $qty * $request->salary[$index], // ✅ استخدام `$qty` مباشرة
              ]);
          }
  
          DB::commit(); // ✅ حفظ جميع العمليات
          toastr()->success(trans('pages/orders/message.message_edit_success'));
  
      } catch (Exception $e) {
          DB::rollBack(); // ❌ إلغاء جميع العمليات عند حدوث خطأ
          return redirect()->back()->withErrors(['error' => $e->getMessage()]);
      }
  
      return redirect()->route('orders.index'); // ✅ إعادة التوجيه بعد النجاح
  }
  
  

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function destroy($id)
  {

    $Orders = Order::findOrFail($id);

    $detils = OrderDetail::select('*')->where('order_id', '=', $Orders ->id)->get();
        
    if(!empty($detils))
    {
      foreach($detils as $d)
      {
        $d ->delete();
      }
    }


    $old_file = $Orders ->order_transfer_file;

  try{

    if($Orders ->delete())
    {
      if($old_file)
      {
          Storage::disk('public')->delete($old_file);
      }
      toastr()->success(trans('pages/orders/message.message_delete_success'));
      return redirect()->route('orders.index');
    }
    else
    {
      toastr()->error(trans('pages/orders/message.message_delete_failed'));
      return redirect()->route('orders.index');
    }

  } catch(Exception $e)
  { 
    return redirect()->back()->withErrors(['error', $e->getMessage()]);
  }
    
  }


  public function ordercomment(StoreorderCommentRequest $request, $order_id)
  {

     $order = Order::findOrFail($order_id);

     $commits = new OrderComment();

     $commits ->order_id = $order->id;
     $commits ->comment = $request ->comment;

     try{

      if($commits ->save())
      {
          $order ->order_status_id = 2;
          $order ->save();

          toastr()->success(trans('pages/orders/message.message_comment_success'));
          return redirect()->route('orders.index');
          
      }
      else
      {
        toastr()->error(trans('pages/orders/message.message_comment_failed'));
        return redirect()->route('orders.index');
      }

    } catch(Exception $e)
    { 
      return redirect()->back()->withErrors(['error', $e->getMessage()]);
    }

  }

  public function ordercompletion(StoreorderCompleteRequest $request, $order_id)
  {

     $order = Order::findOrFail($order_id);

     $completios = new OrderCompletion();

     $completios ->order_id = $order->id;
     $completios ->completion_date = $request->completion_date;

     $completios ->total_paid = $request ->total_paid;


     try{

      if($completios ->save())
      {
          $order ->order_status_id = 3;
          $order ->save();

          toastr()->success(trans('pages/orders/message.message_completion_success'));
          return redirect()->route('orders.index');
          
      }
      else
      {
        toastr()->error(trans('pages/orders/message.message_completion_failed'));
        return redirect()->route('orders.index');
      }

    } catch(Exception $e)
    { 
      return redirect()->back()->withErrors(['error', $e->getMessage()]);
    }

  }

  public function orderrejection(StoreorderRejectionsRequest $request, $order_id)
  {
    
     $order = Order::findOrFail($order_id);

     $old_reject = OrderRejection::where('order_id', '=', $order)->get();
     if($old_reject)
     {
      foreach($old_reject as $old)
      {
        if($old ->delete())
        {
          $old_file = $old ->rejection_file;
          if($old_file)
          {
            Storage::disk('public')->delete($old_file);
          }
          
        }
      }
     }


     $rejectons = new OrderRejection();

     $rejectons ->order_id = $order->id;
     $rejectons ->rejection_date = $request->rejection_date;
     $rejectons ->rejection_reason = $request ->rejection_reason;
     $rejectons ->iban_number = $request ->iban_number;
     $rejectons ->bank_name = $request ->bank_name;
     if ($request->hasFile('rejection_file')) {
      $file = $request->file('rejection_file');
      $path = $file->store('uploads/orders', 'public');
  
      if ($path) {
          $rejectons->rejection_file = $path;
      }
  }

     try{

      if($rejectons ->save())
      {
          $order ->order_status_id = 4;
          $order ->save();

          toastr()->success( trans('pages/orders/message.message_rejection_success') );
          return redirect()->route('orders.index');
          
      }
      else
      {
        toastr()->error(trans('pages/orders/message.message_rejection_failed'));
        return redirect()->route('orders.index');
      }

    } catch(Exception $e)
    { 
      return redirect()->back()->withErrors(['error', $e->getMessage()]);
    }

  }

  public function available_worker($order_id)
  {

     return Order::getAvaliableWorkersAjax($order_id, true);
  }


  public function order_transfer_file_download($id, Request $request)
  {
      $Order = Order::findOrFail( $id);

      $filePath = $Order->order_transfer_file;
  
      if (!$filePath || !Storage::disk('public')->exists($filePath)) {
          if ($request->expectsJson()) {
              return response()->json([
                  'success' => false,
                  'message' => 'No profile image found for this worker.'
              ], 404);
          }
  
          return redirect()->back()->with('error', 'No profile image found for this worker.');
      }
  
      return response()->download(storage_path("app/public/{$filePath}"));
  }


  
}

?>