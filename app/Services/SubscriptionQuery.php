<?php

namespace App\Services;

use App\Models\Subscription;
use Illuminate\Database\Eloquent\Builder;

class SubscriptionQuery
{
    public function filtered(int $planId = 0, int $days = 0): Builder
    {
        return Subscription::query()
            ->when($planId > 0, fn (Builder $query): Builder => $query->where('subscriptions.plan_id', $planId))
            ->when($days > 0, fn (Builder $query): Builder => $query->where(
                'subscriptions.started_at',
                '>=',
                now()->subDays($days)
            ));
    }
}
