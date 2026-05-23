<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edu Agent Chat</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-indigo-100 via-blue-50 to-purple-100 relative overflow-x-hidden">

    <div
        class="absolute top-0 left-0 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob">
    </div>

    <div
        class="absolute top-20 right-10 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000">
    </div>

    <div
        class="absolute bottom-10 left-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000">
    </div>

    <div class="max-w-4xl mx-auto py-8 px-4 relative z-10">

        <div
            class="backdrop-blur-lg bg-white/70 border border-white/40 shadow-2xl rounded-3xl p-6 mb-6 transition hover:scale-[1.01]">

            <h1
                class="text-4xl font-extrabold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                Edu Helper Agent
            </h1>

            <p class="text-gray-600 mt-3 text-lg">
                Learn interactively about the Solar System, Fractions, and the Water Cycle
            </p>

        </div>

        <div class="backdrop-blur-xl bg-white/70 border border-white/30 shadow-2xl rounded-3xl p-5">

            <div id="chatWindow"
                class="h-[500px] overflow-y-auto rounded-2xl p-5 bg-white/50 flex flex-col gap-4 custom-scrollbar">

                <div class="flex animate-fadeIn">
                    <div
                        class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-5 py-3 rounded-3xl rounded-tl-none max-w-md shadow-lg">
                        Hello 👋 I am your EduHelperAgent.
                        Ask me anything!
                    </div>
                </div>

                @if(isset($chatHistory))

                    @foreach($chatHistory as $msg)

                        @if($msg['sender'] === 'user')

                            <div class="flex justify-end animate-slideUp">
                                <div
                                    class="bg-white text-gray-800 px-5 py-3 rounded-3xl rounded-tr-none max-w-md shadow-md border border-gray-200">
                                    {{ $msg['text'] }}
                                </div>
                            </div>

                        @else

                            <div class="flex animate-slideUp">
                                <div
                                    class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-5 py-3 rounded-3xl rounded-tl-none max-w-md shadow-lg">
                                    {{ $msg['text'] }}
                                </div>
                            </div>

                        @endif

                    @endforeach

                @endif

            </div>

            <div id="filePreviewContainer"
                class="hidden mt-4 p-3 bg-white/70 rounded-xl flex items-center justify-between max-w-xs border border-gray-200 shadow-sm">

                <span id="filePreviewName" class="text-sm text-gray-700 truncate"></span>

                <button type="button" id="removeFileBtn"
                    class="text-red-500 font-bold text-lg hover:scale-110 transition">
                    ×
                </button>

            </div>

            <form id="chatForm" enctype="multipart/form-data" class="mt-5">

                @csrf

                <div class="bg-white/80 backdrop-blur-lg border border-gray-200 rounded-3xl p-4 shadow-lg">

                    <textarea name="message" rows="2" placeholder="Type your message..."
                        class="w-full resize-none outline-none bg-transparent px-3 py-2 text-gray-800"></textarea>

                    <div class="flex justify-between items-center mt-3">

                        <div class="flex items-center gap-3">

                            <label for="mediaUpload"
                                class="cursor-pointer w-11 h-11 rounded-full hover:bg-blue-100 transition flex items-center justify-center text-xl">
                                📎
                            </label>

                            <input type="file" id="mediaUpload" name="image" class="hidden" accept="image/*">

                            <button type="button" id="recordButton"
                                class="w-11 h-11 rounded-full hover:bg-red-100 transition text-xl flex items-center justify-center">
                                🎤
                            </button>

                        </div>

                        <div class="flex items-center gap-3">

                            <p id="recordingStatus" class="text-xs text-gray-500 italic">
                            </p>

                            <button type="submit"
                                class="bg-gradient-to-r from-black to-gray-800 text-white w-12 h-12 rounded-full flex items-center justify-center hover:scale-110 transition shadow-lg">
                                ↑
                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #6366f1, #8b5cf6);
            border-radius: 999px;
        }

        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }

            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }

        .animate-blob {
            animation: blob 10s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.5s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slideUp {
            animation: slideUp 0.3s ease;
        }
    </style>

    <script>

        const chatWindow = document.getElementById('chatWindow');

        chatWindow.scrollTop = chatWindow.scrollHeight;

        const mediaUpload = document.getElementById('mediaUpload');
        const filePreviewContainer = document.getElementById('filePreviewContainer');
        const filePreviewName = document.getElementById('filePreviewName');
        const removeFileBtn = document.getElementById('removeFileBtn');

        mediaUpload.addEventListener('change', function () {

            if (this.files && this.files[0]) {

                filePreviewName.textContent =
                    "Attached: " + this.files[0].name;

                filePreviewContainer.classList.remove('hidden');
            }

        });

        removeFileBtn.addEventListener('click', function () {

            mediaUpload.value = "";

            filePreviewContainer.classList.add('hidden');

            filePreviewName.textContent = "";

        });

        const textareaInput = document.querySelector('textarea[name="message"]');

        textareaInput.addEventListener('keydown', function (e) {

            if (e.key === 'Enter' && !e.shiftKey) {

                e.preventDefault();

                document.getElementById('chatForm').requestSubmit();

            }

        });

        const recordButton = document.getElementById('recordButton');
        const recordingStatus = document.getElementById('recordingStatus');

        const SpeechRecognition =
            window.SpeechRecognition ||
            window.webkitSpeechRecognition;

        if (SpeechRecognition) {

            const recognition = new SpeechRecognition();

            recognition.continuous = false;
            recognition.lang = 'en-US';
            recognition.interimResults = false;

            let isRecording = false;

            recordButton.addEventListener('click', () => {

                if (isRecording) {

                    recognition.stop();
                    return;

                }

                recognition.start();

            });

            recognition.onstart = function () {

                isRecording = true;

                recordButton.classList.add('bg-red-200');

                recordingStatus.textContent = "Listening...";

            };

            recognition.onresult = function (event) {

                textareaInput.value =
                    event.results[0][0].transcript;

            };

            recognition.onend = function () {

                isRecording = false;

                recordButton.classList.remove('bg-red-200');

                recordingStatus.textContent = "";

            };

        }

        const form = document.getElementById('chatForm');

        form.addEventListener('submit', async function (e) {

            e.preventDefault();

            const message = textareaInput.value;

            if (
                !message.trim() &&
                !mediaUpload.files[0]
            ) {
                return;
            }

            let userMessageContent = '';

            if (message.trim()) {

                userMessageContent += `
        <div class="mb-2 break-words">
            ${message}
        </div>
    `;
            }

            if (mediaUpload.files[0]) {

                const file = mediaUpload.files[0];

                if (file.type.startsWith('image/')) {

                    const imageUrl = URL.createObjectURL(file);

                    userMessageContent += `
            <img
                src="${imageUrl}"
                class="rounded-2xl mt-2 max-w-[250px] shadow-lg border border-gray-200 hover:scale-[1.02] transition duration-300 cursor-pointer">
        `;

                }

                else if (file.type.startsWith('audio/')) {

                    const audioUrl = URL.createObjectURL(file);

                    userMessageContent += `
            <audio controls class="mt-2 w-full">
                <source src="${audioUrl}">
            </audio>
        `;
                }

                else {

                    userMessageContent += `
            <div class="mt-2 text-sm text-gray-600">
                📎 ${file.name}
            </div>
        `;
                }
            }

            chatWindow.innerHTML += `
    <div class="flex justify-end animate-slideUp">
        <div class="bg-white text-gray-800 px-5 py-3 rounded-3xl rounded-tr-none max-w-md shadow-md border border-gray-200">
            ${userMessageContent}
        </div>
    </div>
`;

            const typingId = 'typing-message';

            chatWindow.innerHTML += `
                <div id="${typingId}" class="flex animate-fadeIn">
                    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-5 py-3 rounded-3xl rounded-tl-none max-w-md shadow-lg">
                        Typing...
                    </div>
                </div>
            `;

            chatWindow.scrollTop = chatWindow.scrollHeight;

            const formData = new FormData();

            formData.append('message', message);

            if (mediaUpload.files[0]) {

                formData.append('image', mediaUpload.files[0]);

            }

            const response = await fetch('/send-message', {

                method: 'POST',

                headers: {
                    'X-CSRF-TOKEN':
                        document.querySelector('meta[name="csrf-token"]').content
                },

                body: formData

            });

            const data = await response.json();

            document.getElementById(typingId)?.remove();

            chatWindow.innerHTML += `
                <div class="flex animate-slideUp">
                    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-5 py-3 rounded-3xl rounded-tl-none max-w-md shadow-lg">
                        ${data.bot_reply}
                    </div>
                </div>
            `;

            textareaInput.value = '';

            mediaUpload.value = '';

            filePreviewContainer.classList.add('hidden');

            chatWindow.scrollTop = chatWindow.scrollHeight;

        });

    </script>

</body>

</html>