<?php

namespace OpenSentinel\Http\Controllers;

use OpenSentinel\Models\Organization;
use OpenSentinel\Models\User;
use Illuminate\Http\Request;

class OrganizationMemberController extends Controller
{
    private function authorizeMembership(
        Organization $organization,
    ): void {
        abort_unless(
            $organization->members()
                ->where('users.id', auth()->id())
                ->exists(),
            403
        );
    }

    public function members(
        Organization $organization,
    ) {
        $this->authorizeMembership($organization);

        $members = $organization->members()
            ->orderBy('name')
            ->get();

        return view('open-sentinel::organizations.members', [
            'organization' => $organization,
            'members' => $members,
        ]);
    }

    public function addMember(
        Request $request,
        Organization $organization,
    ) {
        $this->authorizeMembership($organization);

        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        // TODO: at some point in the future fix this, as you can fish for emails like this
        if (!$user) {
            return back()->with(
                'error',
                'No user found with that email address.'
            );
        }

        if ($organization->members()->where('users.id', $user->id)->exists()) {
            return back()->with(
                'error',
                'This user is already a member of the organization.'
            );
        }

        $organization->members()->attach($user->id);

        return back()->with(
            'success',
            "{$user->name} has been added to the organization."
        );
    }
}
