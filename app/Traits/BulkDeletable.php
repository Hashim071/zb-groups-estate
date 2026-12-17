<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

trait BulkDeletable
{
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:' . $this->getModelTable() . ',id',
        ]);

        $ids = $request->ids;

        // Agar model Property hai toh uski related images bhi delete karni hongi
        if (method_exists($this, 'handleBulkImageCleanup')) {
            $this->handleBulkImageCleanup($ids);
        }

        // Database se records delete karna
        $this->getModelClass()::whereIn('id', $ids)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Selected records deleted successfully.'
        ]);
    }

    abstract protected function getModelClass();

    protected function getModelTable()
    {
        return (new ($this->getModelClass()))->getTable();
    }
}
