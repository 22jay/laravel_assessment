<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Support\Facades\Artisan;
use UserDiscounts\DiscountManager;
use Illuminate\Support\Facades\DB;

class DiscountManagerTest extends TestCase
{
    public function test_apply_respects_usage_cap()
    {
        // create discount and user_discounts rows directly
        DB::table('discounts')->insert(['id'=>1,'code'=>'TEST','type'=>'percentage','value'=>10,'active'=>1,'created_at'=>now(),'updated_at'=>now()]);
        DB::table('user_discounts')->insert(['discount_id'=>1,'user_id'=>100,'used'=>0,'per_user_limit'=>1,'created_at'=>now(),'updated_at'=>now()]);

        $mgr = new DiscountManager();
        $a1 = $mgr->apply((object)DB::table('discounts')->where('id',1)->first(), 100, 1000);
        $this->assertNotNull($a1);
        $a2 = $mgr->apply((object)DB::table('discounts')->where('id',1)->first(), 100, 1000);
        $this->assertNull($a2); // should be blocked by per-user limit
    }
}
