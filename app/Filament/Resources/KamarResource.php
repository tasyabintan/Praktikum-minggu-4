<?php
 
namespace App\Filament\Resources;
 
use App\Filament\Resources\KamarResource\Pages;

use App\Models\Kamar;

use Filament\Forms;

use Filament\Forms\Form;

use Filament\Resources\Resource;

use Filament\Tables;

use Filament\Tables\Table;
 
class KamarResource extends Resource

{

    protected static ?string $model = Kamar::class;
 
    protected static ?string $navigationIcon = 'heroicon-o-home';
 
    protected static ?string $navigationLabel = 'Kamar';
 
    protected static ?string $modelLabel = 'Kamar';
 
    protected static ?string $pluralModelLabel = 'Kamar';
 
    public static function form(Form $form): Form

    {

        return $form

            ->schema([

                Forms\Components\Grid::make(1)

                    ->schema([

                        Forms\Components\TextInput::make('no_kamar')

                            ->label('No Kamar')

                            ->placeholder('Masukkan nomor kamar, contoh KMR-001')

                            ->required()

                            ->unique(ignoreRecord: true),
 
                        Forms\Components\TextInput::make('nama_kamar')

                            ->label('Nama Kamar')

                            ->placeholder('Masukkan nama kamar')

                            ->required(),
 
                        Forms\Components\TextInput::make('lantai_kamar')

                            ->label('Lantai Kamar')

                            ->numeric()

                            ->placeholder('Masukkan lantai kamar')

                            ->required(),
 
                        Forms\Components\FileUpload::make('foto_kamar')

                            ->label('Foto Kamar')

                            ->image()

                            ->directory('foto-kamar')

                            ->required(),
 
                        Forms\Components\TextInput::make('harga_kamar')

                            ->label('Harga Kamar')

                            ->numeric()

                            ->prefix('Rp')

                            ->placeholder('Masukkan harga kamar')

                            ->required(),
 
                        Forms\Components\Select::make('status_kamar')

                            ->label('Status Kamar')

                            ->options([

                                'Kosong' => 'Kosong',

                                'Terisi' => 'Terisi',

                            ])

                            ->required(),

                    ]),

            ]);

    }
 
    public static function table(Table $table): Table

    {

        return $table

            ->columns([

                Tables\Columns\TextColumn::make('no_kamar')

                    ->label('No Kamar')

                    ->searchable(),
 
                Tables\Columns\TextColumn::make('nama_kamar')

                    ->label('Nama Kamar')

                    ->searchable(),
 
                Tables\Columns\TextColumn::make('lantai_kamar')

                    ->label('Lantai'),
 
                Tables\Columns\ImageColumn::make('foto_kamar')

                    ->label('Foto'),
 
                Tables\Columns\TextColumn::make('harga_kamar')

                    ->label('Harga')

                    ->money('IDR', locale: 'id'),
 
                Tables\Columns\BadgeColumn::make('status_kamar')

                    ->label('Status')

                    ->colors([

                        'success' => 'Kosong',

                        'danger' => 'Terisi',

                    ]),
 
                Tables\Columns\TextColumn::make('created_at')

                    ->label('Dibuat')

                    ->dateTime('d-m-Y H:i'),

            ])

            ->filters([

                Tables\Filters\SelectFilter::make('status_kamar')

                    ->label('Status Kamar')

                    ->options([

                        'Kosong' => 'Kosong',

                        'Terisi' => 'Terisi',

                    ]),

            ])

            ->actions([

                Tables\Actions\ViewAction::make(),

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),

            ])

            ->bulkActions([

                Tables\Actions\BulkActionGroup::make([

                    Tables\Actions\DeleteBulkAction::make(),

                ]),

            ]);

    }
 
    public static function getPages(): array

    {

        return [

            'index' => Pages\ListKamars::route('/'),

            'create' => Pages\CreateKamar::route('/create'),

            'edit' => Pages\EditKamar::route('/{record}/edit'),

        ];

    }

}
 