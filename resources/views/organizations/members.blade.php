
@extends('open-sentinel::layouts.app')

@section('title', 'Organization Members')

@section('content')
    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm text-violet-400">Workspace</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight">
                {{ $organization->name }} members
            </h1>
            <p class="mt-2 text-gray-400">
                Manage who has access to this organization.
            </p>
        </div>

        <a href="{{ route('organizations.projects.index', $organization) }}"
           class="text-sm text-gray-400 transition hover:text-violet-300">
            ← Back to projects
        </a>
    </div>

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="mt-6 rounded-xl border border-green-800 bg-green-950/40 px-4 py-3 text-sm text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mt-6 rounded-xl border border-red-800 bg-red-950/40 px-4 py-3 text-sm text-red-300">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-6 rounded-xl border border-red-800 bg-red-950/40 px-4 py-3 text-sm text-red-300">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="mt-8 grid gap-8 lg:grid-cols-3">
        {{-- Members list --}}
        <section class="space-y-3 lg:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold">Members</h2>
                <span class="text-sm text-gray-500">
                    {{ $members->count() }}
                    {{ Str::plural('member', $members->count()) }}
                </span>
            </div>

            <div class="overflow-hidden rounded-xl border border-gray-800 bg-gray-900">
                @forelse ($members as $member)
                    <div class="flex items-center justify-between gap-4 border-b border-gray-800 p-5 last:border-b-0">
                        <div class="flex min-w-0 items-center gap-4">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-950 font-semibold text-violet-300">
                                {{ strtoupper(substr($member->name, 0, 1)) }}
                            </div>

                            <div class="min-w-0">
                                <h3 class="truncate font-medium">
                                    {{ $member->name }}

                                    @if ($member->id === auth()->id())
                                        <span class="ml-1 text-xs text-gray-500">
                                            (You)
                                        </span>
                                    @endif
                                </h3>

                                <p class="mt-1 truncate text-sm text-gray-500">
                                    {{ $member->email }}
                                </p>
                            </div>
                        </div>

                        <span class="shrink-0 rounded-lg border border-gray-700 bg-gray-800 px-3 py-1 text-xs font-medium text-gray-300">
                            {{ ucfirst($member->pivot->role) }}
                        </span>
                    </div>
                @empty
                    <div class="p-10 text-center">
                        <h3 class="font-semibold">No members yet</h3>
                        <p class="mt-2 text-sm text-gray-400">
                            Add someone to get started.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Add member sidebar --}}
        <aside class="h-fit rounded-xl border border-gray-800 bg-gray-900 p-6">
            <h2 class="text-lg font-semibold">Add a member</h2>

            <p class="mt-2 text-sm leading-6 text-gray-400">
                Invite an existing user to join this organization.
            </p>

            <form method="POST"
                  action="{{ route('organizations.members.add', $organization) }}"
                  class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium">
                        Email address
                    </label>

                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="user@example.com"
                        class="w-full rounded-lg border border-gray-700 bg-gray-950 px-3 py-2.5 outline-none focus:border-violet-500"
                    >

                    @error('email')
                        <p class="mt-2 text-sm text-red-400">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full rounded-lg bg-violet-600 px-4 py-2.5 font-medium transition hover:bg-violet-500">
                    Add member
                </button>
            </form>

            <div class="mt-5 border-t border-gray-800 pt-4">
                <p class="text-xs leading-5 text-gray-500">
                    The user must already have an account registered with this email address.
                </p>
            </div>
        </aside>
    </div>
@endsection
