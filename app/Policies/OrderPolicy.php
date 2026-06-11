<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

/**
 * سیاست دسترسی سفارش‌ها:
 * هر کاربر فقط به سفارش‌های خودش دسترسی دارد، مگر اینکه مدیر باشد.
 */
class OrderPolicy
{
    /**
     * مدیر به همه‌چیز دسترسی دارد (قبل از بقیه متدها اجرا می‌شود).
     */
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    /**
     * مشاهده فهرست سفارش‌ها (هر کاربر سفارش‌های خودش)
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * مشاهده یک سفارش
     */
    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->user_id;
    }

    /**
     * ساخت سفارش
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * به‌روزرسانی سفارش (برای کاربر عادی فقط در صورت در انتظار بودن)
     */
    public function update(User $user, Order $order): bool
    {
        return $user->id === $order->user_id && $order->status === 'pending';
    }

    /**
     * لغو/حذف سفارش (فقط سفارش‌های در انتظار تأیید)
     */
    public function delete(User $user, Order $order): bool
    {
        return $user->id === $order->user_id && $order->status === 'pending';
    }
}
