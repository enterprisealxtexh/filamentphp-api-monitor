<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Filament\Resources;

use EnterpriseAlxTech\FilamentApiMonitor\Filament\Resources\ApiRequestLogResource\Pages;
use EnterpriseAlxTech\FilamentApiMonitor\Models\ApiRequestLog;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class ApiRequestLogResource extends Resource
{
    protected static ?string $model = ApiRequestLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';

    protected static ?string $navigationGroup = 'API Monitoring';

    protected static ?int $navigationSort = 1;

    public static function getLabel(): string
    {
        return 'Request Logs';
    }

    public static function getPluralLabel(): string
    {
        return 'Request Logs';
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Time'),

                TextColumn::make('method')
                    ->badge()
                    ->formatStateUsing(function ($state) {
                        $colors = [
                            'GET' => 'blue',
                            'POST' => 'green',
                            'PUT' => 'yellow',
                            'DELETE' => 'red',
                            'PATCH' => 'purple',
                        ];

                        return ['color' => $colors[$state] ?? 'gray'];
                    })
                    ->sortable(),

                TextColumn::make('endpoint')
                    ->searchable()
                    ->limit(50),

                TextColumn::make('status_code')
                    ->badge()
                    ->formatStateUsing(function ($state) {
                        $colors = [
                            'success' => [200, 201, 202],
                            'warning' => [300, 301, 302, 400, 401, 403, 404],
                            'danger' => [500, 501, 502, 503],
                        ];

                        foreach ($colors as $color => $codes) {
                            if (in_array($state, $codes)) {
                                return ['color' => $color];
                            }
                        }

                        return ['color' => 'gray'];
                    })
                    ->sortable(),

                TextColumn::make('response_time_ms')
                    ->label('Response Time (ms)')
                    ->numeric(decimals: 2)
                    ->sortable(),

                TextColumn::make('request_ip')
                    ->label('IP Address')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('status_code')
                    ->options([
                        '200' => '200 OK',
                        '400' => '400 Bad Request',
                        '401' => '401 Unauthorized',
                        '403' => '403 Forbidden',
                        '404' => '404 Not Found',
                        '500' => '500 Server Error',
                    ])
                    ->label('Status Code'),

                SelectFilter::make('method')
                    ->options([
                        'GET' => 'GET',
                        'POST' => 'POST',
                        'PUT' => 'PUT',
                        'DELETE' => 'DELETE',
                        'PATCH' => 'PATCH',
                    ]),

                Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('From'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('Until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'] ?? null,
                                fn (Builder $q, $date) => $q->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'] ?? null,
                                fn (Builder $q, $date) => $q->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([25, 50, 100])
            ->striped()
            ->persistSearchInSession();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListApiRequestLogs::route('/'),
        ];
    }
}
