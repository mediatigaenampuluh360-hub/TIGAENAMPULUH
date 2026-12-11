<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VisitResource\Pages;
use App\Models\Visit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VisitResource extends Resource
{
    protected static ?string $model = Visit::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar-square';

    protected static ?string $navigationLabel = 'Visit';

    protected static ?string $modelLabel = 'Kunjungan';

    protected static ?string $pluralModelLabel = 'Statistik Kunjungan (Visit)';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('path')->label('Path URL')->required(),
            Forms\Components\TextInput::make('page_title')->label('Judul Halaman'),
            Forms\Components\TextInput::make('ip_address')->label('Alamat IP'),
            Forms\Components\DateTimePicker::make('visited_at')->label('Waktu Kunjungan')->default(now()),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('path')->label('Halaman')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('page_title')->label('Judul / Kanal')->searchable()->limit(40),
                Tables\Columns\TextColumn::make('ip_address')->label('IP Pengunjung'),
                Tables\Columns\TextColumn::make('visited_at')->label('Waktu')->dateTime()->sortable(),
            ])
            ->defaultSort('visited_at', 'desc')
            ->poll('3s')
            ->actions([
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
            'index' => Pages\ManageVisits::route('/'),
        ];
    }
}
