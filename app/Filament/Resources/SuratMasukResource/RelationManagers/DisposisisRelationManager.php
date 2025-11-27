<?php

namespace App\Filament\Resources\SuratMasukResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

use Filament\Resources\RelationManagers\RelationManager;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;

use Illuminate\Database\Eloquent\Builder;

class DisposisisRelationManager extends RelationManager
{
    protected static string $relationship = 'disposisis';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('user_id_pengirim')
                    ->label('Pengirim')
                    ->relationship('pengirim', 'name')
                    ->default(auth()->id())
                    ->required()
                    ->disabled()
                    ->hidden(fn () => auth()->user()->role !== 'admin'),

                TextInput::make('tujuan')
                    ->label('Tujuan Disposisi')
                    ->required()
                    ->maxLength(255),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'diajukan' => 'Diajukan',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                    ])
                    ->default('diajukan')
                    ->required(),

                Textarea::make('isi_disposisi')
                    ->label('Isi Disposisi')
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('catatan')
                    ->label('Catatan Tambahan')
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('tujuan')
            ->columns([
                TextColumn::make('pengirim.name')
                    ->label('Dari')
                    ->searchable(),

                TextColumn::make('tujuan')
                    ->label('Kepada')
                    ->searchable(),

                TextColumn::make('isi_disposisi')
                    ->label('Isi')
                    ->limit(50),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'diajukan',
                        'primary' => 'diproses',
                        'success' => 'selesai',
                    ]),
            ])

            // ✅ Tombol "Tambah Disposisi" hanya admin & pimpinan
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Disposisi Baru')
                    ->visible(fn () => auth()->user()->role === 'admin' || auth()->user()->role === 'pimpinan'),
            ])

            // ✅ Aksi Edit & Delete hanya admin
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn () => auth()->user()->role === 'admin'),

                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => auth()->user()->role === 'admin'),
            ])

            // ✅ Bulk Delete juga hanya admin
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()->role === 'admin'),
                ]),
            ]);
    }
}
