<?php

namespace App\Filament\Resources\Surveys\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class SurveysTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('submission_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('service.service_name')
                    ->label('Service Received')
                    ->searchable(),
                TextColumn::make('staff.name')
                    ->label('Staff Rated')
                    ->searchable(),
                TextColumn::make('responsiveness_rating'),
                TextColumn::make('timeliness_rating'),
                TextColumn::make('communication_rating'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // EditAction::make(),
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
