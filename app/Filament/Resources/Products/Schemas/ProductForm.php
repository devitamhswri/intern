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
                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('price')->numeric()->required(),
                TextInput::make('stock')->numeric()->required()->default(0),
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
