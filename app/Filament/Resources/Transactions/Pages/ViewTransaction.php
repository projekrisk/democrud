<?php

namespace App\Filament\Resources\Transactions\Pages;

use App\Filament\Resources\Transactions\TransactionResource;
use App\Models\Transaction;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewTransaction extends ViewRecord
{
    protected static string $resource = TransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('struk')
                ->label('Cetak Struk')
                ->icon(Heroicon::OutlinedPrinter)
                ->color('primary')
                ->url(fn (Transaction $record): string => route('struk.show', $record), shouldOpenInNewTab: true),
        ];
    }
}
