<?php

namespace App\Http\Controllers;

use App\Services\CmsVotingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SessionVotingController extends Controller
{
    public function cast(
        Request $request,
        int $voteId,
        CmsVotingService $votingService
    ) {
        $data = $request->validate([
            'vote' => [
                'required',
                Rule::in(['yes', 'no', 'abstain']),
            ],
        ]);

        // Replace with your actual secure CMS token retrieval.
        $cmsToken = $request->user()->cms_api_token;

        $result = $votingService->castVote(
            $voteId,
            $data['vote'],
            $cmsToken
        );

        return back()->with(
            'success',
            $result['message'] ?? 'Vote submitted.'
        );
    }
}
