<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $inquiries = $this->filtered($request)->latest()->paginate(25)->withQueryString();

        $counts = Inquiry::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.inquiries.index', [
            'inquiries' => $inquiries,
            'counts' => $counts,
            'statuses' => Inquiry::STATUSES,
        ]);
    }

    public function show(Inquiry $inquiry): View
    {
        if (! $inquiry->read_at) {
            $inquiry->forceFill([
                'read_at' => now(),
                'status' => $inquiry->status === 'new' ? 'read' : $inquiry->status,
            ])->save();
        }

        return view('admin.inquiries.show', ['inquiry' => $inquiry, 'statuses' => Inquiry::STATUSES]);
    }

    public function update(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Inquiry::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $inquiry->update($data);

        return back()->with('admin_status', 'Inquiry updated.');
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')->with('admin_status', 'Inquiry deleted.');
    }

    public function export(Request $request): StreamedResponse
    {
        $columns = ['id', 'created_at', 'status', 'first_name', 'last_name', 'email', 'phone', 'company',
            'website', 'service', 'budget', 'message', 'source_page', 'admin_notes', 'admin_notified_at', 'acknowledged_at', 'mail_error'];

        $query = $this->filtered($request)->latest();

        return response()->streamDownload(function () use ($query, $columns) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel opens it correctly
            fputcsv($out, $columns);
            $query->chunk(500, function ($rows) use ($out, $columns) {
                foreach ($rows as $row) {
                    // Neutralise spreadsheet formula injection.
                    fputcsv($out, array_map(
                        fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v,
                        array_map(fn ($c) => $row->{$c} instanceof \DateTimeInterface ? $row->{$c}->format('Y-m-d H:i:s') : $row->{$c}, $columns),
                    ));
                }
            });
            fclose($out);
        }, 'inquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filtered(Request $request): Builder
    {
        return Inquiry::query()
            ->when($request->filled('status'), fn (Builder $q) => $q->where('status', $request->string('status')))
            ->when($request->filled('q'), function (Builder $q) use ($request) {
                $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $request->string('q')).'%';
                $q->where(fn (Builder $w) => $w
                    ->where('first_name', 'like', $term)
                    ->orWhere('last_name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('company', 'like', $term)
                    ->orWhere('message', 'like', $term));
            });
    }
}
