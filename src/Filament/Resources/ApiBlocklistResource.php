<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Filament\Resources;

use EnterpriseAlxTech\FilamentApiMonitor\Filament\Resources\ApiBlocklistResource\Pages;
use EnterpriseAlxTech\FilamentApiMonitor\Models\ApiBlocklist;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;

class ApiBlocklistResource extends Resource
{
    protected static ?string $model = ApiBlocklist::class;

    protected static ?string $navigationIcon = 'heroicon-o-no-symbol';

    protected static ?string $navigationGroup = 'API Monitoring';

    protected static ?int $navigationSort = 2;

    public static function getLabel(): string
    {
        return 'Blocked IP/Keys';
    }

    public static function getPluralLabel(): string
    {
        return 'Blocked IP/Keys';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('block_type')
                    ->options([
                        'ip' => 'IP Address',
                        'key' => 'API Key',
                        'both' => 'Both',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('ip_address')
                    ->ipAddress()
                    ->label('IP Address')
                    ->visible(fn ($get) => in_array($get('block_type'), ['ip', 'both'])),

                Forms\Components\Select::make('api_key_id')
                    ->relationship('apiKey', 'name')
                    ->label('API Key')
                    ->visible(fn ($get) => in_array($get('block_type'), ['key', 'both'])),

                Forms\Components\Textarea::make('reason')
                    ->label('Reason for blocking')
                    ->rows(3),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('block_type')
                    ->badge()
                    ->formatStateUsing(function ($state) {
                        return match ($state) {
                            'ip' => 'IP Address',
                            'key' => 'API Key',
                            'both' => 'Both',
                            default => $state,
                        };
                    }),

                TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->copyable(),

                TextColumn::make('reason')
                    ->limit(50),

                TextColumn::make('createdBy.name')
                    ->label('Blocked by'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('unblocked_at')
                    ->label('Unblocked at')
                    ->dateTime()
                    ->formatStateUsing(fn ($state) => $state ? $state : 'Active')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'danger'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('block_type')
                    ->options([
                        'ip' => 'IP Address',
                        'key' => 'API Key',
                        'both' => 'Both',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('unblock')
                    ->visible(fn ($record) => $record->isActive())
                    ->action(fn ($record) => $record->unblock())
                    ->requiresConfirmation()
                    ->color('success')
                    ->icon('heroicon-o-check'),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListApiBlocklists::route('/'),
            'create' => Pages\CreateApiBlocklist::route('/create'),
            'edit' => Pages\EditApiBlocklist::route('/{record}/edit'),
        ];
    }
}
