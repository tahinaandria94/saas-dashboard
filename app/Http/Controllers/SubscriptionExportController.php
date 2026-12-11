<?php

namespace App\Http\Controllers;

use App\Services\SubscriptionQuery;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriptionExportController extends Controller
{
    public function __invoke(Request $request, SubscriptionQuery $subscriptionQuery): StreamedResponse
    {
        $planId = $request->integer('plan_id');
        $days = $request->integer('days');

        $subscriptions = $subscriptionQuery->filtered($planId, $days)
            ->with(['customer', 'plan'])
            ->latest('started_at')
            ->get();

        $filename = 'subscriptions-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($subscriptions): void {
            $output = fopen('php://output', 'wb');

            if ($output === false) {
                return;
            }

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['customer', 'email', 'plan', 'status', 'started_at']);

            foreach ($subscriptions as $subscription) {
                fputcsv($output, [
                    $subscription->customer->name,
                    $subscription->customer->email,
                    $subscription->plan->name,
                    $subscription->status,
                    $subscription->started_at->format('Y-m-d'),
                ]);
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
