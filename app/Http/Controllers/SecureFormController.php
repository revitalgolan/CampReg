<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SecureSubmission;

class SecureFormController extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|email',
            'encrypted_data' => 'required|string'
        ]);

        SecureSubmission::create([
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'encrypted_data' => $request->encrypted_data
        ]);

        return "הטופס נשלח ונשמר בהצלחה.";
    }
}
