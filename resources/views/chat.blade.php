<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edu Agent Chat</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-4xl mx-auto py-10 px-4">

        <!-- Header -->
        <div class="bg-white shadow-md rounded-xl p-5 mb-6">
            <h1 class="text-3xl font-bold text-gray-800">
                Edu Agent Chat
            </h1>

            <p class="text-gray-500 mt-2">
                Send messages, images, and voice notes.
            </p>
        </div>

        <div class="flex justify-between items-center mb-6">

    <h1 class="text-2xl font-bold">
        Welcome {{ session('user') }}
    </h1>

    <form method="POST" action="/logout">
        @csrf

        <button class="bg-red-500 text-white px-4 py-2 rounded-lg">
            Logout
        </button>
    </form>

</div>

        <!-- Chat Box -->
        <div class="bg-white shadow-md rounded-xl p-5">

            <!-- Messages Area -->
            <div class="h-[500px] overflow-y-auto border rounded-lg p-4 bg-gray-50 mb-6">

                <!-- AI Message -->
                <div class="mb-4 flex">
                    <div class="bg-blue-600 text-white px-4 py-3 rounded-2xl max-w-xs">
                        Hello 👋 How can I help you today?
                    </div>
                </div>

                <!-- User Message -->
                <div class="mb-4 flex justify-end">
                    <div class="bg-gray-300 text-gray-800 px-4 py-3 rounded-2xl max-w-xs">
                        I want to build an AI chat app.
                    </div>
                </div>

            </div>

            <!-- Message Form -->
            <form method="POST" action="/send-message" enctype="multipart/form-data">

                @csrf

                <!-- Message -->
                <div class="mb-4">
                    <textarea
                        name="message"
                        rows="4"
                        placeholder="Type your message..."
                        class="w-full border border-gray-300 rounded-lg p-4 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    ></textarea>
                </div>

                <!-- File Uploads -->
                <div class="grid md:grid-cols-2 gap-4 mb-5">

                    <!-- Image -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Upload Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            class="w-full border border-gray-300 rounded-lg p-2 bg-white"
                        >
                    </div>

                    <!-- Voice -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Upload Voice (Optional)
                        </label>

                        <input
                            type="file"
                            name="voice"
                            class="w-full border border-gray-300 rounded-lg p-2 bg-white"
                        >
                    </div>

                </div>

                <!-- Submit -->
                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition"
                >
                    Send Message
                </button>

            </form>

        </div>

    </div>

</body>
</html>