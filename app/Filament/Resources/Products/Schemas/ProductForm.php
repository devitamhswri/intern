<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->validationMessages([
                        'required' => 'Nama produk wajib diisi.',
                        'max' => 'Nama produk maksimal 255 karakter.',
                    ]),
                TextInput::make('sku')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->validationMessages([
                        'required' => 'SKU wajib diisi.',
                        'unique' => 'SKU ini sudah digunakan produk lain, gunakan SKU yang berbeda.',
                    ]),
                TextInput::make('price')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->validationMessages([
                        'required' => 'Harga wajib diisi.',
                        'numeric' => 'Harga harus berupa angka.',
                        'min' => 'Harga minimal Rp 1, tidak boleh 0 atau minus.',
                    ]),
                TextInput::make('stock')
                    ->numeric()
                    ->required()
                    ->default(0)
                    ->minValue(0)
                    ->validationMessages([
                        'min' => 'Stok tidak boleh minus.',
                    ]),
                Textarea::make('description'),
                Toggle::make('is_active')->default(true),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->label('Category'),
                KeyValue::make('metadata')
                    ->label('Spesifikasi Tambahan')
                    ->keyLabel('Nama')
                    ->valueLabel('Nilai'),
            ]);
    }
}
