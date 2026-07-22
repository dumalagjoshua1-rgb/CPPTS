<?php

namespace App\Http\Controllers;

use App\Models\DpwhItem;
use Illuminate\Http\Request;

class DpwhItemController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');
        if (empty($query)) {
            return response()->json([]);
        }

        $items = DpwhItem::where('item_title', 'like', "%{$query}%")
            ->orWhere('pay_item_no', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->orWhere('item_no', 'like', "%{$query}%")
            ->orWhere('part', 'like', "%{$query}%")
            ->orWhere('division', 'like', "%{$query}%")
            ->orWhere('volume', 'like', "%{$query}%")
            ->limit(20)
            ->get();

        return response()->json($items);
    }

    public function getVolumes()
    {
        return response()->json(DpwhItem::distinct()->pluck('volume')->filter()->values());
    }

    public function getDivisions(Request $request)
    {
        $volume = $request->get('volume');
        return response()->json(
            DpwhItem::where('volume', $volume)
                ->whereNotNull('division')
                ->where('division', '!=', '')
                ->distinct()
                ->pluck('division')
                ->values()
        );
    }

    public function getParts(Request $request)
    {
        $volume = $request->get('volume');
        $division = $request->get('division');

        $query = DpwhItem::where('volume', $volume);
        if ($division) {
            $query->where('division', $division);
        }

        return response()->json(
            $query->whereNotNull('part')
                ->where('part', '!=', '')
                ->distinct()
                ->pluck('part')
                ->values()
        );
    }

    public function getItems(Request $request)
    {
        $volume = $request->get('volume');
        $part = $request->get('part');

        return response()->json(
            DpwhItem::where('volume', $volume)
                ->where('part', $part)
                ->where('item_no', '!=', '')
                ->whereNotNull('item_no')
                ->select('item_no', 'item_title', 'raw_data')
                ->distinct()
                ->get()
        );
    }

    public function getPayItems(Request $request)
    {
        $volume = $request->get('volume');
        $part = $request->get('part');
        $itemNo = $request->get('item_no');

        $query = DpwhItem::where('volume', $volume)
            ->where('part', $part);

        if ($itemNo) {
            $query->where('item_no', $itemNo);
        } else {
            $query->where(function ($q) {
                $q->where('item_no', '')->orWhereNull('item_no');
            });
        }

        return response()->json($query->get());
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:51200', // max 50MB
        ]);

        try {
            // The console command expects the file at public_path('DPWH-Item#.xlsx')
            $file = $request->file('file');
            $fileName = 'DPWH-Item#.xlsx';

            // Move the file to the public directory, replacing the old one
            $file->move(public_path(), $fileName);

            // Execute the import command programmatically
            \Illuminate\Support\Facades\Artisan::call('dpwh:import');

            return response()->json([
                'success' => true,
                'message' => 'DPWH items imported successfully.',
            ]);
        } catch (\Exception $e) {
            // Log the error for debugging
            \Illuminate\Support\Facades\Log::error('DPWH Import Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to import DPWH items: ' . $e->getMessage(),
            ], 500);
        }
    }
}
