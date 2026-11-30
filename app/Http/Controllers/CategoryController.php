<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('categories.index', [
            'income' => Category::where('type', Transaction::INCOME)->withCount('transactions')->orderBy('name')->get(),
            'expense' => Category::where('type', Transaction::EXPENSE)->withCount('transactions')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $type = $request->input('type');

        $data = $request->validate([
            'type' => ['required', Rule::in([Transaction::INCOME, Transaction::EXPENSE])],
            'name' => ['required', 'string', 'max:100', Rule::unique('categories')->where('type', $type)],
        ]);

        Category::create($data);

        return back()->with('status', __('Category added.'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories')->where('type', $category->type)->ignore($category)],
        ]);

        $category->update($data);

        return back()->with('status', __('Category updated.'));
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->transactions()->exists()) {
            return back()->withErrors(['category' => __('This category has entries and cannot be deleted.')]);
        }

        $category->delete();

        return back()->with('status', __('Category deleted.'));
    }
}
