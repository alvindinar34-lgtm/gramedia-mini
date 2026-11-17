<?php

namespace App\Http\Controllers;

use App\Models\BookCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Exports\BookCategoriesExport;
use Maatwebsite\Excel\Facades\Excel;
class BookCategoryController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $categories = BookCategory::query();

            return DataTables::eloquent($categories)
                ->addIndexColumn()
                ->addColumn('action', function ($category) {
                    $editUrl = route('admin.book-categories.edit', $category->id);
                    $deleteUrl = route('admin.book-categories.destroy', $category->id);

                    return '
                    <a href="'.$editUrl.'" class="btn btn-primary btn-sm">Edit</a>
                    <form action="'.$deleteUrl.'" method="POST" style="display:inline">
                        '.csrf_field().'
                        '.method_field('DELETE').'
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                ';
                })
                ->rawColumns(['action'])
                ->toJson();
        }

        return view('admin.book-categories.index');
    }

    public function create()
    {
        return view('admin.book-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:book_categories,name'],
        ]);
        BookCategory::create($validateData);

        return redirect()->route('admin.book-categories.index')->with('success', 'Kategori buku berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(BookCategory $bookCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $bookCategory = BookCategory::findOrFail($id);

        return view('admin.book-categories.edit', compact('bookCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $bookCategory = BookCategory::findOrFail($id);

        $validateData = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:book_categories,name,'.$bookCategory->id],
        ]);
        $bookCategory->update($validateData);

        return redirect()->route('admin.book-categories.index')->with('success', 'Kategori buku berhasil di ubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $bookCategory = BookCategory::findOrFail($id);
        $bookCategory->delete();

        return redirect()->route('admin.book-categories.index')->with('success', 'Kategori buku berhasil dihapus');
    }

    public function export()
    {
        return Excel::download(new BookCategoriesExport, 'book_categories.xlsx');
    }
}
