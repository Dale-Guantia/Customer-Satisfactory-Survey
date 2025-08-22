<?php

namespace App\Filament\Resources\Surveys\Schemas;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Radio;
use Filament\Schemas\Components\Section;


use Filament\Schemas\Schema;

class SurveyForm
{
    public static function configure(Schema $schema): Schema
    {
return $schema
        ->components([
            Section::make('Survey Details') // Create the first section
                ->description('Enter the basic details of the survey.')
                ->schema([
                    DatePicker::make('submission_date')
                        ->required(),
                    Select::make('service_id') // Use Select instead of TextInput
                        ->relationship('service', 'service_name') // Define the relationship to the 'service' model and display the 'name'
                        ->required(),
                    Select::make('staff_id')
                        ->label('Attended by')
                        ->relationship('staff', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),
                    Textarea::make('suggestions')
                        ->label('Suggestions (Optional)')
                        ->nullable(),
                ]),

            Section::make('Service Ratings') // Create the second section
                ->description('Please rate the quality of service provided.')
                ->schema([
                    Radio::make('responsiveness_rating')
                        ->label('RESPONSIVENESS')
                        ->options([
                            'Very Dissatisfied' => 'Very Dissatisfied',
                            'Dissatisfied' => 'Dissatisfied',
                            'Satisfied' => 'Satisfied',
                            'Very Satisfied' => 'Very Satisfied',
                        ]),
                    Radio::make('timeliness_rating')
                        ->label('TIMELINESS')
                        ->options([
                            'Very Dissatisfied' => 'Very Dissatisfied',
                            'Dissatisfied' => 'Dissatisfied',
                            'Satisfied' => 'Satisfied',
                            'Very Satisfied' => 'Very Satisfied',
                        ]),
                    Radio::make('communication_rating')
                        ->label('COMMUNICATION')
                        ->options([
                            'Very Dissatisfied' => 'Very Dissatisfied',
                            'Dissatisfied' => 'Dissatisfied',
                            'Satisfied' => 'Satisfied',
                            'Very Satisfied' => 'Very Satisfied',
                        ]),
                ]),
        ]);
    }
}
