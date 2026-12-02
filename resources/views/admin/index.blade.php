<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Uni Konet</title>
    <link rel="stylesheet" href="{{ asset('css/unikonet.css') }}">
</head>
<body>
    <header>
        <a href="{{ route('home') }}">Back to Feed</a>
        <h1>Uni Konet Admin</h1>
    </header>

    <main>
        @if (session('status'))
            <p>{{ session('status') }}</p>
        @endif

        <section>
            <h2>Overview</h2>
            <p>Total Users: <strong>{{ $stats['users_count'] }}</strong></p>
            <p>Total Posts: <strong>{{ $stats['posts_count'] }}</strong></p>
        </section>

        <section>
            <h2>Recent Posts</h2>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr>
                            <td>{{ $post->title }}</td>
                            <td>{{ $post->category }}</td>
                            <td>{{ $post->location }}</td>
                            <td>{{ $post->created_at?->diffForHumans() }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this post?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No posts yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $posts->links() }}
        </section>

        <section>
            <h2>Registered Users</h2>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Admin</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->is_admin ? 'Yes' : 'No' }}</td>
                            <td>{{ $user->created_at?->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No users yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $users->links() }}
        </section>
    </main>
</body>
</html>