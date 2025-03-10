<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\pages\StoreOrderPaymentRequest;
use App\Models\Order;
use App\Models\OrderPayment;
use Exception;
use Illuminate\Http\Request;

class OrderPaymentsController extends Controller
{
    public function show_payment($order_id)
    {
        $orders = Order::findOrFail($order_id);

        $payments = OrderPayment::where('order_id', '=', $orders ->id)->get();

        
        return view('pages.orderpayment.show_payment', compact('orders', 'payments'));

    }

    public function add_payment($order_id)
    {
        
        $orders = Order::findOrFail($order_id);

        
        return view('pages.orderpayment.add_payment', compact('orders'));

    }
    public function payment(StoreOrderPaymentRequest $request, $order_id)
    {
        $orders = Order::findOrFail($order_id);

        $orders ->payment_total = $orders ->payment_total + $request ->price;

        $Paments = new OrderPayment();

        try{

            if($orders ->save())
            {
                $Paments ->order_id = $orders ->id;
                $Paments ->client_id = $orders ->client_id;
                $Paments ->price = $request ->price;
                $Paments ->pay_type = $request ->pay_type;
                $Paments ->pay_date = date('Y-m-d');

      
                if($Paments ->save())
                {
                  toastr()->success(' تـم حـفـظ الـدفـع ');
                  return redirect()->route('show_payment', $order_id);
                }
            }
            else
            {
              toastr()->error('خـطـا في عـمـلـيـة الـدفـع');
              return redirect()->back();
            }
      
          } catch(Exception $e)
          { 
            return redirect()->back()->withErrors(['error', $e->getMessage()]);
          }
        
    }

    public function payment_delete($id)
    {
        $payments = OrderPayment::findOrFail($id);
        
        $orders = Order::where('id', '=', $payments ->order_id)->get()[0];
        
        try{

          if(false !== $orders)
          {
              $orders ->payment_total = $orders ->payment_total - $payments ->price;
    
              if($orders ->save())
              {
                $payments ->delete();
                toastr()->success(' تـم حـذف الـدفـع ');
                return redirect()->route('show_payment', $orders ->id);
              }
          }
          else
          {
            toastr()->error('خـطـا في عـمـلـيـة حـذف الـدفـع');
            return redirect()->back();
          }
    
        } catch(Exception $e)
        { 
          return redirect()->back()->withErrors(['error', $e->getMessage()]);
        }

        

    }
}
