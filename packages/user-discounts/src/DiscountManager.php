<?php

namespace UserDiscounts;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use UserDiscounts\Events\DiscountAssigned;
use UserDiscounts\Events\DiscountRevoked;
use UserDiscounts\Events\DiscountApplied;

class DiscountManager
{
    public function assign($discountId, $userId, $perUserLimit = null)
    {
        $res = DB::transaction(function() use($discountId,$userId,$perUserLimit){
            return DB::table('user_discounts')->updateOrInsert(
                ['discount_id'=>$discountId,'user_id'=>$userId],
                ['per_user_limit'=>$perUserLimit,'updated_at'=>now()]
            );
        });
        Event::dispatch(new DiscountAssigned($discountId,$userId));
        return $res;
    }

    public function revoke($discountId, $userId)
    {
        $res = DB::table('user_discounts')->where(['discount_id'=>$discountId,'user_id'=>$userId])->delete();
        Event::dispatch(new DiscountRevoked($discountId,$userId));
        return $res;
    }

    public function eligibleFor($discount, $userId)
    {
        if(!$discount->active) return false;
        if($discount->expires_at && Carbon::parse($discount->expires_at)->isPast()) return false;
        $ud = DB::table('user_discounts')->where(['discount_id'=>$discount->id,'user_id'=>$userId])->first();
        if($ud && $ud->per_user_limit !== null && $ud->used >= $ud->per_user_limit) return false;
        return true;
    }

    public function apply($discount, $userId, $amount)
    {
        return DB::transaction(function() use($discount,$userId,$amount){
            $row = DB::table('user_discounts')->where(['discount_id'=>$discount->id,'user_id'=>$userId])->lockForUpdate()->first();
            $used = $row->used ?? 0; $limit = $row->per_user_limit;
            if($limit !== null && $used >= $limit) return null;

            $applied = 0;
            if($discount->type === 'percentage'){
                $applied = ($discount->value/100) * $amount;
            }else{
                $applied = min($discount->value, $amount);
            }
            $cap = config('user-discounts.max_percentage_cap',50);
            if($discount->type === 'percentage'){
                $applied = min($applied, ($cap/100)*$amount);
            }
            $rounding = config('user-discounts.rounding','round');
            if($rounding === 'floor') $applied = floor($applied);
            elseif($rounding==='ceil') $applied = ceil($applied);
            else $applied = round($applied,2);

            if($row){
                DB::table('user_discounts')->where('id',$row->id)->increment('used',1);
            }

            DB::table('discount_audits')->insert(['discount_id'=>$discount->id,'user_id'=>$userId,'applied_amount'=>$applied,'created_at'=>now(),'updated_at'=>now()]);
            Event::dispatch(new DiscountApplied($discount->id,$userId,$applied));
            return $applied;
        });
    }
}
