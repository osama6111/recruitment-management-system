<?php 

namespace App\Repository\Order;

interface OrderRepositoryInterface
{

                 
    
    public function getReportFilteredOrders($post_status,
                                            $client_name, 
                                            $serial_number, 
                                            $status, 
                                            $fromDate, 
                                            $toDate,
                                            $worker_name, 
                                            $residence_num, 
                                            $nationality, 
                                            $postion, 
                                            $residence_status_id, 
                                            $worker_status,
                                            $interview_serial_number,
                                            $end_date_status
                                        );




}