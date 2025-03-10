<?php 

namespace App\Http\Controllers\Admin;

use App\Helpers\SerialNumberGenerator;
use App\Http\Controllers\Controller;
use App\Http\Requests\pages\StoreOrdersRequest;
use App\Models\Acceptance;
use App\Models\AcceptanceArray;
use App\Models\City;
use App\Models\Client;
use App\Models\Interview;
use App\Models\InterviewWorker;
use App\Models\Nationality;
use App\Models\Order;
use App\Models\OrderComment;
use App\Models\OrderCompletion;
use App\Models\OrderDetail;
use App\Models\OrderPayment;
use App\Models\OrderRejection;
use App\Models\OrderStatus;
use App\Models\Postion;
use App\Models\Rating;
use App\Models\Rejection;
use App\Models\Worker;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class OrdersController extends Controller 
{

  
  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {

    $orders = Order::pending()->paginate(10);

    // $city = City::all();

    return view('pages.orders.index', compact('orders'));
    
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return Response
   */
  public function create()
  {
    // $orders = Order::all();
    $citys = City::all();
    $clients = Client::all();
    $nationalitys = Nationality::all();
    $postions = Postion::all();

    return view('pages.orders.create', compact( 'citys', 'clients', 'nationalitys', 'postions'));
    
  }

  public function contract($order_id)
  {

    $workers = InterviewWorker::where('order_id', $order_id)->where('accepts_status', '=', 1)->get();

    return view('pages.orders.contract', compact( 'workers', 'order_id'));
    
  }

  public function contract_add(Request $request, $order_id)
  {

    $order = Order::findOrFail($order_id);

    if($request ->worker_id != null)
    {
      try{

        for ( $i = 0, $ii = count($request ->worker_id); $i < $ii; $i++ )
        {    
          
            if($request ->worker_id[$i] && $request ->contract_price[$i] && $request ->contract_expire[$i])
            {

                $Employemts = InterviewWorker::whereIn('worker_id', $request ->worker_id)->where('accepts_status', '=', 1)->get();

                foreach($Employemts as $Employemt)
                {

                  $Employemt ->contract_price     = $request ->contract_price[$i];
                  $Employemt ->contract_expire    = $request ->contract_expire[$i];
                  $Employemt ->contract_created   = date('Y-m-d');
                  $Employemt ->emplpyement_status = 1;

                  if($Employemt ->save())
                  {
                    $worker = Worker::findOrFail($request->worker_id[$i]);

                    $worker ->worker_status = 3;
        
                    $worker ->save();

                  }

                }
            }

        toastr()->success( 'تم حفظ التعاقد بنجاح' );
        return redirect()->route('orders.index');
      }

    } catch(Exception $e)
    { 
      return redirect()->back()->withErrors(['error', $e->getMessage()]);
    }

    }

    toastr()->success( 'تم حفظ التعاقد بنجاح' );
    return redirect()->route('orders.index');
    
  }

  /**
   * Store a newly created resource in storage.
   *
   * @return Response
   */
  public function store(StoreOrdersRequest $request)
  {

    $worker_counter = Order::getTotalOrderWorkers($request ->order_qty);
    // return $request;
    $sum_price = Order::getSumTotalPrice($request ->order_price_total);


    $Orders = new Order();
 
    
    $Orders ->client_id = $request ->client_id;
    $Orders->serial_number = SerialNumberGenerator::generateOrderSerial();
    $Orders ->order_status_id = 1;
    $Orders ->interview_counter = 0;
    $Orders ->worker_counter = $worker_counter;
    $Orders ->sharing_status = 0;
    $Orders ->price_total = $sum_price;

    $Orders ->order_date = date('Y-m-d');

    $file = $request->hasFile('order_transfer_file');
    if($file)
    {
        $FileUpload = $request ->file('order_transfer_file');
        $path = $FileUpload ->store('uploads/orders/', [ 'disk' => 'public', ]);
        if($path)
        {
            $Orders ->order_transfer_file = $path;
        }
    }

    // return $request;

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


        
        $citys = City::all();
        $clients = Client::all();
        $nationalitys = Nationality::all();
        $postions = Postion::all();
        $orderStatus = OrderStatus::all();
        $payments = OrderPayment::where('order_id', '=', $orders ->id)->paginate(10);
  
        return view('pages.orders.show', compact( 'orders','citys', 'clients', 'nationalitys', 'postions', 'orderStatus', 'payments', 'isPaidInFull'));
        
    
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
        $citys = City::all();
        $clients = Client::all();
        $nationalitys = Nationality::all();
        $postions = Postion::all();
        $detils = OrderDetail::select('*')->where('order_id', '=', $orders ->id)->get();
        
        return view('pages.orders.edit', compact( 'citys', 'clients', 'nationalitys', 'postions', 'orders', 'detils'));
        
    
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
          DB::beginTransaction(); // ✅ بدء المعاملة لتجنب الأخطاء الجزئية
  
          // ✅ تحديث بيانات الطلب
          $order = Order::findOrFail($id);
          $order->client_id = $request->client_id;
          $order->order_status_id = 1;
          $order->interview_counter = 0;
          $order->worker_counter = Order::getTotalOrderWorkers($request->order_qty);
          $order->sharing_status = 0;
          $order->order_date = now()->format('Y-m-d');
  
          // ✅ رفع الملف إن وجد
          if ($request->hasFile('order_transfer_file')) {
              if ($order->order_transfer_file) {
                  Storage::disk('public')->delete($order->order_transfer_file);
              }
              $order->order_transfer_file = $request->file('order_transfer_file')->store('uploads/orders', 'public');
          }

          if (!$order->serial_number) {
            $order->serial_number = SerialNumberGenerator::generateOrderSerial();
          }
  
          if ($order->save()) {
              // ✅ حذف التفاصيل القديمة مباشرة بدون `foreach`
              OrderDetail::where('order_id', $order->id)->delete();
  
              // ✅ إضافة تفاصيل الطلب الجديدة
              foreach ($request->order_qty as $index => $qty) {



                  OrderDetail::create([
                      'order_id' => $order->id,
                      'order_qty' => $qty,
                      'nationality' => $request->nationality[$index],
                      'postion' => $request->postion[$index],
                      'salary' => $request->salary[$index],
                      'order_price_total' => $request->order_price_total[$index],
                      'order_salary_total' => $request->order_qty[$index] * $request->salary[$index],

                  ]);
              }
  
              DB::commit(); // ✅ حفظ جميع العمليات إذا لم تحدث أخطاء
              toastr()->success(trans('pages/orders/message.message_edit_success'));
          } else {
              throw new Exception(trans('pages/orders/message.message_edit_failed'));
          }
  
      } catch (Exception $e) {
          DB::rollBack(); // ❌ إلغاء جميع التغييرات عند حدوث خطأ
          return redirect()->back()->withErrors(['error' => $e->getMessage()]);
      }
  
      return redirect()->route('orders.index');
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


  public function ordercomment(Request $request, $order_id)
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

          toastr()->success('تم تعليق الطلب بنجاح');
          return redirect()->route('orders.index');
          
      }
      else
      {
        toastr()->error('خطا في تعليق الطلب');
        return redirect()->route('orders.index');
      }

    } catch(Exception $e)
    { 
      return redirect()->back()->withErrors(['error', $e->getMessage()]);
    }

  }

  public function ordercompletion(Request $request, $order_id)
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

          toastr()->success('تم اكتمال الطلب بنجاح');
          return redirect()->route('orders.index');
          
      }
      else
      {
        toastr()->error('خطا في اكتمال الطلب');
        return redirect()->route('orders.index');
      }

    } catch(Exception $e)
    { 
      return redirect()->back()->withErrors(['error', $e->getMessage()]);
    }

  }

  public function orderrejection(Request $request, $order_id)
  {
    
     $order = Order::findOrFail($order_id);


     $rejectons = new OrderRejection();

     $rejectons ->order_id = $order->id;
     $rejectons ->rejection_date = $request->rejection_date;
     $rejectons ->rejection_reason = $request ->rejection_reason;
     $rejectons ->iban_number = $request ->iban_number;
     $rejectons ->bank_name = $request ->bank_name;

     try{

      if($rejectons ->save())
      {
          $order ->order_status_id = 4;
          $order ->save();

          toastr()->success('تم رفض الطلب بنجاح');
          return redirect()->route('orders.index');
          
      }
      else
      {
        toastr()->error('خطا في رفض الطلب');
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
  
}

?>