<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — BOM Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">
    <div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md">
        <h1 class="text-2xl font-bold mb-2">BOM Management</h1>
        <p class="text-slate-600 text-sm mb-6">Sign in to manage bills of materials</p>

        @if ($errors->any())
            <div class="mb-4 text-red-700 text-sm">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', 'admin@bom.local') }}" required
                    class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" value="password" required
                    class="w-full border rounded-lg px-3 py-2">
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember"> Remember me
            </label>
            <button type="submit" class="w-full bg-slate-900 text-white rounded-lg py-2 font-medium hover:bg-slate-800">
                Sign in
            </button>
        </form>
        <p class="text-xs text-slate-500 mt-6">
            Demo accounts (password: <strong>password</strong>):<br>
            admin@bom.local · purchase@bom.local · engineer@bom.local · store@bom.local
        </p>
    </div>
</body>
</html>
