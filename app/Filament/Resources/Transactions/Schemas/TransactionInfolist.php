<?php

namespace App\Filament\Resources\Transactions\Schemas;

use App\Models\Transaction;
use App\Support\Rupiah;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TransactionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Transaksi')
                    ->schema([
                        TextEntry::make('invoice_number')
                            ->label('No. Invoice')
                            ->weight('bold'),
                        TextEntry::make('created_at')
                            ->label('Tanggal & Waktu')
                            ->dateTime('d M Y, H:i'),
                        TextEntry::make('user.name')
                            ->label('Kasir'),
                        TextEntry::make('customer.name')
                            ->label('Pelanggan')
                            ->default('Pelanggan Umum'),
                        TextEntry::make('payment_method')
                            ->label('Metode Pembayaran')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => Transaction::PAYMENT_METHODS[$state] ?? $state),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => $state === 'selesai' ? 'success' : 'danger')
                            ->formatStateUsing(fn (string $state): string => Transaction::STATUSES[$state] ?? $state),
                    ])
                    ->columns(3),

                Section::make('Rincian Item')
                    ->schema([
                        RepeatableEntry::make('items')
                            ->label('')
                            ->schema([
                                TextEntry::make('product_name')
                                    ->label('Produk'),
                                TextEntry::make('unit_price')
                                    ->label('Harga Satuan')
                                    ->formatStateUsing(fn ($state): string => Rupiah::format($state)),
                                TextEntry::make('quantity')
                                    ->label('Qty'),
                                TextEntry::make('subtotal')
                                    ->label('Subtotal')
                                    ->formatStateUsing(fn ($state): string => Rupiah::format($state))
                                    ->weight('bold'),
                            ])
                            ->columns(4),
                    ]),

                Section::make('Ringkasan Pembayaran')
                    ->schema([
                        TextEntry::make('subtotal')
                            ->label('Subtotal')
                            ->formatStateUsing(fn ($state): string => Rupiah::format($state)),
                        TextEntry::make('discount')
                            ->label('Diskon')
                            ->formatStateUsing(fn ($state): string => Rupiah::format($state)),
                        TextEntry::make('tax')
                            ->label('Pajak (PPN)')
                            ->formatStateUsing(fn ($state): string => Rupiah::format($state)),
                        TextEntry::make('total')
                            ->label('Total Akhir')
                            ->formatStateUsing(fn ($state): string => Rupiah::format($state))
                            ->weight('bold'),
                        TextEntry::make('paid_amount')
                            ->label('Dibayar')
                            ->formatStateUsing(fn ($state): string => Rupiah::format($state)),
                        TextEntry::make('change_amount')
                            ->label('Kembalian')
                            ->formatStateUsing(fn ($state): string => Rupiah::format($state)),
                        TextEntry::make('notes')
                            ->label('Catatan')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(3),
            ]);
    }
}
