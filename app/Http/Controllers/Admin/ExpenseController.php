<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('description', 'like', "%{$search}%");
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $expenses = $query->latest()->paginate(10);

        return view('admin.expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('admin.expenses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:bensin,servis,pajak,gaji,cuci kendaraan,parkir,lain-lain',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'description' => 'required|string|max:255',
        ]);

        $expense = Expense::create($request->all());

        ActivityLog::log('CREATE_EXPENSE', "Mencatat pengeluaran operasional: {$expense->description} (Rp " . number_format($expense->amount, 2) . ")");

        return redirect()->route('admin.expenses.index')->with([
            'message' => 'Pengeluaran berhasil dicatat',
            'alert-type' => 'success'
        ]);
    }

    public function edit(Expense $expense)
    {
        return view('admin.expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'type' => 'required|in:bensin,servis,pajak,gaji,cuci kendaraan,parkir,lain-lain',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'description' => 'required|string|max:255',
        ]);

        $expense->update($request->all());

        ActivityLog::log('UPDATE_EXPENSE', "Memperbarui pengeluaran: {$expense->description}");

        return redirect()->route('admin.expenses.index')->with([
            'message' => 'Pengeluaran berhasil diperbarui',
            'alert-type' => 'success'
        ]);
    }

    public function destroy(Expense $expense)
    {
        ActivityLog::log('DELETE_EXPENSE', "Menghapus pengeluaran: {$expense->description}");

        $expense->delete();

        return redirect()->route('admin.expenses.index')->with([
            'message' => 'Pengeluaran berhasil dihapus',
            'alert-type' => 'danger'
        ]);
    }
}
