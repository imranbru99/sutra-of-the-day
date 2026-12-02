<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SuttaCardResource\Pages;
use App\Models\SuttaCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SuttaCardResource extends Resource
{
    protected static ?string $model = SuttaCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Sutras';

    protected static ?string $modelLabel = 'Sutra of the Day';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('sutta_name')->label('Text')->required()->maxLength(180),
                Forms\Components\TextInput::make('collection')->label('Collection')->required()->maxLength(180),
                Forms\Components\DatePicker::make('shown_on')->label('Shown'),
                Forms\Components\TextInput::make('aloud_line')->label('Line to read')->required()->maxLength(180),
                Forms\Components\Select::make('tradition')->label('Tradition')->options(['theravada' => 'Theravada', 'mahayana' => 'Mahayana'])->required(),
                Forms\Components\Toggle::make('read_aloud')->label('Read aloud'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sutta_name')->label('Text')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('collection')->label('Collection')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('shown_on')->label('Shown')->date()->sortable(),
                Tables\Columns\TextColumn::make('aloud_line')->label('Line to read')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tradition')->label('Tradition')->badge()->searchable(),
                Tables\Columns\IconColumn::make('read_aloud')->label('Read aloud')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
