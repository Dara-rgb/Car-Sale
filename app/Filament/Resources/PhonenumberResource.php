<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PhonenumberResource\Pages;
use App\Filament\Resources\PhonenumberResource\RelationManagers;
use App\Models\Phonenumber;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PhonenumberResource extends Resource
{
    protected static ?string $model = Phonenumber::class;

    protected static ?string $navigationIcon = 'heroicon-o-phone';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('phone_image'),
                Forms\Components\TextInput::make('phone_system')
                    ->maxLength(191),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('phone_image')
                    ->placeholder("No Profile")
                    ->circular(),
                Tables\Columns\TextColumn::make('phone_system')
                    ->searchable(),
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
            'index' => Pages\ListPhonenumbers::route('/'),
            'create' => Pages\CreatePhonenumber::route('/create'),
            'edit' => Pages\EditPhonenumber::route('/{record}/edit'),
        ];
    }
}
