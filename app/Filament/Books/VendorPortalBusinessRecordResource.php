<?php

namespace App\Filament\Books;

use App\Filament\Books\VendorPortalBusinessRecordResource\Pages;
use App\Models\VendorPortalBusinessRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VendorPortalBusinessRecordResource extends Resource
{
    protected static ?string $model = VendorPortalBusinessRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Vendor Portal Business';

    protected static ?string $modelLabel = 'Vendor Portal Business';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('job_title')->label('Job title')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('booked_for')->label('Booked for'),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('quantity_count')->label('Quantity')->numeric(),
                Forms\Components\Textarea::make('condition_note')->label('Condition')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('job_title')->label('Job title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('booked_for')->label('Booked for')->date()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('quantity_count')->label('Quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('condition_note')->label('Condition')->limit(40)->toggleable(),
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
