  <aside class="w-64 bg-white shadow-md h-screen p-6 hidden md:block">
    <h2 class="text-2xl font-bold mb-8 text-blue-600">Admin Panel</h2>
    <nav class="flex flex-col gap-4">
      <a href="{{route('admin-dashboard')}}" class="text-gray-700 hover:bg-blue-100 px-3 py-2 rounded-lg transition-colors">Dashboard</a>
      <a href="{{route('admin-student')}}" class="text-gray-700 hover:bg-blue-100 px-3 py-2 rounded-lg transition-colors">Students</a>
      <a href="{{route('cource.index')}}" class="text-gray-700 hover:bg-blue-100 px-3 py-2 rounded-lg transition-colors">Cources</a>
      <a href="{{route('admin-post')}}" class="text-gray-700 hover:bg-blue-100 px-3 py-2 rounded-lg transition-colors">Posts</a>
      <a href="{{route('admin-logout')}}" class="text-gray-700 hover:bg-blue-100 px-3 py-2 rounded-lg transition-colors">Logout</a>
    </nav>
  </aside>