<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{$companyDetails->companyName}}-Login</title>
  <link rel="icon" href="{{ asset('images/customization/company/' . $companyDetails->favicon) }}" type="image/x-icon">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen px-4">
  <div class="w-full max-w-md bg-white shadow-md rounded-2xl p-8 space-y-6 -mt-[175px] lg:mt-0">
    <div class="text-center">
      <img src="{{ asset('images/customization/company/' . $companyDetails->companyLogo) }}" alt="Logo" class="mx-auto mb-4 h-5 sm:h-6 md:h-8 lg:h-10 w-auto">
      <h2 class="text-2xl font-semibold text-gray-800">Welcome Back</h2>
      <p class="text-sm text-gray-500">Login to your account</p>
    </div>

    <form class="space-y-4" method = ""POST" action="{{ route('admin.login') }}">
      @csrf
      <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" required class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring focus:ring-blue-200 focus:outline-none">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" name="password" required class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring focus:ring-blue-200 focus:outline-none">
      </div>
      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-xl transition">Login</button>
    </form>
  </div>
</body>
</html>
<script>
    $(document).ready(function() {
        // Add your custom JavaScript here
        $('form').on('submit', function(e) {
            e.preventDefault();

            let email = $('input[name="email"]').val();
            let password = $('input[name="password"]').val();

            $.ajax({
                url: "{{ route('admin.login') }}",
                type: "POST",
                data: {
                    email: email,
                    password: password,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        window.location.href = response.redirect;
                    }
                },
                error: function(xhr) {
                    const res = xhr.responseJSON;
                    alert(res?.message || "Login failed. Check your credentials.");
                }
            });
        });
    });
</script>