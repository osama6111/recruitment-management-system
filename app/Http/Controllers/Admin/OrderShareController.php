<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Exception;
use Illuminate\Http\Request;

class OrderShareController extends Controller
{
    

    public function index()
    {
        $orders = Order::where('sharing_status', '!=', 0)->orderBy('id', 'asc')->paginate(10);
        
        return view('pages.ordershare.index', compact('orders'));

    }

    public function sheare($id)
    {
        $orders = Order::findOrFail($id);
        
        $orders ->sharing_status = 1;
        $orders ->order_status_id = 2;


        try{

            if($orders ->save())
            {
              toastr()->success('تـمـت مـشـاركـة الـطـلـب بـنـجـاح');
              return redirect()->route('orders.index');
            }
            else
            {
              toastr()->error('فـشـل فـي مـشـاركـة الـطـلـب');
              return redirect()->route('orders.index');
            }
      
          } catch(Exception $e)
          { 
            return redirect()->back()->withErrors(['error', $e->getMessage()]);
          }
        

    }










}
