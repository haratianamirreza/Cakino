<?php

namespace Tests\Feature;

use App\Models\Cake;
use App\Models\Category;
use App\Models\Topping;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    /**
     * مهمان نمی‌تواند به فرم سفارش دسترسی داشته باشد و به ورود هدایت می‌شود.
     */
    public function test_guest_is_redirected_to_login_when_ordering(): void
    {
        $this->get(route('orders.create'))->assertRedirect(route('login'));
    }

    /**
     * کاربر می‌تواند سفارش سفارشی ثبت کند و قیمت درست محاسبه می‌شود.
     */
    public function test_user_can_place_custom_order_with_correct_price(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'شکلاتی', 'is_active' => true]);
        $cake = Cake::create([
            'category_id' => $category->id,
            'name'        => 'کیک شکلاتی',
            'base_price'  => 300000,
            'base_weight' => 1,
            'is_available' => true,
        ]);
        $t1 = Topping::create(['name' => 'شکلات اضافه', 'price' => 25000, 'is_active' => true]);
        $t2 = Topping::create(['name' => 'گردو', 'price' => 35000, 'is_active' => true]);

        $response = $this->actingAs($user)->post(route('orders.store'), [
            'customer_name'   => 'علی رضایی',
            'phone'           => '09120000000',
            'address'         => 'تهران، خیابان نمونه',
            'cake_id'         => $cake->id,
            'design'          => 'تولد',
            'weight'          => 2,        // دو برابر وزن پایه → قیمت کیک ۶۰۰٬۰۰۰
            'quantity'        => 1,
            'message_on_cake' => 'تولدت مبارک',
            'toppings'        => [$t1->id, $t2->id], // ۲۵٬۰۰۰ + ۳۵٬۰۰۰
        ]);

        // قیمت مورد انتظار: (۶۰۰٬۰۰۰ + ۶۰٬۰۰۰) × ۱ = ۶۶۰٬۰۰۰
        $this->assertDatabaseHas('orders', [
            'user_id'     => $user->id,
            'total_price' => 660000,
            'status'      => 'pending',
        ]);
        $this->assertDatabaseHas('order_items', [
            'cake_id'     => $cake->id,
            'weight'      => 2,
            'unit_price'  => 660000,
        ]);

        $order = $user->orders()->first();
        $this->assertNotNull($order->order_number);
        $this->assertCount(2, $order->items->first()->toppings);
        $response->assertRedirect(route('orders.show', $order));
    }

    /**
     * کاربر عادی نمی‌تواند سفارش کاربر دیگری را ببیند.
     */
    public function test_user_cannot_view_others_order(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $order = $owner->orders()->create([
            'total_price'   => 100000,
            'customer_name' => 'تست',
            'phone'         => '0912',
            'address'       => 'آدرس',
        ]);

        $this->actingAs($other)->get(route('orders.show', $order))->assertForbidden();
    }

    /**
     * کاربر غیرمدیر نمی‌تواند به بخش مدیریت دسترسی داشته باشد.
     */
    public function test_non_admin_cannot_access_admin_area(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user)->get(route('categories.index'))->assertForbidden();
    }
}
