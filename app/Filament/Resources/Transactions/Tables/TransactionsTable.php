<?php

namespace App\Filament\Resources\Transactions\Tables;

use App\Models\Product;
use App\Models\Transaction;
use App\Support\Rupiah;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('invoice_number')
                    ->label('No. Invoice')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                TextColumn::make('customer.name')
                    ->label('Pelanggan')
                    ->default('Pelanggan Umum')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Kasir')
                    ->sortable(),
                TextColumn::make('payment_method')
                    ->label('Pembayaran')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn (string $state): string => Transaction::PAYMENT_METHODS[$state] ?? $state),
                TextColumn::make('total')
                    ->label('Total')
                    ->formatStateUsing(fn ($state): string => Rupiah::format($state))
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'selesai' ? 'success' : 'danger')
                    ->formatStateUsing(fn (string $state): string => Transaction::STATUSES[$state] ?? $state),
            ])
            ->filters([
                SelectFilter::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options(Transaction::PAYMENT_METHODS),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(Transaction::STATUSES),
            ])
            ->recordActions([
                ViewAction::make()->label('Detail'),
                Action::make('struk')
                    ->label('Struk')
                    ->icon(Heroicon::OutlinedPrinter)
                    ->color('gray')
                    ->url(fn (Transaction $record): string => route('struk.show', $record), shouldOpenInNewTab: true),
                Action::make('batalkan')
                    ->label('Batalkan')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->visible(fn (Transaction $record): bool => $record->status === 'selesai')
                    ->requiresConfirmation()
                    ->modalHeading('Batalkan Transaksi?')
                    ->modalDescription('Stok produk dari transaksi ini akan dikembalikan secara otomatis.')
                    ->modalSubmitActionLabel('Ya, Batalkan')
                    ->action(function (Transaction $record): void {
                        DB::transaction(function () use ($record): void {
                            $locked = Transaction::query()->lockForUpdate()->findOrFail($record->id);
                            if ($locked->status !== 'selesai') {
                                return;
                            }

                            foreach ($locked->items as $item) {
                                if ($item->product_id) {
                                    Product::query()
                                        ->whereKey($item->product_id)
                                        ->increment('stock', $item->quantity);
                                }
                            }

                            $locked->update(['status' => 'batal']);
                        });

                        Notification::make()
                            ->title('Transaksi berhasil dibatalkan & stok dikembalikan')
                            ->success()
                            ->send();
                    }),
            ]);
    }
}
