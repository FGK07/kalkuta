<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Navbar extends Component
{
    public array $menus;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->menus = [
            ['name' => 'Home', 'route' => 'home'],
            ['name' => 'Destinasi', 'route' => 'destinasi'],
            ['name' => 'About Us', 'route' => 'about-us'],
            ['name' => 'Contact', 'route' => 'contact'],
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.navbar');
    }
}
