<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AdminBadge extends Component
{
    public $name, $email, $avatar;

    public function __construct($name, $email, $avatar)
    {
        $this->name = $name;
        $this->email = $email;
        $this->avatar = $avatar;
    }

    public function render()
    {
        return view('components.admin-badge');
    }
}
