<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Courses & Posts</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

  <!-- Sidebar -->
@include('admin.sidebar.sidebar')

  <!-- Main Content -->
  <main class="flex-1 p-6">
<!-- Posts Table -->
    <div class="bg-white p-6 rounded-xl shadow-md overflow-x-auto">
      <h3 class="text-xl font-semibold mb-4 text-blue-600">Posts List</h3>
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ID</th>
            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Title</th>
            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Description</th>
            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">UserName</th>
            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          @foreach($posts as $post)
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2">{{$post->id}}</td>
            <td class="px-4 py-2">{{$post->title}}</td>
            <td class="px-4 py-2">{{$post->description}}</td>
            <td class="px-4 py-2">{{$post->student->name}}</td>
            <td class="px-4 py-2">
              <a href="{{route('post-delete',$post->id)}}">
              <button class="text-red-500 hover:underline">Delete</button>
</a>

            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
      </main>

</body>
</html>