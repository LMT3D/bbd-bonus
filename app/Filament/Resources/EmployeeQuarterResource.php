<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EmployeeQuarterResource\Pages;
use App\Models\EmployeeQuarter;
use App\Models\User;
use App\Models\CompanyQuarter;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EmployeeQuarterResource extends Resource
{
    protected static ?string $model = EmployeeQuarter::class;
    
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    
    protected static ?string $navigationGroup = 'Employee Management';
    
    protected static ?string $navigationLabel = 'Employee Performance';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('Employee')
                    ->options(User::where('role', 'employee')->pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                Forms\Components\Select::make('company_quarter_id')
                    ->label('Quarter')
                    ->options(CompanyQuarter::all()->mapWithKeys(function ($quarter) {
                        return [$quarter->id => $quarter->name];
                    }))
                    ->required(),
                Forms\Components\TextInput::make('personal_score')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(5)
                    ->step(0.1)
                    ->required(),
                Forms\Components\TextInput::make('leadership_bonus')
                    ->numeric()
                    ->prefix('£')
                    ->default(0),
                Forms\Components\TextInput::make('sales_commission')
                    ->numeric()
                    ->prefix('£')
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Employee')
                    ->searchable(),
                Tables\Columns\TextColumn::make('companyQuarter.name')
                    ->label('Quarter')
                    ->sortable(),
                Tables\Columns\TextColumn::make('personal_score')
                    ->numeric(1),
                Tables\Columns\TextColumn::make('bonus_multiplier')
                    ->numeric(1),
                Tables\Columns\TextColumn::make('bonus_percentage')
                    ->suffix('%')
                    ->numeric(2),
                Tables\Columns\TextColumn::make('quarterly_bonus')
                    ->money('GBP'),
                Tables\Columns\TextColumn::make('leadership_bonus')
                    ->money('GBP')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('sales_commission')
                    ->money('GBP')
                    ->toggleable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('calculate')
                    ->label('Calculate Bonus')
                    ->icon('heroicon-o-calculator')
                    ->action(fn (EmployeeQuarter $record) => $record->calculateBonus())
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListEmployeeQuarters::route('/'),
            'create' => Pages\CreateEmployeeQuarter::route('/create'),
            'edit' => Pages\EditEmployeeQuarter::route('/{record}/edit'),
        ];
    }
}