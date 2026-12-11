<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EditorialProfileResource\Pages;
use App\Models\EditorialProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EditorialProfileResource extends Resource
{
    protected static ?string $model = EditorialProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Portal Keredaksian';

    protected static ?string $modelLabel = 'Portal Keredaksian';

    protected static ?string $pluralModelLabel = 'Portal Keredaksian';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Header Banner Keredaksian')
                ->schema([
                    Forms\Components\TextInput::make('badge_label')->label('Label Badge')->required(),
                    Forms\Components\TextInput::make('hero_title')->label('Judul Utama Halaman')->required(),
                    Forms\Components\TextInput::make('hero_subtitle')->label('Subjudul Banner')->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Profil Media (Siapa Kami)')
                ->schema([
                    Forms\Components\TextInput::make('about_title')->label('Judul Profil')->required(),
                    Forms\Components\Textarea::make('about_content')->label('Isi Profil Media')->rows(5)->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Komitmen Redaksi (Visi & Misi)')
                ->schema([
                    Forms\Components\Textarea::make('vision')->label('Visi Kami')->rows(3),
                    Forms\Components\Textarea::make('mission')
                        ->label('Misi Kami (1 poin per baris)')
                        ->rows(4)
                        ->helperText('Tulis setiap poin misi pada baris baru agar tampil sebagai daftar bullet otomatis.'),
                ])->columns(2),

            Forms\Components\Section::make('Susunan Redaksi & Sekretariat')
                ->description('Ubah nama Pemimpin Redaksi, Tim Redaksi, Alamat, Email, dan daftar anggota redaksi di sini.')
                ->schema([
                    Forms\Components\TextInput::make('editorial_heading')->label('Judul Susunan Redaksi')->required()->columnSpanFull(),
                    Forms\Components\TextInput::make('chief_editor_label')->label('Label Jabatan Utama')->default('PEMIMPIN REDAKSI'),
                    Forms\Components\TextInput::make('chief_editor_name')->label('Nama Pemimpin Redaksi')->required(),
                    Forms\Components\FileUpload::make('chief_editor_photo')
                        ->label('Foto Pemimpin Redaksi (maks. 500MB)')
                        ->disk('public')
                        ->image()
                        ->directory('editorial-photos')
                        ->visibility('public')
                        ->maxSize(512000)
                        ->helperText('Unggah foto Pemimpin Redaksi (JPG/PNG/WebP, maks. 500MB).')
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('team_label')->label('Label Tim Redaksi')->default('TIM REDAKSI & KORESPONDEN'),
                    Forms\Components\TextInput::make('team_title')->label('Judul Tim Redaksi'),
                    Forms\Components\Textarea::make('team_regions')->label('Wilayah Liputan / Koresponden')->rows(2)->columnSpanFull(),
                    Forms\Components\TextInput::make('office_label')->label('Label Sekretariat')->default('SEKRETARIAT REDAKSI'),
                    Forms\Components\TextInput::make('office_email')->label('Email Redaksi')->email(),
                    Forms\Components\TextInput::make('office_phone')->label('Telepon / WhatsApp Redaksi'),
                    Forms\Components\Textarea::make('office_address')->label('Alamat Sekretariat Redaksi')->rows(2)->columnSpanFull(),
                    Forms\Components\Repeater::make('staff_members')
                        ->label('Susunan Redaksi Tambahan (Opsional)')
                        ->schema([
                            Forms\Components\TextInput::make('role')->label('Jabatan')->required()->placeholder('Contoh: Redaktur Pelaksana'),
                            Forms\Components\TextInput::make('name')->label('Nama Lengkap')->required()->placeholder('Contoh: Nama Pengurus'),
                            Forms\Components\TextInput::make('region')->label('Wilayah / Divisi')->placeholder('Contoh: Nasional / Karawang'),
                            Forms\Components\FileUpload::make('photo')
                                ->label('Foto Redaksi (maks. 500MB)')
                                ->disk('public')
                                ->image()
                                ->directory('editorial-photos')
                                ->visibility('public')
                                ->maxSize(512000)
                                ->helperText('Unggah foto anggota redaksi (JPG/PNG/WebP, maks. 500MB).')
                                ->columnSpanFull(),
                        ])
                        ->columns(3)
                        ->addActionLabel('Tambah Anggota Redaksi')
                        ->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Kepatuhan Jurnalisme (Pedoman Media Siber & Hak Jawab)')
                ->schema([
                    Forms\Components\TextInput::make('guideline_title')->label('Judul Pedoman')->required(),
                    Forms\Components\Textarea::make('guideline_content')->label('Isi Pedoman & Hak Jawab')->rows(6)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('hero_title')->label('Judul Halaman')->searchable(),
                Tables\Columns\TextColumn::make('chief_editor_name')->label('Pemimpin Redaksi')->searchable(),
                Tables\Columns\TextColumn::make('staff_count')
                    ->label('Anggota Redaksi')
                    ->state(fn (EditorialProfile $record): string => (is_array($record->staff_members) ? count($record->staff_members) : 0) . ' Orang')
                    ->badge()
                    ->color('danger'),
                Tables\Columns\TextColumn::make('office_email')->label('Email Redaksi'),
                Tables\Columns\TextColumn::make('updated_at')->label('Terakhir Diubah')->dateTime()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Ubah Data Redaksi'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageEditorialProfiles::route('/'),
        ];
    }
}
