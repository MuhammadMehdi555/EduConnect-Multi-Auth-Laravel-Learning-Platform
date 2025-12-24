<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Courses</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

  <!-- MAIN LAYOUT -->
  <div class="flex min-h-screen">

    <!-- SIDEBAR -->
    @include('admin.sidebar.sidebar')

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-6">

      <!-- COURSES GRID -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    @foreach($cources as $cource)
        <div class="bg-white p-6 rounded-xl shadow-md flex flex-col justify-between">
            <div>
                <h2 class="text-lg font-semibold mb-2">
                    {{ $cource->title }}
                </h2>
                <p class="text-gray-600 text-sm mb-4">
                    {{ $cource->description }}
                </p>
            </div>

            <!-- Anchor tag styled as button -->
            <a href="{{ route('allcource-users', $cource->id) }}"
               class="mt-auto bg-green-500 text-white py-2 px-4 rounded-lg hover:bg-green-600 transition text-center inline-block">
                See All Students
            </a>
            <a href="{{route('cource-delete',$cource->id)}}">
        <button type="submit" class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition">
            Delete Post
        </button>
</a>

        </div>
    @endforeach
</div>


      <!-- PAGINATION -->
      <div class="mt-6">
        {{ $cources->links() }}
      </div>

    </main>

  </div>

</body>
</html>
