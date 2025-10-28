<table class="table text-md-nowrap" id="example2">
                                <thead>
                                    <tr>
                                        <th class="wd-14.2p border-bottom-0"> رقم الطلب </th>
                                        <th class="wd-14.2p border-bottom-0"> اسم العميل </th>
                                        <th class="wd-14.2p border-bottom-0">تاريخ الطلب  </th>
                                        <th class="wd-14.2p border-bottom-0"> الحالة </th>
                                        <th class="wd-14.2p border-bottom-0"> قيمة الطلب </th>
                                        <th class="wd-14.2p border-bottom-0"> المدفوع </th>
                                        <th class="wd-14.2p border-bottom-0"> المتبقي </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($orders as $order)
                                    <tr>
                                        <td>{{ $order ->client->client_name }}</td>
                                        <td>{{ $order ->client->client_name }}</td>
                                        <td>{{ $order ->order_date }}</td>
                                        <td>{{ $order ->sataus->status_name }}</td>
                                        <td>{{ \App\Models\OrderDetail::where('order_id', '=', $order ->id)->sum('order_price_total') }}</td>
                                        <td>{{ \App\Models\OrderPayment::where('order_id', '=', $order ->id)->sum('price') }}</td>
                                        <td>{{ \App\Models\OrderDetail::where('order_id', '=', $order ->id)->sum('order_price_total') - \App\Models\OrderPayment::where('order_id', '=', $order ->id)->sum('price')  }}</td>

                                    </tr>

                                    @empty
                                        <tr>
                                            <td colspan="7"> لا تـوجـد بـيـانـات لـعـرضـهـا </td>
                                        </tr>

        
                                @endforelse
                                </tbody>
                            </table>