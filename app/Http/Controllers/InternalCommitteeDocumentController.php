<?php

namespace App\Http\Controllers;

use App\Models\MemberDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InternalCommitteeDocumentController extends Controller
{
    public function show(Request $request, $id)
    {
        $timestamp = $request->header('X-Committee-Timestamp');
        $signature = $request->header('X-Committee-Signature');

        abort_unless($timestamp && $signature, 401);

        // Reject requests older than 5 minutes.
        abort_unless(
            ctype_digit((string) $timestamp) &&
            abs(time() - (int) $timestamp) <= 300,
            401,
            'Request expired.'
        );

        $secret = config('app.committee_document_secret');

        abort_unless($secret, 500, 'Service authentication is not configured.');

        $payload = $id . '|' . $timestamp;

        $expectedSignature = hash_hmac('sha256', $payload, $secret);

        abort_unless(
            hash_equals($expectedSignature, $signature),
            403,
            'Invalid signature.'
        );

        $document = MemberDocument::findOrFail($id);

        abort_unless(
            $document->file_path &&
            Storage::disk('public')->exists($document->file_path),
            404,
            'Document file not found.'
        );

        $path = Storage::disk('public')->path($document->file_path);

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' .
                addslashes($document->file_name ?: basename($path)) . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}