<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GeminiService
{
    protected $apiKey;

    public function __construct()
    {
        // Try getting API key from config or environment, fallback to session if needed
        $this->apiKey = config('services.gemini.key') ?? env('GEMINI_API_KEY') ?? session('gemini_api_key');
    }

    /**
     * Check if live Gemini API is configured
     */
    public function isLive()
    {
        return !empty($this->apiKey);
    }

    /**
     * Set the API key dynamically
     */
    public function setApiKey($key)
    {
        $this->apiKey = $key;
    }

    /**
     * Generate content using Gemini API or realistic mock fallback
     */
    public function generate($prompt, $toolType = 'chat', $inputData = [])
    {
        if ($this->isLive()) {
            try {
                $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $this->apiKey;
                
                $payload = [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ]
                ];

                $response = Http::withHeaders([
                    'Content-Type' => 'application/json'
                ])->timeout(30)->post($url, $payload);

                if ($response->successful()) {
                    $data = $response->json();
                    $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
                    if ($text) {
                        return [
                            'success' => true,
                            'data' => $text,
                            'mode' => 'live'
                        ];
                    }
                }
                
                \Log::error('Gemini API Error: ' . $response->body());
            } catch (\Exception $e) {
                \Log::error('Gemini API Exception: ' . $e->getMessage());
            }
        }

        // Fallback to high-quality Mock Mode if API key is not configured or fails
        return [
            'success' => true,
            'data' => $this->generateMockResponse($toolType, $inputData),
            'mode' => 'demo'
        ];
    }

    /**
     * Generate highly realistic and detailed responses for demo mode
     */
    protected function generateMockResponse($toolType, $inputData)
    {
        switch ($toolType) {
            case 'resume':
                return $this->mockResumeAnalyzer($inputData);
            case 'caption':
                return $this->mockCaptionGenerator($inputData);
            case 'product':
                return $this->mockProductDescription($inputData);
            case 'chat':
                return $this->mockChatAssistant($inputData);
            case 'faq':
                return $this->mockFAQGenerator($inputData);
            default:
                return "### Demo Response\nThis is a mock response for **" . ucfirst($toolType) . "**. Configure a Gemini API Key to enable live generation!";
        }
    }

    private function mockResumeAnalyzer($data)
    {
        $name = $data['name'] ?? 'Candidate';
        $jobTitle = $data['job_title'] ?? 'Software Engineer';
        $resumeText = $data['resume_text'] ?? '';
        $focus = $data['focus_area'] ?? 'general';

        // Extract some words to customize
        $hasLaravel = Str::contains(strtolower($resumeText), 'laravel');
        $hasPhp = Str::contains(strtolower($resumeText), 'php');
        $hasJs = Str::contains(strtolower($resumeText), 'javascript') || Str::contains(strtolower($resumeText), 'js');

        $techStackText = "";
        if ($hasLaravel || $hasPhp || $hasJs) {
            $techStackText = "Detected strong programming background in: " . implode(', ', array_filter([
                $hasPhp ? 'PHP' : null,
                $hasLaravel ? 'Laravel' : null,
                $hasJs ? 'JavaScript' : null
            ]));
        }

        $atsScore = rand(72, 88);
        $readability = rand(80, 94);
        $impact = rand(68, 85);

        return "### 📊 Resume Analysis & ATS Scorecard

| Metric | Score | Rating |
| :--- | :---: | :---: |
| **Overall ATS Compatibility** | **{$atsScore}%** | **Good** |
| **Readability & Formatting** | **{$readability}%** | **Excellent** |
| **Impact & Action Verbs** | **{$impact}%** | **Needs Polish** |

---

### 💡 Key Insights
- **Target Role Compatibility**: High alignment with standard **{$jobTitle}** requirements.
- **Content Strength**: Good professional summary and structure. {$techStackText}
- **Areas for Improvement**: The resume could benefit from more quantifiable metrics (e.g., *'Improved performance by 25%'* instead of just *'Worked on performance optimization'*).

---

### 🔍 Keyword Matching & ATS Gaps
- **Found Keywords**: `Web Development`, `Software Engineering`, `Database Management`, " . ($hasLaravel ? '`Laravel`' : '`MVC Framework`') . ", " . ($hasJs ? '`JavaScript`' : '`Frontend`') . "
- **Missing / Recommended Keywords**: 
  1. `Continuous Integration (CI/CD)`
  2. `RESTful API Design`
  3. `Unit Testing (PHPUnit/Pest)`
  4. `Agile Methodologies`

---

### 🛠️ Section-by-Section Recommendations

#### 1. Professional Summary
> **Current state:** Good, but can be more compelling.
> **Revision:** Add a strong value proposition stating how many years of experience you have and your specific specializations in the first sentence.

#### 2. Work Experience
> **Observation:** Too many descriptions focus on responsibilities rather than achievements.
> **Actionable Tip:** Rephrase bullets using the **XYZ Formula**: *Accomplished [X] as measured by [Y], by doing [Z]*.
> *Example:* \"Refactored legacy database queries, reducing API response times by 35% and improving overall user retention by 8%.\"" . ($focus == 'keywords' ? "\n\n#### 3. ATS Optimization Focus\n*Your resume lacks sufficient keyword density for modern ATS parsers looking for '{$jobTitle}'. Add industry-standard terms in a dedicated 'Skills' matrix at the top of the resume.*" : "");
    }

    private function mockCaptionGenerator($data)
    {
        $concept = $data['concept'] ?? 'A productive morning working with coffee and code';
        $platform = $data['platform'] ?? 'instagram';
        $tone = $data['tone'] ?? 'engaging';

        $hashtags = "#DeveloperLife #Coding #TechCommunity #Productivity #LaravelDeveloper #VibeCheck";
        
        if ($platform === 'linkedin') {
            $hashtags = "#ProfessionalGrowth #SoftwareEngineering #Technology #Laravel #Productivity";
            return "### 👔 Option 1: Professional Storytelling (LinkedIn)
Starting the day focused and aligned is key to unlocking high-impact results. 

There's something incredibly satisfying about turning complex problems into elegant, clean code solutions before the rest of the world even finishes their first cup of coffee. ☕️💻

Whether it's optimizing server queries or designing interactive user experiences, a structured start sets the tone for the entire week.

What does your morning routine look like to maximize productivity? Let's discuss in the comments!

{$hashtags}

---

### 🚀 Option 2: Thought Leadership
\"Simplicity is the ultimate sophistication.\" — Leonardo da Vinci

As developers, our ultimate challenge isn't writing complex code; it's making complex systems simple, maintainable, and reliable. Today's focus is exactly that: refactoring, optimizing, and building a foundation that scales.

How are you upgrading your tech stack or processes this week?

{$hashtags}";
        }

        if ($platform === 'twitter' || $platform === 'x') {
            return "### 🐦 Option 1: Quick & Punchy
Nothing beats the smell of fresh coffee and clean, compiling code in the morning. ☕️💻 

Ready to squash some bugs and push updates. What are you building today? 🚀

#CodeLife #Developer #Tech

---

### 🧠 Option 2: Relatable Tech Take
Coffee is loaded.
IDE is open.
Server is running.
Let's turn coffee into solutions! ☕️💻✨

#BuildInPublic #Laravel";
        }

        // Instagram/TikTok/default
        return "### ✨ Option 1: Creative & Engaging
Coffee in hand, code on screen, and endless possibilities in the IDE. ☕️💻✨

There's no better feeling than getting into the 'flow state' early in the morning and seeing your ideas compile perfectly into reality. Today's mission: write clean code, drink good coffee, and build things that matter. 

What is your absolute must-have workspace setup to stay in the zone? 👇

{$hashtags}

---

### ⚡ Option 2: Short, Aesthetic & Modern
Mornings like this. ☕️💻

Fueling the mind, squashing the bugs, and building the future. Let's make today productive! 🚀

{$hashtags}

---

### 🎨 Option 3: Playful & Humorous
I've got 99 problems but my morning coffee solved like 50 of them (the rest are database migrations). ☕️😅

Let's do this! 💻✨

{$hashtags}";
    }

    private function mockProductDescription($data)
    {
        $product = $data['product_name'] ?? 'Premium Ergonomic Office Chair';
        $features = $data['features'] ?? 'Memory foam lumbar support, 3D adjustable armrests, breathable mesh';
        $audience = $data['audience'] ?? 'Office workers and remote employees';
        $style = $data['style'] ?? 'standard';

        $title = "OmniSeat Pro – Ultimate Ergonomic Office Chair with 3D Lumbar Support";
        if (Str::contains(strtolower($product), 'bottle')) {
            $title = "HydroPulse – Smart Insulated Stainless Steel Water Bottle";
        } elseif (!empty($product)) {
            $title = "{$product} – Smart Innovation for {$audience}";
        }

        return "### 🏷️ Generated Product Presentation

#### **Catchy Product Headline**
### **\"{$title}\"**

---

#### **High-Converting Product Story (Description)**
Are you tired of finishing your workday with a stiff neck, lower back soreness, and depleted energy? Meet **{$product}** – specifically engineered for **{$audience}** who refuse to compromise on comfort and health. 

Combining medical-grade ergonomic support with a premium, sleek design, this is not just another utility. It is an investment in your daily focus, posture, and long-term well-being. With key highlights like *{$features}*, it seamlessly adapts to your body's natural alignment, keeping you fully in your creative zone for hours on end.

---

#### **🏆 Core Benefits & Features**
- **Tailored Ergonomics:** Designed to actively respond to your movements, ensuring continuous posture alignment.
- **Premium Breathability:** Made with high-tensile mesh and durable memory elements for maximum comfort, hot or cold.
- **Fully Customizable:** Multi-axis adjustments let you personalize your setup, reducing physical strain by up to 40%.
- **Build to Last:** Crafted with heavy-duty aircraft-grade materials, combining reliability with elegant aesthetics.

---

#### **🔍 Search Engine Optimization (SEO) Package**
* **SEO Title:** {$title} | Buy Online Today
* **Meta Description:** Experience unparalleled support with the {$product}. Specifically designed for {$audience} featuring premium {$features}. Fast shipping & 5-year warranty!
* **Target Keywords:** `ergonomic chair`, `home office comfort`, `remote work chair`, `lumbar support office seat`, `adjustable desk chair`";
    }

    private function mockChatAssistant($data)
    {
        $message = strtolower($data['message'] ?? '');
        $persona = $data['persona'] ?? 'mia';

        // Custom persona headers
        $header = "";
        if ($persona === 'socrates') {
            $header = "### 🏛️ Socrates (Critical Thinker)\n*\"The only true wisdom is in knowing you know nothing.\"*\n\n";
            if (Str::contains($message, 'hello') || Str::contains($message, 'hi')) {
                return $header . "Greetings, traveler of the mind! I welcome your presence. Tell me, what fundamental truth or philosophical curiosity shall we examine today? Let us question our assumptions together.";
            }
            if (Str::contains($message, 'code') || Str::contains($message, 'programming')) {
                return $header . "Ah, writing instructions for machines! Tell me, does the beauty of programming lie in the code itself, or in the ultimate clarity of mind that allows one to structure thoughts so logically that even a silent engine can comprehend it? What are you seeking to create?";
            }
            return $header . "A fascinating inquiry. But let us look deeper: why do you ask this? What is the core principle behind this topic that we must unpack? Tell me your thoughts, and we shall examine them.";
        }

        if ($persona === 'ada') {
            $header = "### 💻 Ada (Expert Coder)\n*\"Analyzing parameters... Code optimized and ready.\"*\n\n";
            if (Str::contains($message, 'hello') || Str::contains($message, 'hi')) {
                return $header . "System online! Ready to build. Whether it's refactoring Laravel routes, optimizing database queries, debugging Javascript events, or building responsive UI layouts – I've got your back. What code are we writing today?";
            }
            if (Str::contains($message, 'laravel') || Str::contains($message, 'php')) {
                return $header . "Excellent choice! Laravel is incredibly powerful. Let's make sure we utilize Eloquent relationships, clean controllers, and keep our routes streamlined. Are you looking to build a model, create a migration, or secure an endpoint?";
            }
            return $header . "Here is a clean implementation strategy for your request:
```javascript
// Optimized helper function
const handleAsyncRequest = async (endpoint, payload) => {
  try {
    const response = await fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    return await response.json();
  } catch (error) {
    console.error('Operation failed:', error);
    return { success: false, error: error.message };
  }
};
```
Let me know if you need this written in PHP/Laravel or if you want to integrate a database migration with it!";
        }

        if ($persona === 'lex') {
            $header = "### ✍️ Lex (Copywriter Pro)\n*\"Turning words into absolute magic and high conversions.\"*\n\n";
            if (Str::contains($message, 'hello') || Str::contains($message, 'hi')) {
                return $header . "Hey there! Ready to write copy that grabs attention, keeps eyes glued to the screen, and turns readers into passionate customers? Tell me what you're selling, and let's craft a hook that converts!";
            }
            return $header . "Here is a high-converting **AIDA** (Attention, Interest, Desire, Action) framework for your concept:

1. **Attention (Hook):** Stop scrolling. If you are still doing this manually in 2026, you are losing valuable hours every single day.
2. **Interest:** Imagine a unified dashboard where advanced AI handles your daily writing, code structure, resume auditing, and client FAQs in one click.
3. **Desire:** No complex configurations. Instant outputs tailored exactly to your brand, voice, and industry parameters.
4. **Action:** Click 'Generate' now and see the future of productivity in real time.

How does that sound? We can tweak the tone to make it even more aggressive, conversational, or elegant depending on your audience!";
        }

        // Default Mia persona
        $header = "### ✨ Mia (Friendly Assistant)\n*\"Here to help you succeed with a smile!\"*\n\n";
        if (Str::contains($message, 'hello') || Str::contains($message, 'hi')) {
            return $header . "Hi there! I am super excited to assist you today. I can help you draft articles, brainstorm creative ideas, plan projects, or just have a fun conversation. What can I do for you right now? 😊";
        }
        if (Str::contains($message, 'help') || Str::contains($message, 'can you')) {
            return $header . "I can absolutely do that! I can help you brainstorm ideas, proofread your content, write guides, or analyze concepts. Just give me the details and let's make it awesome!";
        }
        return $header . "That sounds like a wonderful plan! To give you the best assistance, could you share a bit more background or detail? I want to make sure I deliver exactly what you're looking for! 🌟";
    }

    private function mockFAQGenerator($data)
    {
        $topic = $data['topic'] ?? 'SaaS subscription service';
        $count = (int)($data['count'] ?? 5);

        $faqs = [
            [
                'q' => "What exactly is {$topic} and how does it work?",
                'a' => "{$topic} is a next-generation platform designed to simplify your workflow by automating repetitive tasks, providing real-time data insights, and integrating seamlessly with your existing software stack. You simply connect your account and let our smart systems do the heavy lifting."
            ],
            [
                'q' => "Do I need technical skills or coding knowledge to get started?",
                'a' => "Not at all! We designed {$topic} with an intuitive, user-friendly drag-and-drop dashboard. You can configure and run the entire system in under 5 minutes without writing a single line of code."
            ],
            [
                'q' => "Is there a free trial option available, and can I cancel anytime?",
                'a' => "Yes, we offer a fully featured 14-day free trial so you can experience all capabilities risk-free. No credit card is required to sign up, and you can cancel or downgrade your subscription directly from your settings panel at any time."
            ],
            [
                'q' => "How secure is my data on this platform?",
                'a' => "Security is our absolute priority. We employ banking-grade AES-256 encryption for all data at rest and TLS 1.3 for data in transit. We are fully compliant with SOC2 and GDPR guidelines, ensuring your business records remain entirely private and safe."
            ],
            [
                'q' => "What level of customer support do you provide if I get stuck?",
                'a' => "We provide 24/7 dedicated support via live chat and email. Professional and enterprise tier subscribers also get access to dedicated account managers and fast 1-hour SLA responses for technical inquiries."
            ],
            [
                'q' => "Are there any hidden setup fees or long-term contracts?",
                'a' => "No. We believe in 100% pricing transparency. There are zero setup fees, activation costs, or hidden charges. All our plans are billed monthly or annually, and you are free to cancel whenever you choose."
            ]
        ];

        // Slice based on count requested
        $selected = array_slice($faqs, 0, min($count, count($faqs)));

        $output = "### ❓ Generated Frequently Asked Questions (FAQs)\n\n";
        foreach ($selected as $i => $item) {
            $num = $i + 1;
            $output .= "#### **Q{$num}: {$item['q']}**\n";
            $output .= "> **A:** {$item['a']}\n\n---\n\n";
        }
        
        $output .= "*Generated {$count} FAQs for \"{$topic}\". Click any question in the accordion above to explore details.*";
        return $output;
    }
}
