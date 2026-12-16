<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $apply = $request->input('type') === 'apply';
        $themes = array_column(config('contest.themes'), 0);   // Hindi theme titles
        $formats = array_column(config('contest.formats'), 1); // Reel, Short Film...

        $data = $request->validate([
            'type'    => ['required', 'in:apply,contact'],
            'name'    => ['required', 'string', 'max:150'],
            'mobile'  => ['required', 'regex:/^(\+91[\s-]?)?[6-9]\d{9}$/'],
            'address' => ['required', 'string', 'max:1000'],
            'email'   => ['nullable', 'email', 'max:190'],
            'theme'   => [Rule::requiredIf($apply), 'nullable', Rule::in($themes)],
            'format'  => [Rule::requiredIf($apply), 'nullable', Rule::in($formats)],
            'urls'    => ['nullable', 'array', 'max:10'],
            'urls.*'  => ['nullable', 'url', 'max:500'],
        ], [
            'mobile.regex'    => 'कृपया सही 10 अंकों का मोबाइल नंबर दर्ज करें (Enter a valid 10-digit mobile number).',
            'urls.*.url'      => 'Please enter a valid link starting with http:// or https://',
            'theme.required'  => 'Please choose a theme.',
            'format.required' => 'Please choose a video format.',
        ]);

        $data['urls'] = array_values(array_filter($data['urls'] ?? []));

        if ($apply && empty($data['urls'])) {
            throw ValidationException::withMessages(['urls' => 'Please add your video link (Instagram, Facebook or X).']);
        }
        if (! $apply) {
            $data['theme'] = $data['format'] = null;
        }
        $data['ip_address'] = $request->ip();

        Contact::create($data);

        return response()->json(['message' => $apply
            ? 'धन्यवाद! आपका आवेदन मिल गया है। / Thank you! Your application has been received.'
            : 'धन्यवाद! आपकी जानकारी मिल गई है। / Thank you! We have received your message.']);
    }
}
