<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SatsangNightResource\Pages;
use App\Models\SatsangNight;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SatsangNightResource extends Resource
{
    protected static ?string $model = SatsangNight::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Satsang';

    protected static ?string $modelLabel = 'Hindu Community';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('circle_name')->label('Circle')->required()->maxLength(180),
                Forms\Components\TextInput::make('text_name')->label('Text')->required()->maxLength(180),
                Forms\Components\TextInput::make('host_name')->label('Host')->required()->maxLength(180),
                Forms\Components\DatePicker::make('next_on')->label('Next'),
                Forms\Components\TextInput::make('seats')->label('Seats')->numeric(),
                Forms\Components\Toggle::make('bhajan')->label('Bhajan included'),
                Forms\Components\Textarea::make('topic')->label('Topic')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('circle_name')->label('Circle')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('text_name')->label('Text')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('host_name')->label('Host')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_on')->label('Next')->date()->sortable(),
                Tables\Columns\TextColumn::make('seats')->label('Seats')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('bhajan')->label('Bhajan included')->boolean(),
                Tables\Columns\TextColumn::make('topic')->label('Topic')->limit(40)->toggleable(),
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
