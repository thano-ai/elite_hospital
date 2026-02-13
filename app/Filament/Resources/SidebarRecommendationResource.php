<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SidebarRecommendationResource\Pages;
use App\Filament\Resources\SidebarRecommendationResource\RelationManagers;
use App\Models\SidebarRecommendation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SidebarRecommendationResource extends Resource
{
    protected static ?string $model = SidebarRecommendation::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationGroup = 'المدونة';
    protected static ?string $navigationLabel = 'توصيات المدونة';
    protected static ?string $modelLabel = 'توصية';
    protected static ?string $pluralModelLabel = 'توصيات المدونة';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('blog_post_id')
                    ->label('ربط بمقال (اختياري)')
                    ->relationship('blogPost', 'title_ar', fn ($q) => $q->whereNotNull('published_at')->where('published_at', '<=', now()))
                    ->searchable()
                    ->preload()
                    ->placeholder('اختر مقالاً لربط التوصية به'),
                Forms\Components\TextInput::make('title_ar')->label('العنوان')->required(),
                Forms\Components\TextInput::make('category_ar')->label('التصنيف'),
                Forms\Components\TextInput::make('link')->label('رابط خارجي (إن لم تختر مقالاً)')->url()->placeholder('https://...'),
                Forms\Components\TextInput::make('sort_order')->label('ترتيب العرض')->numeric()->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title_ar')->label('العنوان')->searchable(),
                Tables\Columns\TextColumn::make('blogPost.title_ar')->label('المقال المرتبط')->placeholder('—'),
                Tables\Columns\TextColumn::make('category_ar')->label('التصنيف'),
                Tables\Columns\TextColumn::make('sort_order')->label('الترتيب')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListSidebarRecommendations::route('/'),
            'create' => Pages\CreateSidebarRecommendation::route('/create'),
            'view' => Pages\ViewSidebarRecommendation::route('/{record}'),
            'edit' => Pages\EditSidebarRecommendation::route('/{record}/edit'),
        ];
    }
}
