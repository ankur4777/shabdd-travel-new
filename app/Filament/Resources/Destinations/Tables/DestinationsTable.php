<?php

namespace App\Filament\Resources\Destinations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DestinationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('theme')
                    ->badge()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'domestic' => 'Domestic',
                        'international' => 'International',
                        default => 'Not set',
                    })
                    ->sortable(),
                TextColumn::make('category')
                    ->badge(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                IconColumn::make('is_seasonal_journey')
                    ->label('Seasonal')
                    ->boolean(),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('type')->options(fn () => \App\Models\Destination::query()->whereNotNull('type')->distinct()->orderBy('type')->pluck('type', 'type')->all()),
                \Filament\Tables\Filters\SelectFilter::make('theme')->options(fn () => \App\Models\Destination::query()->whereNotNull('theme')->distinct()->orderBy('theme')->pluck('theme', 'theme')->all()),
                \Filament\Tables\Filters\SelectFilter::make('category')->options(fn () => \App\Models\Destination::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category', 'category')->all()),
                \Filament\Tables\Filters\TernaryFilter::make('is_active'), \Filament\Tables\Filters\TernaryFilter::make('is_seasonal_journey'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
