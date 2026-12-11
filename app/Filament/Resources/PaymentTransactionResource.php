<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentTransactionResource\Pages;
use App\Models\PaymentTransaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PaymentTransactionResource extends Resource
{
    protected static ?string $model = PaymentTransaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Transaksi Pembayaran';

    protected static ?string $modelLabel = 'Transaksi Pembayaran';

    protected static ?string $pluralModelLabel = 'Transaksi Pembayaran';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('invoice_number')
                ->label('No. Invoice')
                ->default(fn () => 'INV-360-' . now()->format('Ymd') . '-' . rand(100, 999))
                ->required()
                ->unique(ignoreRecord: true),
            Forms\Components\Select::make('subscriber_id')
                ->label('Pelanggan')
                ->relationship('subscriber', 'name')
                ->searchable()
                ->preload(),
            Forms\Components\Select::make('subscription_plan_id')
                ->label('Paket Langganan')
                ->relationship('plan', 'name'),
            Forms\Components\Select::make('payment_method_id')
                ->label('Metode Pembayaran')
                ->relationship('paymentMethod', 'name'),
            Forms\Components\TextInput::make('amount')
                ->label('Nominal (Rp)')
                ->numeric()
                ->prefix('Rp')
                ->required(),
            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'pending' => 'Menunggu',
                    'paid' => 'Lunas',
                    'failed' => 'Gagal',
                    'cancelled' => 'Dibatalkan',
                ])
                ->default('pending')
                ->required(),
            Forms\Components\DateTimePicker::make('paid_at')->label('Tanggal Bayar'),
            Forms\Components\Textarea::make('notes')->label('Catatan')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')->label('Invoice')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('subscriber.name')->label('Pelanggan')->searchable(),
                Tables\Columns\TextColumn::make('plan.name')->label('Paket'),
                Tables\Columns\TextColumn::make('paymentMethod.name')->label('Metode'),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Nominal')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format((int) $state, 0, ',', '.'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'failed', 'cancelled' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('paid_at')->label('Dibayar')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePaymentTransactions::route('/'),
        ];
    }
}
