<?php

namespace App\Filament\Resources\EditorialProfileResource\Pages;

use App\Filament\Resources\EditorialProfileResource;
use App\Models\EditorialProfile;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;

class ManageEditorialProfiles extends ManageRecords
{
    protected static string $resource = EditorialProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('tambahNamaRedaksi')
                ->label('Tambah Nama Redaksi')
                ->icon('heroicon-o-user-plus')
                ->color('primary')
                ->modalHeading('Tambah Nama Redaksi')
                ->modalDescription('Nama yang ditambahkan akan langsung tampil pada halaman Portal Keredaksian website (/keredaksian).')
                ->modalSubmitActionLabel('Simpan Nama Redaksi')
                ->form([
                    Forms\Components\TextInput::make('role')
                        ->label('Jabatan')
                        ->required()
                        ->placeholder('Contoh: Redaktur Pelaksana / Wartawan / Koresponden'),
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Lengkap')
                        ->required()
                        ->placeholder('Masukkan nama lengkap anggota redaksi'),
                    Forms\Components\TextInput::make('region')
                        ->label('Wilayah / Divisi (Opsional)')
                        ->placeholder('Contoh: Karawang / Maluku / Nasional'),
                    Forms\Components\FileUpload::make('photo')
                        ->label('Foto Redaksi (maks. 500MB)')
                        ->disk('public')
                        ->image()
                        ->directory('editorial-photos')
                        ->visibility('public')
                        ->maxSize(512000)
                        ->helperText('Unggah foto anggota redaksi (JPG/PNG/WebP, maks. 500MB).'),
                ])
                ->action(function (array $data): void {
                    $profile = EditorialProfile::first();
                    if (!$profile) {
                        $profile = EditorialProfile::create([
                            'badge_label' => 'LAYANAN REDAKSI',
                            'hero_title' => 'Portal Keredaksian & Hak Jawab',
                            'hero_subtitle' => 'TIGAENAMPULUH.ONLINE — Lihat Indonesia dari Semua Sudut - 360°',
                            'about_title' => 'Siapa Kami',
                            'editorial_heading' => 'Keredaksian TIGAENAMPULUH.ONLINE',
                            'chief_editor_label' => 'PEMIMPIN REDAKSI',
                            'chief_editor_name' => $data['name'],
                            'office_email' => 'mediatigaenampuluh360@gmail.com',
                            'staff_members' => [],
                        ]);
                    }

                    $members = is_array($profile->staff_members) ? $profile->staff_members : [];
                    $members[] = [
                        'role' => trim((string) $data['role']),
                        'name' => trim((string) $data['name']),
                        'region' => trim((string) ($data['region'] ?? '')),
                        'photo' => !empty($data['photo']) ? $data['photo'] : null,
                    ];

                    $profile->update(['staff_members' => $members]);

                    Notification::make()
                        ->title('Nama redaksi berhasil ditambahkan!')
                        ->body("{$data['name']} ({$data['role']}) sekarang tampil di Portal Keredaksian website.")
                        ->success()
                        ->send();
                }),

            Actions\CreateAction::make()
                ->label('Buat Profil Keredaksian')
                ->visible(fn (): bool => EditorialProfile::count() === 0),
        ];
    }
}
