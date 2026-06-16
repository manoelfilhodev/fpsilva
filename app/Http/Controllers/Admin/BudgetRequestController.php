<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BudgetRequestController extends Controller
{
    public function index(): View
    {
        return view('admin.budget-requests.index', [
            'requests' => BudgetRequest::latest()->paginate(20),
        ]);
    }

    public function show(BudgetRequest $budgetRequest): View
    {
        return view('admin.budget-requests.show', compact('budgetRequest'));
    }

    public function update(Request $request, BudgetRequest $budgetRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,in_progress,done,archived'],
        ]);

        $budgetRequest->update($data);

        return back()->with('success', 'Status atualizado.');
    }
}
