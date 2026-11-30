<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPackage;
use App\Models\SubscriptionPackageUser;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use App\Exports\SubscriptionPackagesExport;
use Maatwebsite\Excel\Facades\Excel;

class SubscriptionPackageController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $packages = SubscriptionPackage::query();

            return DataTables::eloquent($packages)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $editUrl = route('admin.subscription-packages.edit', $row->id);
                    $destroyUrl = route('admin.subscription-packages.destroy', $row->id);
                    $booksUrl = route('admin.subscription-packages.books', $row->id);

                    return '
                    <a href="'.$editUrl.'" class="btn btn-sm btn-warning">Edit</a>

                    <form action="'.$destroyUrl.'" method="POST" class="d-inline">
                        '.csrf_field().'
                        '.method_field('DELETE').'
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm(\'Apakah Anda yakin ingin menghapus data ini?\')">
                            Hapus
                        </button>
                    </form>

                    <a href="'.$booksUrl.'" class="btn btn-sm btn-info">Buku</a>
                ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.subscription-packages.index');
    }

    public function create()
    {
        return view('admin.subscription-packages.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name_package' => ['required', 'string', 'min:3', 'max:255'],
            'price' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'color' => ['required', 'hex_color'],
            'description' => ['nullable', 'string'],
        ]);
        $validatedData['description'] ??= '';

        SubscriptionPackage::create($validatedData);

        return redirect()->route('admin.subscription-packages.index')->with('success', 'Paket langganan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $subscriptionPackage = SubscriptionPackage::findOrFail($id);

        return view('admin.subscription-packages.edit', compact('subscriptionPackage'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name_package' => ['required', 'string', 'min:3', 'max:255'],
            'price' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'color' => ['required', 'hex_color'],
            'description' => ['nullable', 'string'],
        ]);

        $subscriptionPackage = SubscriptionPackage::findOrFail($id);
        if (array_key_exists('description', $validatedData)) {
            $validatedData['description'] ??= '';
        }

        $subscriptionPackage->update($validatedData);

        return redirect()->route('admin.subscription-packages.index')->with('success', 'Paket langganan berhasil diubah.');
    }

    public function destroy($id)
    {
        $package = SubscriptionPackage::findOrFail($id);

        $package->delete();

        return redirect()->route('admin.subscription-packages.index')->with('success', 'Paket langganan berhasil dihapus.');
    }

    public function detail($id)
    {
        $subscriptionPackage = SubscriptionPackage::with('books')->findOrFail($id);

        return view('admin.subscription-packages.detail', compact('subscriptionPackage'));
    }

    public function checkoutPage($id)
    {
        $subscriptionPackage = SubscriptionPackage::findOrFail($id);
        $code = $subscriptionPackage->id.'-'.Auth::id();

        return view('user.subscription-package.checkout', compact('subscriptionPackage', 'code'));
    }

    public function checkout(Request $request, $id)
    {
        $subscriptionPackage = SubscriptionPackage::findOrFail($id);

        SubscriptionPackageUser::create([
            'subscription_package_id' => $subscriptionPackage->id,
            'user_id' => Auth::id(),
            'expired_date' => Carbon::now()->addDays(30),
        ]);

        return redirect()->route('purchase-history')
            ->with('success', 'Paket langganan berhasil dibeli.');
    }

    public function export()
    {
        return Excel::download(new SubscriptionPackagesExport, 'subscription_packages.xlsx');
    }
}
