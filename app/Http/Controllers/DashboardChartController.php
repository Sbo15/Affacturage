<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardChartController extends Controller
{
    public function volume(Request $request): JsonResponse
    {
        [$start, $end, $buckets, $labels, $format] = $this->resolvePeriod($request);
        $query = $this->scopedQuery($request->user());

        $rows = $query->whereBetween('created_at', [$start, $end])
            ->selectRaw("strftime('{$format}', created_at) as bucket, COUNT(*) as nb, COALESCE(SUM(amount),0) as total")
            ->groupBy('bucket')
            ->get()
            ->keyBy('bucket');

        $counts = [];
        $amounts = [];
        foreach ($buckets as $key) {
            $counts[] = (int) ($rows[$key]->nb ?? 0);
            $amounts[] = (float) ($rows[$key]->total ?? 0);
        }

        return response()->json([
            'labels' => $labels,
            'counts' => $counts,
            'amounts' => $amounts,
        ]);
    }

    public function statusBreakdown(Request $request): JsonResponse
    {
        [$start, $end] = $this->resolvePeriod($request);
        $query = $this->scopedQuery($request->user());

        $rows = $query->whereBetween('created_at', [$start, $end])
            ->selectRaw('status, COUNT(*) as nb, COALESCE(SUM(amount),0) as total')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $labels = [];
        $counts = [];
        $totals = [];
        foreach (Invoice::STATUSES as $key => $label) {
            $labels[] = $label;
            $counts[] = (int) ($rows[$key]->nb ?? 0);
            $totals[] = (float) ($rows[$key]->total ?? 0);
        }

        return response()->json(['labels' => $labels, 'counts' => $counts, 'totals' => $totals]);
    }

    public function commissions(Request $request): JsonResponse
    {
        [$start, $end, $buckets, $labels, $format] = $this->resolvePeriod($request);
        $query = $this->scopedQuery($request->user());

        $rows = $query->whereBetween('created_at', [$start, $end])
            ->whereIn('status', [Invoice::STATUS_VALIDATED, Invoice::STATUS_PAID])
            ->selectRaw("strftime('{$format}', created_at) as bucket, COALESCE(SUM(bank_commission),0) as bank, COALESCE(SUM(insurance_commission),0) as insurance, COALESCE(SUM(admin_commission),0) as admin, COALESCE(SUM(tax_amount),0) as tax")
            ->groupBy('bucket')
            ->get()
            ->keyBy('bucket');

        $bank = $insurance = $admin = $tax = [];
        foreach ($buckets as $key) {
            $bank[] = (float) ($rows[$key]->bank ?? 0);
            $insurance[] = (float) ($rows[$key]->insurance ?? 0);
            $admin[] = (float) ($rows[$key]->admin ?? 0);
            $tax[] = (float) ($rows[$key]->tax ?? 0);
        }

        return response()->json([
            'labels' => $labels,
            'bank' => $bank,
            'insurance' => $insurance,
            'admin' => $admin,
            'tax' => $tax,
        ]);
    }

    protected function scopedQuery(User $user)
    {
        $query = Invoice::query();
        return match ($user->account_type) {
            User::ACCOUNT_ADMIN => $query,
            User::ACCOUNT_BANK => $query->where('bank_id', $user->organization_id),
            User::ACCOUNT_DEBTOR => $query->where('debtor_company_id', $user->organization_id),
            User::ACCOUNT_CLIENT => $query->where('client_company_id', $user->organization_id),
            default => $query->whereRaw('0=1'),
        };
    }

    protected function resolvePeriod(Request $request): array
    {
        $period = $request->get('period', 'month');
        $now = Carbon::now();

        switch ($period) {
            case 'week':
                $start = $now->copy()->subDays(6)->startOfDay();
                $end = $now->copy()->endOfDay();
                $buckets = [];
                $labels = [];
                for ($i = 6; $i >= 0; $i--) {
                    $d = $now->copy()->subDays($i);
                    $buckets[] = $d->format('Y-m-d');
                    $labels[] = $d->isoFormat('dd D MMM');
                }
                $format = '%Y-%m-%d';
                break;
            case 'year':
                $start = $now->copy()->subMonths(11)->startOfMonth();
                $end = $now->copy()->endOfMonth();
                $buckets = [];
                $labels = [];
                for ($i = 11; $i >= 0; $i--) {
                    $d = $now->copy()->subMonths($i)->startOfMonth();
                    $buckets[] = $d->format('Y-m');
                    $labels[] = $d->isoFormat('MMM YY');
                }
                $format = '%Y-%m';
                break;
            case 'month':
            default:
                $start = $now->copy()->subDays(29)->startOfDay();
                $end = $now->copy()->endOfDay();
                $buckets = [];
                $labels = [];
                for ($i = 29; $i >= 0; $i--) {
                    $d = $now->copy()->subDays($i);
                    $buckets[] = $d->format('Y-m-d');
                    $labels[] = $d->isoFormat('D MMM');
                }
                $format = '%Y-%m-%d';
        }

        return [$start, $end, $buckets, $labels, $format];
    }
}
