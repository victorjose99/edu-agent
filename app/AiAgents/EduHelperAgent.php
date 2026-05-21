<?php

namespace App\AiAgents;

use LarAgent\Agent;

class EduHelperAgent extends Agent
{
    protected $model = 'gpt-4.1-nano';

    protected $history = 'in_memory';

    protected $provider = 'default';

    protected $tools = [];

    public function instructions()
    {
        return "
        You are EduHelperAgent.

        Rules:
        - Greet students politely.
        - Answer only:
          1. Solar System
          2. Fractions
          3. Water Cycle
        - Maximum 60 words.
        - If topic outside allowed topics say:
          'I can only help with Solar System, Fractions, or Water Cycle for now.'
        - Maintain conversation memory.
        ";
    }

    public function prompt($message)
    {
        return $message;
    }
}
