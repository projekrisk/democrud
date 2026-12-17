<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use App\Support\Rupiah;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestTransactions extends TableWidget
{
    protected static ?string $heading = 'Transaksi Terbaru';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Transaction::query()->with(['customer', 'user'])->latest()->limit(5)
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('invoice_number')
                    ->label('No. Invoice')
                    ->weight('bold'),
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i'),
                TextColumn::make('customer.name')
                    ->label('Pelanggan')
                    ->default('Pelanggan Umum'),
                TextColumn::make('payment_method')
                    ->label('Metode')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Transaction::PAYMENT_METHODS[$state] ?? $state),
                TextColumn::make('total')
                    ->label('Total')
                    ->formatStateUsing(fn ($state): string => Rupiah::format($state))
                    ->weight('bold'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'selesai' ? 'success' : 'danger')
                    ->formatStateUsing(fn (string $state): string => Transaction::STATUSES[$state] ?? $state),
            ]);
    }
}
