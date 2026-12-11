<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationLabel = 'Ruang Iklan & Banner';

    protected static ?string $modelLabel = 'Iklan / Banner';

    protected static ?string $pluralModelLabel = 'Ruang Iklan & Banner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->label('Judul Iklan / Banner')
                ->required()
                ->maxLength(255),
            Forms\Components\Select::make('position')
                ->label('Posisi Tampil')
                ->options([
                    'sidebar' => 'Sidebar (Kotak Ruang Iklan)',
                    'homepage' => 'Beranda Utama',
                    'header' => 'Header Atas',
                ])
                ->default('sidebar')
                ->required(),
            Forms\Components\TextInput::make('badge_label')
                ->label('Label Badge')
                ->default('Advertorial')
                ->placeholder('Contoh: Advertorial / Promo / Sponsor'),
            Forms\Components\TextInput::make('button_text')
                ->label('Teks Tombol')
                ->default('Info Pemasangan Iklan')
                ->placeholder('Contoh: Info Pemasangan Iklan / Hubungi Kami'),
            Forms\Components\Textarea::make('description')
                ->label('Deskripsi Singkat Iklan')
                ->rows(2)
                ->placeholder('Contoh: Slot iklan strategis TIGAENAMPULUH.ONLINE — jangkau pembaca dari Sabang sampai Merauke.')
                ->columnSpanFull(),
            Forms\Components\FileUpload::make('image')
                ->label('Upload Gambar Iklan / Banner')
                ->disk('public')
                ->image()
                ->directory('banners')
                ->visibility('public')
                ->helperText('Unggah gambar iklan (JPG/PNG/WebP). Jika diisi, gambar akan langsung tampil di Kotak Ruang Iklan.'),
            Forms\Components\FileUpload::make('video_file')
                ->label('Atau Upload Video Iklan (Opsional)')
                ->disk('public')
                ->directory('banners')
                ->visibility('public')
                ->rules(['extensions:mp4,mov,webm,ogg'])
                ->extraInputAttributes(['accept' => 'video/*'])
                ->maxSize(1048576)
                ->helperText('Opsional: unggah video promosi MP4/WebM untuk ditampilkan di Kotak Ruang Iklan.'),
            Forms\Components\TextInput::make('link_url')
                ->label('URL Tujuan')
                ->default('/keredaksian')
                ->placeholder('Contoh: /keredaksian atau https://wa.me/6281214870716')
                ->columnSpanFull(),
            Forms\Components\DateTimePicker::make('starts_at')->label('Mulai Tayang'),
            Forms\Components\DateTimePicker::make('ends_at')->label('Berakhir'),
            Forms\Components\Toggle::make('is_active')
                ->label('Aktif Ditampilkan')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('Gambar')->disk('public')->square(),
                Tables\Columns\TextColumn::make('title')->label('Judul Iklan')->searchable()->sortable()->limit(40),
                Tables\Columns\TextColumn::make('position')
                    ->label('Posisi')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'sidebar' => 'Sidebar (Ruang Iklan)',
                        'homepage' => 'Beranda',
                        'header' => 'Header',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('badge_label')->label('Badge')->badge()->color('danger'),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
                Tables\Columns\TextColumn::make('updated_at')->label('Diperbarui')->dateTime()->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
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
            'index' => Pages\ManageBanners::route('/'),
        ];
    }
}
