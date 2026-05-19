<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950 text-slate-100 selection:bg-indigo-500 selection:text-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OmniAI Studio - All-in-One AI Study Case Suite</title>
    <meta name="description" content="A premium suite of AI study cases including Resume Analyzer, Caption Generator, Product Copywriter, Chat Assistant, and FAQ Generator.">
    
    <!-- Premium Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for Premium Vector Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Alpine.js for interactive SPA feeling -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Marked.js for fast on-the-fly markdown rendering in browser -->
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

    <!-- Tailwind CSS v4 & Custom styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Outfit', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
        }
        .glow-indigo {
            box-shadow: 0 0 40px -5px rgba(99, 102, 241, 0.15);
        }
        .glow-purple {
            box-shadow: 0 0 40px -5px rgba(168, 85, 247, 0.15);
        }
        .glow-cyan {
            box-shadow: 0 0 40px -5px rgba(6, 182, 212, 0.15);
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #020617;
        }
        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #334155;
        }
        
        /* Markdown rendering styles */
        .markdown-output table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.25rem 0;
            font-size: 0.95rem;
        }
        .markdown-output th, .markdown-output td {
            padding: 0.75rem 1rem;
            border: 1px solid #1e293b;
            text-align: left;
        }
        .markdown-output th {
            background-color: #0f172a;
            color: #f1f5f9;
            font-weight: 600;
        }
        .markdown-output tr:nth-child(even) {
            background-color: rgba(30, 41, 59, 0.3);
        }
        .markdown-output ul, .markdown-output ol {
            margin: 1rem 0;
            padding-left: 1.5rem;
            list-style-type: disc;
        }
        .markdown-output ol {
            list-style-type: decimal;
        }
        .markdown-output li {
            margin-bottom: 0.5rem;
        }
        .markdown-output h3 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
            color: #e2e8f0;
            border-bottom: 1px solid #1e293b;
            padding-bottom: 0.5rem;
        }
        .markdown-output h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-top: 1.25rem;
            margin-bottom: 0.5rem;
            color: #cbd5e1;
        }
        .markdown-output blockquote {
            border-left: 4px solid #6366f1;
            padding: 0.5rem 1rem;
            margin: 1rem 0;
            background: rgba(99, 102, 241, 0.05);
            color: #94a3b8;
            border-radius: 0 8px 8px 0;
        }
        .markdown-output blockquote p {
            margin: 0;
        }
        .markdown-output pre {
            background: #020617;
            padding: 1rem;
            border-radius: 8px;
            overflow-x: auto;
            border: 1px solid #1e293b;
            margin: 1rem 0;
        }
        .markdown-output code {
            font-family: 'Fira Code', 'Courier New', Courier, monospace;
            background: rgba(15, 23, 42, 0.8);
            padding: 0.2rem 0.4rem;
            border-radius: 4px;
            font-size: 0.875em;
            color: #f43f5e;
        }
        .markdown-output pre code {
            background: none;
            padding: 0;
            color: #e2e8f0;
        }
    </style>
