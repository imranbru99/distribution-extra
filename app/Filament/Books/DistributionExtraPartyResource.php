<?php

namespace App\Filament\Books;

use App\Filament\Books\DistributionExtraPartyResource\Pages;
use App\Models\DistributionExtraParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DistributionExtraPartyResource extends Resource
{
    protected static ?string $model = DistributionExtraParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Distribution Extra';

    protected static ?string $modelLabel = 'Accounts · Distribution Extra';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('account_name')->label('Account')->required()->maxLength(180),
                Forms\Components\TextInput::make('phone_no')->label('Phone')->required()->maxLength(180),
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\Toggle::make('credit_ok')->label('Credit ok'),
                Forms\Components\TextInput::make('external_ref')->label('External reference')->required()->maxLength(180),
                Forms\Components\DatePicker::make('renewal_on')->label('Renewal'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account_name')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('phone_no')->label('Phone')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('credit_ok')->label('Credit ok')->boolean(),
                Tables\Columns\TextColumn::make('external_ref')->label('External reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('renewal_on')->label('Renewal')->date()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
