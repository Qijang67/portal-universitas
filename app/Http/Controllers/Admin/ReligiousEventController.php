<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreReligiousEventRequest;
use App\Models\ReligiousEvent;
use App\Support\PortalSampleData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ReligiousEventController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(ReligiousEvent::STATUSES)],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $query = ReligiousEvent::query();

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['q'])) {
            $keyword = '%'.str_replace(['%', '_'], ['\\%', '\\_'], trim($filters['q'])).'%';
            $query->where(function ($q) use ($keyword): void {
                $q->where('title', 'like', $keyword)
                    ->orWhere('category', 'like', $keyword)
                    ->orWhere('location', 'like', $keyword)
                    ->orWhere('speaker', 'like', $keyword);
            });
        }

        return view('admin.religious-events.index', [
            'site' => PortalSampleData::siteInfo(),
            'events' => $query->orderByDesc('event_date')->orderByDesc('updated_at')->get(),
            'counts' => [
                'all' => ReligiousEvent::count(),
                'published' => ReligiousEvent::published()->count(),
                'draft' => ReligiousEvent::where('status', ReligiousEvent::STATUS_DRAFT)->count(),
            ],
            'filters' => [
                'status' => $filters['status'] ?? null,
                'q' => $filters['q'] ?? '',
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.religious-events.form', [
            'site' => PortalSampleData::siteInfo(),
            'event' => new ReligiousEvent(['status' => ReligiousEvent::STATUS_DRAFT]),
            'isEdit' => false,
        ]);
    }

    public function store(StoreReligiousEventRequest $request): RedirectResponse
    {
        $event = new ReligiousEvent($request->validated());
        $event->slug = $this->generateUniqueSlug((string) $request->input('title'));
        $event->save();

        return redirect()
            ->route('admin.religious-events.index')
            ->with('status', 'Agenda berhasil ditambahkan.');
    }

    public function edit(ReligiousEvent $religiousEvent): View
    {
        return view('admin.religious-events.form', [
            'site' => PortalSampleData::siteInfo(),
            'event' => $religiousEvent,
            'isEdit' => true,
        ]);
    }

    public function update(StoreReligiousEventRequest $request, ReligiousEvent $religiousEvent): RedirectResponse
    {
        // Slug sengaja tidak diubah agar tautan publik yang sudah ada tetap valid.
        $religiousEvent->fill($request->validated());
        $religiousEvent->save();

        return redirect()
            ->route('admin.religious-events.index')
            ->with('status', 'Agenda berhasil diperbarui.');
    }

    public function updateStatus(Request $request, ReligiousEvent $religiousEvent): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(ReligiousEvent::STATUSES)],
        ], [
            'status.required' => 'Status publikasi wajib dipilih.',
            'status.in' => 'Status publikasi hanya boleh draft atau published.',
        ]);

        $religiousEvent->update(['status' => $validated['status']]);

        return back()->with(
            'status',
            $validated['status'] === ReligiousEvent::STATUS_PUBLISHED
                ? 'Agenda berhasil dipublikasikan.'
                : 'Agenda dikembalikan ke draft dan disembunyikan dari publik.'
        );
    }

    public function destroy(ReligiousEvent $religiousEvent): RedirectResponse
    {
        $religiousEvent->delete();

        return redirect()
            ->route('admin.religious-events.index')
            ->with('status', 'Agenda berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title): string
    {
        $base = rtrim(Str::limit(Str::slug($title), 200, ''), '-');
        if ($base === '') {
            $base = 'agenda-'.Str::lower(Str::random(8));
        }

        $slug = $base;
        $suffix = 2;

        while (ReligiousEvent::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
