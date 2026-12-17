<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Produk')
                    ->schema([
                        Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('name')
                            ->label('Nama Produk')
                            ->required()
                            ->maxLength(150),
                        TextInput::make('sku')
                            ->label('Kode SKU')
                            ->required()
                            ->maxLength(50)
                            ->default(fn () => 'PRD-' . strtoupper(substr(uniqid(), -6)))
                            ->unique(ignoreRecord: true),
                        TextInput::make('barcode')
                            ->label('Barcode')
                            ->maxLength(64),
                        Select::make('unit')
                            ->label('Satuan')
                            ->options([
                                'pcs' => 'Pcs',
                                'porsi' => 'Porsi',
                                'gelas' => 'Gelas',
                                'botol' => 'Botol',
                                'bungkus' => 'Bungkus',
                                'dus' => 'Dus',
                                'kg' => 'Kg',
                                'liter' => 'Liter',
                            ])
                            ->default('pcs')
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Produk Aktif')
                            ->default(true)
                            ->inline(false),
                    ])
                    ->columns(2),

                Section::make('Harga & Stok')
                    ->schema([
                        TextInput::make('price')
                            ->label('Harga Jual')
                            ->prefix('Rp')
                            ->numeric()
                            ->minValue(0)
                            ->required(),
                        TextInput::make('cost_price')
                            ->label('Harga Modal')
                            ->prefix('Rp')
                            ->numeric()
                            ->minValue(0)
                            ->default(0),
                        TextInput::make('stock')
                            ->label('Stok Saat Ini')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                        TextInput::make('min_stock')
                            ->label('Batas Stok Minimum')
                            ->numeric()
                            ->minValue(0)
                            ->default(5)
                            ->required(),
                    ])
                    ->columns(2),

                Section::make('Foto Produk')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Gambar')
                            ->image()
                            ->directory('products')
                            ->disk('public')
                            ->imageEditor(),
                    ]),
            ]);
    }
}
