<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class QuickActions extends Widget
{
    protected static string $view = 'filament.widgets.quick-actions';

    // Place this right below the Stats Overview (which is Sort 1)
    protected static ?int $sort = 3;
}
