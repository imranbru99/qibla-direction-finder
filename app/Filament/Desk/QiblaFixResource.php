<?php

namespace App\Filament\Desk;

use App\Filament\Desk\QiblaFixResource\Pages;
use App\Models\QiblaFix;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QiblaFixResource extends Resource
{
    protected static ?string $model = QiblaFix::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationLabel = 'Qibla';

    protected static ?string $modelLabel = 'Qibla Direction Finder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('place_name')->label('Place')->required()->maxLength(180),
                Forms\Components\TextInput::make('bearing')->label('Bearing')->required()->maxLength(180),
                Forms\Components\DatePicker::make('fixed_on')->label('Checked'),
                Forms\Components\Select::make('method_name')->label('Method')->options(['great_circle' => 'Great Circle', 'mosque_mark' => 'Mosque Mark', 'known_qibla' => 'Known Qibla'])->required(),
                Forms\Components\Toggle::make('confirmed')->label('Confirmed in the room'),
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('How you checked')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('place_name')->label('Place')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('bearing')->label('Bearing')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fixed_on')->label('Checked')->date()->sortable(),
                Tables\Columns\TextColumn::make('method_name')->label('Method')->badge()->searchable(),
                Tables\Columns\IconColumn::make('confirmed')->label('Confirmed in the room')->boolean(),
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('How you checked')->limit(40)->toggleable(),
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
