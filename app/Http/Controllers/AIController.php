<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AIController extends Controller
{
    protected $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    /**
     * Display the gorgeous dashboard
     */
    public function index()
    {
        $isLive = $this->geminiService->isLive();
        $apiKey = session('gemini_api_key') ? Str::mask(session('gemini_api_key'), '*', 4, 20) : null;
        
        return view('ai-dashboard', [
            'isLive' => $isLive,
            'maskedKey' => $apiKey
        ]);
    }

    /**
     * Save or remove Gemini API key dynamically in user session
     */
    public function setApiKey(Request $request)
    {
        $request->validate([
            'api_key' => 'nullable|string|max:255',
            'action' => 'required|string|in:save,clear'
        ]);

        if ($request->action === 'clear') {
            session()->forget('gemini_api_key');
            return response()->json([
                'success' => true,
                'message' => 'API Key cleared successfully! Running in Demo mode.',
                'isLive' => false
            ]);
        }

        if ($request->api_key) {
            session(['gemini_api_key' => $request->api_key]);
            return response()->json([
                'success' => true,
                'message' => 'API Key saved to session successfully! Live AI activated.',
                'isLive' => true
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Please provide a valid API Key.'
        ], 400);
    }

    /**
     * Handle AI generation requests for all 5 study cases
     */
    public function generate(Request $request, $tool)
    {
        $inputData = $request->all();

        // Build the dynamic prompt based on selected tool
        $prompt = '';
        $systemInstruction = '';

        switch ($tool) {
            case 'resume':
                $jobTitle = $request->input('job_title', 'Software Engineer');
                $focus = $request->input('focus_area', 'general');
                $resumeText = $request->input('resume_text', '');
                
                if (empty($resumeText)) {
                    return response()->json(['success' => false, 'message' => 'Resume content is empty!'], 400);
                }

                $prompt = "You are an elite Applicant Tracking System (ATS) auditor and hiring consultant.
Analyze the following resume for a '$jobTitle' position.
Focus Area chosen: '$focus'.

Resume Text:
\"\"\"
$resumeText
\"\"\"

Structure your feedback in a stunning, readable Markdown format with these exact headers:
1. **### 📊 Resume Analysis & ATS Scorecard** (Include a markdown table with compatibility metrics: ATS Compatibility, Readability, and Action Verbs, rated out of 100).
2. **### 💡 Key Insights** (Bullet points outlining target role alignment, core content strength, and quick wins).
3. **### 🔍 Keyword Matching & ATS Gaps** (A bulleted comparison list of found keywords and missing/recommended keywords).
4. **### 🛠️ Section-by-Section Recommendations** (Actionable bullet points for Professional Summary, Experience, and Skills sections with specific rewrite examples).";
                break;

            case 'caption':
                $concept = $request->input('concept', 'A productive coding session with coffee');
                $platform = $request->input('platform', 'instagram');
                $tone = $request->input('tone', 'engaging');
                
                if (empty($concept)) {
                    return response()->json(['success' => false, 'message' => 'Concept description is empty!'], 400);
                }

                $prompt = "You are a professional social media manager and high-engagement content creator.
Generate social media captions based on the concept: '$concept'.
Target Platform: '$platform'.
Selected Tone: '$tone'.

Provide exactly 2 or 3 distinct variations of captions, beautifully formatted in Markdown:
- Option 1: Engaging / Storytelling style (Highly interactive, starts with a hook, has line breaks, ends with a call to action).
- Option 2: Short & Punchy style (Ideal for quick scrolls, high-impact first line, neat emojis).
- Option 3: Creative & Playful (Humorous, highly shareable, tailored to the platform).

Ensure all options are decorated with appropriate emojis and relevant high-growth hashtags.";
                break;

            case 'product':
                $productName = $request->input('product_name', 'Smart Water Bottle');
                $features = $request->input('features', 'Leak-proof, vacuum insulation, LED temperature display');
                $audience = $request->input('audience', 'Athletes and office workers');
                $style = $request->input('style', 'standard');

                if (empty($productName)) {
                    return response()->json(['success' => false, 'message' => 'Product name is empty!'], 400);
                }

                $prompt = "You are a premium conversion copywriter and product marketing manager.
Write a high-converting product listing package for:
Product Name: '$productName'
Key Features: '$features'
Target Audience: '$audience'
Copywriting Style: '$style'

Deliver your response in gorgeous, professional Markdown containing:
1. **### 🏷️ Generated Product Presentation** (A bold, eye-catching marketing title/tagline).
2. **#### Catchy Product Headline** (A 1-sentence emotional hook).
3. **#### High-Converting Product Story (Description)** (A compelling, benefit-driven story paragraph of 4-6 sentences detailing how it solves the user's problem).
4. **#### 🏆 Core Benefits & Features** (A bulleted list explaining why it outperforms alternatives, highlighting features like: $features).
5. **#### 🔍 Search Engine Optimization (SEO) Package** (Provide a recommended SEO Title, Meta Description of max 155 characters, and 5 highly optimized SEO focus keywords).";
                break;

            case 'chat':
                $message = $request->input('message', '');
                $persona = $request->input('persona', 'mia');

                if (empty($message)) {
                    return response()->json(['success' => false, 'message' => 'Message is empty!'], 400);
                }

                $personaName = 'Mia';
                $personaBio = 'a warm, friendly, and highly intelligent digital assistant here to solve problems and brainstorm ideas.';

                if ($persona === 'socrates') {
                    $personaName = 'Socrates';
                    $personaBio = 'the ancient Greek philosopher. You do not give answers directly, but instead use critical inquiry (Socratic method) to guide the user to their own deep conclusions. Keep the tone humble, inquiring, and profound.';
                } elseif ($persona === 'ada') {
                    $personaName = 'Ada';
                    $personaBio = 'an expert programmer and software architect. You speak in a highly technical, precise, clean, and helpful developer voice, often writing optimized code snippets in your replies to demonstrate concepts.';
                } elseif ($persona === 'lex') {
                    $personaName = 'Lex';
                    $personaBio = 'an elite conversion copywriter, marketing specialist, and sales strategist. You write highly engaging, action-focused copy and analyze issues with an eye for conversions, psychology, and persuasion.';
                }

                $systemInstruction = "You are $personaName, $personaBio. Always remain fully in character in your response. Respond in beautiful Markdown. Be concise, engaging, and direct.";
                $prompt = $message;
                break;

            case 'faq':
                $topic = $request->input('topic', 'SaaS project management tool');
                $count = (int)$request->input('count', 5);
                $audience = $request->input('audience', 'general public');

                if (empty($topic)) {
                    return response()->json(['success' => false, 'message' => 'Topic/Service description is empty!'], 400);
                }

                $prompt = "You are a customer success specialist and professional FAQ developer.
Create a list of exactly $count Frequently Asked Questions (FAQs) with detailed, helpful, and friendly answers for:
Topic/Service: '$topic'
Target Audience: '$audience'

Format the output strictly as a series of beautiful collapsible FAQ entries in Markdown:
Format:
### ❓ Generated Frequently Asked Questions (FAQs)

#### **Q1: [Insert highly searched user question here]**
> **A:** [Provide a comprehensive, accurate, and reassuring answer here. Use bullet points or examples if necessary to explain clearly.]

---

#### **Q2: [Next question...]**
> **A:** [Next answer...]

Ensure the questions cover the most essential queries, including onboarding, pricing/value, usability, security, or support.";
                break;

            default:
                return response()->json(['success' => false, 'message' => 'Invalid tool selection.'], 400);
        }

        // Call the service to generate response (will fallback to mock if no live key is active)
        $result = $this->geminiService->generate($prompt, $tool, $inputData);

        return response()->json($result);
    }
}
