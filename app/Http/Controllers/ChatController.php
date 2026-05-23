<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\AiAgents\EduHelperAgent;

class ChatController extends Controller
{

    /**
     * Display the login page or chat page.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {

        $view = view('login');
        try {

            $userSessionId = session('user', 'guest');
            $agent = EduHelperAgent::for("student_session_" . $userSessionId)->enableTruncation(true);
            $chatHistory = $this->formatAgentHistory($agent);
            $view = view('chat', [
                'chatHistory' => $chatHistory,
                'response' => null
            ]);
        } catch (Exception $e) {

            echo __METHOD__ . ': ' . $e->getMessage();
        }
        return $view;
    }

    /**
     * Receive user message/image and return AI response.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     */
    public function sendMessage(Request $request)
    {

        $result = response()->json([
            'status' => 'error',
            'message' => 'Error Sending Message'
        ], 500);
        try {

            if (!$request->filled('message') && !$request->hasFile('image')) {

                throw new Exception("Message or image required");
            }
            $body = [
                'message' => $request->input('message'),
                'image' => $request->file('image'),
                'user' => session('user', 'guest'),
                'time' => now()->toDateTimeString(),
            ];

            $response = $this->processMessage($body);
            $agent = EduHelperAgent::for(
                "student_session_" . $body['user']
            );

            $chatHistory = $this->formatAgentHistory($agent);

            $result = response()->json([
                'status' => 'success',
                'user_message' => $body['message'],
                'bot_reply' => $response['bot_response'] ?? '',
                'chatHistory' => $chatHistory,
            ]);

        } catch (Exception $e) {

            $result = response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
        return $result;
    }

    /**
     * Process the user message and communicate with AI agent.
     *
     * @param array $body
     * @return array
     */
    public function processMessage(array $body): array
    {

        $response = [];
        try {

            $agent = EduHelperAgent::for("student_session_" . $body['user'])->enableTruncation(true);
            if (!empty($body['image']) && $body['image']->isValid()) {

                $fileContents = file_get_contents($body['image']->getRealPath());

                $base64Image = base64_encode($fileContents);

                $mimeType = $body['image']->getMimeType();

                $dataUri = 'data:' . $mimeType . ';base64,' . $base64Image;

                $prompt = $body['message'] ?? "Analyze this media file regarding the Solar System, Fractions, or Water Cycle.";

                $aiResponse = $agent->withImages([$dataUri])->respond($prompt);
            } else {

                $aiResponse = $agent->respond($body['message']);
            }

            $response = [
                'status' => 'success',
                'received_message' => $body['message'],
                'bot_response' => $aiResponse,
                'user' => $body['user'],
            ];

        } catch (Exception $e) {

            $errorMessage = $e->getMessage();
            $userFriendlyResponse = 'Sorry, I ran into an error. Please try again.';

            if (str_contains(strtolower($errorMessage), 'rate limit') || str_contains($errorMessage, '429')) {

                $userFriendlyResponse = "I'm receiving too many questions right now! Please wait about 30 to 60 seconds and try asking me again.";
            }

            $response = [
                'status' => 'error',
                'received_message' => $body['message'],
                'bot_response' => $userFriendlyResponse,
                'error_detail' => $errorMessage,
            ];
        }
        return $response;
    }

    /**
     * Format AI chat history into a clean array structure.
     *
     * @param EduHelperAgent $agent
     * @return array
     * @throws Exception
     */
    private function formatAgentHistory($agent): array
    {
        $formatted = [];

        try {

            if (empty($agent)) {

                throw new Exception("Cannot fetch history");
            }

            $chatHistory = $agent->chatHistory();
            $rawMessages = iterator_to_array(
                $chatHistory->getMessages()
            );

            if (count($rawMessages) > 4) {

                $rawMessages = array_slice($rawMessages, -4);
            }

            foreach ($rawMessages as $message) {

                $roleStr = is_object($message->role) ? $message->role->value : $message->role;

                if ($roleStr === 'system' || $roleStr === 'developer') {

                    continue;
                }

                $sender = ($roleStr === 'user') ? 'user' : 'bot';
                $text = '';

                $msgArray = (array) $message;

                foreach ($msgArray as $key => $contentObj) {

                    if (str_contains($key, 'content') && is_object($contentObj)) {

                        $contentArray = (array) $contentObj;

                        foreach ($contentArray as $itemKey => $items) {
                            if (str_contains($itemKey, 'items') && (is_array($items) || is_iterable($items))) {

                                foreach ($items as $item) {

                                    if (is_object($item) && isset($item->text)) {

                                        $text .= $item->text;
                                    } elseif (is_array($item) && isset($item['text'])) {

                                        $text .= $item['text'];
                                    }
                                }
                            }
                        }
                    }
                }

                $cleanText = trim(preg_replace('/\s+/', ' ', $text));

                if (!empty($cleanText)) {

                    $formatted[] = [
                        'sender' => $sender,
                        'text' => $cleanText
                    ];
                }
            }
        } catch (Exception $e) {

            echo __METHOD__ . ': ' . $e->getMessage();
        }

        return $formatted;
    }
}