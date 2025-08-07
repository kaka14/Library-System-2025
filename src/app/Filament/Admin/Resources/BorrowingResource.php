<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\BorrowingResource\Pages;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Member;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BorrowingResource extends Resource
{
    protected static ?string $model = Borrowing::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('book_id')
                ->label('Book')
                ->relationship('book', 'title')
                ->required(),
            Forms\Components\Select::make('member_id')
                ->label('Member')
                ->relationship('member', 'name')
                ->required(),
            Forms\Components\DateTimePicker::make('borrowed_at')
                ->required(),
            Forms\Components\DateTimePicker::make('returned_at'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('book.title')->label('Book'),
            Tables\Columns\TextColumn::make('member.name')->label('Member'),
            Tables\Columns\TextColumn::make('borrowed_at')->dateTime()->sortable(),
            Tables\Columns\TextColumn::make('returned_at')->dateTime()->sortable(),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBorrowings::route('/'),
            'create' => Pages\CreateBorrowing::route('/create'),
            'edit' => Pages\EditBorrowing::route('/{record}/edit'),
        ];
    }
}
