<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use DB;

class UpdateOrderCountJob implements ShouldQueue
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
         $productIds = DB::table('shop_products')->pluck('id');

         foreach ($productIds as $productId) {
            $orderCount = DB::table('shop_order_items')
                ->where('shop_product_id', $productId)
                ->count();

            DB::table('shop_products')
                ->where('id', $productId)
                ->update(['order_count' => $orderCount]);
    }

        
}
}