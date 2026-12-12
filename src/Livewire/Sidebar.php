<?php

namespace Renish437\Saasify\Livewire;

use Illuminate\Contracts\View\View;

class Sidebar extends \Filament\Livewire\Sidebar
{
    public function render(): View
    {
        return view('saasify::livewire.sidebar');
    }
}
