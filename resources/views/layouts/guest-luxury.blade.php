<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Kevin Invoice - Professional Invoice Management</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        luxury: {
                            50: '#fdfbf7',
                            100: '#f7f3ee',
                            200: '#ede7dc',
                            300: '#dfd4c2',
                            400: '#c8bba2',
                            500: '#a99a8a',
                            600: '#8b7d6b',
                            700: '#6d5f4f',
                            800: '#4a3f32',
                            900: '#2d241a',
                        },
                        gold: {
                            50: '#fffdf7',
                            100: '#fefce8',
                            200: '#fef9c3',
                            300: '#fef08a',
                            400: '#fde047',
                            500: '#facc15',
                            600: '#eab308',
                            700: '#ca8a04',
                            800: '#a16207',
                            900: '#854d0e',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 1s ease-out',
                        'slide-up': 'slideUp 0.8s ease-out',
                        'slide-in': 'slideIn 0.6s ease-out',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(30px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        slideIn: {
                            '0%': { transform: 'translateX(-30px)', opacity: '0' },
                            '100%': { transform: 'translateX(0)', opacity: '1' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    },
                    backdropBlur: {
                        xs: '2px',
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom luxury styles */
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .luxury-gradient {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 50%, #1e1b4b 100%);
        }
        
        .glass-luxury {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .gold-accent {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        }
        
        .input-luxury {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .input-luxury:focus {
            background: rgba(255, 255, 255, 1);
            border-color: #fbbf24;
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
            transform: translateY(-1px);
        }
        
        .btn-luxury {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .btn-luxury::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-luxury:hover::before {
            left: 100%;
        }
        
        .btn-luxury:hover {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(14, 165, 233, 0.3);
        }
        
        .logo-luxury {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 50%, #d97706 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        
        .shape {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(251, 191, 36, 0.1) 0%, rgba(14, 165, 233, 0.1) 100%);
            animation: float 8s ease-in-out infinite;
        }
        
        .shape:nth-child(1) {
            width: 300px;
            height: 300px;
            top: -150px;
            left: -150px;
            animation-delay: 0s;
        }
        
        .shape:nth-child(2) {
            width: 200px;
            height: 200px;
            bottom: -100px;
            right: -100px;
            animation-delay: 2s;
        }
        
        .shape:nth-child(3) {
            width: 150px;
            height: 150px;
            top: 50%;
            left: 50%;
            animation-delay: 4s;
        }
        
        @media (max-width: 640px) {
            .shape:nth-child(1) {
                width: 200px;
                height: 200px;
            }
            .shape:nth-child(2) {
                width: 150px;
                height: 150px;
            }
            .shape:nth-child(3) {
                width: 100px;
                height: 100px;
            }
        }
    </style>
</head>
<body class="min-h-screen luxury-gradient flex items-center justify-center p-4">
    <!-- Floating Background Shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <!-- Main Container -->
    <div class="relative z-10 w-full max-w-6xl mx-auto">
        <div class="grid lg:grid-cols-2 gap-8 items-center">
            
            <!-- Left Side - Branding -->
            <div class="hidden lg:block text-center lg:text-left animate-fade-in">
                <div class="space-y-8">
                    <!-- Logo -->
                    <div class="flex items-center justify-center lg:justify-start space-x-4">
                        <div class="w-16 h-16 gold-accent rounded-2xl flex items-center justify-center shadow-2xl">
                            <i class="fas fa-file-invoice-dollar text-white text-2xl"></i>
                        </div>
                        <div>
                            <h1 class="text-4xl font-bold text-white">Kevin</h1>
                            <p class="text-lg text-blue-300 font-medium">Invoice System</p>
                        </div>
                    </div>
                    
                    <!-- Hero Content -->
                    <div class="space-y-6">
                        <h2 class="text-5xl lg:text-6xl font-bold text-white leading-tight">
                            Professional Invoice
                            <span class="logo-luxury">Management</span>
                        </h2>
                        <p class="text-xl text-gray-300 leading-relaxed max-w-lg">
                            Streamline your billing process with our modern, intuitive invoice management system. 
                            Create, send, and track invoices with ease.
                        </p>
                        
                        <!-- Features -->
                        <div class="grid grid-cols-2 gap-4 max-w-md">
                            <div class="flex items-center space-x-3 text-white">
                                <div class="w-10 h-10 glass-luxury rounded-lg flex items-center justify-center">
                                    <i class="fas fa-chart-line text-blue-400"></i>
                                </div>
                                <span class="text-sm">Analytics Dashboard</span>
                            </div>
                            <div class="flex items-center space-x-3 text-white">
                                <div class="w-10 h-10 glass-luxury rounded-lg flex items-center justify-center">
                                    <i class="fas fa-file-export text-blue-400"></i>
                                </div>
                                <span class="text-sm">Easy Export</span>
                            </div>
                            <div class="flex items-center space-x-3 text-white">
                                <div class="w-10 h-10 glass-luxury rounded-lg flex items-center justify-center">
                                    <i class="fas fa-users text-blue-400"></i>
                                </div>
                                <span class="text-sm">Client Management</span>
                            </div>
                            <div class="flex items-center space-x-3 text-white">
                                <div class="w-10 h-10 glass-luxury rounded-lg flex items-center justify-center">
                                    <i class="fas fa-mobile-alt text-blue-400"></i>
                                </div>
                                <span class="text-sm">Mobile Friendly</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Form -->
            <div class="animate-slide-up">
                <!-- Mobile Logo -->
                <div class="lg:hidden text-center mb-8">
                    <div class="flex items-center justify-center space-x-4 mb-6">
                        <div class="w-12 h-12 gold-accent rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-file-invoice-dollar text-white text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-white">Kevin</h1>
                            <p class="text-sm text-blue-300">Invoice System</p>
                        </div>
                    </div>
                </div>
                
                <!-- Form Card -->
                <div class="glass-card rounded-3xl shadow-2xl p-8 lg:p-12">
                    @yield('content')
                </div>
                
                <!-- Footer -->
                <div class="text-center mt-8 text-gray-400 text-sm">
                    <p>&copy; {{ date('Y') }} Kevin Invoice. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
