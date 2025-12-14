<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseType;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class ExpenseController extends Controller
{
    public function getExpenses(Request $request)
    {
        $query = Expense::with('expenseType')->where('isDeleted', 0);

        if ($request->has('date')) {
            $query->whereDate('expense_date', $request->date);
        }

        if ($request->has('expense_type_id')) {
            $query->where('expense_type_id', $request->expense_type_id);
        }

        if ($request->has('month')) {
            $query->whereMonth('expense_date', $request->month);
        }

        if ($request->has('year')) {
            $query->whereYear('expense_date', $request->year);
        }
        // Ensure descending order by ID
        $query->orderBy('id', 'desc');

        // $expenses = $query->latest()->get();
        $expenses = $query->get(); // removed ->latest()
        // $totalAmount = $query->sum('amount');
        $totalAmount = (clone $query)->sum('amount');

        $settings = DB::table('settings')->first();
        $currencySymbol = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        return response()->json([
            'currency_symbol' => $currencySymbol,
            'currency_position' => $currencyPosition,
            'total_amount' => $totalAmount,
            'data' => $expenses
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'expense_name' => 'required|string|max:255',
                'expense_date' => 'required|date_format:d-m-Y',
                'amount' => 'required|numeric|min:0',
                'expense_type_id' => 'required|exists:expense_types,id',
                'description' => 'nullable|string',
            ],
            [], // Custom messages array (optional if not needed)
            [   // Custom attribute names
                'expense_type_id' => 'expense type'
            ]
        );


        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Convert expense_date to Y-m-d for MySQL
        $formattedDate = Carbon::createFromFormat('d-m-Y', $request->expense_date)->format('Y-m-d');

        Expense::create([
            'expense_name' => $request->expense_name,
            'expense_date' => $formattedDate,
            'amount' => $request->amount,
            'expense_type_id' => $request->expense_type_id,
            'description' => $request->description,
        ]);

        return response()->json(['success' => 'Expense added successfully']);
    }

    public function edit($id)
    {
        $expense = Expense::with('expenseType')->findOrFail($id);
        $expenseTypes = ExpenseType::where('isDeleted', 0)->get();

        return response()->json([
            'data' => $expense,
            'expenseTypes' => $expenseTypes,
        ]);
    }


    public function update(Request $request, $id)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'expense_name' => 'required|string|max:255',
                'expense_date' => 'required|date_format:d-m-Y',
                'amount' => 'required|numeric|min:0',
                'expense_type_id' => 'required|exists:expense_types,id',
                'description' => 'nullable|string',
            ],
            [], // No custom error messages
            [   // Custom attribute display names
                'expense_type_id' => 'expense type'
            ]
        );


        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $expense = Expense::findOrFail($id);
        $expense->update([
            'expense_name' => $request->expense_name,
            'expense_date' => Carbon::createFromFormat('d-m-Y', $request->expense_date)->format('Y-m-d'),
            'amount' => $request->amount,
            'expense_type_id' => $request->expense_type_id, // update expense_type_id
            'description' => $request->description,
        ]);

        return response()->json(['success' => 'Expense updated successfully.']);
    }

    public function destroy($id)
    {
        $expense = Expense::find($id);

        if (!$expense) {
            return response()->json(['error' => 'Expense not found.'], 404);
        }

        // Soft delete by setting isDeleted = 1
        $expense->isDeleted = 1;
        $expense->save();

        return response()->json(['success' => 'Expense deleted successfully.']);
    }
    public function getExpensesReport(Request $request)
    {
        $settings = DB::table('settings')->first();
        $currencySymbol = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        $filter = $request->query('filter');

        $expenses = Expense::where('isDeleted', 0);

        if ($filter) {
            $today = Carbon::today();
            switch ($filter) {
                case 'this_week':
                    $expenses->whereBetween('expense_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                    break;
                case 'this_month':
                    $expenses->whereMonth('expense_date', $today->month)
                        ->whereYear('expense_date', $today->year);
                    break;
                case 'last_6_months':
                    $expenses->whereBetween('expense_date', [Carbon::now()->subMonths(6), Carbon::now()]);
                    break;
                case 'this_year':
                    $expenses->whereYear('expense_date', $today->year);
                    break;
                case 'previous_year':
                    $expenses->whereYear('expense_date', $today->subYear()->year);
                    break;
            }
        }

        $results = $expenses->select('id', 'expense_name', 'amount', 'expense_date', 'description')
            ->orderBy('expense_date', 'desc')
            ->get()
            ->map(function ($expense) use ($currencySymbol, $currencyPosition) {
                $formattedAmount = number_format($expense->amount, 2);
                $expense->formatted_amount = $currencyPosition === 'left'
                    ? $currencySymbol . ' ' . $formattedAmount
                    : $formattedAmount . ' ' . $currencySymbol;
                return $expense;
            });

        return response()->json($results);
    }
}
