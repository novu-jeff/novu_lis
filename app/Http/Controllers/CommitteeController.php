<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommittee;
use App\Http\Requests\UpdateCommittee;
use App\Models\Committee;
use App\Models\CommitteeMember;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class CommitteeController extends Controller
{
    public function index()
    {
        $api = config('app.api_url');
        return view('committee.index', compact('api'));
    }

    public function apiIndex()
    {
        $data = DB::table('standing_comittee as sc')
            ->leftJoin(
                'standing_comittee_member as scm',
                'sc.id',
                '=',
                'scm.standing_comittee_id'
            )
            ->leftJoin(
                'members as m',
                'm.id',
                '=',
                'scm.member_id'
            )
            ->where('sc.isActive', true)
            ->select(
                'sc.id as committee_id',
                'sc.name as committee_name',
                'sc.isActive as committee_active',
                'scm.id as assignment_id',
                'scm.member_id',
                DB::raw('COALESCE(m.name, scm.name) as member_name'),
                'scm.position as member_position',
                'scm.isActive as member_active'
            )
            ->orderBy('sc.id')
            ->orderBy('scm.id')
            ->get()
            ->groupBy('committee_id')
            ->map(function ($group) {

                $committee = $group->first();

                return [
                    'id' => $committee->committee_id,
                    'name' => $committee->committee_name,
                    'isActive' => $committee->committee_active,

                    'members' => $group
                        ->filter(fn ($member) => $member->assignment_id !== null)
                        ->map(function ($member) {
                            return [
                                'id' => $member->assignment_id,
                                'member_id' => $member->member_id,
                                'name' => $member->member_name,
                                'position' => $member->member_position,
                                'isActive' => $member->member_active,
                            ];
                        })
                        ->values(),
                ];
            })
            ->values();

        return response()->json([
            'data' => $data,
            'status' => 'success',
        ], 200);
    }
}
