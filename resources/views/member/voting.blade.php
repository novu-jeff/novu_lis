@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">Councilor Voting</h1>
                    <p class="text-muted mb-0">
                        Review the motion and submit your vote.
                    </p>
                </div>
                <span class="badge bg-primary">LIS</span>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if(!empty($errorMessage))
                <div class="alert alert-warning">
                    {{ $errorMessage }}
                </div>
            @endif

            @if($vote)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="h5 mb-0">Current Motion</h2>
                            <span class="badge bg-success">Voting Open</span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label text-muted small">
                                MOTION TITLE
                            </label>
                            <h3 class="h4">
                                {{ $vote['motion_title'] }}
                            </h3>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted small">
                                MOTION DESCRIPTION
                            </label>
                            <p class="mb-0">
                                {{ $vote['motion_description'] ?: 'No description provided.' }}
                            </p>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted small">
                                VOTING METHOD
                            </label>
                            <div>
                                {{ ucfirst(str_replace('_', ' ', $vote['voting_method'])) }}
                            </div>
                        </div>

                        @if($vote['has_voted'])
                            <div class="alert alert-info mb-0">
                                <i class="fa-solid fa-circle-check me-1"></i>
                                Your vote has already been recorded. You cannot vote again.
                            </div>
                        @else
                            <hr>

                            <h4 class="h6 mb-3">Cast Your Vote</h4>
                            <p class="text-muted small">
                                Select one option. Please review your choice before submitting.
                            </p>

                       
                        <form method="POST"
                            action="{{ route('member.voting.cast') }}"
                            id="castVoteForm">
                            @csrf

                            <input type="hidden" name="vote_id" value="{{ $vote['id'] }}">
                            <input type="hidden" name="choice" id="selectedVote">

                            <div class="d-grid gap-3">
                                <button type="button"
                                        class="btn btn-success btn-lg vote-choice"
                                        data-choice="yes"
                                        data-label="Yes">
                                    <i class="fa-solid fa-check me-2"></i>
                                    Yes
                                </button>

                                <button type="button"
                                        class="btn btn-danger btn-lg vote-choice"
                                        data-choice="no"
                                        data-label="No">
                                    <i class="fa-solid fa-xmark me-2"></i>
                                    No
                                </button>

                                <button type="button"
                                        class="btn btn-outline-secondary btn-lg vote-choice"
                                        data-choice="abstain"
                                        data-label="Abstain">
                                    <i class="fa-solid fa-minus me-2"></i>
                                    Abstain
                                </button>
                            </div>
                        </form>

                        @endif
                    </div>
                </div>

                
                {{-- Confirm Vote Modal --}}
                <div class="modal fade" id="confirmVoteModal" tabindex="-1"
                    aria-labelledby="confirmVoteModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title" id="confirmVoteModalLabel">
                                    Confirm Your Vote
                                </h5>
                                <button type="button" class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                            </div>

                            <div class="modal-body">
                                <p class="mb-3">
                                    You selected the following vote:
                                </p>

                                <div class="text-center border rounded p-4">
                                    <div class="small text-muted mb-2">YOUR VOTE</div>
                                    <span id="confirmVoteLabel"
                                        class="badge fs-5 text-bg-secondary">
                                        —
                                    </span>
                                </div>

                                <div class="alert alert-warning mt-3 mb-0">
                                    <i class="fa-solid fa-triangle-exclamation me-1"></i>
                                    Please review your choice. Once submitted, you cannot
                                    change your vote.
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-light"
                                        data-bs-dismiss="modal">
                                    Go Back
                                </button>

                                <button type="button" class="btn btn-primary"
                                        id="confirmCastVote">
                                    <i class="fa-solid fa-check me-1"></i>
                                    Confirm and Submit
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

            @else
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fa-solid fa-check-to-slot fa-3x text-muted mb-3"></i>
                        <h2 class="h5">No Active Voting</h2>
                        <p class="text-muted mb-0">
                            There is currently no open motion available for your account.
                            Please check again when the secretary opens voting.
                        </p>

                        <a href="{{ route('member.voting.index') }}"
                           class="btn btn-outline-primary mt-3">
                            <i class="fa-solid fa-rotate me-1"></i>
                            Refresh
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = document.getElementById('confirmVoteModal');
    const form = document.getElementById('castVoteForm');
    const selectedVote = document.getElementById('selectedVote');
    const confirmLabel = document.getElementById('confirmVoteLabel');
    const confirmButton = document.getElementById('confirmCastVote');

    if (!modalElement || !form || !selectedVote || !confirmButton) {
        return;
    }

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

    document.querySelectorAll('.vote-choice').forEach(function (button) {
        button.addEventListener('click', function () {
            selectedVote.value = this.dataset.choice;
            confirmLabel.textContent = this.dataset.label;

            confirmLabel.className = 'badge fs-5 ' + ({
                yes: 'text-bg-success',
                no: 'text-bg-danger',
                abstain: 'text-bg-secondary'
            }[this.dataset.choice] || 'text-bg-secondary');

            confirmButton.disabled = false;
            confirmButton.innerHTML =
                '<i class="fa-solid fa-check me-1"></i> Confirm and Submit';

            modal.show();
        });
    });

    confirmButton.addEventListener('click', function () {
        if (!selectedVote.value) {
            return;
        }

        confirmButton.disabled = true;
        confirmButton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-1"></span> Submitting...';

        form.requestSubmit();
    });
});
</script>
