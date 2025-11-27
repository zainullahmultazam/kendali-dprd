<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DisposisiResource\Pages;
use App\Models\Disposisi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class DisposisiResource extends Resource
{
    protected static ?string $model = Disposisi::class;

    // ✅ Label Menu & Icon
    protected static ?string $modelLabel = 'Disposisi';
    protected static ?string $pluralModelLabel = 'Data Disposisi';
    protected static ?string $navigationIcon = 'heroicon-o-pencil-square';

    // ✅ Hanya Admin dan Pimpinan yang bisa lihat menu ini
    public static function canAccess(): bool
    {
        return auth()->user()->role === 'admin' || auth()->user()->role === 'pimpinan';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('surat_masuk_id')
                    ->relationship('suratMasuk', 'nomor_surat')
                    ->label('Surat')
                    ->required(),

                Forms\Components\Select::make('user_id_pengirim')
                    ->relationship('pengirim', 'name')
                    ->label('Pengirim Disposisi')
                    ->default(auth()->id())
                    ->required()
                    ->disabled(fn () => auth()->user()->role !== 'admin')
                    ->hidden(fn () => auth()->user()->role !== 'admin'),

                Forms\Components\TextInput::make('tujuan')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('isi_disposisi')
                    ->label('Isi Disposisi')
                    ->required()
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('catatan')
                    ->columnSpanFull(),

                Forms\Components\Select::make('status')
                    ->options([
                        'diajukan' => 'Diajukan',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                    ])
                    ->default('diajukan')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('suratMasuk.nomor_surat')
                    ->label('Nomor Surat')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('pengirim.name')
                    ->label('Pengirim'),

                Tables\Columns\TextColumn::make('tujuan')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'primary' => 'diajukan',
                        'warning' => 'diproses',
                        'success' => 'selesai',
                    ])
                    ->label('Status'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Dibuat'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDisposisis::route('/'),
            'create' => Pages\CreateDisposisi::route('/create'),
            'edit' => Pages\EditDisposisi::route('/{record}/edit'),
        ];
    }
}
