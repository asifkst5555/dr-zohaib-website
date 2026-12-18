<?php

namespace App\Http\Controllers\Admin;

use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnquiryController extends AdminController
{
    public function index(Request $request)
    {
        $status = $request->string('status')->toString();
        $enquiries = Enquiry::query()
            ->when(array_key_exists($status, Enquiry::STATUSES), fn ($q) => $q->where('status', $status))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', '%'.$request->string('q').'%')
                ->orWhere('phone', 'like', '%'.$request->string('q').'%')))
            ->latest()->paginate(25)->withQueryString();
        $counts = Enquiry::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.enquiries.index', compact('enquiries', 'counts', 'status'));
    }

    public function show(Enquiry $enquiry)
    {
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Enquiry::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);
        if ($data['status'] !== 'new' && ! $enquiry->contacted_at) {
            $data['contacted_at'] = now();
        }
        $enquiry->update($data);

        return back()->with('status', 'Inquiry updated.');
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('status', 'Enquiry deleted.');
    }
}
