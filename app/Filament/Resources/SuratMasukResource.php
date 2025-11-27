<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SuratMasukResource\Pages;
use App\Filament\Resources\SuratMasukResource\RelationManagers\DisposisisRelationManager;
use App\Models\SuratMasuk;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Actions\Action;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SuratMasukResource extends Resource
{
    protected static ?string $model = SuratMasuk::class;

    protected static ?string $modelLabel = 'Surat Masuk';
    protected static ?string $pluralModelLabel = 'Surat Masuk';
    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';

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
        return auth()->user()->role !== 'pimpinan';
    }

    public static function canDelete(Model $record): bool
    {
        $user = auth()->user();

        if ($user->role === 'pimpinan') return false;
        if ($user->role === 'pegawai') return $record->user_id === $user->id;

        return true;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Section::make('Informasi Surat')
                ->schema([
                    TextInput::make('nomor_surat')->required()->maxLength(255),
                    TextInput::make('perihal')->required()->maxLength(255)->columnSpanFull(),
                    TextInput::make('pengirim')->required()->maxLength(255),

                    Select::make('status')
                        ->options([
                            'diterima' => 'Diterima',
                            'didisposisi' => 'Didisposisi',
                            'diarsip' => 'Diarsip',
                        ])
                        ->required()
                        ->default('diterima'),

                    DatePicker::make('tanggal_surat')->required(),
                    DatePicker::make('tanggal_diterima')->required()->default(now()),
                ])->columns(2),

            Section::make('Lampiran & Catatan')
                ->schema([
                    FileUpload::make('file_scan')
                        ->label('Scan Surat (PDF/Gambar)')
                        ->directory('scan-surat-masuk')
                        ->disk('public')
                        ->acceptedFileTypes(['application/pdf', 'image/*'])
                        ->preserveFilenames(),

                    Textarea::make('catatan')->columnSpanFull(),

                    /**
                     * FINAL BARU (sesuai permintaan)
                     * - Tidak disabled
                     * - Tidak default
                     * - Tidak required
                     * - Hanya ADMIN yang melihat
                     * - Pegawai tidak melihat sama sekali
                     */
                    Select::make('user_id')
                        ->relationship('user', 'name')
                        ->label('Diinput Oleh')
                        ->visible(fn () => auth()->user()->role === 'admin')
                        ->searchable()
                        ->preload(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor_surat')->searchable(),
                TextColumn::make('perihal')->searchable()->limit(40),
                TextColumn::make('pengirim')->searchable(),
                TextColumn::make('tanggal_diterima')->date()->sortable(),

                BadgeColumn::make('status')
                    ->colors([
                        'primary' => 'diterima',
                        'warning' => 'didisposisi',
                        'success' => 'diarsip',
                    ]),

                TextColumn::make('user.name')->label('Penginput'),
            ])
            ->actions([
                Action::make('Download Scan')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('gray')
                    ->url(fn (SuratMasuk $record): string => url('storage/' . $record->file_scan))
                    ->openUrlInNewTab()
                    ->hidden(fn (SuratMasuk $record): bool => !$record->file_scan),

                Tables\Actions\EditAction::make()
                    ->hidden(fn (Model $record) =>
                        auth()->user()->role === 'pegawai' && $record->user_id !== auth()->id()
                    ),

                Tables\Actions\DeleteAction::make()
                    ->hidden(fn (Model $record) =>
                        auth()->user()->role === 'pegawai' && $record->user_id !== auth()->id()
                    ),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            DisposisisRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSuratMasuks::route('/'),
            'create' => Pages\CreateSuratMasuk::route('/create'),
            'edit' => Pages\EditSuratMasuk::route('/{record}/edit'),
        ];
    }
}
