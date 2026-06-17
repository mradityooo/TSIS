<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <title>Login - Trakindo</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen bg-black relative overflow-hidden">

<!-- BACKGROUND -->
<div class="absolute inset-0 z-0 bg-cover bg-center"
    style="background-image: url('{{ asset('BG_TU.png') }}');">
</div>

<!-- OVERLAY -->
<div class="absolute inset-0 z-10 bg-gradient-to-r from-black/40 via-transparent to-black/80"></div>

<!-- FORM -->
<div class="relative z-20 w-full h-screen flex items-center justify-end pr-32">

    <div class="w-full max-w-md">

        <div class="bg-white/10 backdrop-blur-xl p-8 rounded-2xl shadow-2xl border border-white/20">

            <!-- LOGO -->
            <div class="mb-10 flex flex-col items-center">
                <div class="mt-4 mb-6 flex justify-center">
    <img src="{{ asset('logo_trakindo.png') }}"
         class="h-12 object-contain">
</div>

                <h2 class="text-white text-xl font-semibold">
                    Champion Squad Portal
                </h2>
                <p class="text-white/50 text-sm mt-1">
                    Please enter your credentials to continue
                </p>
            </div>

            <!-- FORM -->
            <form method="POST" action="{{ route('login') }}" class="space-y-6" autocomplete="off">
                @csrf

                <!-- USERNAME -->
                <div>
                    <label class="text-xs font text-white tracking-widest mb-1 block">
                        Username
                    </label>
                    <input type="text" name="email" autocomplete="off"
                        class="w-full bg-white/5 border border-white/20 rounded-lg py-3 px-4 text-white focus:outline-none focus:border-yellow-400 focus:bg-white/10 placeholder:text-white/30"
                        placeholder=""
                        required>
                </div>

                <!-- PASSWORD -->
                <div>
                    <div class="flex justify-between mb-1">
                        <label class="text-xs font text-white tracking-widest">
                            Password
                        </label>
                        <span class="text-xs text-white/40 hover:text-yellow-400 cursor-pointer">
                            Forgot?
                        </span>
                    </div>

                    <div class="relative">
                        <input type="password" id="password" name="password" autocomplete="new-password"
                            class="w-full bg-white/5 border border-white/20 rounded-lg py-3 px-4 pr-12 text-white focus:outline-none focus:border-yellow-400 focus:bg-white/10"
                            placeholder=""
                            required>

                        <!-- TOGGLE PASSWORD -->
                        <button type="button"
                            onclick="togglePassword()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-white/40 hover:text-yellow-400">
                        </button>
                    </div>
                </div>

                <!-- BUTTON -->
                <button type="submit"
                    class="w-full bg-yellow-500 hover:bg-yellow-400 text-black font-bold py-3 rounded-lg transition flex items-center justify-center gap-2">
                    SIGN IN
                </button>

            </form>

            <!-- FOOTER -->
            <div class="mt-8 pt-6 border-t border-white/10 flex justify-between text-xs text-white/40">
                <span class="hover:text-white cursor-pointer">Privacy Policy</span>
                <span class="hover:text-white cursor-pointer">Support</span>
            </div>

        </div>

        <!-- HELP TEXT -->
        <div class="mt-6 text-center text-white/40 text-xs">
            Need help? Contact IT Support
        </div>

    </div>

</div>

<!-- SCRIPT -->
<script>
function togglePassword() {
    const input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>