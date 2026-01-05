<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Product Name')
                ->required()
                ->maxLength(255),

            Textarea::make('description')
                ->label('Description')
                ->columnSpanFull(),

            TextInput::make('price')
                ->numeric()
                ->required(),

            Select::make('category_id')
                ->relationship('category', 'name')
                ->required(),
        ]);
    }
}
