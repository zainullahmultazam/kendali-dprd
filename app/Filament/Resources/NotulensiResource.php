<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NotulensiResource\Pages;
use App\Models\Notulensi;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

// Form Components
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

// Table Components
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Filament\Tables;

// Permission Dependencies
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class NotulensiResource extends Resource
{
    protected static ?string $model = Notulensi::class;

    protected static ?string $modelLabel = 'Notulensi Rapat';
    protected static ?string $pluralModelLabel = 'Notulensi Rapat';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('judul_rapat')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                DatePicker::make('tanggal_rapat')
                    ->required(),

                TextInput::make('lokasi_rapat')
                    ->maxLength(255),

                RichEditor::make('isi_notulensi')
                    ->required()
                    ->columnSpanFull(),

                FileUpload::make('file_lampiran')
                    ->label('Lampiran (Foto/Dokumen)')
                    ->directory('notulensi-lampiran')
                    ->disk('public')
                    ->preserveFilenames(),

                // ===== PERUBAHAN DI SINI =====
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->label('Notulis')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => auth()->user()->role === 'admin'),
                // Pegawai tidak melihat ini — user_id otomatis terisi oleh Model
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul_rapat')
                    ->searchable()
                    ->limit(50),

                TextColumn::make('user.name')
                    ->label('Notulis')
                    ->sortable(),

                TextColumn::make('tanggal_rapat')
                    ->date()
                    ->sortable(),
            ])
            ->actions([
                Action::make('Download Lampiran')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('gray')
                    ->url(fn (Notulensi $record): string => url('storage/' . $record->file_lampiran))
                    ->openUrlInNewTab()
                    ->hidden(fn (Notulensi $record): bool => !$record->file_lampiran),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    // ================== HAK AKSES ==================

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user()->role === 'pegawai') {
            return $query->where('user_id', auth()->id());
        }

        return $query;
    }

    public static function canCreate(): bool
    {
        return auth()->user()->role !== 'pimpinan';
    }

    public static function canEdit(Model $record): bool
    {
        $user = auth()->user();

        if ($user->role === 'pimpinan') return false;

        if ($user->role === 'pegawai') return $record->user_id === $user->id;

        return true;
    }

    public static function canDelete(Model $record): bool
    {
        $user = auth()->user();

        if ($user->role === 'pimpinan') return false;

        if ($user->role === 'pegawai') return $record->user_id === $user->id;

        return true;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()->role !== 'pimpinan';
    }

    // ================== PAGE ROUTES ==================

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNotulensis::route('/'),
            'create' => Pages\CreateNotulensi::route('/create'),
            'edit' => Pages\EditNotulensi::route('/{record}/edit'),
        ];
    }
}
