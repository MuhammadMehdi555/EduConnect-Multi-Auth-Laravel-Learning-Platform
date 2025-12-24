<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

  <!-- Navbar -->
  @include('navbar.navbar')

  <!-- Main Content -->
  <main class="p-6 mt-20 max-w-7xl mx-auto">
    <x-student.success/>

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
      <button onclick="togglePostForm()" class="bg-green-500 text-white px-5 py-2 rounded-lg hover:bg-green-600">
        New Post
      </button>
    </div>

    <!-- CREATE NEW POST FORM -->
    <div id="postForm" class="bg-white rounded-xl shadow p-6 max-w-xl mx-auto mb-8 hidden">
      <div class="flex items-center gap-3 mb-4">
        <img src="{{ Auth::guard('student')->user()->profile->img ?? '/default.png' }}" class="rounded-full w-10 h-10">
        <div>
          <p class="font-semibold text-gray-800">{{ Auth::guard('student')->user()->name }}</p>
        </div>
      </div>
      <form method="post" action="{{ route('post.store') }}">
        @csrf
        <input type="text" name="title" placeholder="Post Title" class="w-full border rounded-lg px-3 py-2 mb-3 focus:outline-none">
        <x-student.validate field="title"/>
        <textarea name="description" rows="4" placeholder="Post Description" class="w-full border rounded-lg px-3 py-2 mb-4 focus:outline-none"></textarea>
        <div class="flex gap-3">
          <button type="button" onclick="togglePostForm()" class="px-4 py-2 rounded-lg bg-gray-300">Cancel</button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-green-500 text-white">Post</button>
        </div>
      </form>
    </div>

    <!-- DASHBOARD GRID -->
    <div id="dashboardContent" class="grid grid-cols-1 lg:grid-cols-12 gap-6">

      <!-- LEFT : COURSES/PROFILE -->
      <div class="col-span-12 lg:col-span-3">
        <div class="bg-white rounded-xl shadow p-6 text-center relative">
          

          <div class="mt-6 text-left">
            <h3 class="font-semibold mb-3">My Courses</h3>
            <ul class="space-y-2 text-sm">
              @foreach($cources as $cource)
              <li class="bg-gray-100 p-2 rounded">✔ {{$cource->title}}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
<div class="col-span-12 lg:col-span-6 space-y-6" id="postsSection">

      <!-- CENTER : POSTS -->
      <div class="col-span-12 lg:col-span-6 space-y-6">
        @if($posts->count() > 0)
          @foreach($posts as $post)
          <div class="bg-white rounded-2xl shadow-md overflow-hidden w-full">
            <!-- HEADER -->
            <div class="flex items-center gap-3 p-4 border-b bg-gray-50">
              <img src="{{ $post->student->profile->img ?? 'https://i.pravatar.cc/40' }}" class="w-12 h-12 rounded-full object-cover">
              <div>
                <p class="font-semibold text-gray-800">{{ $post->student->name ?? 'Unknown' }}</p>
                <p class="text-gray-500 text-xs">{{ $post->created_at->diffForHumans() }}</p>
              </div>
            </div>
            <!-- CONTENT -->
            <div class="p-4 space-y-2">
              <h3 class="font-bold text-lg text-gray-900">{{ $post->title }}</h3>
              <p class="text-gray-700">{{ $post->description }}</p>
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
            <div class="comment-box hidden border-t p-4 bg-gray-50 space-y-3">
              <div class="max-h-56 overflow-y-auto space-y-3">
                @foreach($post->comments as $comment)
                <div class="flex gap-2">
                  <img src="{{ $comment->user->profile->img ?? 'https://i.pravatar.cc/40' }}" class="w-8 h-8 rounded-full object-cover">
                  <div class="bg-gray-100 rounded-2xl px-3 py-2 text-sm flex-1">
                    <p class="font-semibold text-gray-800">{{ $comment->user->name ?? 'Unknown' }}</p>
                    <p>{{ $comment->comment }}</p>
                  </div>
                </div>
                @endforeach
              </div>
              <form method="post" action="{{ route('comment-post', $post->id) }}">
                @csrf
                <div class="flex gap-2 mt-3">
                  <input name="comment" class="flex-1 border rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-400" placeholder="Write a comment...">
                  <button class="bg-blue-500 text-white px-4 py-2 rounded-full hover:bg-blue-600 transition">Post</button>
                </div>
              </form>
            </div>
          </div>
          @endforeach
        @else
          <p class="text-center text-gray-500 mt-6">No Posts Yet</p>
        @endif
      </div>
</div>
      <!-- RIGHT : FRIENDS -->
      <div class="col-span-12 lg:col-span-3">
        <div class="bg-white rounded-xl shadow p-6">
          <h2 class="text-xl font-semibold mb-4 text-gray-800">All Students</h2>
          <ul class="space-y-3">
            @foreach($students as $student)
<li class="flex items-center gap-2">
    <img 
        src="{{ $student->profile->img ?? 'https://i.pravatar.cc/40' }}"
        class="w-8 h-8 rounded-full object-cover flex-shrink-0"
    >
    <span class="truncate">{{ $student->name }}</span>
</li>
            @endforeach
          </ul>
        </div>
      </div>

    </div>
  </main>

  <!-- JS -->
  <script>
    function togglePostForm() {
      const form = document.getElementById('postForm');
      const content = document.getElementById('dashboardContent');
      if(form.classList.contains('hidden')){
        form.classList.remove('hidden');
        content.classList.add('hidden');
      } else {
        form.classList.add('hidden');
        content.classList.remove('hidden');
      }
    }

    function toggleComment(btn) {
      const post = btn.closest('.bg-white');
      const box = post.querySelector('.comment-box');
      document.querySelectorAll('.comment-box').forEach(el => {
        if(el !== box) el.classList.add('hidden');
      });
      box.classList.toggle('hidden');
    }
  </script>

</body>
</html>
