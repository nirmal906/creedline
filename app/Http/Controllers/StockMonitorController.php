<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class StockMonitorController extends Controller{
    /**
     * Main stock monitor dashboard view
     */
    public function index()
    {
        return view('admin.stockMonitor.stockMonitor');
    }

    /**
     * Server-side DataTables endpoint
     * POST /admin/stock-monitor/data
     *
     * Accepts standard DataTables params (draw, start, length, search[value],
     * order[0][column], order[0][dir]) PLUS our custom params:
     *   threshold   – low-stock boundary (default 5)
     *   filter      – all | out | low | ok
     *   category_id – filter by category
     */
    public function getData(Request $request)
    {
        $draw      = (int) $request->input('draw', 1);
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 25);
        $search    = trim($request->input('search.value', ''));
        $orderCol  = (int) $request->input('order.0.column', 8);   // Available col
        $orderDir  = $request->input('order.0.dir', 'asc') === 'desc' ? 'desc' : 'asc';

        $threshold  = max(1, (int) $request->input('threshold', 5));
        $filter     = $request->input('filter', 'all');
        $categoryId = $request->input('category_id', '');

        // ── Column map (index → SQL expression) ──────────────────────────────
        $colMap = [
            0 => null,                      // row number — skip
            1 => 'p.products_en',
            2 => 'p.sku',
            3 => 'c.color_name_en',
            4 => 's.size',
            5 => 'ps.stock_quantity',
            6 => null,                      // sold_quantity (calculated) — skip
            7 => 'ps.reserved_quantity',
            8 => 'ps.current_quantity',
            9 => null,                      // status_label — skip
            10 => null,                     // fill % — skip
        ];
        $orderBy = $colMap[$orderCol] ?? 'ps.current_quantity';

        // ── Base query ────────────────────────────────────────────────────────
        $base = DB::table('product_storage as ps')
            ->join('products as p',         'ps.product_id', '=', 'p.id')
            ->join('product_variants as pv', 'ps.variant_id', '=', 'pv.id')
            ->join('colors as c',            'pv.color_id',  '=', 'c.id')
            ->join('sizes as s',             'ps.size_id',   '=', 's.id')
            ->leftJoin('category as cat',    'p.category',   '=', 'cat.id')
            ->where('p.status',  1)
            ->where('ps.status', 1);

        // ── Status filter ─────────────────────────────────────────────────────
        if ($filter === 'out') {
            $base->where('ps.current_quantity', 0);
        } elseif ($filter === 'low') {
            $base->where('ps.current_quantity', '>', 0)
                 ->where('ps.current_quantity', '<=', $threshold);
        } elseif ($filter === 'ok') {
            $base->where('ps.current_quantity', '>', $threshold);
        }

        // ── Category filter ───────────────────────────────────────────────────
        if ($categoryId !== '') {
            $base->where('p.category', $categoryId);
        }

        // ── Search ────────────────────────────────────────────────────────────
        if ($search !== '') {
            $base->where(function ($q) use ($search) {
                $q->where('p.products_en',    'like', "%{$search}%")
                  ->orWhere('p.sku',          'like', "%{$search}%")
                  ->orWhere('pv.variant_sku', 'like', "%{$search}%")
                  ->orWhere('c.color_name_en','like', "%{$search}%");
            });
        }

        // ── Total (unfiltered, for DataTables recordsTotal) ───────────────────
        $recordsTotal = DB::table('product_storage as ps')
            ->join('products as p', 'ps.product_id', '=', 'p.id')
            ->where('p.status',  1)
            ->where('ps.status', 1)
            ->count();

        // ── Filtered count ────────────────────────────────────────────────────
        $recordsFiltered = (clone $base)->count();

        // ── Paginated data ────────────────────────────────────────────────────
        $rows = (clone $base)
            ->select(
                'ps.id as storage_id',
                'p.id as product_id',
                'p.products_en as product_name',
                'p.sku as product_sku',
                'p.image as product_image',
                'pv.id as variant_id',
                'pv.variant_sku',
                'pv.variant_image',
                'c.id as color_id',
                'c.color_name_en as color_name',
                'c.color_code',
                's.id as size_id',
                's.size as size_name',
                'ps.stock_quantity',
                'ps.current_quantity',
                'ps.reserved_quantity',
                'cat.category_en as category_name'
            )
            ->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length === -1 ? PHP_INT_MAX : $length)
            ->get();

        // ── Annotate each row ─────────────────────────────────────────────────
        $data = $rows->map(function ($row) use ($threshold) {
            $row->sold_quantity = max(
                0,
                (int) $row->stock_quantity
                    - (int) $row->current_quantity
                    - (int) $row->reserved_quantity
            );

            if ((int) $row->current_quantity === 0) {
                $row->status       = 'out';
                $row->status_label = 'Out of Stock';
                $row->status_class = 'bg-red-100 text-red-700';
            } elseif ((int) $row->current_quantity <= $threshold) {
                $row->status       = 'low';
                $row->status_label = 'Low Stock';
                $row->status_class = 'bg-yellow-100 text-yellow-700';
            } else {
                $row->status       = 'ok';
                $row->status_label = 'In Stock';
                $row->status_class = 'bg-green-100 text-green-700';
            }

            return $row;
        });

        // ── Summary (always over ALL active SKUs, ignores current filter) ─────
        $summary = DB::table('product_storage as ps')
            ->join('products as p', 'ps.product_id', '=', 'p.id')
            ->where('p.status',  1)
            ->where('ps.status', 1)
            ->selectRaw("
                COUNT(*)                                                                   as total_skus,
                SUM(CASE WHEN ps.current_quantity = 0                               THEN 1 ELSE 0 END) as out_of_stock,
                SUM(CASE WHEN ps.current_quantity > 0
                          AND ps.current_quantity <= {$threshold}                   THEN 1 ELSE 0 END) as low_stock,
                SUM(CASE WHEN ps.current_quantity > {$threshold}                    THEN 1 ELSE 0 END) as in_stock
            ")
            ->first();

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data->values(),
            'summary'         => $summary,   // piggy-backed for summary cards
        ]);
    }

    /**
     * Categories dropdown
     * GET /admin/stock-monitor/categories
     */
    public function getCategories()
    {
        $categories = DB::table('category')
            ->where('status', 1)
            ->select('id', 'category_en as name')
            ->orderBy('category_en')
            ->get();

        return response()->json($categories);
    }

    /**
     * Badge count for sidebar — SKUs at or below threshold
     * GET /admin/stock-monitor/alert-count
     */
    public function alertCount()
    {
        $threshold = 5;

        $count = DB::table('product_storage as ps')
            ->join('products as p', 'ps.product_id', '=', 'p.id')
            ->where('p.status',  1)
            ->where('ps.status', 1)
            ->where('ps.current_quantity', '<=', $threshold)
            ->count();

        return response()->json(['count' => $count]);
    }
}