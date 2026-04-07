<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FakeJobScanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JobScannerApiController extends Controller
{
    public function scan(Request $request, FakeJobScanner $scanner)
    {
        $validator = Validator::make($request->all(), [
            'title'         => 'required|string|max:255',
            'description'   => 'required|string|min:20',
            'contact_email' => 'nullable|email',
            'url'           => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $analysis = $scanner->analyzePost(
            $request->title,
            $request->description,
            $request->contact_email,
            $request->url
        );

        return response()->json([
            'success'      => true,
            'analysis'     => $analysis,
            'disclaimer'   => 'This is an automated scan. Always verify job offers independently.'
        ]);
    }
}
