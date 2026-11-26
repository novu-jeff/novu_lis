<?php

use App\Http\Controllers\CmsProxyController;
use App\Http\Controllers\SessionVotingController;
use App\Http\Controllers\InternalCommitteeDocumentController;
use Illuminate\Support\Facades\Route;

/*
| API proxy routes (stateless, no session/DB). Proxies to CMS to avoid
| browser ERR_CERT_AUTHORITY_INVALID when CMS uses self-signed cert.
*/
Route::get('photo-journals', [CmsProxyController::class, 'photoJournals']);
Route::get('photo-journals/photos/{id}', [CmsProxyController::class, 'photoJournalPhotos']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post(
        '/votes/{voteId}/cast',
        [SessionVotingController::class, 'cast']
    )->name('api.votes.cast');
});

Route::get(
    '/internal/committee-documents/{id}',
    [InternalCommitteeDocumentController::class, 'show']
)->whereNumber('id');
