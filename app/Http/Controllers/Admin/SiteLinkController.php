<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', SiteLink::class);

        $q = trim((string) $request->query('q', ''));

        $items = SiteLink::query()
            ->when($q !== '', function (Builder $query) use ($q) {
                $pola = '%'.$q.'%';
                $query->where(function (Builder $sub) use ($pola) {
                    $sub->whereLike('label', $pola)
                        ->orWhereLike('url', $pola)
                        ->orWhereLike('kategori', $pola);
                });
            })
            ->orderBy('urutan')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tautan.index', [
            'items' => $items,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', SiteLink::class);

        return view('admin.tautan.create', [
            'link' => new SiteLink(['urutan' => 0, 'status_aktif' => true]),
        ]);
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? 0;

        SiteLink::query()->create($data);

        return redirect()
            ->route('admin.tautan.index')
            ->with('status', 'Tautan berhasil ditambahkan.');
    }

    public function edit(SiteLink $link): View
    {
        $this->authorize('update', $link);

        return view('admin.tautan.edit', [
            'link' => $link,
        ]);
    }

    public function update(SiteLinkRequest $request, SiteLink $link): RedirectResponse
    {
        $this->authorize('update', $link);

        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? 0;

        $link->update($data);

        return redirect()
            ->route('admin.tautan.index')
            ->with('status', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $link): RedirectResponse
    {
        $this->authorize('delete', $link);

        $link->delete();

        return redirect()
            ->route('admin.tautan.index')
            ->with('status', 'Tautan berhasil dihapus.');
    }
}
