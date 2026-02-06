<p>Hallo {{ $followed->username }},</p>

<p>
    Du hast einen neuen Follower: <strong>{{ $follower->username }}</strong>
</p>

<p>
    Profil ansehen:
    <a href="{{ route('profile.show', $follower->username) }}">
        {{ route('profile.show', $follower->username) }}
    </a>
</p>
