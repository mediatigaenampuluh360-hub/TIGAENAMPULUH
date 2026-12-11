<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactSettingResource\Pages;
use App\Models\ContactSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactSettingResource extends Resource
{
    protected static ?string $model = ContactSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-phone';

    protected static ?string $navigationLabel = 'Pengaturan Kontak';

    protected static ?string $modelLabel = 'Pengaturan Kontak';

    protected static ?string $pluralModelLabel = 'Pengaturan Kontak';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('office_name')->label('Nama Redaksi / Kantor')->required(),
            Forms\Components\TextInput::make('email')->label('Email Redaksi')->email(),
            Forms\Components\TextInput::make('phone')->label('Telepon'),
            Forms\Components\TextInput::make('whatsapp')->label('WhatsApp Redaksi'),
            Forms\Components\Textarea::make('address')->label('Alamat')->columnSpanFull(),
            Forms\Components\TextInput::make('instagram')->label('Instagram URL'),
            Forms\Components\TextInput::make('tiktok')->label('TikTok URL'),
            Forms\Components\TextInput::make('twitter')->label('X / Twitter URL'),
            Forms\Components\TextInput::make('youtube')->label('YouTube URL'),
            Forms\Components\TextInput::make('facebook')->label('Facebook URL'),
            Forms\Components\Textarea::make('about_text')->label('Tentang Redaksi')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('office_name')->label('Nama Redaksi')->searchable(),
                Tables\Columns\TextColumn::make('email')->label('Email'),
                Tables\Columns\TextColumn::make('whatsapp')->label('WhatsApp'),
                Tables\Columns\TextColumn::make('updated_at')->label('Diperbarui')->dateTime(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageContactSettings::route('/'),
        ];
    }
}
