<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Models\ExpenseType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class ExpenseTypeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(
            [
                'type' => 'required|string|max:255|unique:expense_types,type',
            ],
            [], // Custom error messages (optional)
            [
                'type' => 'expense type' // Custom attribute name
            ]
        );

        $expenseType = ExpenseType::create([
            'type' => $request->type,
            'isDeleted' => 0,
        ]);

        return response()->json(['message' => 'Expense type added successfully.']);
    }

    // Example: ExpenseTypeController.php
    public function list()
    {
        $data = ExpenseType::where('isDeleted', 0)
            ->orderBy('id', 'desc')  // Order by id descending
            ->get();

        return response()->json([
            'data' => $data,
        ]);
    }

    public function show($id)
    {
        $expenseType = ExpenseType::where('id', $id)->where('isDeleted', 0)->first();

        if (!$expenseType) {
            return response()->json([
                'message' => 'Expense type not found.'
            ], 404);
        }

        return response()->json([
            'data' => $expenseType
        ], 200);
    }

    // PUT /api/expense-types/{id} - update expense type
    public function update(Request $request, $id)
    {
        $expenseType = ExpenseType::where('id', $id)->where('isDeleted', 0)->first();

        if (!$expenseType) {
            return response()->json([
                'message' => 'Expense type not found.'
            ], 404);
        }

        // Validate input
        $validator = Validator::make(
            $request->all(),
            [
                'type' => 'required|string|max:255|unique:expense_types,type,' . $id,
            ],
            [], // Custom error messages (optional)
            [
                'type' => 'expense type' // Custom attribute name
            ]

        );

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Update and save
        $expenseType->type = $request->input('type');
        $expenseType->save();

        return response()->json([
            'message' => 'Expense type updated successfully.',
            'data' => $expenseType
        ], 200);
    }
    public function destroy($id)
    {
        $expense = ExpenseType::find($id);

        if (!$expense) {
            return response()->json(['error' => 'Expense type not found.'], 404);
        }

        // Soft delete by setting isDeleted = 1
        $expense->isDeleted = 1;
        $expense->save();

        return response()->json(['success' => 'Expense type deleted successfully.']);
    }
}
