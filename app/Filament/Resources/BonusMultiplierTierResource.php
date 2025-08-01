<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BonusMultiplierTierResource\Pages;
use App\Models\BonusMultiplierTier;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BonusMultiplierTierResource extends Resource
{
    protected static ?string $model = BonusMultiplierTier::class;
    
    protected static ?string $navigationIcon = 'heroicon-o-scale';
    
    protected static ?string $navigationGroup = 'Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('profit_level')
                    ->numeric()
                    ->prefix('£')
                    ->required(),
                Forms\Components\TextInput::make('multiplier')
                    ->numeric()
                    ->step(0.1)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('profit_level')
                    ->money('GBP')
                    ->sortable(),
                Tables\Columns\TextColumn::make('multiplier')
                    ->numeric(1)
                    ->sortable(),
            ])
            ->defaultSort('profit_level', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBonusMultiplierTiers::route('/'),
            'create' => Pages\CreateBonusMultiplierTier::route('/create'),
            'edit' => Pages\EditBonusMultiplierTier::route('/{record}/edit'),
        ];
    }
}