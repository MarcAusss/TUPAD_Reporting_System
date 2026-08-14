<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Office\StoreOfficeRequest;
use App\Http\Requests\Office\UpdateOfficeRequest;
use App\Models\Office;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfficeController extends Controller
{
    /* <------------------------------------------- Office listing ------------------------------/> */

    public function index(Request $request): View
    {
        abort_unless(
            $request->user()?->hasPermission('offices.view'),
            403
        );

        $query = Office::query()
            ->withCount('users');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($query) use ($search) {
                $query
                    ->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('short_name', 'like', "%{$search}%")
                    ->orWhere('office_type', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->input('status');

            if ($status === 'active') {
                $query->where('is_active', true);
            }

            if ($status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $offices = $query
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.offices.index', [
            'offices' => $offices,
        ]);
    }

    /* <------------------------------------------- Create office ------------------------------/> */

    public function create(Request $request): View
    {
        abort_unless(
            $request->user()?->hasPermission('offices.manage'),
            403
        );

        return view('admin.offices.create');
    }

    public function store(
        StoreOfficeRequest $request
    ): RedirectResponse {
        $office = Office::create(
            $request->validated()
        );

        return redirect()
            ->route('admin.offices.edit', $office)
            ->with(
                'success',
                'Office created successfully.'
            );
    }

    /* <------------------------------------------- Update office ------------------------------/> */

    public function edit(
        Request $request,
        Office $office
    ): View {
        abort_unless(
            $request->user()?->hasPermission('offices.manage'),
            403
        );

        return view('admin.offices.edit', [
            'office' => $office,
        ]);
    }

    public function update(
        UpdateOfficeRequest $request,
        Office $office
    ): RedirectResponse {
        $office->update(
            $request->validated()
        );

        return redirect()
            ->route('admin.offices.edit', $office)
            ->with(
                'success',
                'Office updated successfully.'
            );
    }

    /* <------------------------------------------- Activate office ------------------------------/> */

    public function activate(
        Request $request,
        Office $office
    ): RedirectResponse {
        abort_unless(
            $request->user()?->hasPermission('offices.manage'),
            403
        );

        $office->update([
            'is_active' => true,
        ]);

        return back()->with(
            'success',
            'Office activated.'
        );
    }

    /* <------------------------------------------- Deactivate office ------------------------------/> */

    public function deactivate(
        Request $request,
        Office $office
    ): RedirectResponse {
        abort_unless(
            $request->user()?->hasPermission('offices.manage'),
            403
        );

        if (
            $office->users()
            ->where('status', 'active')
            ->exists()
        ) {
            return back()->with(
                'error',
                'This office cannot be deactivated while active users are assigned to it.'
            );
        }

        $office->update([
            'is_active' => false,
        ]);

        return back()->with(
            'success',
            'Office deactivated.'
        );
    }

    /* <------------------------------------------- Delete office ------------------------------/> */

    public function destroy(
        Request $request,
        Office $office
    ): RedirectResponse {
        abort_unless(
            $request->user()?->hasPermission('offices.manage'),
            403
        );

        if ($office->users()->exists()) {
            return back()->with(
                'error',
                'This office cannot be removed because user accounts are assigned to it.'
            );
        }

        $office->delete();

        return redirect()
            ->route('admin.offices.index')
            ->with(
                'success',
                'Office removed successfully.'
            );
    }
}
