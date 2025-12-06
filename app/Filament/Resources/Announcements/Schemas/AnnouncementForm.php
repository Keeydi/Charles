<?php

namespace App\Filament\Resources\Announcements\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Announcement Details')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        RichEditor::make('content')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'attachFiles',
                                'blockquote',
                                'bold',
                                'bulletList',
                                'codeBlock',
                                'h2',
                                'h3',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'strike',
                                'underline',
                                'undo',
                            ]),

                        Textarea::make('excerpt')
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Brief excerpt (auto-generated if left empty)')
                            ->helperText('If left empty, an excerpt will be auto-generated from content'),

                        Grid::make(2)
                            ->schema([
                                Select::make('category')
                                    ->required()
                                    ->native(false)
                                    ->options([
                                        'urgent' => 'Urgent',
                                        'mass_schedule' => 'Mass Schedule',
                                        'events' => 'Events',
                                        'general' => 'General',
                                        'ministry' => 'Ministry',
                                        'sacraments' => 'Sacraments',
                                    ])
                                    ->default('general'),

                                Select::make('priority')
                                    ->required()
                                    ->native(false)
                                    ->options([
                                        'high' => 'High',
                                        'medium' => 'Medium',
                                        'low' => 'Low',
                                    ])
                                    ->default('medium'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('author')
                                    ->maxLength(255)
                                    ->placeholder('Author name (optional)'),

                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->label('Sort Order')
                                    ->helperText('Lower numbers appear first'),
                            ]),

                        TagsInput::make('tags')
                            ->columnSpanFull()
                            ->placeholder('Add tags...')
                            ->helperText('Press Enter after each tag'),
                    ]),

                Section::make('Publishing Settings')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                DatePicker::make('announcement_date')
                                    ->label('Announcement Date')
                                    ->native(false)
                                    ->default(now())
                                    ->minDate(today())
                                    ->rule('after_or_equal:today')
                                    ->helperText('When this announcement should be published'),

                                DatePicker::make('expires_at')
                                    ->label('Expiration Date')
                                    ->native(false)
                                    ->helperText('Leave empty for no expiration'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Toggle::make('is_featured')
                                    ->label('Featured Announcement')
                                    ->helperText('Featured announcements appear prominently'),

                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true)
                                    ->helperText('Only active announcements are shown publicly'),
                            ]),
                    ]),
            ]);
    }
}
