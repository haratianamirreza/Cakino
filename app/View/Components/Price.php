<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Price extends Component
{
    public function __construct(
        public int $amount = 0,
        public string $currency = 'تومان',
    ) {
    }

    public function formatted(): string
    {
        $latin = number_format($this->amount);

        return strtr($latin, [
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
        ]);
    }

    public function render(): View|Closure|string
    {
        return view('components.price');
    }
}
