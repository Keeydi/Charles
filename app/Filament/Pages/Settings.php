<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Outerweb\FilamentSettings\Filament\Pages\Settings as BaseSettings;

class Settings extends BaseSettings
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Settings';

    protected static ?int $navigationSort = 100;

    public static function canAccess(): bool
    {
        return Auth::user()?->role === 'SuperAdmin' ?? false;
    }

    public function schema(): array
    {
        return [
            Tabs::make('Settings')
                ->schema([
                    Tab::make('General')
                        ->schema([
                            TextInput::make('general.app_name')
                                ->label('Application Name')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('general.app_url')
                                ->label('Application URL')
                                ->url()
                                ->maxLength(255),

                            Textarea::make('general.app_description')
                                ->label('Application Description')
                                ->rows(3),

                            FileUpload::make('general.banner_image')
                                ->label('Home Banner Background Image')
                                ->image()
                                ->disk('public')
                                ->directory('banners')
                                ->visibility('public')
                                ->helperText('Recommended size: 1920x1080px or higher. Aspect ratio: 16:9'),

                            Toggle::make('general.maintenance_mode')
                                ->label('Maintenance Mode')
                                ->helperText('Enable to put the application in maintenance mode'),
                        ]),

                    Tabs\Tab::make('Church Information')
                        ->schema([
                            TextInput::make('church.name')
                                ->label('Church Name')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('church.address')
                                ->label('Church Address')
                                ->maxLength(500),

                            TextInput::make('church.phone')
                                ->label('Phone Number')
                                ->tel()
                                ->maxLength(50),

                            TextInput::make('church.email')
                                ->label('Email Address')
                                ->email()
                                ->maxLength(255),

                            TextInput::make('church.priest')
                                ->label('Parish Priest Name')
                                ->maxLength(255),

                            Textarea::make('church.mission')
                                ->label('Mission Statement')
                                ->rows(4),
                        ]),

                    Tabs\Tab::make('Sacraments')
                        ->schema([
                            TextInput::make('sacraments.booking_advance_days')
                                ->label('Minimum Advance Booking Days')
                                ->numeric()
                                ->required()
                                ->minValue(1)
                                ->helperText('Minimum number of days in advance for booking'),

                            TextInput::make('sacraments.max_booking_months')
                                ->label('Maximum Booking Months Ahead')
                                ->numeric()
                                ->required()
                                ->minValue(1)
                                ->helperText('Maximum number of months ahead for booking'),

                            Toggle::make('sacraments.require_payment')
                                ->label('Require Payment for Bookings')
                                ->helperText('Whether payment is required for sacrament bookings'),

                            Toggle::make('sacraments.auto_approve_bookings')
                                ->label('Auto-approve Bookings')
                                ->helperText('Automatically approve new bookings without manual review'),

                            TextInput::make('sacraments.default_booking_fee')
                                ->label('Default Booking Fee')
                                ->numeric()
                                ->prefix('₱')
                                ->helperText('Default fee for sacrament bookings (in PHP)'),
                        ]),

                    Tabs\Tab::make('About Page')
                        ->schema([
                            // Hero Section
                            TextInput::make('about.hero_title')
                                ->label('Hero Title')
                                ->default('About Our Parish')
                                ->maxLength(255),

                            Textarea::make('about.hero_subtitle')
                                ->label('Hero Subtitle')
                                ->rows(2)
                                ->default('Discover our history, mission, and the vibrant faith community that makes $churchInfo a spiritual home for all.'),

                            // Statistics
                            TextInput::make('about.founded_year')
                                ->label('Founded Year')
                                ->numeric()
                                ->default('1985'),

                            TextInput::make('about.members_count')
                                ->label('Members Count')
                                ->numeric()
                                ->default('1200'),

                            TextInput::make('about.years_of_service')
                                ->label('Years of Service')
                                ->numeric()
                                ->default('35'),

                            // Our Story Section
                            TextInput::make('about.story_title')
                                ->label('Story Section Title')
                                ->default('Our Story')
                                ->maxLength(255),

                            Textarea::make('about.story_content')
                                ->label('Story Content')
                                ->rows(5)
                                ->default('$churchInfo was established in 1985 with a simple yet profound mission: to create a welcoming community where faith, hope, and love flourish. What began as a small gathering of faithful families has grown into a vibrant parish serving over 1,200 members.'),

                            // Story Images
                            FileUpload::make('about.story_image_1')
                                ->label('Story Image')
                                ->image()
                                ->disk('public')
                                ->directory('about-images')
                                ->visibility('public')
                                ->helperText('Upload an image for our story section'),

                            // Mission Section
                            TextInput::make('about.mission_title')
                                ->label('Mission Title')
                                ->default('Our Mission')
                                ->maxLength(255),

                            Textarea::make('about.mission_content')
                                ->label('Mission Content')
                                ->rows(4)
                                ->default('To proclaim the Gospel of Jesus Christ through worship, education, and service, fostering a community where all people can experience God\'s love, grow in faith, and serve others with compassion and justice.'),

                            // Vision Section
                            TextInput::make('about.vision_title')
                                ->label('Vision Title')
                                ->default('Our Vision')
                                ->maxLength(255),

                            Textarea::make('about.vision_content')
                                ->label('Vision Content')
                                ->rows(4)
                                ->default('To be a beacon of hope and transformation in our community, where every person experiences the joy of belonging to God\'s family and is empowered to live out their faith through acts of love and service.'),

                            // Our Priests Section
                            TextInput::make('about.priests_title')
                                ->label('Priests Section Title')
                                ->default('Our Priests')
                                ->maxLength(255),

                            Textarea::make('about.priests_subtitle')
                                ->label('Priests Section Subtitle')
                                ->rows(2)
                                ->default('Dedicated servants called to guide and support our parish community'),

                            Repeater::make('about.priests')
                                ->statePath('about.priests')
                                ->label('Priests')
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Priest Name')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('title')
                                        ->label('Title/Position')
                                        ->default('Parish Priest')
                                        ->maxLength(255),

                                    FileUpload::make('image')
                                        ->label('Priest Photo')
                                        ->image()
                                        ->disk('public')
                                        ->directory('priests')
                                        ->visibility('public')
                                        ->helperText('Upload priest photo'),

                                    Textarea::make('bio')
                                        ->label('Biography')
                                        ->rows(3)
                                        ->helperText('Brief biography or description'),
                                ])
                                ->defaultItems(0)
                                ->addActionLabel('Add Priest')
                                ->collapsible()
                                ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                                ->columnSpan('full'),
                        ]),

                    Tabs\Tab::make('Contact Page')
                        ->schema([
                            // Hero Section
                            TextInput::make('contact.hero_title')
                                ->label('Hero Title')
                                ->default('Contact Us')
                                ->maxLength(255),

                            Textarea::make('contact.hero_subtitle')
                                ->label('Hero Subtitle')
                                ->rows(2)
                                ->default('We\'d love to hear from you. Get in touch with our parish community.'),

                            // Office Hours
                            TextInput::make('contact.office_hours_weekday')
                                ->label('Office Hours (Monday-Friday)')
                                ->default('8:00 AM - 5:00 PM')
                                ->maxLength(100),

                            TextInput::make('contact.office_hours_saturday')
                                ->label('Office Hours (Saturday)')
                                ->default('8:00 AM - 12:00 PM')
                                ->maxLength(100),

                            TextInput::make('contact.office_hours_sunday')
                                ->label('Office Hours (Sunday)')
                                ->default('7:00 AM - 12:00 PM')
                                ->maxLength(100),

                            // Emergency Contact
                            TextInput::make('contact.emergency_title')
                                ->label('Emergency Contact Title')
                                ->default('Emergency Contact')
                                ->maxLength(255),

                            Textarea::make('contact.emergency_description')
                                ->label('Emergency Contact Description')
                                ->rows(2)
                                ->default('For urgent pastoral care or emergencies outside office hours:'),

                            TextInput::make('contact.emergency_phone')
                                ->label('Emergency Phone')
                                ->default('+63 917 123 4567')
                                ->maxLength(50),

                            TextInput::make('contact.emergency_email')
                                ->label('Emergency Email')
                                ->email()
                                ->default('emergency@ourladyofperpetualhelp.ph')
                                ->maxLength(255),

                            // Directions
                            TextInput::make('contact.directions_title')
                                ->label('Directions Title')
                                ->default('How to Find Us')
                                ->maxLength(255),

                            Textarea::make('contact.directions_by_car')
                                ->label('Directions by Car')
                                ->rows(3)
                                ->default('From Manila: Take CAVITEX to Dasmariñas Exit. Follow Aguinaldo Highway south for 5km. Turn right at Juanito R. Remulla Senior Rd. The church is 1km ahead on your left.'),

                            Textarea::make('contact.directions_public_transport')
                                ->label('Directions by Public Transport')
                                ->rows(3)
                                ->default('Take a bus to Dasmariñas from Baclaran or Lawton. Alight at Dasmariñas Public Market. Take a jeepney or tricycle to Juanito R. Remulla Senior Rd. The church is a 5-minute walk from the road.'),

                            Textarea::make('contact.directions_landmarks')
                                ->label('Notable Landmarks')
                                ->rows(2)
                                ->default('Near De La Salle University Dasmariñas, SM City Dasmariñas, and Dasmariñas City Hall. Look for the distinctive bell tower and large cross.'),

                            // Social Media
                            TextInput::make('contact.facebook_url')
                                ->label('Facebook Page URL')
                                ->url()
                                ->default('https://facebook.com/ourladyofperpetualhelp')
                                ->maxLength(255),

                            TextInput::make('contact.youtube_url')
                                ->label('YouTube Channel URL')
                                ->url()
                                ->default('https://youtube.com/@ourladyofperpetualhelp')
                                ->maxLength(255),
                        ]),
                ]),
        ];
    }
}
