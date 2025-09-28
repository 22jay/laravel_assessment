<?php

namespace UserDiscounts\Events;

use Illuminate\Queue\SerializesModels;

class DiscountApplied
{
    use SerializesModels;
    public $discountId;
    public $userId;
    public $amount;

    public function __construct($discountId, $userId, $amount = null)
    {
        $this->discountId = $discountId;
        $this->userId = $userId;
        $this->amount = $amount;
    }
}
