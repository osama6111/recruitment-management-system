<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\StoreOrderPaymentRequest;
use App\Models\Order;
use App\Models\OrderPayment;
use Exception;
use Illuminate\Support\Facades\Storage;

class OrderPaymentsController extends Controller
{

    public function __construct()
    {
      $this->middleware('permission:Show Order Payment', ['only' => ['show_payment']]);
      $this->middleware('permission:Add Order Payment', ['only' => ['add_payment', 'payment']]);
      $this->middleware('permission:Orders Payment View Download Receipt', ['only' => ['downloadPaymentReceipt']]);
      $this->middleware('permission:Delete Order Payment', ['only' => ['payment_delete']]);

    }
    public function show_payment($order_id)
    {
        $orders = Order::findOrFail($order_id);
        $payments = OrderPayment::where('order_id', $orders->id)->get();
        return view('pages.orderpayment.show_payment', compact('orders', 'payments'));
    }

    public function add_payment($order_id)
    {
        $orders = Order::findOrFail($order_id);
        return view('pages.orderpayment.add_payment', compact('orders'));
    }

    public function payment(StoreOrderPaymentRequest $request, $order_id)
    {
        $order = Order::findOrFail($order_id);
        $order->payment_total += $request->price;
        $payment = new OrderPayment();

        try {
            if ($order->save()) {
                $payment->order_id = $order->id;
                $payment->client_id = $order->client_id;
                $payment->price = $request->price;
                $payment->pay_type = $request->pay_type;
                $payment->pay_date = now()->toDateString();

                if ($request->hasFile('payment_receipt_file')) {
                    $payment->payment_receipt_file = $request->file('payment_receipt_file')->store('order_payment', 'public');
                }

                if ($payment->save()) {
                    toastr()->success(trans('pages/orderpayment/message.message_create_success'));
                    return redirect()->route('show_payment', $order_id);
                }
            }
            toastr()->error(trans('pages/orderpayment/message.message_create_failed'));
            return redirect()->back();
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function downloadPaymentReceipt($id)
    {
        $payment = OrderPayment::findOrFail($id);
        $filePath = $payment->payment_receipt_file;

        if (!Storage::disk('public')->exists($filePath)) {
            return response()->json([
                'success' => false,
                'message' => 'الملف غير موجود!'
            ], 404);
        }

        return response()->download(storage_path("app/public/{$filePath}"));
    }

    public function payment_delete($id)
    {
        $payment = OrderPayment::findOrFail($id);
        $order = Order::findOrFail($payment->order_id);

        try {
            // حذف ملف الإيصال إن وجد
            if ($payment->payment_receipt_file && Storage::disk('public')->exists($payment->payment_receipt_file)) {
                Storage::disk('public')->delete($payment->payment_receipt_file);
            }

            $order->payment_total -= $payment->price;
            if ($order->save()) {
                $payment->delete();
                toastr()->success(trans('pages/orderpayment/message.message_delete_success'));
                return redirect()->route('show_payment', $order->id);
            }
            toastr()->error(trans('pages/orderpayment/message.message_delete_failed'));
            return redirect()->back();
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
