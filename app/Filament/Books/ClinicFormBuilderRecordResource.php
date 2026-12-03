<?php

namespace App\Filament\Books;

use App\Filament\Books\ClinicFormBuilderRecordResource\Pages;
use App\Models\ClinicFormBuilderRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClinicFormBuilderRecordResource extends Resource
{
    protected static ?string $model = ClinicFormBuilderRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Clinic Form Builder';

    protected static ?string $modelLabel = 'Clinic Form Builder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('chart_no')->label('Chart')->required()->maxLength(180),
                Forms\Components\TextInput::make('clinician_name')->label('Clinician')->required()->maxLength(180),
                Forms\Components\TextInput::make('fee_amount')->label('Fee')->numeric(),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\TextInput::make('money_amount')->label('Amount')->numeric(),
                Forms\Components\TextInput::make('external_ref')->label('External reference')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('chart_no')->label('Chart')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('clinician_name')->label('Clinician')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fee_amount')->label('Fee')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('money_amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('external_ref')->label('External reference')->searchable()->sortable(),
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
