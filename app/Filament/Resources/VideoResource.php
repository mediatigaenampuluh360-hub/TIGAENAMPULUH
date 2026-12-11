<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VideoResource\Pages;
use App\Filament\Resources\VideoResource\RelationManagers;
use App\Models\Video;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VideoResource extends Resource
{
    protected static ?string $model = Video::class;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $navigationIcon = 'heroicon-o-video-camera';

    protected static ?string $navigationLabel = 'Galeri Video';

    protected static ?string $modelLabel = 'Video';

    protected static ?string $pluralModelLabel = 'Galeri Video';

    protected static ?int $navigationSort = 13;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Video')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Video')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('video_file')
                            ->label('Unggah File Video')
                            ->directory('videos')
                            ->rules(['extensions:mp4,mov,avi,mkv,webm,ogg'])
                            ->extraInputAttributes(['accept' => 'video/*'])
                            ->minSize(1)
                            ->maxSize(1048576)
                            ->helperText('Unggah video di sini (Maks. 1GB). Jika gagal karena batas ukuran server, kosongkan ini dan isi nama berkas secara manual di bawah.'),
                        Forms\Components\TextInput::make('manual_video_file')
                            ->label('Atau Nama File Video (Manual)')
                            ->placeholder('Contoh: berita_hari_ini.mp4')
                            ->helperText('Salin berkas video Anda menggunakan File Explorer ke folder: storage/app/public/videos/ lalu ketik nama berkasnya di sini.'),
                        Forms\Components\TextInput::make('duration')
                            ->label('Durasi Video')
                            ->placeholder('Contoh: 05:42')
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('thumbnail')
                            ->label('Thumbnail Gambar')
                            ->image()
                            ->directory('video-thumbnails')
                            ->helperText('Unggah gambar untuk poster/thumbnail video Anda.'),
                        Forms\Components\TextInput::make('views_count')
                            ->label('Jumlah Views')
                            ->required()
                            ->numeric()
                            ->default(0),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('Thumbnail')
                    ->square(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('video_file')
                    ->label('File Video')
                    ->limit(20)
                    ->searchable(),
                Tables\Columns\TextColumn::make('duration')
                    ->label('Durasi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('views_count')
                    ->label('Views')
                    ->formatStateUsing(fn ($state) => number_format((int) $state))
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
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListVideos::route('/'),
            'create' => Pages\CreateVideo::route('/create'),
            'edit' => Pages\EditVideo::route('/{record}/edit'),
        ];
    }
}
