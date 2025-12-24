<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
    <x-student.success/>
    <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>
    <form action="{{route('login-submit')}}" method="post">
      @csrf
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Email</label>
        <input type="email" name="email" placeholder="Enter your email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
        <x-admin.validate field="email"/>
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Password</label>
        <input type="password" name="password" placeholder="Enter your password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
        <x-admin.validate field="password"/>

      </div>
      <div class="mb-4 flex items-center justify-between">
        <label class="flex items-center">
          <input type="checkbox" class="mr-2">
          Remember Me
        </label>
        <a href="#" class="text-green-500 hover:underline text-sm">Forgot Password?</a>
      </div>
      <button class="w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition-colors">Login</button>
    </form>
    <p class="text-sm text-center mt-4">Don't have an account? <a href="{{route('signup')}}" class="text-green-500 hover:underline">Sign Up</a></p>
  </div>

</body>
</html>
