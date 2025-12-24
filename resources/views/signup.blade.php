<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Signup Page</title>
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
    <x-student.success/>
    <h2 class="text-2xl font-bold mb-6 text-center">Create Account</h2>
    <form method="post" action="{{Route('signup-submit')}}">
      @csrf
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Name</label>
        <input type="text" name="name" value="{{old('name')}}" placeholder="Enter your name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <x-student.validate field='name'/>
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Email</label>
        <input type="email" name="email" value="{{old('email')}}" placeholder="Enter your email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <x-student.validate field='email'/>

      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Phone Number</label>
        <input type="tel" name="phone" value="{{old('phone')}}" placeholder="Enter your phone number" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <x-student.validate field='phone'/>

      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Password</label>
        <input type="password" name="password" placeholder="Enter password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <x-student.validate field='password'/>

      </div>
      <div class="mb-4">
        <label class="block mb-1 font-semibold">Confirm Password</label>
        <input type="password" name="password_confirmation" placeholder="Confirm password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

      </div>
      <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition-colors">Sign Up</button>
    </form>
    <p class="text-sm text-center mt-4">Already have an account? <a href="{{route('login')}}" class="text-blue-500 hover:underline">Login</a></p>
  </div>

</body>
</html>
