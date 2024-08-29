<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AccessorypictureResource\Pages;
use App\Filament\Resources\AccessorypictureResource\RelationManagers;
use App\Models\Accessorypicture;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\Accessory;

class AccessorypictureResource extends Resource
{
    protected static ?string $model = Accessorypicture::class;

    protected static ?string $navigationIcon = 'heroicon-o-camera';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->required(),
                Forms\Components\TextInput::make('title'),
                Forms\Components\Select::make('accessory_id')
                    ->options(Accessory::all()->pluck('caption','id'))
                    ->required()
                    ->label('Accessory'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->placeholder("No Profile")
                    ->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('accessory.gallery')
                    ->placeholder("No Profile")
                    ->circular(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAccessorypictures::route('/'),
            'create' => Pages\CreateAccessorypicture::route('/create'),
            'edit' => Pages\EditAccessorypicture::route('/{record}/edit'),
        ];
    }
}
