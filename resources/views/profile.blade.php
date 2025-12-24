<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

@include('navbar.navbar')
<div style="height:50px;"></div>
<div class="h-14"></div>

<div class="max-w-7xl mx-auto px-4">

    <!-- GRID -->
    <div class="grid grid-cols-12 gap-6">

        <!-- LEFT : PROFILE -->
<aside class="col-span-12 lg:col-span-3 bg-white rounded-2xl shadow p-6 text-center" id="profileAside">

    <!-- PROFILE INFO -->
    <div id="profileInfo">
        <img src="{{ $student->profile->img ?? 'https://i.pravatar.cc/100' }}"
             class="w-28 h-28 rounded-full mx-auto border-4 border-white -mt-16">
        <h2 class="text-xl font-bold mt-3">{{ $student->name }}</h2>
        <p class="text-sm text-gray-500">{{ $student->email }}</p>
        <p class="text-sm text-gray-500">{{ $student->phone }}</p>
        <p class="text-sm text-gray-500">{{ $student->profile->address ?? 'No Address' }}</p>
        <p class="text-sm text-gray-500">{{ $student->profile->dob ?? 'No DOB' }}</p>
    </div>

    <!-- PROFILE EDIT FORM -->
     <form method="post" action="{{route('profile-update')}}" enctype="multipart/form-data">
        @csrf
    <div id="profileForm" class="hidden bg-white p-6 rounded-2xl shadow space-y-4 max-w-md mx-auto mt-10">
        <input type="text" name="name" placeholder="Name" class="w-full border rounded px-3 py-2" value="{{ $student->name }}">
        <input type="email" name="email" placeholder="Email" class="w-full border rounded px-3 py-2" value="{{ $student->email }}">
        <input type="text" name="phone" placeholder="Phone" class="w-full border rounded px-3 py-2" value="{{ $student->phone }}">
        <input type="text" name="address" placeholder="Address" class="w-full border rounded px-3 py-2" value="{{ $student->profile->address ?? '' }}">
        <input type="date" placeholder="DOB" name="dob" class="w-full border rounded px-3 py-2">
        <input type="file" name="img" class="w-full border rounded px-3 py-2">
        <button class="px-4 py-2 bg-green-600 text-white rounded-full font-semibold">
            Save
        </button>
    </div>
</form>
    <!-- EDIT BUTTON -->
    <button id="editProfileBtn" 
            class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-full font-semibold">
        Edit Profile
    </button>

</aside>

<!-- CENTER : POSTS -->
<div class="col-span-12 lg:col-span-6 space-y-6" id="postsSection">

    @forelse($student->posts as $post)
    <div class="bg-white rounded-2xl shadow relative p-4">


<div class="flex items-center justify-between gap-3 border-b pb-2 mb-2">
    <div class="flex items-center gap-3">
        <img src="{{ $student->profile->img ?? 'https://i.pravatar.cc/40' }}" class="w-10 h-10 rounded-full">
        <div>
            <p class="font-semibold">{{ $student->name }}</p>
        </div>
    </div>
    <form action="{{route('post.destroy',$post->id)}}" method="post">
        @csrf
        @method('DELETE')
    <button class="text-red-600 font-semibold px-3 py-1 rounded-full border border-red-600 hover:bg-red-100">
        Delete
    </button>
</form>
</div>

        <!-- CONTENT -->
        <div>
            <h3 class="font-bold text-lg">{{ $post->title }}</h3>
            <p class="text-gray-700 mt-1">{{ $post->description }}</p>
        </div>

        <!-- ACTIONS -->
        <div class="flex justify-between border-t py-2 mt-2 text-sm">
            <div class="flex items-center gap-2">
<form action="{{ route('like', $post->id) }}" method="get">
    @csrf
    <button type="submit" class="font-semibold
        {{ $post->likeCheck(Auth::guard('student')->user()->id)
            ? 'text-blue-600'
            : 'text-gray-600' }}">
        Like <span class="text-gray-500">{{ $post->like->count() ?? 0 }}</span>
    </button>
</form>

            </div>

            <div class="flex items-center gap-2">
                <button onclick="toggleComment(this)" class="font-semibold text-gray-600">
                    Comment
                    <span class="text-gray-500">{{ $post->comments->count() ?? 0 }}</span>
                </button>
            </div>
        </div>

        <!-- COMMENTS -->
        <div class="comment-box hidden border-t p-4">
            <div class="space-y-3 max-h-56 overflow-y-auto">
                @foreach($post->comments as $comment)
                <div class="flex gap-2">
                    <img src="{{ $comment->user->profile->img ?? 'https://i.pravatar.cc/40' }}"
                         class="w-8 h-8 rounded-full">
                    <div class="bg-gray-100 rounded-2xl px-3 py-2 text-sm">
                        <p class="font-semibold">{{ $comment->user->name }}</p>
                        <p>{{ $comment->comment }}</p>
                    </div>
                </div>
                @endforeach
                              <form method="post" action="{{ route('comment-post', $post->id) }}">
                @csrf
                <div class="flex gap-2 mt-3">
                  <input name="comment" class="flex-1 border rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-400" placeholder="Write a comment...">
                  <button class="bg-blue-500 text-white px-4 py-2 rounded-full hover:bg-blue-600 transition">Post</button>
                </div>
              </form>
            </div>
        </div>

    </div>
    @empty
    <p class="text-center text-gray-500">No Posts Yet</p>
    @endforelse

</div>

        <!-- RIGHT : FRIENDS -->
        <aside class="col-span-12 lg:col-span-3 bg-white rounded-2xl shadow p-6">
            <h3 class="font-semibold text-lg mb-4">All Students</h3>
            <ul class="space-y-3 text-sm">
                @foreach($users as $user)
<li class="flex items-center gap-2">
    <img 
        src="{{ $user->profile->img ?? 'https://i.pravatar.cc/40' }}"
        class="w-8 h-8 rounded-full object-cover flex-shrink-0"
    >
    <span class="truncate">{{ $user->name }}</span>
</li>

                @endforeach
            </ul>
        </aside>

    </div>
</div>

<!-- JS -->
<script>
    function toggleComment(btn) {
      const post = btn.closest('.bg-white');
      const box = post.querySelector('.comment-box');
      document.querySelectorAll('.comment-box').forEach(el => {
        if(el !== box) el.classList.add('hidden');
      });
      box.classList.toggle('hidden');
    }


// Profile edit toggle
document.getElementById('editProfileBtn').addEventListener('click', function() {
    const form = document.getElementById('profileForm');

    form.style.display = form.style.display === 'none' ? 'block' : 'none';
});
</script>

</body>
</html>
