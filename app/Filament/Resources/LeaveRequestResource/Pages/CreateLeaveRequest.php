<?php

namespace App\Filament\Resources\LeaveRequestResource\Pages;

use App\Filament\Resources\LeaveRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLeaveRequest extends CreateRecord
{
    protected static string $resource = LeaveRequestResource::class;

    // This redirects the admin to the list table after clicking "Create"
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
