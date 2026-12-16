<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ApplicationController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:150'],
            'mobile'  => ['required', 'regex:/^(\+91[\s-]?)?[6-9]\d{9}$/'],
            'address' => ['required', 'string', 'max:1000'],
            'email'   => ['nullable', 'email', 'max:190'],
            'urls'    => ['required', 'array', 'max:10'],
            'urls.*'  => ['nullable', 'url', 'max:500'],
        ], [
            'mobile.regex'    => 'कृपया सही 10 अंकों का मोबाइल नंबर दर्ज करें (Enter a valid 10-digit mobile number).',
            'urls.required'   => 'Please add your video link (Instagram, Facebook or X).',
            'urls.*.url'      => 'Please enter a valid link starting with http:// or https://',
        ]);

        $data['urls'] = array_values(array_filter($data['urls']));

        if (empty($data['urls'])) {
            throw ValidationException::withMessages(['urls' => 'Please add your video link (Instagram, Facebook or X).']);
        }

        $data['ip_address'] = $request->ip();
        Application::create($data);

        return response()->json([
            'message' => 'धन्यवाद! आपकी एंट्री सबमिट हो गई है। / Thank you! Your entry has been submitted.',
        ]);
    }
}
