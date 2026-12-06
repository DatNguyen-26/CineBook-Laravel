<?php

namespace Tests\Unit;

use App\Models\Promotion;
use Tests\TestCase;

class PromotionDiscountTest extends TestCase
{
    public function test_percent_discount_is_capped_by_max_discount(): void
    {
        $promo = new Promotion(['type' => 'percent', 'value' => 50, 'max_discount' => 10000]);

        $this->assertSame(10000, $promo->discountFor(100000));
    }

    public function test_percent_discount_without_cap(): void
    {
        $promo = new Promotion(['type' => 'percent', 'value' => 10]);

        $this->assertSame(15000, $promo->discountFor(150000));
    }

    public function test_fixed_discount_never_exceeds_the_order_amount(): void
    {
        $promo = new Promotion(['type' => 'fixed', 'value' => 30000]);

        $this->assertSame(30000, $promo->discountFor(100000));
        $this->assertSame(20000, $promo->discountFor(20000));
    }
}
