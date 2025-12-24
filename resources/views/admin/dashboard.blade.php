<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">
 

  <!-- Sidebar -->
@include('admin.sidebar.sidebar')

  <!-- Main Content -->
  <main class="flex-1 p-6">
 <x-admin.success/>
    <!-- Dashboard Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-white p-6 rounded-xl shadow-md">
        <h3 class="text-xl font-semibold mb-2">Students</h3>
        <p class="text-3xl font-bold text-gray-800">{{$totalStudent}}</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-md">
        <h3 class="text-xl font-semibold mb-2">Courses</h3>
        <p class="text-3xl font-bold text-gray-800">{{$totalCource}}</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-md">
        <h3 class="text-xl font-semibold mb-2">Posts</h3>
        <p class="text-3xl font-bold text-gray-800">{{$totalPost}}</p>
      </div>
    </div>

    <!-- Students Table -->
    <div class="bg-white p-6 rounded-xl shadow-md mb-8 overflow-x-auto">
      <h3 class="text-xl font-semibold mb-4 text-blue-600">Students List</h3>
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ID</th>
            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Name</th>
            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Email</th>
            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Phone</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          @foreach($students as $student)
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2">{{$student->id}}</td>
            <td class="px-4 py-2">{{$student->name}}</td>
            <td class="px-4 py-2">{{$student->email}}</td>
            <td class="px-4 py-2">{{$student->phone}}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Add Course Form -->
    <div class="bg-white p-6 rounded-xl shadow-md max-w-lg">
      <h2 class="text-2xl font-bold mb-6 text-blue-600">Add New Course</h2>
      <form class="flex flex-col gap-4" method="post" action="{{route('cource.store')}}">
        @csrf
        <div>
          <label class="block mb-1 font-semibold">Course Name</label>
          <input type="text" name="title" type="title" placeholder="Enter course name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
          <x-admin.validate field="title"/>
        </div>
        <div>
          <label class="block mb-1 font-semibold">Course Description</label>
          <textarea name="description" placeholder="Enter course description" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" rows="4"></textarea>
          <x-admin.validate field="description"/>

        </div>
        <button type="submit" class="bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition-colors mt-2">Add Course</button>
      </form>
    </div>

  </main>

</body>
</html>
