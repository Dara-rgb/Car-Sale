<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use App\Models\Type;
use App\Models\Brand;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Contact;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-up-on-square';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('gallery'),
                Forms\Components\TextInput::make('model')
                    ->required(),
                
                Forms\Components\TextInput::make('caption'),
                Forms\Components\TextInput::make('price')
                    ->placeholder("price")
                    ->numeric()
                    ->inputMode('decimal'),
                Forms\Components\TextInput::make('currency')
                    ->datalist([
                        '$',
                        '៛',
                    ]),
                Forms\Components\TextInput::make('discount_text')
                    ->datalist([
                        'Discount',
                    ]),
                Forms\Components\TextInput::make('discount')
                    ->placeholder("discount")
                    ->numeric() 
                    ->inputMode('decimal'),
                Forms\Components\TextInput::make('discount_sign')
                    ->datalist([
                        '%',
                        '$',
                    ]),
                
                Forms\Components\Select::make('contact_id')
                    ->options(Contact::all()->pluck('link_Messenger','id'))
                    ->required()
                    ->label('Link Messenger'),
                Forms\Components\Select::make('contact_id')
                    ->options(Contact::all()->pluck('link_Telegram','id'))
                    ->required()
                    ->label('Link Telegram'),
                Forms\Components\Select::make('banner_id')
                    ->options(Banner::all()->pluck('banner_caption','id'))
                    ->required()
                    ->label('Banner'),
                Forms\Components\Select::make('category_id')
                    ->options(Category::all()->pluck('category_name','id'))
                    ->required()
                    ->label('Category'),
                Forms\Components\Select::make('brand_id')
                    ->options(Brand::all()->pluck('brand_name','id'))
                    ->required()
                    ->label('Brand'),
                Forms\Components\Select::make('type_id')
                    ->options(Type::all()->pluck('text','id'))
                    ->required()
                    ->label('Type'),
                Forms\Components\TextInput::make('count')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('gallery')
                    ->placeholder("No Profile")
                    ->circular(),
                Tables\Columns\TextColumn::make('model')
                    ->searchable(),
                Tables\Columns\TextColumn::make('count')
                    ->searchable()
                    ->label('viewers'),
                Tables\Columns\TextColumn::make('caption')
                    ->searchable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('price')
                    ->searchable(),
                Tables\Columns\TextColumn::make('currency')
                    ->label('currency')
                    ->searchable(),
                Tables\Columns\TextColumn::make('discount')
                    ->searchable(),
                Tables\Columns\TextColumn::make('discount_sign')
                    ->searchable(),
                Tables\Columns\TextColumn::make('banner.banner_caption')
                    ->sortable(),
                Tables\Columns\TextColumn::make('contact.link_Messenger')
                    ->sortable(),
                Tables\Columns\TextColumn::make('contact.link_Telegram')
                    ->sortable(),
                Tables\Columns\TextColumn::make('category.category_name')
                    ->sortable(),
                Tables\Columns\TextColumn::make('brand.brand_name')
                    ->sortable(),
                Tables\Columns\TextColumn::make('type.text')
                    ->sortable(),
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
