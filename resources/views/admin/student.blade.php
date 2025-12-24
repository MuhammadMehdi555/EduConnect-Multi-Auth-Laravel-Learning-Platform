<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<x-admin.success/>
  <!-- MAIN LAYOUT -->
  <div class="flex min-h-screen">

@include('admin.sidebar.sidebar')

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-6">

      <!-- STUDENTS TABLE -->
      <div class="bg-white p-6 rounded-xl shadow-md overflow-x-auto">

        <h3 class="text-xl font-semibold mb-4 text-blue-600">
          Students List
        </h3>

        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ID</th>
              <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Name</th>
              <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Image</th>
              <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Email</th>
              <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Phone</th>
              <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Address</th>
              <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Date of Birth</th>
              <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Action</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-gray-200">
            @foreach($students as $student)
            <tr class="hover:bg-gray-50">    
              <td class="px-4 py-2">{{$student->id}}</td>
              <td class="px-4 py-2">{{$student->name}}</td>
              <td class="px-4 py-2">
              <img src="{{$student->profile->img ?? 'https://via.placeholder.com/40'}}" alt="Student Image" class="w-10 h-10 rounded-full object-cover"></td>
              <td class="px-4 py-2">{{$student->email}}</td>
              <td class="px-4 py-2">{{$student->phone}}</td>
              <td class="px-4 py-2">{{$student->profile->address ?? 'no address'}}</td>
              <td class="px-4 py-2">{{$student->profile->dob ?? 'No Entry'}}</td>
              <td class="px-4 py-2">
                <a href="{{route('student-delete',$student->id)}}">
                <button class="text-blue-600 hover:underline">
                  DELETE
                </button>
</a>
                <a href="{{route('student-cource',$student->id)}}">
                <button class="text-blue-600 hover:underline">
                  Courses
                </button>
</a>
              </td>
            </tr>
             @endforeach
          </tbody>
        </table>

      </div>

    </main>
  </div>

</body>
</html>
