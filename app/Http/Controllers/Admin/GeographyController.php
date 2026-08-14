<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Geography\StoreBlguRequest;
use App\Http\Requests\Geography\StoreDistrictRequest;
use App\Http\Requests\Geography\StoreLguRequest;
use App\Http\Requests\Geography\StoreProvinceRequest;
use App\Http\Requests\Geography\UpdateBlguRequest;
use App\Http\Requests\Geography\UpdateDistrictRequest;
use App\Http\Requests\Geography\UpdateLguRequest;
use App\Http\Requests\Geography\UpdateProvinceRequest;
use App\Models\Blgu;
use App\Models\District;
use App\Models\Lgu;
use App\Models\Province;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GeographyController extends Controller
{
    /* <------------------------------------------- Geographic hierarchy ------------------------------/> */

    public function index(Request $request): View
    {
        abort_unless(
            $request->user()?->hasPermission('geography.view'),
            403
        );

        $provinces = Province::query()
            ->withCount([
                'districts',
                'lgus',
            ])
            ->orderBy('name')
            ->get();

        $districts = District::query()
            ->with('province')
            ->withCount('lgus')
            ->orderBy('name')
            ->get();

        $lgus = Lgu::query()
            ->with([
                'province',
                'district',
            ])
            ->withCount('blgus')
            ->orderBy('name')
            ->get();

        $blgus = Blgu::query()
            ->with('lgu')
            ->orderBy('name')
            ->get();

        return view('admin.geography.index', [
            'provinces' => $provinces,
            'districts' => $districts,
            'lgus' => $lgus,
            'blgus' => $blgus,
        ]);
    }

    /* <------------------------------------------- Provinces ------------------------------/> */

    public function storeProvince(
        StoreProvinceRequest $request
    ): RedirectResponse {
        Province::create(
            $request->validated()
        );

        return back()->with(
            'success',
            'Province created successfully.'
        );
    }

    public function updateProvince(
        UpdateProvinceRequest $request,
        Province $province
    ): RedirectResponse {
        $province->update(
            $request->validated()
        );

        return back()->with(
            'success',
            'Province updated successfully.'
        );
    }

    public function destroyProvince(
        Request $request,
        Province $province
    ): RedirectResponse {
        abort_unless(
            $request->user()?->hasPermission('geography.manage'),
            403
        );

        if (
            $province->districts()->exists()
            || $province->lgus()->exists()
            || $province->users()->exists()
        ) {
            return back()->with(
                'error',
                'This province cannot be removed because related records still exist.'
            );
        }

        $province->delete();

        return back()->with(
            'success',
            'Province removed successfully.'
        );
    }

    /* <------------------------------------------- Districts ------------------------------/> */

    public function storeDistrict(
        StoreDistrictRequest $request
    ): RedirectResponse {
        District::create(
            $request->validated()
        );

        return back()->with(
            'success',
            'District created successfully.'
        );
    }

    public function updateDistrict(
        UpdateDistrictRequest $request,
        District $district
    ): RedirectResponse {
        $district->update(
            $request->validated()
        );

        return back()->with(
            'success',
            'District updated successfully.'
        );
    }

    public function destroyDistrict(
        Request $request,
        District $district
    ): RedirectResponse {
        abort_unless(
            $request->user()?->hasPermission('geography.manage'),
            403
        );

        if (
            $district->lgus()->exists()
            || $district->users()->exists()
        ) {
            return back()->with(
                'error',
                'This district cannot be removed because related records still exist.'
            );
        }

        $district->delete();

        return back()->with(
            'success',
            'District removed successfully.'
        );
    }

    /* <------------------------------------------- LGUs ------------------------------/> */

    public function storeLgu(
        StoreLguRequest $request
    ): RedirectResponse {
        Lgu::create(
            $request->validated()
        );

        return back()->with(
            'success',
            'LGU created successfully.'
        );
    }

    public function updateLgu(
        UpdateLguRequest $request,
        Lgu $lgu
    ): RedirectResponse {
        $lgu->update(
            $request->validated()
        );

        return back()->with(
            'success',
            'LGU updated successfully.'
        );
    }

    public function destroyLgu(
        Request $request,
        Lgu $lgu
    ): RedirectResponse {
        abort_unless(
            $request->user()?->hasPermission('geography.manage'),
            403
        );

        if (
            $lgu->blgus()->exists()
            || $lgu->users()->exists()
        ) {
            return back()->with(
                'error',
                'This LGU cannot be removed because related records still exist.'
            );
        }

        $lgu->delete();

        return back()->with(
            'success',
            'LGU removed successfully.'
        );
    }

    /* <------------------------------------------- BLGUs ------------------------------/> */

    public function storeBlgu(
        StoreBlguRequest $request
    ): RedirectResponse {
        Blgu::create(
            $request->validated()
        );

        return back()->with(
            'success',
            'BLGU created successfully.'
        );
    }

    public function updateBlgu(
        UpdateBlguRequest $request,
        Blgu $blgu
    ): RedirectResponse {
        $blgu->update(
            $request->validated()
        );

        return back()->with(
            'success',
            'BLGU updated successfully.'
        );
    }

    public function destroyBlgu(
        Request $request,
        Blgu $blgu
    ): RedirectResponse {
        abort_unless(
            $request->user()?->hasPermission('geography.manage'),
            403
        );

        $blgu->delete();

        return back()->with(
            'success',
            'BLGU removed successfully.'
        );
    }
}