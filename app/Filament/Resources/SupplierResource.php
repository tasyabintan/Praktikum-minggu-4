<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SupplierResource\Pages;
use App\Models\Supplier;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class SupplierResource extends Resource
{
    protected static ?string $model = Supplier::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Supplier';

    protected static ?string $modelLabel = 'Supplier';

    protected static ?string $pluralModelLabel = 'Supplier';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('nama_supplier')
                ->label('Nama Supplier')
                ->required()
                ->maxLength(255),

            Select::make('jenis_supplier')
                ->label('Jenis Supplier')
                ->options([
                    'Air Galon' => 'Air Galon',
                    'Listrik' => 'Listrik',
                    'Kebersihan' => 'Kebersihan',
                    'Gas' => 'Gas',
                    'Laundry' => 'Laundry',
                    'Perbaikan Bangunan' => 'Perbaikan Bangunan',
                    'Perlengkapan Kos' => 'Perlengkapan Kos',
                    'Lainnya' => 'Lainnya',
                ])
                ->required(),

            TextInput::make('no_hp')
                ->label('No HP')
                ->tel()
                ->required()
                ->maxLength(20),

            Textarea::make('alamat')
                ->label('Alamat')
                ->rows(3),

            DatePicker::make('tanggal_bergabung')
                ->label('Tanggal Bergabung')
                ->required(),

            FileUpload::make('dokumen')
                ->label('Dokumen')
                ->directory('dokumen-supplier')
                ->acceptedFileTypes(['image/jpeg', 'image/png'])
                ->image()
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_supplier')
                    ->label('Nama Supplier')
                    ->searchable(),

                TextColumn::make('jenis_supplier')
                    ->label('Jenis Supplier')
                    ->searchable(),

                TextColumn::make('no_hp')
                    ->label('No HP'),

                TextColumn::make('alamat')
                    ->label('Alamat')
                    ->limit(30),

                TextColumn::make('tanggal_bergabung')
                    ->label('Tanggal Bergabung')
                    ->date('d-m-Y')
                    ->sortable(),

                TextColumn::make('dokumen')
                    ->label('Dokumen')
                    ->formatStateUsing(fn ($state) => $state
                        ? "<a href='" . asset('storage/' . $state) . "' target='_blank'>Lihat</a>"
                        : '-'
                    )
                    ->html(),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSuppliers::route('/'),
            'create' => Pages\CreateSupplier::route('/create'),
            'edit' => Pages\EditSupplier::route('/{record}/edit'),
        ];
    }
}