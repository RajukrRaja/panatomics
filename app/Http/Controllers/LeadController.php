<?php

namespace App\Http\Controllers;

use App\Models\Lead;

use App\Models\LeadStatus;

use App\Models\LeadSource;

use App\Models\LeadPipeline;

use App\Models\LeadPipelineStage;

use App\Models\User;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\Log;

use Illuminate\Validation\Rule;

use Illuminate\Support\Facades\Validator;

class LeadController extends Controller

{



    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:191'],
            'status_id' => ['nullable', 'integer', Rule::exists('lead_statuses', 'id')],
            'source_id' => ['nullable', 'integer', Rule::exists('lead_sources', 'id')],
            'priority' => ['nullable', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'industry' => ['nullable', 'string', 'max:100'],
            'contact_filter' => ['nullable', Rule::in(['not_contacted', 'contacted'])],
            'follow_up_filter' => ['nullable', Rule::in(['overdue', 'today', 'upcoming', 'none'])],
            'per_page' => ['nullable', Rule::in(['25', '100', '200', '500', 'all'])],
            'date_filter' => ['nullable', Rule::in(['today', 'weekly', 'monthly', 'custom'])],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
        ]);

        $query = Lead::with([
            'status',
            'source',
            'pipeline',
            'pipelineStage',
            'assignee',
        ]);

        $this->applyLeadDateFilter($query, $request);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('alternate_phone', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('state', 'like', "%{$search}%")
                    ->orWhere('industry', 'like', "%{$search}%");
            });
        }

        foreach (['status_id', 'source_id', 'priority'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->input($filter));
            }
        }

        foreach (['city', 'state', 'industry'] as $filter) {
            if ($request->filled($filter)) {
                $value = trim($request->input($filter));
                $query->where($filter, $value);
            }
        }

        if ($request->input('contact_filter') === 'not_contacted') {
            $query->whereNull('last_contacted_at');
        } elseif ($request->input('contact_filter') === 'contacted') {
            $query->whereNotNull('last_contacted_at');
        }

        $now = now();
        switch ($request->input('follow_up_filter')) {
            case 'overdue':
                $query->whereNotNull('next_follow_up_at')
                    ->where('next_follow_up_at', '<', $now);
                break;
            case 'today':
                $query->whereNotNull('next_follow_up_at')
                    ->whereBetween('next_follow_up_at', [$now->copy()->startOfDay(), $now->copy()->endOfDay()]);
                break;
            case 'upcoming':
                $query->whereNotNull('next_follow_up_at')
                    ->where('next_follow_up_at', '>', $now->copy()->endOfDay());
                break;
            case 'none':
                $query->whereNull('next_follow_up_at');
                break;
        }

        $query->latest();

        $perPage = $request->input('per_page', '25');

        if ($perPage === 'all') {
            // Keep a paginator-compatible object because the Blade view calls total(),
            // currentPage(), lastPage(), hasPages() and links().
            $allLeads = $query->get();
            $total = $allLeads->count();
            $leads = new \Illuminate\Pagination\LengthAwarePaginator(
                $allLeads,
                $total,
                max($total, 1),
                1,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]
            );
        } else {
            $leads = $query->paginate((int) $perPage)->withQueryString();
        }

        $statuses = LeadStatus::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $sources = LeadSource::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Populate filter dropdowns from values already stored in leads.
        $cities = Lead::query()->whereNotNull('city')->whereRaw("TRIM(city) <> ''")
            ->select('city')->distinct()->orderBy('city')->pluck('city')->all();
        $states = Lead::query()->whereNotNull('state')->whereRaw("TRIM(state) <> ''")
            ->select('state')->distinct()->orderBy('state')->pluck('state')->all();
        $industries = Lead::query()->whereNotNull('industry')->whereRaw("TRIM(industry) <> ''")
            ->select('industry')->distinct()->orderBy('industry')->pluck('industry')->all();

        return view('admin.leads.index', compact(
            'leads', 'statuses', 'sources', 'cities', 'states', 'industries'
        ));
    }

    public function create()

    {

        $statuses = LeadStatus::where('is_active', true)

            ->orderBy('sort_order')

            ->get();

        $sources = LeadSource::where('is_active', true)

            ->orderBy('name')

            ->get();

        $pipelines = LeadPipeline::where('is_active', true)

            ->orderByDesc('is_default')

            ->orderBy('name')

            ->get();

        $stages = LeadPipelineStage::where('is_active', true)

            ->orderBy('sort_order')

            ->get();

        $users = User::orderBy('name')->get();

        return view('admin.leads.create', compact(

            'statuses',

            'sources',

            'pipelines',

            'stages',

            'users'

        ));

    }



    public function store(Request $request)

    {

        $validated = $this->validateLead($request);

        $userId = $request->user()->id;

        $validated['created_by'] = $userId;

        $validated['updated_by'] = $userId;

        $validated['capture_method'] = 'manual';

        if (!empty($validated['status_id'])) {

            $status = LeadStatus::find($validated['status_id']);

            if ($status && $status->is_won) {

                $validated['converted_at'] = now();

                $validated['converted_by'] = $userId;

            }

        }

        DB::transaction(function () use ($validated, $userId) {

            $lead = Lead::create($validated);

            if ($lead->status_id) {

               DB::table('lead_status_histories')->insert([

    'lead_id'        => $lead->id,

    'from_status_id' => null,

    'to_status_id'   => $lead->status_id,

    'changed_by'     => auth()->id(),

    'remarks'        => 'CSV import',

    'changed_at'     => now(),

    'created_at'     => now(),

    'updated_at'     => now(),

]);

            }

        });

        return redirect('/admin/leads')

            ->with('success', 'Lead created successfully.');

    }



    public function show(Lead $lead)

    {

        $lead->load([

            'status',

            'source',

            'pipeline',

            'pipelineStage',

            'assignee',

            'creator',

            'updater',

            'notes',

            'activities',

            'tasks',

            'deals',

            'attachments',

            'statusHistories',

            'tags',

        ]);

        return view('admin.leads.show', compact('lead'));

    }



    public function edit(Lead $lead)

    {

        $statuses = LeadStatus::where('is_active', true)

            ->orderBy('sort_order')

            ->get();

        $sources = LeadSource::where('is_active', true)

            ->orderBy('name')

            ->get();

        $pipelines = LeadPipeline::where('is_active', true)

            ->orderByDesc('is_default')

            ->orderBy('name')

            ->get();

        $stages = LeadPipelineStage::where('is_active', true)

            ->orderBy('sort_order')

            ->get();

        $users = User::orderBy('name')->get();

        return view('admin.leads.edit', compact(

            'lead',

            'statuses',

            'sources',

            'pipelines',

            'stages',

            'users'

        ));

    }



    public function update(Request $request, Lead $lead)

    {

        $validated = $this->validateLead($request);

        $oldStatusId = $lead->status_id;

        $newStatusId = $validated['status_id'] ?? null;

        $userId = $request->user()->id;

        $validated['updated_by'] = $userId;

        DB::transaction(function () use (

            $lead,

            $validated,

            $oldStatusId,

            $newStatusId,

            $userId

        ) {

            if ($newStatusId != $oldStatusId) {

                $status = $newStatusId

                    ? LeadStatus::find($newStatusId)

                    : null;

                if ($status && $status->is_won) {

                    $validated['converted_at'] = $lead->converted_at ?? now();

                    $validated['converted_by'] = $userId;

                } elseif ($oldStatusId) {

                    $oldStatus = LeadStatus::find($oldStatusId);

                    if ($oldStatus && $oldStatus->is_won) {

                        $validated['converted_at'] = null;

                        $validated['converted_by'] = null;

                    }

                }

                if ($newStatusId) {

                    DB::table('lead_status_histories')->insert([

                        'lead_id' => $lead->id,

                        'from_status_id' => $oldStatusId,

                        'to_status_id' => $newStatusId,

                        'changed_by' => $userId,

                        'remarks' => 'Lead status updated',

                        'changed_at' => now(),

                        'created_at' => now(),

                        'updated_at' => now(),

                    ]);

                }

            }

            $lead->update($validated);

        });

        return redirect('/admin/leads/' . $lead->id)

            ->with('success', 'Lead updated successfully.');

    }



    public function destroy(Lead $lead)

    {

        $lead->delete();

        return redirect('/admin/leads')

            ->with('success', 'Lead deleted successfully.');

    }







    public function exportCsv(Request $request)

    {

        $query = Lead::query();

        $this->applyLeadDateFilter($query, $request);

        if ($request->filled('search')) {

            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {

                $q->where('first_name', 'like', "%{$search}%")

                    ->orWhere('last_name', 'like', "%{$search}%")

                    ->orWhere('email', 'like', "%{$search}%")

                    ->orWhere('phone', 'like', "%{$search}%")

                    ->orWhere('company_name', 'like', "%{$search}%");

            });

        }



        foreach (['status_id', 'source_id', 'priority'] as $filter) {

            if ($request->filled($filter)) {

                $query->where($filter, $request->input($filter));

            }

        }



        foreach (['city', 'state', 'industry'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, 'like', '%' . trim($request->input($filter)) . '%');
            }
        }

        if ($request->input('contact_filter') === 'not_contacted') {
            $query->whereNull('last_contacted_at');
        } elseif ($request->input('contact_filter') === 'contacted') {
            $query->whereNotNull('last_contacted_at');
        }

        $now = now();
        switch ($request->input('follow_up_filter')) {
            case 'overdue':
                $query->whereNotNull('next_follow_up_at')->where('next_follow_up_at', '<', $now);
                break;
            case 'today':
                $query->whereNotNull('next_follow_up_at')
                    ->whereBetween('next_follow_up_at', [$now->copy()->startOfDay(), $now->copy()->endOfDay()]);
                break;
            case 'upcoming':
                $query->whereNotNull('next_follow_up_at')->where('next_follow_up_at', '>', $now->copy()->endOfDay());
                break;
            case 'none':
                $query->whereNull('next_follow_up_at');
                break;
        }

        $columns = [

            'id', 'first_name', 'last_name', 'email', 'phone',

            'alternate_phone', 'job_title', 'company_name', 'company_website',

            'industry', 'company_size', 'address_line_1', 'address_line_2',

            'city', 'state', 'postal_code', 'country', 'status_id',

            'source_id', 'pipeline_id', 'pipeline_stage_id', 'estimated_value',

            'currency', 'score', 'priority', 'assigned_to', 'next_follow_up_at',

            'last_contacted_at', 'description', 'lost_reason', 'email_consent',

            'sms_consent', 'capture_method', 'created_at', 'updated_at',

        ];



        $filename = 'leads-' . now()->format('Y-m-d-His') . '.csv';



        return response()->streamDownload(function () use ($query, $columns) {

            $output = fopen('php://output', 'w');

            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, $columns);



            $query->orderBy('id')->chunk(500, function ($leads) use ($output, $columns) {

                foreach ($leads as $lead) {

                    $row = [];

                    foreach ($columns as $column) {

                        // Do not export the old primary key for re-import.

                        $row[] = $column === 'id' ? '' : ($lead->{$column} ?? '');

                    }

                    fputcsv($output, $row);

                }

            });



            fclose($output);

        }, $filename, [

            'Content-Type' => 'text/csv; charset=UTF-8',

            'Cache-Control' => 'no-store, no-cache',

        ]);

    }









