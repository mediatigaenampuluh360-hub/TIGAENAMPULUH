<?php

namespace App\Filament\Resources;

use App\Filament\Forms\Components\NewsEditor;
use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationLabel = 'Berita';

    protected static ?string $modelLabel = 'Berita';

    protected static ?string $pluralModelLabel = 'Berita';

    protected static ?int $navigationSort = 11;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Detail Berita')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Title')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                                Forms\Components\TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->dehydrateStateUsing(fn (?string $state, Forms\Get $get) => Str::slug($state ?: (string) $get('title')))
                                    ->unique(Post::class, 'slug', ignoreRecord: true),
                                NewsEditor::make('content')
                                    ->label('Content')
                                    ->required()
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Section::make('Video Berita')
                            ->description('Unggah video langsung ke dalam berita (MP4/WebM/MOV) atau masukkan tautan video YouTube.')
                            ->icon('heroicon-o-video-camera')
                            ->schema([
                                Forms\Components\FileUpload::make('video_file')
                                    ->label('Upload File Video (MP4 / WebM / MOV)')
                                    ->disk('public')
                                    ->directory('news-videos')
                                    ->visibility('public')
                                    ->rules(['extensions:mp4,mov,avi,mkv,webm,ogg'])
                                    ->extraInputAttributes(['accept' => 'video/*'])
                                    ->maxSize(1048576)
                                    ->helperText('Seret & jatuhkan file video di sini (maks. 1GB). Video akan otomatis tampil di halaman baca berita.')
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('video_url')
                                    ->label('Atau Tautan Video YouTube / MP4 (Opsional)')
                                    ->url()
                                    ->placeholder('Contoh: https://www.youtube.com/watch?v=xxxxxxxxxxx atau link .mp4')
                                    ->helperText('Jika tidak mengunggah file video, tempelkan tautan YouTube / Shorts / file .mp4 di sini.'),
                                Forms\Components\TextInput::make('video_caption')
                                    ->label('Keterangan Video')
                                    ->placeholder('Contoh: Liputan Video Redaksi TIGAENAMPULUH.ONLINE')
                                    ->maxLength(255),
                            ])
                            ->columns(2)
                            ->collapsible(),
                    ])
                    ->columnSpan(8),

                Forms\Components\Section::make('Meta & Status')
                    ->schema([
                        Forms\Components\Select::make('category_id')
                            ->label('Kategori / Daerah Berita')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('access_level')
                            ->label('Akses Berita (Premium)')
                            ->options([
                                'free' => 'Free',
                                'premium' => 'Premium (Pelanggan)',
                            ])
                            ->default('free')
                            ->required()
                            ->helperText('Tentukan tingkatan paket langganan yang dapat membaca artikel ini.'),
                        Forms\Components\TextInput::make('author_name')
                            ->label('Penulis (Author)')
                            ->default(fn () => auth()->user()->name ?? 'Redaksi TIGAENAMPULUH')
                            ->required()
                            ->maxLength(255)
                            ->helperText('Nama yang ditulis di sini akan tampil di halaman berita sebagai: Penulis: [Nama Anda]'),
                        Forms\Components\FileUpload::make('image')
                            ->label('Thumbnail Berita (Gambar Utama)')
                            ->disk('public')
                            ->image()
                            ->directory('news-images')
                            ->visibility('public'),
                        Forms\Components\TextInput::make('image_caption')
                            ->label('Keterangan Gambar')
                            ->placeholder('Contoh: Foto Dok. Redaksi TIGAENAMPULUH / Nama Fotografer')
                            ->maxLength(255)
                            ->helperText('Teks ini akan tampil dengan ukuran kecil di bawah foto pada halaman artikel'),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'published' => 'Published (Terbit)',
                                'draft' => 'Draft',
                            ])
                            ->default('published')
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn ($state, Forms\Set $set) => $state === 'published' ? $set('published_at', now()) : null),
                        Forms\Components\DateTimePicker::make('published_at')
                            ->label('Tanggal Publikasi')
                            ->default(now()),
                        Forms\Components\TextInput::make('broadcast_time')
                            ->label('Jam Tayang / Rundown')
                            ->placeholder('Contoh: 06:00 - 07:00 WIT')
                            ->helperText('Opsional: isi jika berita masuk daftar rundown.'),
                        Forms\Components\Hidden::make('user_id')
                            ->default(fn () => auth()->id()),
                        Forms\Components\Hidden::make('views_count')
                            ->default(0),
                    ])
                    ->columnSpan(4),
            ])
            ->columns(12);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('display_author')
                    ->label('Penulis')
                    ->searchable(query: function ($query, string $search) {
                        $query->where('author_name', 'like', "%{$search}%");
                    }),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Berita')
                    ->searchable()
                    ->limit(50),
                Tables\Columns\ImageColumn::make('image')
                    ->label('Thumbnail')
                    ->circular(),
                Tables\Columns\IconColumn::make('has_video')
                    ->label('Video')
                    ->state(fn (Post $record): bool => filled($record->video_file) || filled($record->video_url))
                    ->boolean()
                    ->trueIcon('heroicon-o-video-camera')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('danger')
                    ->falseColor('gray'),
                Tables\Columns\TextColumn::make('access_level')
                    ->label('Akses')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => $state === 'premium' ? 'Premium' : 'Free')
                    ->color(fn (?string $state): string => $state === 'premium' ? 'warning' : 'gray'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Terbit')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('views_count')
                    ->label('Pembaca')
                    ->formatStateUsing(fn ($state) => number_format((int) $state))
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
