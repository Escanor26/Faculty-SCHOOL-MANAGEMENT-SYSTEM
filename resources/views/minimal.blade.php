<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title')</title>

        <style>
            /*! normalize.css v8.0.1 */
            html{line-height:1.15;-webkit-text-size-adjust:100%}body{margin:0}a{background-color:transparent}
            code{font-family:monospace,monospace;font-size:1em}[hidden]{display:none}
            html{font-family:system-ui,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol,Noto Color Emoji;line-height:1.5}
            *,:after,:before{box-sizing:border-box;border:0 solid #e2e8f0}
            a{color:inherit;text-decoration:inherit}svg,video{display:block;vertical-align:middle}
            .bg-gray-100{background-color:#f7fafc}.dark\:bg-gray-900{background-color:#1a202c}
            .text-gray-500{color:#6b7280}.text-white{color:#fff}
            .border-r{border-right-width:1px}.border-gray-400{border-color:#cbd5e0}
            .min-h-screen{min-height:100vh}.flex{display:flex}.items-center{align-items:center}
            .justify-center{justify-content:center}.uppercase{text-transform:uppercase}
            .tracking-wider{letter-spacing:.05em}
            .mt-6{margin-top:1.5rem}
            .px-6{padding-left:1.5rem;padding-right:1.5rem}
            .py-2{padding-top:.5rem;padding-bottom:.5rem}
            .rounded-lg{border-radius:.5rem}
            .bg-blue-600{background-color:#0080FE}
            .hover\:bg-blue-700:hover{background-color:#73C2FB}
            .transition{transition:all .2s ease-in-out}
        </style>
    </head>
    <body class="antialiased">
        <div class="relative flex flex-col items-center justify-center min-h-screen bg-gray-100 dark:bg-gray-900 sm:pt-0">
            <div class="max-w-xl mx-auto sm:px-6 lg:px-8 text-center">
                <div class="flex items-center pt-8 sm:justify-center sm:pt-0">
                    <div class="px-4 text-3xl font-bold text-gray-500 border-r border-gray-400 tracking-wider">
                        @yield('code')
                    </div>
                    <div class="ml-4 text-lg text-gray-500 uppercase tracking-wider">
                        @yield('message')
                    </div>
                </div>

                <!-- Back to Login Button -->
                <div class="mt-6">
                    <a href="{{ route('login') }}" 
                       class="px-6 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                        Back to Login
                    </a>
                </div>
            </div>
        </div>
    </body>
</html>
