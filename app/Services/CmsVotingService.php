<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class CmsVotingService
{
    public function castVote(
        int $voteId,
        string $choice,
        string $accessToken
    ): array {
        $response = Http::acceptJson()
            ->withToken($accessToken)
            ->timeout(15)
            ->post(
                rtrim(config('services.cms.api_url'), '/')
                    . "/votes/{$voteId}/cast",
                [
                    'vote' => $choice,
                ]
            );

        $response->throw();

        return $response->json();
    }
}
