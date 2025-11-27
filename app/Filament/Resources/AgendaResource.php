<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AgendaResource\Pages;
use App\Models\Agenda;
use Filament\Forms\Form;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AgendaResource extends Resource
{
    protected static ?string $model = Agenda::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            // FINAL CODE → hanya tampil untuk Admin
            Select::make('user_id')
                ->relationship('user', 'name')
                ->label('Pembuat Agenda')
                ->visible(fn () => auth()->user()->role === 'admin')
                ->searchable()
                ->preload(),

            TextInput::make('nama_kegiatan')
                ->label('Nama Kegiatan')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            DatePicker::make('tanggal')
                ->label('Tanggal')
                ->required(),

            Select::make('status')
                ->label('Status')
                ->options([
                    'dijadwalkan' => 'Dijadwalkan',
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                ])
                ->default('dijadwalkan')
                ->required(),

            RichEditor::make('keterangan')
                ->label('Keterangan')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_kegiatan')
                    ->label('Nama Kegiatan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Pembuat')
                    ->sortable(),

                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'primary' => 'dijadwalkan',
                        'success' => 'selesai',
                        'danger' => 'dibatalkan',
                    ]),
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

    // Hak akses Pimpinan
    public static function canCreate(): bool
    {
        return auth()->user()->role !== 'pimpinan';
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->role !== 'pimpinan';
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()->role !== 'pimpinan';
    }

    // Pegawai hanya lihat data sendiri
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user()->role === 'pegawai') {
            return $query->where('user_id', auth()->id());
        }

        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAgendas::route('/'),
            'create' => Pages\CreateAgenda::route('/create'),
            'edit' => Pages\EditAgenda::route('/{record}/edit'),
        ];
    }
}
