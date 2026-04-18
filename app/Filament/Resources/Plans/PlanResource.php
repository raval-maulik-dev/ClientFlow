<?php

namespace App\Filament\Resources\Plans;

use App\Filament\Resources\Plans\Pages\ManagePlans;
use App\Models\Plan;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\KeyValue;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PlanResource extends Resource
{
    protected static ?string $model = Plan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static \UnitEnum|string|null $navigationGroup = 'Billing';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Plan Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, callable $set) => $set('slug', Str::slug($state ?? ''))),

                        TextInput::make('slug')
                            ->required()
                            ->unique(Plan::class, 'slug', ignoreRecord: true)
                            ->maxLength(255),

                        Textarea::make('description')
                            ->columnSpanFull()
                            ->rows(3),
                    ]),

                Section::make('Pricing')
                    ->columns(2)
                    ->schema([
                        TextInput::make('monthly_price')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0)
                            ->default(0),

                        TextInput::make('yearly_price')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->minValue(0)
                            ->default(0),

                        TextInput::make('trial_days')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->default(14)
                            ->suffix('days'),

                        TextInput::make('max_users')
                            ->numeric()
                            ->minValue(1)
                            ->suffix('users')
                            ->placeholder('Unlimited'),

                        TextInput::make('max_customers')
                            ->numeric()
                            ->minValue(1)
                            ->suffix('customers')
                            ->placeholder('Unlimited'),
                    ]),

                Section::make('Features')
                    ->schema([
                        KeyValue::make('features')
                            ->keyLabel('Feature key')
                            ->valueLabel('Feature label')
                            ->reorderable(),
                    ]),

                Section::make('Settings')
                    ->columns(2)
                    ->schema([
                        Toggle::make('is_active')
                            ->default(true),

                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')
                    ->label('#')
                    ->sortable(),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('monthly_price')
                    ->money('USD')
                    ->sortable(),

                TextColumn::make('yearly_price')
                    ->money('USD')
                    ->sortable(),

                TextColumn::make('max_users')
                    ->suffix(' users')
                    ->placeholder('Unlimited')
                    ->sortable(),

                TextColumn::make('max_customers')
                    ->suffix(' customers')
                    ->placeholder('Unlimited')
                    ->sortable(),

                TextColumn::make('trial_days')
                    ->suffix(' days')
                    ->sortable(),

                TextColumn::make('subscriptions_count')
                    ->label('Subscribers')
                    ->counts('subscriptions')
                    ->badge()
                    ->color('info'),

                IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                TernaryFilter::make('is_active')->label('Active'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePlans::route('/'),
        ];
    }
}
