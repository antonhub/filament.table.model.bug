<?php

namespace App\Filament\Resources\TestResource\Pages;

use App\Filament\Resources\TestResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class ListTests extends ListRecords
{
    protected static string $resource = TestResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->records(function () {
                // Return array data instead of Eloquent models
                return [
                    ['id' => 1, 'name' => 'Test Record 1'],
                    ['id' => 2, 'name' => 'Test Record 2'],
                    ['id' => 3, 'name' => 'Test Record 3'],
                ];
            })
            ->columns([
                TextColumn::make('id')
                    ->label('ID'),
                TextColumn::make('name')
                    ->label('Name'),
            ])
            ->recordActions([
                Action::make('test_action')
                    ->label('Click Me')
                    ->icon('heroicon-o-hand-raised')
                    ->action(function ($record) {
                        // This will trigger the TypeError because $record is an array
                        // but ListRecords::makeTable() expects a Model
                        dd('Action triggered with record:', $record);
                    })
            ]);
    }
}
