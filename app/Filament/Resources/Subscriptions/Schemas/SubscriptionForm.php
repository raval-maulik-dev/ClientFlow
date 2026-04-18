<?php

namespace App\Filament\Resources\Subscriptions\Schemas;

use App\Enums\BillingCycle;
use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use App\Models\Tenant;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class SubscriptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Subscription Details')
                    ->columns(2)
                    ->schema([
                        Select::make('tenant_id')
                            ->label('Tenant')
                            ->options(Tenant::pluck('name', 'id'))
                            ->required()
                            ->searchable(),

                        Select::make('plan_id')
                            ->label('Plan')
                            ->options(Plan::active()->pluck('name', 'id'))
                            ->required()
                            ->searchable(),

                        Select::make('status')
                            ->options(SubscriptionStatus::class)
                            ->required()
                            ->default(SubscriptionStatus::Trialing),

                        Select::make('billing_cycle')
                            ->options(BillingCycle::class)
                            ->required()
                            ->default(BillingCycle::Monthly),
                    ]),

                Section::make('Dates')
                    ->columns(2)
                    ->schema([
                        DateTimePicker::make('starts_at')
                            ->required()
                            ->default(now())
                            ->native(false),

                        DateTimePicker::make('ends_at')
                            ->nullable()
                            ->native(false),

                        DateTimePicker::make('trial_ends_at')
                            ->nullable()
                            ->native(false),

                        DateTimePicker::make('canceled_at')
                            ->nullable()
                            ->native(false),
                    ]),
            ]);
    }
}