public function importCsv(\Illuminate\Http\Request $request)

{

    $request->validate([

        'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],

    ]);



    $file = $request->file('csv_file');

    $handle = fopen($file->getRealPath(), 'r');



    if ($handle === false) {

        return redirect('/admin/leads')

            ->with('error', 'Unable to open the CSV file.');

    }



    $imported = 0;

    $skipped = 0;

    $errors = [];

    $rowNumber = 0;



    try {

        $headers = fgetcsv($handle);



        if ($headers === false) {

            return redirect('/admin/leads')

                ->with('error', 'The CSV file is empty.');

        }



        // Normalize CSV headers and remove UTF-8 BOM.

        $headers = array_map(function ($header) {

            $header = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header);



            return strtolower(trim($header));

        }, $headers);



        if (count($headers) !== count(array_unique($headers))) {

            return redirect('/admin/leads')

                ->with('error', 'The CSV contains duplicate column headers.');

        }



        if (!in_array('first_name', $headers, true)) {

            return redirect('/admin/leads')

                ->with('error', 'CSV must contain a first_name column.');

        }



        $defaultStatusId = \App\Models\LeadStatus::query()->value('id');



        if (!$defaultStatusId) {

            return redirect('/admin/leads')

                ->with('error', 'Please create a lead status before importing leads.');

        }



        while (($values = fgetcsv($handle)) !== false) {

            $rowNumber++;



            // Skip completely empty rows.

            if (count(array_filter($values, function ($value) {

                return trim((string) $value) !== '';

            })) === 0) {

                continue;

            }



            if (count($values) !== count($headers)) {

                $skipped++;

                $errors[] = "CSV row {$rowNumber}: Column count does not match the header.";

                continue;

            }



            $row = array_combine($headers, $values);



            if ($row === false) {

                $skipped++;

                $errors[] = "CSV row {$rowNumber}: Unable to read row.";

                continue;

            }



            // Trim values and convert blank strings to null.

            foreach ($row as $key => $value) {

                $value = trim((string) $value);

                $row[$key] = $value === '' ? null : $value;

            }



            // Normalize website URLs.

            if (!empty($row['company_website'])) {

                $website = $row['company_website'];



                if (!preg_match('#^https?://#i', $website)) {

                    $website = 'https://' . $website;

                }



                $row['company_website'] = $website;

            }



            // Apply default status when CSV status_id is blank.

            if (empty($row['status_id'])) {

                $row['status_id'] = $defaultStatusId;

            }



            // Normalize optional foreign keys.

            foreach ([

                'source_id',

                'pipeline_id',

                'pipeline_stage_id',

                'assigned_to',

            ] as $field) {

                if (!isset($row[$field]) || $row[$field] === '') {

                    $row[$field] = null;

                }

            }



            // Defaults for optional fields.

            $row['currency'] = strtoupper($row['currency'] ?? 'INR');

            $row['priority'] = strtolower($row['priority'] ?? 'medium');



            if (!isset($row['email_consent']) || $row['email_consent'] === null) {

                $row['email_consent'] = 0;

            }



            if (!isset($row['sms_consent']) || $row['sms_consent'] === null) {

                $row['sms_consent'] = 0;

            }



            $validator = \Illuminate\Support\Facades\Validator::make(

                $row,

                [

                    'first_name' => ['required', 'string', 'max:100'],

                    'last_name' => ['nullable', 'string', 'max:100'],

                    'email' => ['nullable', 'email', 'max:191'],

                    'phone' => ['nullable', 'string', 'max:30'],

                    'alternate_phone' => ['nullable', 'string', 'max:30'],

                    'job_title' => ['nullable', 'string', 'max:150'],



                    'company_name' => ['nullable', 'string', 'max:191'],

                    'company_website' => ['nullable', 'url', 'max:255'],

                    'industry' => ['nullable', 'string', 'max:100'],

                    'company_size' => ['nullable', 'string', 'max:50'],



                    'address_line_1' => ['nullable', 'string', 'max:255'],

                    'address_line_2' => ['nullable', 'string', 'max:255'],

                    'city' => ['nullable', 'string', 'max:100'],

                    'state' => ['nullable', 'string', 'max:100'],

                    'postal_code' => ['nullable', 'string', 'max:20'],

                    'country' => ['nullable', 'string', 'max:100'],



                    'status_id' => [

                        'required',

                        'integer',

                        \Illuminate\Validation\Rule::exists('lead_statuses', 'id'),

                    ],



                    'source_id' => [

                        'nullable',

                        'integer',

                        \Illuminate\Validation\Rule::exists('lead_sources', 'id'),

                    ],



                    'pipeline_id' => [

                        'nullable',

                        'integer',

                        \Illuminate\Validation\Rule::exists('lead_pipelines', 'id'),

                    ],



                    'pipeline_stage_id' => [

                        'nullable',

                        'integer',

                        \Illuminate\Validation\Rule::exists('lead_pipeline_stages', 'id'),

                    ],



                    'estimated_value' => ['nullable', 'numeric', 'min:0'],

                    'currency' => ['required', 'string', 'size:3'],

                    'score' => ['nullable', 'integer', 'min:0', 'max:255'],



                    'priority' => [

                        'required',

                        \Illuminate\Validation\Rule::in([

                            'low',

                            'medium',

                            'high',

                            'urgent',

                        ]),

                    ],



                    'assigned_to' => [

                        'nullable',

                        'integer',

                        \Illuminate\Validation\Rule::exists('users', 'id'),

                    ],



                    'next_follow_up_at' => ['nullable', 'date'],

                    'last_contacted_at' => ['nullable', 'date'],

                    'description' => ['nullable', 'string'],

                    'lost_reason' => ['nullable', 'string'],



                    'email_consent' => [

                        'required',

                        \Illuminate\Validation\Rule::in([0, 1, '0', '1']),

                    ],



                    'sms_consent' => [

                        'required',

                        \Illuminate\Validation\Rule::in([0, 1, '0', '1']),

                    ],

                ]

            );



            if ($validator->fails()) {

                $skipped++;



                $errors[] = "CSV row {$rowNumber}: " .

                    implode('; ', $validator->errors()->all());



                continue;

            }



            $data = $validator->validated();



            // Skip duplicate emails.

            if (!empty($data['email'])) {

                $duplicate = \App\Models\Lead::query()

                    ->where('email', $data['email'])

                    ->exists();



                if ($duplicate) {

                    $skipped++;

                    $errors[] = "CSV row {$rowNumber}: Email already exists.";

                    continue;

                }

            }



            try {

                \Illuminate\Support\Facades\DB::transaction(function () use (

                    $data,

                    &$imported,

                    $rowNumber

                ) {

                    $userId = auth()->id();



                    $lead = new \App\Models\Lead();

                    $lead->fill($data);

                    $lead->created_by = $userId;

                    $lead->updated_by = $userId;

                    $lead->capture_method = 'manual';



                    $status = \App\Models\LeadStatus::find($data['status_id']);



                    if ($status && $status->is_won) {

                        $lead->converted_at = now();

                        $lead->converted_by = $userId;

                    }



                    $lead->save();



                    /*

                     * FIX:

                     * Use from_status_id and to_status_id instead

                     * of the nonexistent status_id history column.

                     */

                    \Illuminate\Support\Facades\DB::table('lead_status_histories')

                        ->insert([

                            'lead_id' => $lead->id,

                            'from_status_id' => null,

                            'to_status_id' => $lead->status_id,

                            'changed_by' => $userId,

                            'remarks' => 'Lead created via CSV import',

                            'changed_at' => now(),

                        ]);



                    $imported++;

                });

            } catch (\Throwable $e) {

                $skipped++;



                \Illuminate\Support\Facades\Log::error(

                    'Lead CSV import row failed',

                    [

                        'row' => $rowNumber,

                        'error' => $e->getMessage(),

                    ]

                );



                $errors[] = "CSV row {$rowNumber}: Import failed. Check the application log.";

            }

        }

    } finally {

        if (is_resource($handle)) {

            fclose($handle);

        }

    }



    return redirect('/admin/leads')

        ->with(

            'success',

            "CSV import completed. Imported: {$imported}. Skipped: {$skipped}."

        )

        ->with('csv_import_errors', array_slice($errors, 0, 100));

}













    /*

     * Feature 1: Bulk assign selected leads to a team member.

     * Route: POST /admin/leads/bulk-assign

     */

    public function bulkAssign(Request $request)

    {

        $validated = $request->validate([

            'lead_ids' => ['required', 'array', 'min:1'],

            'lead_ids.*' => ['required', 'integer', Rule::exists('leads', 'id')],

            'assigned_to' => ['nullable', 'integer', Rule::exists('users', 'id')],

        ]);



        $updated = Lead::whereIn('id', $validated['lead_ids'])->update([

            'assigned_to' => $validated['assigned_to'] ?? null,

            'updated_by' => $request->user()->id,

            'updated_at' => now(),

        ]);



        return back()->with('success', "{$updated} lead(s) assigned successfully.");

    }



    /*

     * Feature 2: Bulk change the status of selected leads and record history.

     * Route: POST /admin/leads/bulk-status

     */

    public function bulkUpdateStatus(Request $request)

    {

        $validated = $request->validate([

            'lead_ids' => ['required', 'array', 'min:1'],

            'lead_ids.*' => ['required', 'integer', Rule::exists('leads', 'id')],

            'status_id' => ['required', 'integer', Rule::exists('lead_statuses', 'id')],

            'remarks' => ['nullable', 'string', 'max:500'],

        ]);



        $userId = $request->user()->id;

        $status = LeadStatus::findOrFail($validated['status_id']);

        $updated = 0;



        DB::transaction(function () use ($validated, $userId, $status, &$updated) {

            $leads = Lead::whereIn('id', $validated['lead_ids'])->get();

            foreach ($leads as $lead) {

                if ((int) $lead->status_id === (int) $status->id) {

                    continue;

                }



                $oldStatusId = $lead->status_id;

                $lead->status_id = $status->id;

                $lead->updated_by = $userId;



                if ($status->is_won) {

                    $lead->converted_at = $lead->converted_at ?? now();

                    $lead->converted_by = $userId;

                } else {

                    $oldStatus = $oldStatusId ? LeadStatus::find($oldStatusId) : null;

                    if ($oldStatus && $oldStatus->is_won) {

                        $lead->converted_at = null;

                        $lead->converted_by = null;

                    }

                }



                $lead->save();

          DB::table('lead_status_histories')->insert([

    'lead_id'       => $lead->id,

    'from_status_id' => $oldStatusId,

    'to_status_id'   => $status->id,

    'changed_by'    => $userId,

    'remarks'       => $validated['remarks'] ?? 'Bulk status update',

    'changed_at'    => now(),

    'created_at'    => now(),

    'updated_at'    => now(),

]);

                $updated++;

            }

        });



        return back()->with('success', "Status updated for {$updated} lead(s).");

    }



    /*

     * Feature 3: Bulk update priority for selected leads.

     * Route: POST /admin/leads/bulk-priority

     */

    public function bulkUpdatePriority(Request $request)

    {

        $validated = $request->validate([

            'lead_ids' => ['required', 'array', 'min:1'],

            'lead_ids.*' => ['required', 'integer', Rule::exists('leads', 'id')],

            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'urgent'])],

        ]);



        $updated = Lead::whereIn('id', $validated['lead_ids'])->update([

            'priority' => $validated['priority'],

            'updated_by' => $request->user()->id,

            'updated_at' => now(),

        ]);



        return back()->with('success', "Priority updated for {$updated} lead(s).");

    }



    /*

     * Feature 4: Bulk soft-delete selected leads.

     * Route: DELETE /admin/leads/bulk-delete

     */

    public function bulkDelete(Request $request)

    {

        $validated = $request->validate([

            'lead_ids' => ['required', 'array', 'min:1'],

            'lead_ids.*' => ['required', 'integer', Rule::exists('leads', 'id')],

        ]);



        $deleted = Lead::whereIn('id', $validated['lead_ids'])->delete();



        return back()->with('success', "{$deleted} lead(s) deleted successfully.");

    }



    /*

     * Feature 5: Find possible duplicates by email and/or phone.

     * Route: GET /admin/leads/duplicate-check?email=...&phone=...

     */

    public function duplicateCheck(Request $request)

    {

        $validated = $request->validate([

            'email' => ['nullable', 'email', 'max:191', 'required_without:phone'],

            'phone' => ['nullable', 'string', 'max:30', 'required_without:email'],

            'exclude_id' => ['nullable', 'integer', Rule::exists('leads', 'id')],

        ]);



        $query = Lead::query()->with(['status', 'source', 'assignee']);

        if (!empty($validated['exclude_id'])) {

            $query->where('id', '!=', $validated['exclude_id']);

        }

        $query->where(function ($q) use ($validated) {

            if (!empty($validated['email'])) {

                $q->orWhere('email', trim($validated['email']));

            }

            if (!empty($validated['phone'])) {

                $q->orWhere('phone', trim($validated['phone']));

            }

        });



        return response()->json([

            'has_duplicates' => (clone $query)->exists(),

            'count' => (clone $query)->count(),

            'leads' => $query->limit(20)->get(),

        ]);

    }



    /*

     * Feature 6: Lead dashboard statistics.

     * Route: GET /admin/leads/stats

     */

    public function stats()

    {

        $today = now()->toDateString();



        return response()->json([

            'total' => Lead::count(),

            'created_today' => Lead::whereDate('created_at', $today)->count(),

            'high_priority' => Lead::whereIn('priority', ['high', 'urgent'])->count(),

            'unassigned' => Lead::whereNull('assigned_to')->count(),

            'overdue_follow_ups' => Lead::whereNotNull('next_follow_up_at')

                ->where('next_follow_up_at', '<', now())->count(),

            'by_status' => Lead::query()

                ->leftJoin('lead_statuses', 'leads.status_id', '=', 'lead_statuses.id')

                ->selectRaw('leads.status_id, lead_statuses.name as status_name, COUNT(leads.id) as total')

                ->groupBy('leads.status_id', 'lead_statuses.name')

                ->orderByDesc('total')->get(),

            'by_priority' => Lead::selectRaw('priority, COUNT(*) as total')

                ->groupBy('priority')->orderByDesc('total')->get(),

        ]);

    }



    /*

     * Feature 7: List upcoming follow-ups.

     * Route: GET /admin/leads/follow-ups/upcoming?days=7

     */

    public function upcomingFollowUps(Request $request)

    {

        $validated = $request->validate([

            'days' => ['nullable', 'integer', 'min:1', 'max:90'],

            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],

        ]);

        $days = (int) ($validated['days'] ?? 7);



        $leads = Lead::with(['status', 'source', 'assignee'])

            ->whereNotNull('next_follow_up_at')

            ->whereBetween('next_follow_up_at', [now(), now()->copy()->addDays($days)->endOfDay()])

            ->orderBy('next_follow_up_at')

            ->paginate((int) ($validated['per_page'] ?? 20));



        return response()->json($leads);

    }



    /*

     * Feature 8: List overdue follow-ups.

     * Route: GET /admin/leads/follow-ups/overdue

     */

    public function overdueFollowUps(Request $request)

    {

        $validated = $request->validate([

            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],

        ]);



        $leads = Lead::with(['status', 'source', 'assignee'])

            ->whereNotNull('next_follow_up_at')

            ->where('next_follow_up_at', '<', now())

            ->orderBy('next_follow_up_at')

            ->paginate((int) ($validated['per_page'] ?? 20));



        return response()->json($leads);

    }



    /*

     * Feature 9: Mark a lead as contacted and optionally schedule a follow-up.

     * Route: POST /admin/leads/{lead}/mark-contacted

     */

    public function markContacted(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'last_contacted_at' => ['nullable', 'date'],
            'next_follow_up_at' => ['nullable', 'date', 'after_or_equal:last_contacted_at'],
        ]);

        $contactedStatus = LeadStatus::query()
            ->whereRaw('LOWER(name) = ?', ['contacted'])
            ->first();

        if (!$contactedStatus) {
            return back()->with('error', 'Contacted status was not found. Please create it in Lead Status settings.');
        }

        $userId = $request->user()->id;

        DB::transaction(function () use ($lead, $validated, $contactedStatus, $userId) {
            $oldStatusId = $lead->status_id;
            $lead->status_id = $contactedStatus->id;
            $lead->last_contacted_at = $validated['last_contacted_at'] ?? now();
            $lead->updated_by = $userId;

            if (array_key_exists('next_follow_up_at', $validated)) {
                $lead->next_follow_up_at = $validated['next_follow_up_at'];
            }

            $lead->save();

            if ((int) $oldStatusId !== (int) $contactedStatus->id) {
                DB::table('lead_status_histories')->insert([
                    'lead_id' => $lead->id,
                    'from_status_id' => $oldStatusId,
                    'to_status_id' => $contactedStatus->id,
                    'changed_by' => $userId,
                    'remarks' => 'Manually marked as Contacted after WhatsApp message',
                    'changed_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'Lead marked as Contacted and contact activity recorded.');
    }

    /*

     * Feature 10: Download a CSV template that matches importCsv().

     * Route: GET /admin/leads/import-template

     */

    public function downloadCsvTemplate()

    {

        $columns = [

            'first_name', 'last_name', 'email', 'phone', 'alternate_phone',

            'job_title', 'company_name', 'company_website', 'industry',

            'company_size', 'address_line_1', 'address_line_2', 'city',

            'state', 'postal_code', 'country', 'status_id', 'source_id',

            'pipeline_id', 'pipeline_stage_id', 'estimated_value', 'currency',

            'score', 'priority', 'assigned_to', 'next_follow_up_at',

            'last_contacted_at', 'description', 'lost_reason', 'email_consent',

            'sms_consent',

        ];



        return response()->streamDownload(function () use ($columns) {

            $output = fopen('php://output', 'w');

            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, $columns);

            fputcsv($output, array_fill(0, count($columns), ''));

            fclose($output);

        }, 'lead-import-template.csv', [

            'Content-Type' => 'text/csv; charset=UTF-8',

            'Cache-Control' => 'no-store, no-cache',

        ]);

    }





public function sendEmail(Request $request, Lead $lead)

{

    $validated = $request->validate([

        'subject' => ['required', 'string', 'max:255'],

        'message' => ['required', 'string', 'max:10000'],

    ]);



    if (

        empty($lead->email) ||

        !filter_var($lead->email, FILTER_VALIDATE_EMAIL)

    ) {

        return back()

            ->withInput()

            ->with('error', 'This lead does not have a valid email address.');

    }



    $leadName = trim(

        ($lead->first_name ?? '') . ' ' .

        ($lead->last_name ?? '')

    );



    if ($leadName === '') {

        $leadName = $lead->company ?? $lead->name ?? 'there';

    }



    $subject = trim($validated['subject']);

    $emailBody = trim($validated['message']);



    try {

        Mail::send(

            'emails.leads.contact',

            [

                'subject'        => $subject,

                'leadName'       => $leadName,

                'emailBody'      => $emailBody,

                'messageHtml'    => nl2br(e($emailBody)),

                'recipient'      => $lead->email,

                'senderName'     => auth()->user()->name

                    ?? 'Panatomics Team',

                'appName'        => config('app.name', 'Panatomics'),

                'companyWebsite' => config('app.url'),

            ],

            function ($mail) use ($lead, $leadName, $subject) {

                $mail->to($lead->email, $leadName);

                $mail->subject($subject);

            }

        );



        $contactedStatus = LeadStatus::query()
            ->whereRaw('LOWER(name) = ?', ['contacted'])
            ->first();

        DB::transaction(function () use ($lead, $contactedStatus, $request) {
            $oldStatusId = $lead->status_id;
            $lead->last_contacted_at = now();
            $lead->updated_by = $request->user()->id;

            if ($contactedStatus) {
                $lead->status_id = $contactedStatus->id;
            }

            $lead->save();

            if ($contactedStatus && (int) $oldStatusId !== (int) $contactedStatus->id) {
                DB::table('lead_status_histories')->insert([
                    'lead_id' => $lead->id,
                    'from_status_id' => $oldStatusId,
                    'to_status_id' => $contactedStatus->id,
                    'changed_by' => $request->user()->id,
                    'remarks' => 'Status changed automatically after email sent successfully',
                    'changed_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        if (!$contactedStatus) {
            Log::warning('Contacted lead status not found after email send.', [
                'lead_id' => $lead->id,
            ]);
        }

        return back()->with(
            'success',
            'Email sent successfully to ' . $lead->email .
            ($contactedStatus ? '. Lead status updated to Contacted.' : '.')
        );

        } catch (\Throwable $e) {

        Log::error('Failed to send lead email.', [

            'lead_id'   => $lead->id,

            'recipient' => $lead->email,

            'exception' => get_class($e),

            'error'     => $e->getMessage(),

        ]);



        return back()

            ->withInput()

            ->with(

                'error',

                'Email could not be sent. Please check the application log.'

            );

    }

}



    private function applyLeadDateFilter($query, Request $request): void
    {
        $dateFilter = $request->input('date_filter');

        if ($dateFilter === 'today') {
            $query->whereDate('created_at', today());
            return;
        }

        if ($dateFilter === 'weekly') {
            $query->whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek(),
            ]);
            return;
        }

        if ($dateFilter === 'monthly') {
            $query->whereBetween('created_at', [
                now()->startOfMonth(),
                now()->endOfMonth(),
            ]);
            return;
        }

        if ($dateFilter === 'custom') {
            $dateFrom = $request->input('date_from');
            $dateTo = $request->input('date_to');

            if ($dateFrom && $dateTo) {
                $query->whereBetween('created_at', [
                    \Illuminate\Support\Carbon::parse($dateFrom)->startOfDay(),
                    \Illuminate\Support\Carbon::parse($dateTo)->endOfDay(),
                ]);
                return;
            }

            if ($dateFrom) {
                $query->where('created_at', '>=', \Illuminate\Support\Carbon::parse($dateFrom)->startOfDay());
            }

            if ($dateTo) {
                $query->where('created_at', '<=', \Illuminate\Support\Carbon::parse($dateTo)->endOfDay());
            }
        }
    }

    private function validateLead(Request $request): array

    {

        return $request->validate([

            'first_name' => ['required', 'string', 'max:100'],

            'last_name' => ['nullable', 'string', 'max:100'],

            'email' => ['nullable', 'email', 'max:191'],

            'phone' => ['nullable', 'string', 'max:30'],

            'alternate_phone' => ['nullable', 'string', 'max:30'],

            'job_title' => ['nullable', 'string', 'max:150'],

            'company_name' => ['nullable', 'string', 'max:191'],

            'company_website' => ['nullable', 'url', 'max:255'],

            'industry' => ['nullable', 'string', 'max:100'],

            'company_size' => ['nullable', 'string', 'max:50'],

            'address_line_1' => ['nullable', 'string', 'max:255'],

            'address_line_2' => ['nullable', 'string', 'max:255'],

            'city' => ['nullable', 'string', 'max:100'],

            'state' => ['nullable', 'string', 'max:100'],

            'postal_code' => ['nullable', 'string', 'max:20'],

            'country' => ['nullable', 'string', 'max:100'],

            'status_id' => [

                'nullable',

                'integer',

                Rule::exists('lead_statuses', 'id'),

            ],

            'source_id' => [

                'nullable',

                'integer',

                Rule::exists('lead_sources', 'id'),

            ],

            'pipeline_id' => [

                'nullable',

                'integer',

                Rule::exists('lead_pipelines', 'id'),

            ],

            'pipeline_stage_id' => [

                'nullable',

                'integer',

                Rule::exists('lead_pipeline_stages', 'id')

                    ->where(function ($query) use ($request) {

                        if ($request->filled('pipeline_id')) {

                            $query->where(

                                'pipeline_id',

                                $request->input('pipeline_id')

                            );

                        }

                    }),

            ],

            'estimated_value' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],

            'currency' => ['required', 'string', 'size:3'],

            'score' => ['nullable', 'integer', 'min:0', 'max:255'],

            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'urgent'])],

            'assigned_to' => [

                'nullable',

                'integer',

                Rule::exists('users', 'id'),

            ],

            'next_follow_up_at' => ['nullable', 'date'],

            'last_contacted_at' => ['nullable', 'date'],

            'description' => ['nullable', 'string'],

            'lost_reason' => ['nullable', 'string'],

            'email_consent' => ['nullable', 'boolean'],

            'sms_consent' => ['nullable', 'boolean'],

        ]);

    }

}
