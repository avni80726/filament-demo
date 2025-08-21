<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\InactiveCustomerMail;

class FindInactiveCustomersJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $inactiveCustomers = DB::table('shop_customers')
            ->whereNotIn('id', function ($query) {
                $query->select('shop_customer_id')->from('shop_orders');
            })
            ->paginate(1);

           foreach ($inactiveCustomers as $customer) {
                if (!empty($customer->email)) {
                    Mail::to('malikpriti04@gmail.com')->send(new InactiveCustomerMail($customer));

                    \Log::info("Sent inactive customer email to: {$customer->email}");
    }
}
    }
}
