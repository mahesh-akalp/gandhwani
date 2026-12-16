<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:150'],
            'mobile'   => ['required', 'regex:/^(\+91[\s-]?)?[6-9]\d{9}$/'],
            'address'  => ['required', 'string', 'max:1000'],
            'email'    => ['nullable', 'email', 'max:190'],
            'urls'     => ['nullable', 'array', 'max:10'],
            'urls.*'   => ['nullable', 'url', 'max:500'],
        ], [
            'mobile.regex' => 'कृपया सही 10 अंकों का मोबाइल नंबर दर्ज करें (Enter a valid 10-digit mobile number).',
            'urls.*.url'   => 'Please enter a valid link starting with http:// or https://',
        ]);

        // drop empty link rows
        $data['urls'] = array_values(array_filter($data['urls'] ?? []));
        $data['ip_address'] = $request->ip();

        Contact::create($data);

        return response()->json(['message' => 'धन्यवाद! आपकी जानकारी मिल गई है। / Thank you! We have received your details.']);
    }
}