</head>
<body class="h-full bg-slate-950 text-slate-100 flex flex-col antialiased overflow-x-hidden relative"
      x-data="{
          activeTab: 'overview',
          isLive: {{ $isLive ? 'true' : 'false' }},
          maskedKey: '{{ $maskedKey }}',
          showSettings: false,
          apiKeyInput: '',
          toastMessage: '',
          showToast: false,
          
          triggerToast(msg) {
              this.toastMessage = msg;
              this.showToast = true;
              setTimeout(() => { this.showToast = false; }, 3500);
          }
      }">

    <!-- Ambient Glowing Background Circles -->
    <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] rounded-full bg-indigo-900/10 blur-[120px] pointer-events-none z-0"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[500px] h-[500px] rounded-full bg-purple-900/10 blur-[120px] pointer-events-none z-0"></div>
    <div class="absolute top-[40%] left-[50%] -translate-x-1/2 w-[600px] h-[600px] rounded-full bg-cyan-900/5 blur-[150px] pointer-events-none z-0"></div>

    <!-- Navigation Header -->
    <header class="sticky top-0 z-40 bg-slate-950/80 backdrop-blur-xl border-b border-slate-900 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 via-purple-600 to-cyan-500 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                <i class="fa-solid fa-bolt text-lg text-white animate-pulse"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-white via-slate-200 to-slate-400 bg-clip-text text-transparent flex items-center gap-2">
                    OmniAI Studio <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">v1.0</span>
                </h1>
                <p class="text-xs text-slate-500 font-medium">All-in-One AI Study Case Suite</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <!-- Connection Status Badge -->
            <button @click="showSettings = !showSettings" 
                    class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold border transition-all duration-300"
                    :class="isLive ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20 hover:bg-emerald-500/20' : 'bg-amber-500/10 text-amber-400 border-amber-500/20 hover:bg-amber-500/20'">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75" :class="isLive ? 'bg-emerald-400' : 'bg-amber-400'"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2" :class="isLive ? 'bg-emerald-500' : 'bg-amber-500'"></span>
                </span>
                <span x-text="isLive ? '● Live AI Active' : '⚠️ Demo Mode'"></span>
            </button>

            <!-- Settings Button -->
            <button @click="showSettings = !showSettings" 
                    class="p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-slate-400 hover:text-slate-200 hover:border-slate-700 transition-all duration-200 shadow-md">
                <i class="fa-solid fa-gear text-lg" :class="showSettings ? 'rotate-90' : ''" style="transition: transform 0.4s ease;"></i>
            </button>
        </div>
    </header>

    <!-- Dynamic Settings / API Configuration Drawer -->
    <div x-show="showSettings" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="bg-slate-900/90 border-b border-slate-800/80 p-6 glow-indigo relative z-30" 
         style="display: none;">
        <div class="max-w-4xl mx-auto flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="flex-1">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-key text-indigo-400"></i> Configure Gemini LLM Connection
                </h3>
                <p class="text-sm text-slate-400 mt-1 max-w-2xl leading-relaxed">
                    By default, OmniAI runs in <strong>Demo Mode</strong> utilizing rich local generation mock-ups so you can test features out-of-the-box instantly. To unlock authentic, real-time AI responses, paste your <strong>Gemini API Key</strong> below. Key is saved locally in your active session.
                </p>
            </div>
            
            <div class="w-full md:w-auto flex flex-col sm:flex-row items-stretch sm:items-center gap-3"
                 x-data="{ 
                     isSubmitting: false,
                     saveKey() {
                         if (!this.apiKeyInput && !isLive) return;
                         this.isSubmitting = true;
                         fetch('{{ route('api-key.set') }}', {
                             method: 'POST',
                             headers: {
                                 'Content-Type': 'application/json',
                                 'X-CSRF-TOKEN': '{{ csrf_token() }}'
                             },
                             body: JSON.stringify({ api_key: this.apiKeyInput, action: 'save' })
                         })
                         .then(res => res.json())
                         .then(data => {
                             if(data.success) {
                                 isLive = true;
                                 maskedKey = data.isLive ? 'Key Configured (Active)' : '';
                                 triggerToast(data.message);
                                 apiKeyInput = '';
                                 showSettings = false;
                             }
                         })
                         .finally(() => { this.isSubmitting = false; });
                     },
                     clearKey() {
                         this.isSubmitting = true;
                         fetch('{{ route('api-key.set') }}', {
                             method: 'POST',
                             headers: {
                                 'Content-Type': 'application/json',
                                 'X-CSRF-TOKEN': '{{ csrf_token() }}'
                             },
                             body: JSON.stringify({ action: 'clear' })
                         })
                         .then(res => res.json())
                         .then(data => {
                             if(data.success) {
                                 isLive = false;
                                 maskedKey = '';
                                 triggerToast(data.message);
                                 apiKeyInput = '';
                                 showSettings = false;
                             }
                         })
                         .finally(() => { this.isSubmitting = false; });
                     }
                 }">
                
                <template x-if="!isLive">
                    <input type="password" 
                           placeholder="AIzaSy..." 
                           x-model="apiKeyInput"
                           class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-slate-100 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 w-full sm:w-64 transition-all duration-200" />
                </template>
                <template x-if="isLive">
                    <div class="px-4 py-2.5 rounded-xl bg-slate-950/50 border border-emerald-900/30 text-emerald-400 text-xs font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-500"></i> Active API Key Saved
                    </div>
                </template>

                <div class="flex items-center gap-2">
                    <button @click="saveKey()" 
                            :disabled="isSubmitting"
                            class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-500 hover:to-indigo-600 text-white font-semibold text-sm transition-all duration-200 shadow-md flex items-center justify-center gap-2"
                            :class="!apiKeyInput && !isLive ? 'opacity-50 cursor-not-allowed' : ''">
                        <span x-show="!isSubmitting">Save Key</span>
                        <i x-show="isSubmitting" class="fa-solid fa-spinner animate-spin"></i>
                    </button>
                    
                    <button x-show="isLive" 
                            @click="clearKey()" 
                            :disabled="isSubmitting"
                            class="px-4 py-2.5 rounded-xl bg-slate-950 border border-red-950/30 hover:bg-red-500/10 text-red-400 hover:text-red-300 font-semibold text-sm transition-all duration-200">
                        Clear
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Workspace -->
    <main class="flex-1 max-w-[1400px] w-full mx-auto px-6 py-8 flex flex-col gap-8 z-10 relative">
        
        <!-- Tab Navigation Bar -->
        <div class="flex items-center gap-2 overflow-x-auto bg-slate-900/30 p-1.5 rounded-2xl border border-slate-900/80 backdrop-blur-md">
            <button @click="activeTab = 'overview'" 
                    :class="activeTab === 'overview' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/15' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900/40'"
                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-300 flex items-center gap-2 whitespace-nowrap">
                <i class="fa-solid fa-border-all"></i> Studio Overview
            </button>
            
            <div class="h-6 w-[1px] bg-slate-800 self-center"></div>

            <button @click="activeTab = 'resume'" 
                    :class="activeTab === 'resume' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/15' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900/40'"
                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-300 flex items-center gap-2 whitespace-nowrap">
                <i class="fa-solid fa-file-invoice text-indigo-400"></i> AI Resume Analyzer
            </button>
            
            <button @click="activeTab = 'caption'" 
                    :class="activeTab === 'caption' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/15' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900/40'"
                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-300 flex items-center gap-2 whitespace-nowrap">
                <i class="fa-solid fa-hashtag text-purple-400"></i> AI Caption Generator
            </button>
            
            <button @click="activeTab = 'product'" 
                    :class="activeTab === 'product' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/15' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900/40'"
                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-300 flex items-center gap-2 whitespace-nowrap">
                <i class="fa-solid fa-store text-cyan-400"></i> AI Product Copywriter
            </button>
            
            <button @click="activeTab = 'chat'" 
                    :class="activeTab === 'chat' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/15' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900/40'"
                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-300 flex items-center gap-2 whitespace-nowrap">
                <i class="fa-solid fa-comments text-emerald-400"></i> AI Chat Assistant
            </button>
            
            <button @click="activeTab = 'faq'" 
                    :class="activeTab === 'faq' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/15' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900/40'"
                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-300 flex items-center gap-2 whitespace-nowrap">
                <i class="fa-solid fa-circle-question text-rose-400"></i> AI FAQ Generator
            </button>
        </div>

        <!-- ==================== STUDIO OVERVIEW TAB ==================== -->
        <div x-show="activeTab === 'overview'" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="flex flex-col gap-8">
            
            <!-- Hero Banner -->
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-950 via-slate-900 to-slate-950 border border-slate-900 p-8 sm:p-12 glow-indigo flex flex-col md:flex-row items-center justify-between gap-8">
                <!-- Grid background pattern -->
                <div class="absolute inset-0 bg-[linear-gradient(to_right,#0f172a_1px,transparent_1px),linear-gradient(to_bottom,#0f172a_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] opacity-30 z-0"></div>
                
                <div class="relative z-10 max-w-xl flex-1 text-center md:text-left">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 mb-4">
                        <i class="fa-solid fa-wand-magic-sparkles animate-pulse"></i> DeepMind Agent Built
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white leading-tight">
                        Powering Next-Gen <br class="hidden sm:inline">AI Study Cases
                    </h2>
                    <p class="text-sm sm:text-base text-slate-400 mt-4 leading-relaxed">
                        Welcome to the premium OmniAI laboratory. We've brought together five state-of-the-art AI workflows, beautifully optimized using a high-end dark design system. Run in Demo mode out of the box, or link your Gemini API key to activate full contextual reasoning.
                    </p>
                    
                    <div class="mt-6 flex flex-wrap items-center justify-center md:justify-start gap-4">
                        <button @click="activeTab = 'resume'" 
                                class="px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 font-semibold text-sm transition-all duration-200 shadow-lg shadow-indigo-600/20 flex items-center gap-2 group">
                            Explore Tools <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </button>
                        <button @click="showSettings = true" 
                                class="px-5 py-3 rounded-xl bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-300 font-semibold text-sm transition-all duration-200">
                            Configure Live LLM
                        </button>
                    </div>
                </div>

                <div class="relative z-10 w-full max-w-sm flex-1 flex justify-center">
                    <!-- Stunning Visual Card Showcase -->
                    <div class="relative w-64 h-64 flex items-center justify-center">
                        <div class="absolute w-56 h-56 rounded-full border border-indigo-500/10 animate-spin" style="animation-duration: 20s;"></div>
                        <div class="absolute w-44 h-44 rounded-full border border-purple-500/15 animate-spin" style="animation-duration: 10s; animation-direction: reverse;"></div>
                        <div class="absolute w-28 h-28 rounded-full bg-gradient-to-tr from-indigo-500/10 to-purple-500/10 blur-xl"></div>
                        <div class="relative w-36 h-36 rounded-2xl bg-slate-900/90 border border-slate-800 backdrop-blur-md flex flex-col items-center justify-center gap-3 glow-indigo transform rotate-3 hover:rotate-0 transition-transform duration-300">
                            <i class="fa-solid fa-brain text-4xl text-indigo-400 drop-shadow-glow"></i>
                            <span class="text-xs font-bold text-slate-400">OmniAI Engine</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features Quick-Link Grid -->
            <div>
                <h3 class="text-lg font-bold text-white mb-6">Select a Study Case to Start</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Feature Card 1: Resume Analyzer -->
                    <div @click="activeTab = 'resume'" 
                         class="bg-slate-900/40 hover:bg-slate-900/70 border border-slate-900 hover:border-slate-800 p-6 rounded-2xl cursor-pointer transition-all duration-300 glow-indigo group flex flex-col justify-between h-56">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center border border-indigo-500/10 mb-4 group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-file-invoice text-xl"></i>
                            </div>
                            <h4 class="text-base font-bold text-white">AI Resume Analyzer</h4>
                            <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                                Upload or paste resumes to audit their ATS keyword compatibility, formatting structure, readability and receive quantifiable advice.
                            </p>
                        </div>
                        <div class="text-xs font-semibold text-indigo-400 flex items-center gap-1.5 group-hover:translate-x-1.5 transition-transform self-end">
                            Open Audit <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </div>
                    </div>

                    <!-- Feature Card 2: Caption Generator -->
                    <div @click="activeTab = 'caption'" 
                         class="bg-slate-900/40 hover:bg-slate-900/70 border border-slate-900 hover:border-slate-800 p-6 rounded-2xl cursor-pointer transition-all duration-300 glow-purple group flex flex-col justify-between h-56">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center border border-purple-500/10 mb-4 group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-hashtag text-xl"></i>
                            </div>
                            <h4 class="text-base font-bold text-white">AI Caption Generator</h4>
                            <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                                Draft highly engaging social media captions with rich emotional hooks, clean line breaks, tags and matching emojis for any platform.
                            </p>
                        </div>
                        <div class="text-xs font-semibold text-purple-400 flex items-center gap-1.5 group-hover:translate-x-1.5 transition-transform self-end">
                            Create Post <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </div>
                    </div>

                    <!-- Feature Card 3: Product Description -->
                    <div @click="activeTab = 'product'" 
                         class="bg-slate-900/40 hover:bg-slate-900/70 border border-slate-900 hover:border-slate-800 p-6 rounded-2xl cursor-pointer transition-all duration-300 glow-cyan group flex flex-col justify-between h-56">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-cyan-500/10 text-cyan-400 flex items-center justify-center border border-cyan-500/10 mb-4 group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-store text-xl"></i>
                            </div>
                            <h4 class="text-base font-bold text-white">AI Product Copywriter</h4>
                            <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                                Generate rich descriptions, list primary advantages, and structure direct-response sales pages with full SEO details for any item.
                            </p>
                        </div>
                        <div class="text-xs font-semibold text-cyan-400 flex items-center gap-1.5 group-hover:translate-x-1.5 transition-transform self-end">
                            Generate Copy <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </div>
                    </div>

                    <!-- Feature Card 4: Chat Assistant -->
                    <div @click="activeTab = 'chat'" 
                         class="bg-slate-900/40 hover:bg-slate-900/70 border border-slate-900 hover:border-slate-800 p-6 rounded-2xl cursor-pointer transition-all duration-300 glow-emerald group flex flex-col justify-between h-56">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center border border-emerald-500/10 mb-4 group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-comments text-xl"></i>
                            </div>
                            <h4 class="text-base font-bold text-white">AI Chat Assistant</h4>
                            <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                                Chat in real time with customized, intelligent personas: Socrates (critical thinker), Ada (code architect), or Lex (copywriter pro).
                            </p>
                        </div>
                        <div class="text-xs font-semibold text-emerald-400 flex items-center gap-1.5 group-hover:translate-x-1.5 transition-transform self-end">
                            Start Chat <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </div>
                    </div>

                    <!-- Feature Card 5: FAQ Generator -->
                    <div @click="activeTab = 'faq'" 
                         class="bg-slate-900/40 hover:bg-slate-900/70 border border-slate-900 hover:border-slate-800 p-6 rounded-2xl cursor-pointer transition-all duration-300 glow-rose group flex flex-col justify-between h-56 font-sans">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-rose-500/10 text-rose-400 flex items-center justify-center border border-rose-500/10 mb-4 group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-circle-question text-xl"></i>
                            </div>
                            <h4 class="text-base font-bold text-white">AI FAQ Generator</h4>
                            <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                                Produce comprehensive lists of highly searched frequently asked questions and detailed structural answers for products or systems.
                            </p>
                        </div>
                        <div class="text-xs font-semibold text-rose-400 flex items-center gap-1.5 group-hover:translate-x-1.5 transition-transform self-end">
                            Generate Q&A <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== MAIN WORKSPACE CONTAINER ==================== -->
        <div x-show="activeTab !== 'overview'" 
             x-data="{
                 isLoading: false,
                 rawResult: '',
                 isResultLive: false,
                 
                 // Forms Data Models
                 resumeForm: { job_title: 'Software Engineer', focus_area: 'general', resume_text: '' },
                 captionForm: { concept: '', platform: 'instagram', tone: 'engaging' },
                 productForm: { product_name: '', features: '', audience: 'General', style: 'standard' },
                 faqForm: { topic: '', count: '5', audience: 'general' },
                 
                 // Chat state
                 chatPersona: 'mia',
                 chatMessage: '',
                 chatHistory: [
                     { sender: 'assistant', message: 'Hello! I am Mia, your friendly AI Assistant. How can I help you build or brainstorm today? 😊', rawHtml: '### ✨ Mia (Friendly Assistant)\n*&quot;Here to help you succeed with a smile!&quot;*\n\nHello! I am Mia, your friendly AI Assistant. How can I help you build or brainstorm today? 😊' }
                 ],

                 resetOutput() {
                     this.rawResult = '';
                 },

                 renderMarkdown(text) {
                     return marked.parse(text);
                 },

                 submitTool(toolName, payload) {
                     this.isLoading = true;
                     this.rawResult = '';
                     
                     fetch('/generate/' + toolName, {
                         method: 'POST',
                         headers: {
                             'Content-Type': 'application/json',
                             'X-CSRF-TOKEN': '{{ csrf_token() }}'
                         },
                         body: JSON.stringify(payload)
                     })
                     .then(res => {
                         if (!res.ok) throw new Error('API request failed');
                         return res.json();
                     })
                     .then(data => {
                         if (data.success) {
                             this.rawResult = data.data;
                             this.isResultLive = (data.mode === 'live');
                             if(toolName === 'chat') {
                                 this.chatHistory.push({
                                     sender: 'assistant',
                                     message: data.data,
                                     rawHtml: this.renderMarkdown(data.data)
                                 });
                             }
                         } else {
                             triggerToast('Error: ' + data.message);
                         }
                     })
                     .catch(err => {
                         triggerToast('Server connection failed. Showing demo content instead.');
                         // Auto mock fallback locally if connection fails
                         this.rawResult = '### ⚠️ Live AI Request Offline\nUnable to reach server. Please run locally or configure a correct Gemini API Key.';
                     })
                     .finally(() => {
                         this.isLoading = false;
                     });
                 },

                 copyToClipboard() {
                     const text = this.rawResult || (this.chatHistory.length ? this.chatHistory[this.chatHistory.length - 1].message : '');
                     if(!text) return;
                     navigator.clipboard.writeText(text).then(() => {
                         triggerToast('✨ Copied to clipboard successfully!');
                     });
                 }
             }"
             class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start"
             style="display: none;">

            <!-- LEFT INPUT PANEL (40% Column Span) -->
            <div class="lg:col-span-5 bg-slate-900/60 border border-slate-900 rounded-3xl p-6 glow-indigo flex flex-col gap-6 backdrop-blur-md">
                
                <!-- Active Tool Header Banner -->
                <div class="flex items-center gap-3 pb-4 border-b border-slate-900">
                    <!-- Resume Icon -->
                    <div x-show="activeTab === 'resume'" class="w-10 h-10 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center border border-indigo-500/15">
                        <i class="fa-solid fa-file-invoice"></i>
                    </div>
                    <!-- Caption Icon -->
                    <div x-show="activeTab === 'caption'" class="w-10 h-10 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center border border-purple-500/15">
                        <i class="fa-solid fa-hashtag"></i>
                    </div>
                    <!-- Product Icon -->
                    <div x-show="activeTab === 'product'" class="w-10 h-10 rounded-xl bg-cyan-500/10 text-cyan-400 flex items-center justify-center border border-cyan-500/15">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <!-- Chat Icon -->
                    <div x-show="activeTab === 'chat'" class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center border border-emerald-500/15">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                    <!-- FAQ Icon -->
                    <div x-show="activeTab === 'faq'" class="w-10 h-10 rounded-xl bg-rose-500/10 text-rose-400 flex items-center justify-center border border-rose-500/15">
                        <i class="fa-solid fa-circle-question"></i>
                    </div>

                    <div>
                        <h3 class="text-base font-bold text-white" 
                            x-text="activeTab === 'resume' ? 'AI Resume Analyzer' : 
                                    activeTab === 'caption' ? 'AI Caption Generator' : 
                                    activeTab === 'product' ? 'AI Product Copywriter' : 
                                    activeTab === 'chat' ? 'AI Chat Assistant' : 'AI FAQ Generator'"></h3>
                        <p class="text-xs text-slate-500"
                           x-text="activeTab === 'resume' ? 'Audit candidate resumes for ATS matching' : 
                                   activeTab === 'caption' ? 'Create social copy for viral growth' : 
                                   activeTab === 'product' ? 'High conversion e-commerce descriptions' : 
                                   activeTab === 'chat' ? 'Intelligent conversing partner' : 'Interactive help desk builder'"></p>
                    </div>
                </div>

                <!-- ==================== RESUME ANALYZER FORM ==================== -->
                <div x-show="activeTab === 'resume'" class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-slate-400">Target Job Title</label>
                        <input type="text" x-model="resumeForm.job_title" 
                               class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-slate-400">Analysis Focus Area</label>
                        <select x-model="resumeForm.focus_area" 
                                class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-slate-300 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                            <option value="general">Comprehensive General Feedback</option>
                            <option value="keywords">Keywords & ATS Compatibility</option>
                            <option value="verbs">Action Verbs & Impact Score</option>
                            <option value="formatting">Formatting, Structure & Aesthetics</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-slate-400">Paste Resume Text</label>
                        <textarea x-model="resumeForm.resume_text" rows="8" placeholder="Paste full content of the resume here..."
                                  class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"></textarea>
                    </div>
                    <button @click="submitTool('resume', resumeForm)" :disabled="isLoading || !resumeForm.resume_text"
                            class="mt-2 w-full py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-500 hover:to-indigo-600 disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold text-sm transition-all duration-200 shadow-md">
                        <span x-show="!isLoading"><i class="fa-solid fa-chart-line mr-2"></i> Audit Resume</span>
                        <span x-show="isLoading"><i class="fa-solid fa-spinner animate-spin mr-2"></i> Processing Analysis...</span>
                    </button>
                </div>

                <!-- ==================== CAPTION GENERATOR FORM ==================== -->
                <div x-show="activeTab === 'caption'" class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-slate-400">Describe What the Post is About</label>
                        <textarea x-model="captionForm.concept" rows="5" placeholder="E.g., A developer celebrating the release of a new web application with coffee and zero bugs..."
                                  class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-400">Platform</label>
                            <select x-model="captionForm.platform" 
                                    class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-slate-300 focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                                <option value="instagram">Instagram</option>
                                <option value="linkedin">LinkedIn</option>
                                <option value="x">X / Twitter</option>
                                <option value="tiktok">TikTok</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-400">Tone of Voice</label>
                            <select x-model="captionForm.tone" 
                                    class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-slate-300 focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                                <option value="engaging">Engaging & Storytelling</option>
                                <option value="professional">Professional</option>
                                <option value="playful">Playful & Witty</option>
                                <option value="bold">Bold & Direct</option>
                            </select>
                        </div>
                    </div>
                    <button @click="submitTool('caption', captionForm)" :disabled="isLoading || !captionForm.concept"
                            class="mt-2 w-full py-3 rounded-xl bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-500 hover:to-purple-600 disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold text-sm transition-all duration-200 shadow-md">
                        <span x-show="!isLoading"><i class="fa-solid fa-wand-magic-sparkles mr-2"></i> Generate Captions</span>
                        <span x-show="isLoading"><i class="fa-solid fa-spinner animate-spin mr-2"></i> Drafting Captions...</span>
                    </button>
                </div>

                <!-- ==================== PRODUCT COPYWRITER FORM ==================== -->
                <div x-show="activeTab === 'product'" class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-slate-400">Product Name</label>
                        <input type="text" x-model="productForm.product_name" placeholder="E.g., AeroFlask Insulated Bottle"
                               class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-700 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-slate-400">Target Audience</label>
                        <input type="text" x-model="productForm.audience" placeholder="E.g., Office workers, gym goers"
                               class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-700 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-slate-400">Copywriting Style</label>
                        <select x-model="productForm.style" 
                                class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-slate-300 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                            <option value="standard">Standard High-Converting E-commerce</option>
                            <option value="story">Story-Driven Emotional Pitch</option>
                            <option value="minimal">Minimalist & Aesthetic</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-slate-400">Core Features & Benefits</label>
                        <textarea x-model="productForm.features" rows="4" placeholder="E.g., Keeps ice for 24h, medical steel grade, integrated temperature LED..."
                                  class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500"></textarea>
                    </div>
                    <button @click="submitTool('product', productForm)" :disabled="isLoading || !productForm.product_name"
                            class="mt-2 w-full py-3 rounded-xl bg-gradient-to-r from-cyan-600 to-cyan-700 hover:from-cyan-500 hover:to-cyan-600 disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold text-sm transition-all duration-200 shadow-md">
                        <span x-show="!isLoading"><i class="fa-solid fa-file-pen mr-2"></i> Generate Copy</span>
                        <span x-show="isLoading"><i class="fa-solid fa-spinner animate-spin mr-2"></i> Structuring Copy...</span>
                    </button>
                </div>

                <!-- ==================== CHAT ASSISTANT PERSONA SELECTOR ==================== -->
                <div x-show="activeTab === 'chat'" class="flex flex-col gap-4">
                    <label class="text-xs font-bold text-slate-400">Choose AI Persona</label>
                    <div class="grid grid-cols-2 gap-3">
                        <!-- Socrates -->
                        <div @click="chatPersona = 'socrates'" 
                             :class="chatPersona === 'socrates' ? 'border-indigo-500 bg-indigo-500/5 text-white' : 'border-slate-800 bg-slate-950 text-slate-400 hover:text-slate-200'"
                             class="p-3 border rounded-xl cursor-pointer transition-all duration-200 flex flex-col items-center justify-center gap-1.5">
                            <i class="fa-solid fa-landmark text-lg"></i>
                            <span class="text-xs font-bold">Socrates</span>
                        </div>
                        
                        <!-- Ada -->
                        <div @click="chatPersona = 'ada'" 
                             :class="chatPersona === 'ada' ? 'border-purple-500 bg-purple-500/5 text-white' : 'border-slate-800 bg-slate-950 text-slate-400 hover:text-slate-200'"
                             class="p-3 border rounded-xl cursor-pointer transition-all duration-200 flex flex-col items-center justify-center gap-1.5">
                            <i class="fa-solid fa-code text-lg"></i>
                            <span class="text-xs font-bold">Ada (Coder)</span>
                        </div>
                        
                        <!-- Lex -->
                        <div @click="chatPersona = 'lex'" 
                             :class="chatPersona === 'lex' ? 'border-cyan-500 bg-cyan-500/5 text-white' : 'border-slate-800 bg-slate-950 text-slate-400 hover:text-slate-200'"
                             class="p-3 border rounded-xl cursor-pointer transition-all duration-200 flex flex-col items-center justify-center gap-1.5">
                            <i class="fa-solid fa-pen-nib text-lg"></i>
                            <span class="text-xs font-bold">Lex (Writer)</span>
                        </div>
                        
                        <!-- Mia -->
                        <div @click="chatPersona = 'mia'" 
                             :class="chatPersona === 'mia' ? 'border-emerald-500 bg-emerald-500/5 text-white' : 'border-slate-800 bg-slate-950 text-slate-400 hover:text-slate-200'"
                             class="p-3 border rounded-xl cursor-pointer transition-all duration-200 flex flex-col items-center justify-center gap-1.5">
                            <i class="fa-solid fa-wand-magic-sparkles text-lg"></i>
                            <span class="text-xs font-bold">Mia (Friendly)</span>
                        </div>
                    </div>
                    
                    <div class="h-[1px] bg-slate-800/80 my-2"></div>
                    <div class="text-xs text-slate-400 font-semibold leading-relaxed">
                        <span class="text-white">Active Bio:</span>
                        <span x-text="chatPersona === 'socrates' ? 'The philosopher. Uses questions to challenge assumptions and guide you to key truths.' :
                                     chatPersona === 'ada' ? 'The code architect. Explains complex algorithms and crafts clean, robust development scripts.' :
                                     chatPersona === 'lex' ? 'The master copywriter. Focuses entirely on high-engagement, psych-driven marketing content.' : 
                                     'Your friendly general-purpose copilot. Ready to assist with whatever you need.'"></span>
                    </div>
                </div>

                <!-- ==================== FAQ GENERATOR FORM ==================== -->
                <div x-show="activeTab === 'faq'" class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-slate-400">Product / Service Description</label>
                        <textarea x-model="faqForm.topic" rows="5" placeholder="E.g., A subscription-based project management app for remote design agencies..."
                                  class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-400">Target Count</label>
                            <select x-model="faqForm.count" 
                                    class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-slate-300 focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500">
                                <option value="3">3 FAQs</option>
                                <option value="5">5 FAQs</option>
                                <option value="8">8 FAQs</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-400">Target Audience</label>
                            <input type="text" x-model="faqForm.audience" placeholder="E.g., General public, tech users"
                                   class="px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-700 focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500" />
                        </div>
                    </div>
                    <button @click="submitTool('faq', faqForm)" :disabled="isLoading || !faqForm.topic"
                            class="mt-2 w-full py-3 rounded-xl bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-500 hover:to-rose-600 disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold text-sm transition-all duration-200 shadow-md animate-none">
                        <span x-show="!isLoading"><i class="fa-solid fa-list-check mr-2"></i> Generate FAQs</span>
                        <span x-show="isLoading"><i class="fa-solid fa-spinner animate-spin mr-2"></i> Compiling Q&A...</span>
                    </button>
                </div>

            </div>

            <!-- RIGHT OUTPUT LAB (79% Column Span) -->
            <div class="lg:col-span-7 bg-slate-900/40 border border-slate-900 rounded-3xl p-6 glow-purple flex flex-col justify-between self-stretch backdrop-blur-md relative overflow-hidden min-h-[580px]">
                
                <!-- Decorative Corner Glow -->
                <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/5 blur-3xl rounded-full"></div>

                <!-- Live vs Demo indicator and actions -->
                <div class="flex items-center justify-between pb-4 border-b border-slate-900/60 relative z-10">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Output Lab</span>
                        
                        <!-- Mode Badge inside Output Lab -->
                        <span x-show="rawResult" 
                              class="text-[10px] font-bold px-2 py-0.5 rounded-full border"
                              :class="isResultLive ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/10' : 'bg-indigo-500/10 text-indigo-400 border-indigo-500/10'">
                            <span x-text="isResultLive ? '⚡ Live AI Model' : '✨ High-Fidelity Demo'"></span>
                        </span>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-2" x-show="rawResult || activeTab === 'chat'">
                        <button @click="copyToClipboard()" 
                                class="p-2 rounded-xl bg-slate-900 border border-slate-800 text-slate-400 hover:text-slate-200 hover:border-slate-700 transition-all duration-150 flex items-center justify-center"
                                title="Copy full response to clipboard">
                            <i class="fa-regular fa-clone"></i>
                        </button>
                    </div>
                </div>

                <!-- ACTIVE OUTPUT VIEWER (Except Chat) -->
                <div x-show="activeTab !== 'chat'" class="flex-1 flex flex-col py-6 relative z-10 overflow-y-auto max-h-[500px]">
                    <!-- Skeleton Loader State -->
                    <div x-show="isLoading" class="flex-1 flex flex-col gap-6 py-4 animate-pulse">
                        <div class="h-8 bg-slate-900 rounded-xl w-3/4"></div>
                        <div class="h-[1px] bg-slate-900"></div>
                        <div class="h-4 bg-slate-900 rounded-lg w-full"></div>
                        <div class="h-4 bg-slate-900 rounded-lg w-5/6"></div>
                        <div class="h-4 bg-slate-900 rounded-lg w-4/5"></div>
                        <div class="grid grid-cols-3 gap-4 mt-4">
                            <div class="h-20 bg-slate-900 rounded-2xl col-span-1"></div>
                            <div class="h-20 bg-slate-900 rounded-2xl col-span-1"></div>
                            <div class="h-20 bg-slate-900 rounded-2xl col-span-1"></div>
                        </div>
                        <div class="h-4 bg-slate-900 rounded-lg w-1/2 mt-4"></div>
                    </div>

                    <!-- Empty State -->
                    <div x-show="!isLoading && !rawResult" class="flex-1 flex flex-col items-center justify-center gap-4 py-12">
                        <div class="w-16 h-16 rounded-full bg-slate-900/60 border border-slate-800/80 flex items-center justify-center">
                            <i class="fa-solid fa-terminal text-2xl text-slate-500"></i>
                        </div>
                        <div class="text-center">
                            <h4 class="text-sm font-bold text-slate-300">Awaiting Lab Instruction</h4>
                            <p class="text-xs text-slate-500 mt-1 max-w-[260px] leading-relaxed">Fill in the workspace details on the left and run generator to compile results.</p>
                        </div>
                    </div>

                    <!-- Rendered Markdown Output State -->
                    <div x-show="!isLoading && rawResult" 
                         class="markdown-output text-slate-300 leading-relaxed text-sm selection:bg-indigo-500 select-text"
                         x-html="renderMarkdown(rawResult)">
                    </div>
                </div>

                <!-- ACTIVE CHAT VIEWPORT -->
                <div x-show="activeTab === 'chat'" class="flex-1 flex flex-col justify-between py-4 relative z-10 overflow-hidden max-h-[500px]">
                    <!-- Messages List -->
                    <div class="flex-1 overflow-y-auto px-1 flex flex-col gap-4 mb-4 pr-1 scroll-smooth" id="chat-messages" style="height: 380px;">
                        <template x-for="(msg, index) in chatHistory" :key="index">
                            <div class="flex flex-col gap-1 max-w-[85%] select-text"
                                 :class="msg.sender === 'user' ? 'self-end items-end' : 'self-start items-start'">
                                
                                <div class="px-4 py-3 rounded-2xl text-sm leading-relaxed"
                                     :class="msg.sender === 'user' ? 
                                             'bg-indigo-600 text-white rounded-br-none' : 
                                             'bg-slate-900/80 border border-slate-800 text-slate-200 rounded-bl-none markdown-output w-full'">
                                    
                                    <!-- Render message dynamically -->
                                    <span x-show="msg.sender === 'user'" x-text="msg.message"></span>
                                    <div x-show="msg.sender === 'assistant'" x-html="msg.rawHtml"></div>
                                </div>
                                <span class="text-[10px] text-slate-500 font-semibold px-2" 
                                      x-text="msg.sender === 'user' ? 'You' : chatPersona.charAt(0).toUpperCase() + chatPersona.slice(1)"></span>
                            </div>
                        </template>

                        <!-- Spinner indicator inside chat if loading -->
                        <div x-show="isLoading" class="self-start flex flex-col items-start gap-1 max-w-[85%]">
                            <div class="px-4 py-3 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-center gap-3">
                                <i class="fa-solid fa-spinner animate-spin text-indigo-400"></i>
                                <span class="text-xs text-slate-400">Thinking...</span>
                            </div>
                        </div>
                    </div>

                    <!-- Input message box -->
                    <div class="flex items-center gap-3 bg-slate-950 p-2.5 rounded-2xl border border-slate-900 focus-within:border-indigo-600/50 transition-all duration-200">
                        <input type="text" 
                               x-model="chatMessage" 
                               @keyup.enter="
                                   if(!chatMessage || isLoading) return;
                                   const msgText = chatMessage;
                                   chatHistory.push({ sender: 'user', message: msgText });
                                   chatMessage = '';
                                   submitTool('chat', { message: msgText, persona: chatPersona });
                                   $nextTick(() => { 
                                       const chatDiv = document.getElementById('chat-messages'); 
                                       chatDiv.scrollTop = chatDiv.scrollHeight; 
                                   });
                               "
                               placeholder="Type message to persona..."
                               class="flex-1 bg-transparent border-none text-sm text-slate-200 px-3 focus:outline-none placeholder-slate-600 w-full" />
                        
                        <button @click="
                                    if(!chatMessage || isLoading) return;
                                    const msgText = chatMessage;
                                    chatHistory.push({ sender: 'user', message: msgText });
                                    chatMessage = '';
                                    submitTool('chat', { message: msgText, persona: chatPersona });
                                    $nextTick(() => { 
                                        const chatDiv = document.getElementById('chat-messages'); 
                                        chatDiv.scrollTop = chatDiv.scrollHeight; 
                                    });
                                "
                                :disabled="isLoading || !chatMessage"
                                class="w-10 h-10 rounded-xl bg-indigo-600 hover:bg-indigo-500 hover:scale-105 disabled:opacity-40 disabled:scale-100 flex items-center justify-center text-white transition-all duration-150">
                            <i class="fa-solid fa-paper-plane text-xs"></i>
                        </button>
                    </div>
                </div>

                <!-- Empty space or Quick Tips Footer -->
                <div class="text-[11px] text-slate-500 border-t border-slate-900/60 pt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 relative z-10">
                    <span>💡 Tip: Generate content and use the copy tool to instantly export outputs as beautifully formatted markdown.</span>
                    <span class="sm:text-right font-medium text-slate-600">OmniAI Laboratory ⚙️</span>
                </div>
            </div>

        </div>
    </main>

    <!-- Global Floating Toast Notification -->
    <div x-show="showToast" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-6 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-6 scale-95"
         class="fixed bottom-6 right-6 z-50 bg-slate-900 border border-slate-800 text-slate-100 px-5 py-3 rounded-2xl shadow-2xl flex items-center gap-3 glow-indigo"
         style="display: none;">
        <div class="w-2 h-2 rounded-full bg-indigo-500 animate-ping"></div>
        <span class="text-xs font-bold" x-text="toastMessage"></span>
    </div>

    <!-- Footer -->
    <footer class="mt-auto border-t border-slate-950 bg-slate-950 py-6 px-6 text-center text-xs text-slate-500 relative z-10">
        <p>© 2026 OmniAI Studio. Engineered for Laravel 13 using advanced Gemini LLM integrations.</p>
    </footer>
</body>
</html>
