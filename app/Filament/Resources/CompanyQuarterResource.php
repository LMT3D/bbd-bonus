<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanyQuarterResource\Pages;
use App\Models\CompanyQuarter;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CompanyQuarterResource extends Resource
{
    protected static ?string $model = CompanyQuarter::class;
    
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    
    protected static ?string $navigationGroup = 'Company Performance';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('year')
                    ->options(function () {
                        $years = [];
                        for ($i = 2020; $i <= date('Y') + 1; $i++) {
                            $years[$i] = $i;
                        }
                        return $years;
                    })
                    ->required(),
                Forms\Components\Select::make('quarter')
                    ->options([
                        'Q1' => 'Q1',
                        'Q2' => 'Q2',
                        'Q3' => 'Q3',
                        'Q4' => 'Q4',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('revenue')
                    ->numeric()
                    ->prefix('£')
                    ->required(),
                Forms\Components\TextInput::make('gross_profit')
                    ->numeric()
                    ->prefix('£')
                    ->required(),
                Forms\Components\Placeholder::make('margin_percentage')
                    ->content(fn ($get) => 
                        $get('revenue') > 0 
                            ? number_format(($get('gross_profit') / $get('revenue')) * 100, 2) . '%'
                            : '0%'
                    ),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('year')
                    ->sortable(),
                Tables\Columns\TextColumn::make('quarter')
                    ->sortable(),
                Tables\Columns\TextColumn::make('revenue')
                    ->money('GBP')
                    ->sortable(),
                Tables\Columns\TextColumn::make('gross_profit')
                    ->money('GBP')
                    ->sortable(),
                Tables\Columns\TextColumn::make('margin_percentage')
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('year', 'desc')
            ->defaultSort('quarter', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanyQuarters::route('/'),
            'create' => Pages\CreateCompanyQuarter::route('/create'),
            'edit' => Pages\EditCompanyQuarter::route('/{record}/edit'),
        ];
    }
}