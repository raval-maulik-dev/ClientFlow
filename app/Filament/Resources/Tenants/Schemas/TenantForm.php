<?php

namespace App\Filament\Resources\Tenants\Schemas;

use App\Models\Tenant;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TenantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Business Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, callable $set) => $set('slug', Str::slug($state ?? ''))),

                        TextInput::make('slug')
                            ->required()
                            ->unique(Tenant::class, 'slug', ignoreRecord: true)
                            ->maxLength(255),

                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255),

                        TextInput::make('domain')
                            ->nullable()
                            ->unique(Tenant::class, 'domain', ignoreRecord: true)
                            ->maxLength(255)
                            ->placeholder('e.g. mybusiness.com'),
                    ]),

                Section::make('Subscription Status')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->options([
                                'trialing' => 'Trialing',
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                                'suspended' => 'Suspended',
                            ])
                            ->required()
                            ->default('trialing'),

                        DateTimePicker::make('trial_ends_at')
                            ->nullable()
                            ->native(false),
                    ]),
            ]);
    }
}
