<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Models\Booking;
use Carbon\Carbon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Schemas\Components\View;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('booking_no')->searchable()->weight('bold'),

                TextColumn::make('pickup_date')->date('M d, Y')->sortable(),
                TextColumn::make('pickup_time')->time('h:i A')->sortable(),

                TextColumn::make('passenger_name')->searchable()
                    ->description(fn(Booking $record) => $record->passenger_phone),

                TextColumn::make('trip_type')->badge()->color('info'),

                TextColumn::make('total_fare')->money('USD')->weight('bold'),

                SelectColumn::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ])->sortable(),

                TextColumn::make('schedule_status')
                    ->label('Schedule')
                    ->html()
                    ->formatStateUsing(function (string $state): string {
                        return match ($state) {
                            'Upcoming' => '<span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:999px;background:#16a34a;color:#ffffff;font-size:12px;font-weight:700;letter-spacing:0.2px;white-space:nowrap;">● Upcoming</span>',
                            'Today' => '<span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:999px;background:#f59e0b;color:#111827;font-size:12px;font-weight:700;letter-spacing:0.2px;white-space:nowrap;">● Today</span>',
                            'Past' => '<span style="display:inline-flex;align-items:center;padding:3px 10px;border-radius:999px;background:#f1f5f9;color:#64748b;border:1px solid #e2e8f0;font-size:12px;font-weight:600;white-space:nowrap;">Past</span>',
                            default => '<span style="color:#94a3b8;font-weight:600;">—</span>',
                        };
                    })
                    ->description(function (Booking $record): ?string {
                        if (in_array($record->status, ['cancelled', 'failed'], true)) {
                            return null;
                        }
                        $pickup = $record->pickupDateTime();
                        if (! $pickup) {
                            return null;
                        }

                        return $pickup->diffForHumans(Carbon::now('America/New_York'), \Carbon\CarbonInterface::DIFF_RELATIVE_TO_NOW);
                    }),
            ])
            ->defaultSort('pickup_date', 'desc')
            ->filters([
                SelectFilter::make('status'),
                Filter::make('today')
                    ->label("Today's Trips")
                    ->query(fn (Builder $query) => $query->whereDate('pickup_date', Carbon::now('America/New_York')->toDateString())),
                Filter::make('upcoming')
                    ->label('Upcoming Trips')
                    ->query(function (Builder $query) {
                        $now = Carbon::now('America/New_York');

                        return $query
                            ->whereNotIn('status', ['cancelled', 'failed', 'completed'])
                            ->where(function (Builder $q) use ($now) {
                                $q->whereDate('pickup_date', '>', $now->toDateString())
                                    ->orWhere(function (Builder $sq) use ($now) {
                                        $sq->whereDate('pickup_date', $now->toDateString())
                                            ->whereTime('pickup_time', '>', $now->format('H:i:s'));
                                    });
                            });
                    }),
                Filter::make('past')
                    ->label('Past Trips')
                    ->query(function (Builder $query) {
                        $now = Carbon::now('America/New_York');

                        return $query->where(function (Builder $q) use ($now) {
                            $q->whereDate('pickup_date', '<', $now->toDateString())
                                ->orWhere(function (Builder $sq) use ($now) {
                                    $sq->whereDate('pickup_date', $now->toDateString())
                                        ->whereTime('pickup_time', '<=', $now->format('H:i:s'));
                                });
                        });
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                ViewAction::make()
                    ->modalHeading('Booking Details')
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->recordUrl(null)
            ->recordAction(ViewAction::class);

    }
}
