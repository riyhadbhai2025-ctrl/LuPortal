<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover, user-scalable=yes" />
    <title>Leading University - Student Verification, Routine & Faculty Portal</title>
    <script src="https://cdn.tailwindcss.com">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js">
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="icon" href="https://lus.ac.bd/wp-content/uploads/2015/07/logo.png" type="image/png" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    animation: {
                        'fade-in': 'fadeIn 0.4s ease-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'pulse-slow': 'pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 3s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                        slideUp: { '0%': { opacity: '0', transform: 'translateY(30px)' }, '100%': { opacity: '1',
                                transform: 'translateY(0)' } },
                        float: { '0%, 100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-10px)' } },
                    }
                }
            }
        }
    </script>
    <style>
        * {
            -webkit-tap-highlight-color: transparent;
        }
        body {
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            padding: 16px;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
        }
        .input-focus-ring:focus {
            box-shadow: 0 0 0 4px rgba(8, 145, 178, 0.2);
            outline: none;
        }
        @media (max-width: 640px) {
            body {
                padding: 8px;
            }
            .glass-card {
                border-radius: 1.2rem;
            }
        }
        html {
            scroll-behavior: smooth;
        }
        button,
        input,
        .clickable {
            cursor: pointer;
            touch-action: manipulation;
        }
        .tab-btn {
            transition: all 0.3s ease;
            position: relative;
            white-space: nowrap;
        }
        .tab-btn.active {
            background: linear-gradient(135deg, #0d9488, #0891b2);
            color: white;
            box-shadow: 0 4px 15px rgba(8, 145, 178, 0.3);
        }
        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%);
            width: 60%;
            height: 3px;
            background: #06b6d4;
            border-radius: 3px 3px 0 0;
        }
        .tab-content {
            display: none;
            animation: fadeIn 0.3s ease-out;
        }
        .tab-content.active {
            display: block;
        }
        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }
        .shimmer {
            animation: shimmer 2s infinite linear;
            background: linear-gradient(to right, #f6f7f8 0%, #edeef1 20%, #f6f7f8 40%, #f6f7f8 100%);
            background-size: 1000px 100%;
        }
        .info-card {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            transition: all 0.2s;
        }
        .info-card:hover {
            border-color: #0d9488;
            box-shadow: 0 2px 8px rgba(13, 148, 136, 0.1);
        }
        .info-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .info-value {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            margin-top: 3px;
            word-break: break-word;
        }
        .grade-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 12px;
            min-width: 40px;
            text-align: center;
        }
        .grade-A-plus {
            background: #dcfce7;
            color: #166534;
        }
        .grade-A {
            background: #dbeafe;
            color: #1e40af;
        }
        .grade-A-minus {
            background: #fef3c7;
            color: #92400e;
        }
        .grade-B-plus {
            background: #fce7f3;
            color: #9d174d;
        }
        .grade-B {
            background: #e0e7ff;
            color: #3730a3;
        }
        .grade-B-minus {
            background: #fce7f3;
            color: #831843;
        }
        .grade-C-plus {
            background: #fff7ed;
            color: #9a3412;
        }
        .grade-C {
            background: #fef2f2;
            color: #991b1b;
        }
        .grade-F {
            background: #fee2e2;
            color: #7f1d1d;
        }
        .grade-I {
            background: #fef3c7;
            color: #92400e;
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        @keyframes nameReveal {
            0% {
                opacity: 0;
                transform: translateY(-10px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .name-reveal {
            animation: nameReveal 0.5s ease-out;
        }

        /* --- Routine / Exam styles (shared) --- */
        :root {
            --primary-navy: #0e3166;
            --tue-main: #439b56;
            --tue-light: #e8f5e9;
            --wed-main: #f0ac3a;
            --wed-light: #fff8e1;
            --thu-main: #347acc;
            --thu-light: #e3f2fd;
            --text-dark: #2c3e50;
            --border-color: #dcdde1;
        }
        .header-container {
            position: relative;
            width: 100%;
            border-bottom: 6px solid var(--primary-navy);
            background-color: #fff;
        }
        .header-image {
            width: 100%;
            display: block;
        }
        .header-overlay {
            position: absolute;
            bottom: 4%;
            left: 22.5%;
            width: 49%;
            height: 18%;
            background-color: #0b2a5c;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-weight: 700;
            font-size: clamp(8px, 2.5vw, 24px);
            letter-spacing: 0.5px;
            border-radius: 40px;
            white-space: normal;
            line-height: 1.1;
            overflow: hidden;
            padding: 0 5px;
            box-sizing: border-box;
        }
        @media (max-width: 480px) {
            .header-overlay {
                font-size: clamp(7px, 2.2vw, 12px);
                letter-spacing: 0;
            }
        }

        /* --- Day Blocks (shared for Class Routine & Exam Routine) --- */
        .day-block {
            margin-bottom: 20px;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid;
            background-color: #fff;
            animation: fadeIn 0.4s ease-out;
        }
        .day-title {
            color: #ffffff;
            text-align: center;
            padding: 12px 0;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .routine-table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }
        .routine-table th,
        .routine-table td {
            padding: 10px;
            text-align: center;
            border: 1px solid var(--border-color);
            font-size: 13px;
        }
        .routine-table th {
            font-weight: 700;
            text-transform: uppercase;
        }
        .routine-table td {
            font-weight: 600;
            color: var(--text-dark);
        }

        /* Day theme colors */
        .block-sun {
            border-color: #e67e22;
        }
        .block-sun .day-title {
            background-color: #e67e22;
        }
        .block-sun th {
            color: #d35400;
            background-color: #fdf2e9;
        }
        .block-mon {
            border-color: #8e44ad;
        }
        .block-mon .day-title {
            background-color: #8e44ad;
        }
        .block-mon th {
            color: #8e44ad;
            background-color: #f5eef8;
        }
        .block-tue {
            border-color: #439b56;
        }
        .block-tue .day-title {
            background-color: #439b56;
        }
        .block-tue th {
            color: #439b56;
            background-color: #e8f5e9;
        }
        .block-wed {
            border-color: #f0ac3a;
        }
        .block-wed .day-title {
            background-color: #f0ac3a;
        }
        .block-wed th {
            color: #c48310;
            background-color: #fff8e1;
        }
        .block-thu {
            border-color: #347acc;
        }
        .block-thu .day-title {
            background-color: #347acc;
        }
        .block-thu th {
            color: #347acc;
            background-color: #e3f2fd;
        }
        .block-fri {
            border-color: #e74c3c;
        }
        .block-fri .day-title {
            background-color: #e74c3c;
        }
        .block-fri th {
            color: #c0392b;
            background-color: #fadbd8;
        }
        .block-sat {
            border-color: #2c3e50;
        }
        .block-sat .day-title {
            background-color: #2c3e50;
        }
        .block-sat th {
            color: #2c3e50;
            background-color: #eaecee;
        }

        /* Column widths for Class Routine */
        .w-batch {
            width: 5%;
            background: #fef3c7;
        }
        .w-section {
            width: 5%;
            background: #fef3c7;
        }
        .w-time {
            width: 20%;
            color: #34495e;
            font-weight: 700;
        }
        .w-course {
            width: 30%;
            text-align: left;
            padding-left: 15px !important;
        }
        .w-inst {
            width: 15%;
        }
        .w-room {
            width: 25%;
            text-align: left;
            padding-left: 15px !important;
        }

        /* Column widths for Exam Routine (simplified) */
        .exam-w-date {
            width: 18%;
        }
        .exam-w-day {
            width: 15%;
        }
        .exam-w-time {
            width: 22%;
            color: #34495e;
            font-weight: 700;
        }
        .exam-w-course {
            width: 45%;
            text-align: left;
            padding-left: 15px !important;
        }

        .break-cell td {
            background-color: var(--wed-light);
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .break-cell i {
            color: #2c3e50;
            font-size: 16px;
            margin-right: 8px;
        }

        /* Summary bar for exam */
        .exam-summary-bar {
            background: linear-gradient(135deg, #fdf2f8, #fce7f3);
            border: 1px solid #f9a8d4;
            border-radius: 12px;
            padding: 10px 16px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }
        .exam-summary-bar .badge {
            background: #ec4899;
            color: white;
            font-weight: 700;
            font-size: 12px;
            padding: 4px 14px;
            border-radius: 20px;
            letter-spacing: 0.5px;
        }
        .exam-summary-bar .info-text {
            font-size: 14px;
            font-weight: 500;
            color: #4a1942;
        }
        .exam-summary-bar .info-text strong {
            font-weight: 700;
            color: #be185d;
        }

        @media print {
            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .no-print,
            .tab-btn,
            form,
            button,
            .print-hide,
            header,
            nav,
            .bg-gradient-to-r,
            .bg-gradient-to-br,
            .fa,
            .fas,
            .fab,
            .far {
                display: none !important;
            }
            .print-area {
                display: block !important;
                background: white !important;
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                padding: 20px !important;
                margin: 0 !important;
                font-size: 12px !important;
                color: black !important;
                border-radius: 0 !important;
            }
            .glass-card {
                background: white !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 0 !important;
            }
            .print-only {
                display: block !important;
            }
            .grade-badge {
                border: 1px solid #000 !important;
                padding: 2px 8px !important;
            }
            table {
                border-collapse: collapse !important;
                width: 100% !important;
            }
            th,
            td {
                border: 1px solid #ddd !important;
                padding: 8px !important;
                text-align: left !important;
            }
            @page {
                margin: 1cm;
                size: A4;
            }
            .day-block {
                page-break-inside: avoid;
                border: 1px solid #ccc !important;
            }
            .day-title,
            .block-sun th,
            .block-mon th,
            .block-tue th,
            .block-wed th,
            .block-thu th,
            .block-fri th,
            .block-sat th {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
        .print-only {
            display: none;
        }
        .btn-print {
            transition: all 0.3s ease;
        }
        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .credit-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }
        .debug-section {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 12px;
            margin-top: 16px;
            font-family: monospace;
            font-size: 12px;
            max-height: 200px;
            overflow-y: auto;
            white-space: pre-wrap;
            word-break: break-all;
        }
        /* Small screen tweaks */
        @media (max-width: 640px) {
            .routine-table th,
            .routine-table td {
                padding: 6px 4px;
                font-size: 11px;
            }
            .exam-w-date,
            .exam-w-day,
            .exam-w-time,
            .exam-w-course {
                white-space: normal;
                word-break: break-word;
            }
        }
    </style>
</head>

<body class="flex items-center justify-center">

    <div class="w-full max-w-sm md:max-w-3xl lg:max-w-5xl mx-auto">
        <div class="glass-card rounded-2xl md:rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 animate-slide-up">

            <div class="relative bg-gradient-to-br from-teal-800 via-cyan-800 to-blue-900 px-4 py-5 md:px-8 md:py-6 text-center overflow-hidden print-hide">
                <div class="absolute inset-0 bg-black/20"></div>
                <div class="absolute top-0 right-0 w-32 h-32 md:w-40 md:h-40 bg-white/5 rounded-full -mt-16 -mr-16 md:-mt-20 md:-mr-20 animate-float"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 md:w-32 md:h-32 bg-white/5 rounded-full -mb-12 -ml-12 md:-mb-16 md:-ml-16 animate-float" style="animation-delay: 1.5s;"></div>
                <div class="relative z-10">
                    <div class="flex justify-center mb-2 md:mb-3">
                        <div class="w-20 h-20 md:w-28 md:h-28 bg-white rounded-2xl shadow-xl flex items-center justify-center p-2 animate-float">
                            <img src="https://lus.ac.bd/wp-content/uploads/2015/07/logo.png" alt="Leading University Logo" class="w-full h-full object-contain" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" />
                            <div style="display:none;" class="w-full h-full items-center justify-center text-teal-800 font-bold text-xl md:text-2xl">LU</div>
                        </div>
                    </div>
                    <h1 class="text-xl md:text-3xl font-bold text-white tracking-tight">Leading University</h1>
                    <p class="text-cyan-100 text-xs md:text-base mt-1">Bangladesh</p>
                    <div class="w-12 h-0.5 md:w-16 bg-gradient-to-r from-cyan-400 to-teal-400 mx-auto mt-2 md:mt-3 rounded-full"></div>
                    <p class="text-cyan-100/80 text-[11px] md:text-sm mt-2 md:mt-3">Student Verification, Routine & Faculty Portal</p>
                </div>
            </div>

            <div class="bg-gray-50 border-b border-gray-200 px-1.5 pt-2 print-hide">
                <div class="flex gap-1 overflow-x-auto pb-2 scrollbar-hide">
                    <button onclick="switchTab('identity')" id="tab-identity"
                    class="tab-btn active flex items-center gap-1.5 md:gap-2 px-3 md:px-5 py-2.5 md:py-3 rounded-t-xl text-[11px] md:text-sm font-semibold transition-all">
                    <i class="fas fa-id-card text-xs md:text-sm"></i>
                    <span class="hidden sm:inline">Identity Check</span>
                    <span class="sm:hidden">ID Check</span>
                </button>
                <button onclick="switchTab('exam')" id="tab-exam"
                class="tab-btn flex items-center gap-1.5 md:gap-2 px-3 md:px-5 py-2.5 md:py-3 rounded-t-xl text-[11px] md:text-sm font-semibold transition-all">
                <i class="fas fa-pencil-alt text-xs md:text-sm"></i>
                <span class="hidden sm:inline">Exam Routine</span>
                <span class="sm:hidden">Exam</span>
            </button>
            <button onclick="switchTab('routine')" id="tab-routine"
            class="tab-btn flex items-center gap-1.5 md:gap-2 px-3 md:px-5 py-2.5 md:py-3 rounded-t-xl text-[11px] md:text-sm font-semibold transition-all">
            <i class="fas fa-calendar-alt text-xs md:text-sm"></i>
            <span class="hidden sm:inline">Class Routine</span>
            <span class="sm:hidden">Routine</span>
        </button>
        <button onclick="switchTab('teacher')" id="tab-teacher"
        class="tab-btn flex items-center gap-1.5 md:gap-2 px-3 md:px-5 py-2.5 md:py-3 rounded-t-xl text-[11px] md:text-sm font-semibold transition-all">
        <i class="fas fa-chalkboard-teacher text-xs md:text-sm"></i>
        <span class="hidden sm:inline">Teachers</span>
        <span class="sm:hidden">Teachers</span>
    </button>
</div>
</div>

<div class="px-4 py-5 md:px-6 md:py-6">

    <div id="content-identity" class="tab-content active">
        <div class="bg-gradient-to-r from-cyan-50 to-teal-50 rounded-xl p-3 md:p-4 mb-4 border border-cyan-200">
            <div class="flex items-start gap-2">
                <i class="fas fa-info-circle text-cyan-600 mt-0.5"></i>
                <p class="text-xs md:text-sm text-cyan-800">
                    <strong>Quick check - Just enter Student ID!</strong> System auto-verifies if the ID belongs to a Leading University student.
                    <span class="hidden md:inline">Add Date of Birth for faster results with student name.</span>
                </p>
            </div>
        </div>
        <form id="identityForm" class="space-y-3 md:space-y-4">
            <div class="group">
                <label class="flex items-center gap-2 text-[11px] md:text-sm font-bold uppercase tracking-wider text-teal-700 mb-1.5 md:mb-2">
                    <i class="fas fa-id-card text-teal-500 text-xs md:text-sm"></i>
                    STUDENT ID NUMBER <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <i class="fas fa-search absolute left-3 md:left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs md:text-sm group-focus-within:text-teal-500 transition-colors"></i>
                    <input type="text" id="identity_student_id" placeholder="Enter 10-16 digit ID number" maxlength="16"
                    class="w-full pl-9 md:pl-11 pr-3 md:pr-4 py-2.5 md:py-3.5 text-gray-700 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-teal-400 focus:bg-white transition-all duration-200 font-mono text-sm md:text-base input-focus-ring"
                    inputmode="numeric" pattern="[0-9]*" />
                </div>
            </div>
            <div class="group">
                <label class="flex items-center gap-2 text-[11px] md:text-sm font-bold uppercase tracking-wider text-gray-500 mb-1.5 md:mb-2">
                    <i class="fas fa-calendar-alt text-gray-400 text-xs md:text-sm"></i>
                    DATE OF BIRTH
                    <span class="text-[9px] md:text-[10px] bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-normal">OPTIONAL</span>
                    <span class="text-[9px] md:text-[10px] text-cyan-600 font-normal">— Shows name</span>
                </label>
                <div class="relative">
                    <i class="fas fa-calendar-day absolute left-3 md:left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs md:text-sm group-focus-within:text-teal-500 transition-colors"></i>
                    <input type="text" id="identity_birth_date" placeholder="YYYY-MM-DD (optional, for faster results with name)"
                    class="w-full pl-9 md:pl-11 pr-3 md:pr-4 py-2.5 md:py-3.5 text-gray-500 bg-gray-50/80 border-2 border-gray-200 rounded-xl focus:border-teal-400 focus:bg-white transition-all duration-200 text-sm md:text-base input-focus-ring opacity-75" />
                </div>
            </div>
            <button type="submit" id="identityBtn"
            class="w-full bg-gradient-to-r from-cyan-600 to-teal-600 hover:from-cyan-700 hover:to-teal-700 text-white font-bold py-3 md:py-4 px-6 rounded-xl transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] shadow-lg hover:shadow-xl flex items-center justify-center gap-2 md:gap-3 text-sm md:text-base relative overflow-hidden group">
            <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700"></div>
            <i class="fas fa-fingerprint text-sm md:text-base"></i>
            <span>CHECK STUDENT IDENTITY</span>
        </button>
    </form>
    <div id="identityLoading" class="hidden mt-4 rounded-xl bg-gradient-to-r from-cyan-50 to-teal-50 p-4 border border-cyan-200 text-center">
        <i class="fas fa-spinner fa-spin text-cyan-600 text-2xl mb-2"></i>
        <p class="text-sm text-cyan-700 font-semibold">Verifying with university system...</p>
    </div>
    <div id="identityResult" class="mt-4"></div>
</div>

<div id="content-exam" class="tab-content">
    <div class="bg-gradient-to-r from-pink-50 to-rose-50 rounded-xl p-3 md:p-4 mb-4 border border-pink-200 print-hide">
        <div class="flex items-start gap-2">
            <i class="fas fa-calendar-check text-pink-600 mt-0.5"></i>
            <p class="text-xs md:text-sm text-pink-800">
                <strong>CSE Final Routine – Fall 2026.</strong> Enter your Batch and Section to view the schedule.
                <span class="hidden md:inline">Data loaded from the official examination office.</span>
            </p>
        </div>
    </div>

    <div class="space-y-3 md:space-y-4 print-hide">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
            <div class="group">
                <label class="flex items-center gap-2 text-[11px] md:text-sm font-bold uppercase tracking-wider text-pink-700 mb-1.5 md:mb-2">
                    <i class="fas fa-layer-group text-pink-500 text-xs md:text-sm"></i>
                    BATCH NUMBER
                </label>
                <div class="relative">
                    <i class="fas fa-hashtag absolute left-3 md:left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs md:text-sm"></i>
                    <input type="text" id="examBatchFilter" placeholder="e.g., 69" autocomplete="off"
                    class="w-full pl-9 md:pl-11 pr-3 md:pr-4 py-2.5 md:py-3.5 text-gray-700 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-pink-400 focus:bg-white transition-all duration-200 font-mono text-sm md:text-base input-focus-ring" />
                </div>
            </div>
            <div class="group">
                <label class="flex items-center gap-2 text-[11px] md:text-sm font-bold uppercase tracking-wider text-pink-700 mb-1.5 md:mb-2">
                    <i class="fas fa-code-branch text-pink-500 text-xs md:text-sm"></i>
                    SECTION
                </label>
                <div class="relative">
                    <i class="fas fa-users absolute left-3 md:left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs md:text-sm"></i>
                    <input type="text" id="examSectionFilter" placeholder="e.g., A" autocomplete="off"
                    class="w-full pl-9 md:pl-11 pr-3 md:pr-4 py-2.5 md:py-3.5 text-gray-700 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-pink-400 focus:bg-white transition-all duration-200 font-mono text-sm md:text-base input-focus-ring" />
                </div>
            </div>
        </div>

        <div class="flex gap-2">
            <button type="button" id="examApplyBtn"
            class="flex-1 bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white font-bold py-3 md:py-4 px-6 rounded-xl transition-all duration-200 shadow-lg flex items-center justify-center gap-2 md:gap-3 text-sm md:text-base">
            <i class="fas fa-filter text-sm md:text-base"></i> VIEW EXAM ROUTINE
        </button>
        <button type="button" id="examClearBtn"
        class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 md:py-4 px-4 md:px-6 rounded-xl transition-all duration-200 shadow-sm flex items-center justify-center gap-2">
        <i class="fas fa-times"></i>
    </button>
</div>
</div>

<div id="examFilterStatus" class="hidden mt-3 text-center print-hide">
    <span class="text-[11px] bg-pink-100 text-pink-800 px-3 py-1 rounded-full font-bold shadow-sm inline-block" id="examStatusText"></span>
</div>

<div id="examPrintContainer" class="mt-5 rounded-xl bg-white print-area hidden animate-slide-up">
    <div class="header-container rounded-t-xl overflow-hidden shadow-sm border-b-0">
        <img src="/protal/header.png" alt="Leading University Exam Header" class="header-image" onerror="this.src='https://via.placeholder.com/900x180?text=Leading+University'" />
        <div class="header-overlay" id="examHeaderTitle">CSE Final ROUTINE – FALL 2026</div>
    </div>

    <div id="examDisplayArea" class="w-full bg-white pb-4 animate-fade-in">
    </div>
</div>

<div id="examActionButtons" class="mt-4 pt-3 border-t border-gray-200 flex flex-wrap justify-between items-center gap-2 hidden print-hide animate-fade-in">
    <div class="flex flex-wrap gap-2">
        <button onclick="printExamRoutine()" class="btn-print bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white font-semibold py-2 px-4 rounded-lg text-xs shadow-md flex items-center gap-2 transition-all">
            <i class="fas fa-print"></i> Print Exam
        </button>
        <button onclick="saveExamAsPDF(event)" class="btn-print bg-gradient-to-r from-gray-700 to-gray-800 hover:from-gray-800 hover:to-gray-900 text-white font-semibold py-2 px-4 rounded-lg text-xs shadow-md flex items-center gap-2 transition-all">
            <i class="fas fa-file-pdf"></i> Save PDF
        </button>
        <button onclick="downloadExamImage(event)" class="btn-print bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold py-2 px-4 rounded-lg text-xs shadow-md flex items-center gap-2 transition-all">
            <i class="fas fa-image"></i> Save Image
        </button>
    </div>
    <div class="credit-badge"><i class="fas fa-code"></i><span>Designed by Saruwar Jahan Riyadh</span></div>
</div>

<div id="examDebug" class="debug-section print-hide" style="display:none;"></div>
</div>

<div id="content-routine" class="tab-content">
    <div class="bg-gradient-to-r from-emerald-50 to-green-50 rounded-xl p-3 md:p-4 mb-4 border border-emerald-200 print-hide">
        <div class="flex items-start gap-2">
            <i class="fas fa-calendar-alt text-emerald-600 mt-0.5"></i>
            <p class="text-xs md:text-sm text-emerald-800">
                <strong>Weekly Class Routine.</strong> Enter your Batch and Section details below to safely view your interactive schedule.
            </p>
        </div>
    </div>

    <div class="space-y-3 md:space-y-4 print-hide">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
            <div class="group">
                <label class="flex items-center gap-2 text-[11px] md:text-sm font-bold uppercase tracking-wider text-emerald-700 mb-1.5 md:mb-2">
                    <i class="fas fa-layer-group text-emerald-500 text-xs md:text-sm"></i>
                    BATCH NUMBER
                </label>
                <div class="relative">
                    <i class="fas fa-hashtag absolute left-3 md:left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs md:text-sm"></i>
                    <input type="text" id="routineBatchFilter" placeholder="e.g., 68" autocomplete="off"
                    class="w-full pl-9 md:pl-11 pr-3 md:pr-4 py-2.5 md:py-3.5 text-gray-700 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-emerald-400 focus:bg-white transition-all duration-200 font-mono text-sm md:text-base input-focus-ring" />
                </div>
            </div>
            <div class="group">
                <label class="flex items-center gap-2 text-[11px] md:text-sm font-bold uppercase tracking-wider text-emerald-700 mb-1.5 md:mb-2">
                    <i class="fas fa-code-branch text-emerald-500 text-xs md:text-sm"></i>
                    SECTION
                </label>
                <div class="relative">
                    <i class="fas fa-users absolute left-3 md:left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs md:text-sm"></i>
                    <input type="text" id="routineSectionFilter" placeholder="e.g., E" autocomplete="off"
                    class="w-full pl-9 md:pl-11 pr-3 md:pr-4 py-2.5 md:py-3.5 text-gray-700 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-emerald-400 focus:bg-white transition-all duration-200 font-mono text-sm md:text-base input-focus-ring" />
                </div>
            </div>
        </div>

        <div class="flex gap-2">
            <button type="button" id="routineApplyBtn"
            class="flex-1 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white font-bold py-3 md:py-4 px-6 rounded-xl transition-all duration-200 shadow-lg flex items-center justify-center gap-2 md:gap-3 text-sm md:text-base">
            <i class="fas fa-filter text-sm md:text-base"></i> VIEW ROUTINE
        </button>
        <button type="button" id="routineClearBtn"
        class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 md:py-4 px-4 md:px-6 rounded-xl transition-all duration-200 shadow-sm flex items-center justify-center gap-2">
        <i class="fas fa-times"></i>
    </button>
</div>
</div>

<div id="routineFilterStatus" class="hidden mt-3 text-center print-hide">
    <span class="text-[11px] bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full font-bold shadow-sm inline-block" id="routineStatusText"></span>
</div>

<div id="routinePrintContainer" class="mt-5 rounded-xl bg-white print-area hidden animate-slide-up">
    <div class="header-container rounded-t-xl overflow-hidden shadow-sm border-b-0">
        <img src="/protal/header.png" alt="Leading University Routine Header" class="header-image" onerror="this.src='https://via.placeholder.com/900x180?text=Leading+University'" />
        <div class="header-overlay" id="dynamicHeaderTitle">CLASS ROUTINE - FALL 2026</div>
    </div>

    <div id="routineDisplayArea" class="w-full bg-white pb-4 animate-fade-in">
    </div>
</div>

<div id="routineActionButtons" class="mt-4 pt-3 border-t border-gray-200 flex flex-wrap justify-between items-center gap-2 hidden print-hide animate-fade-in">
    <div class="flex flex-wrap gap-2">
        <button onclick="printRoutine()" class="btn-print bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white font-semibold py-2 px-4 rounded-lg text-xs shadow-md flex items-center gap-2 transition-all">
            <i class="fas fa-print"></i> Print Routine
        </button>
        <button onclick="saveRoutineAsPDF(event)" class="btn-print bg-gradient-to-r from-gray-700 to-gray-800 hover:from-gray-800 hover:to-gray-900 text-white font-semibold py-2 px-4 rounded-lg text-xs shadow-md flex items-center gap-2 transition-all">
            <i class="fas fa-file-pdf"></i> Save PDF
        </button>
        <button onclick="downloadRoutineImage(event)" class="btn-print bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold py-2 px-4 rounded-lg text-xs shadow-md flex items-center gap-2 transition-all">
            <i class="fas fa-image"></i> Save Image
        </button>
    </div>
    <div class="credit-badge"><i class="fas fa-code"></i><span>Designed by Saruwar Jahan Riyadh</span></div>
</div>
</div>

<div id="content-teacher" class="tab-content">
    <div class="bg-gradient-to-r from-orange-50 to-amber-50 rounded-xl p-3 md:p-4 mb-4 border border-orange-200 print-hide">
        <div class="flex items-start gap-2">
            <i class="fas fa-chalkboard-teacher text-orange-600 mt-0.5"></i>
            <p class="text-xs md:text-sm text-orange-800">
                <strong>Teacher Directory.</strong> Find faculty members, their contact info, and designations.
            </p>
        </div>
    </div>

    <div class="relative mb-4 print-hide">
        <i class="fas fa-search absolute left-3 md:left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs md:text-sm"></i>
        <input type="text" id="teacherSearchInput" placeholder="Search by Name, Acronym, Dept (e.g. CSE), or Phone..." autocomplete="off"
        class="w-full pl-9 md:pl-11 pr-3 md:pr-4 py-2.5 md:py-3.5 text-gray-700 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-orange-400 focus:bg-white transition-all duration-200 text-sm md:text-base input-focus-ring" />
    </div>

    <div id="teacherLoading" class="text-center p-8 bg-gray-50 rounded-xl border border-gray-200">
        <i class="fas fa-spinner fa-pulse text-orange-500 text-3xl mb-3"></i>
        <p class="text-gray-600 font-semibold text-sm">Loading teacher directory...</p>
    </div>

    <div id="teacherGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4 print-area hidden animate-fade-in">
    </div>
</div>

</div>

<div class="bg-gradient-to-r from-gray-50 to-gray-100 px-4 py-3 md:px-8 md:py-5 border-t border-gray-200 print-hide">
    <div class="text-center">
        <div class="flex items-center justify-center gap-1 md:gap-2 text-[10px] md:text-xs text-gray-500 mb-1 md:mb-2 flex-wrap">
            <i class="fas fa-code text-teal-500 text-xs"></i>
            <span>6-in-1 Verification Portal • Identity • Exam • Routine • Teachers</span>
            <i class="fas fa-heart text-red-400 text-xs"></i>
        </div>
        <div class="credit-badge mx-auto mb-2">
            <i class="fas fa-code"></i>
            <span>Designed & Developed by Saruwar Jahan Riyadh</span>
            <i class="fas fa-star text-yellow-300"></i>
        </div>
        <div class="mt-1 md:mt-2">
            <span class="text-[8px] md:text-[10px] text-gray-400">© 2026 Leading University | Student Information System</span>
        </div>
    </div>
</div>
</div>
</div>

<script>
    (function() {
        // ==================== API CONFIGURATION ====================
        const WORKER_URL = 'https://aged-darkness-9014.saruwarjahanriyadhofficial.workers.dev/';
        const SPREADSHEET_ID = '1QySvkx6fA9uu4w2NZtaeLZbK9_5TQKq-gbEWb8NnNAI';
        const EXAM_SPREADSHEET_ID = '1-AXLFOD03J95AcYk2779b63dRhvU5nP_kUUgvy62q1Q';
        const EXAM_SHEET_NAME = 'Sheet1';
        const TEACHER_SHEET_ID = '1dFoeP5-5xms_hS6aLFaw-6nEQclCrGv5e_W0jpH4CaI';
        const API_KEY = 'AIzaSyBzQRmFtc-WQHTVqYBSryQ3WjTHXir-M6Y';

        // ==================== TAB SWITCHING ====================
        window.switchTab = function(tabName) {
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById(`tab-${tabName}`).classList.add('active');
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
            document.getElementById(`content-${tabName}`).classList.add('active');
        };

        // ==================== HELPERS ====================
        function escapeHtml(str) {
            if (!str) return '';
            return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function validateStudentId(id) {
            return id && /^\d{10,16}$/.test(id);
        }

        // ----- DATE PARSER (robust for DD/MM/YYYY, DD-MM-YYYY, YYYY-MM-DD) -----
        function parseDateToISO(dateString) {
            if (!dateString || typeof dateString !== 'string') return null;
            const trimmed = dateString.trim();
            if (trimmed === '') return null;

            // Already ISO: YYYY-MM-DD
            if (/^\d{4}-\d{2}-\d{2}$/.test(trimmed)) {
                const [year, month, day] = trimmed.split('-').map(Number);
                if (checkDate(year, month, day)) return trimmed;
                return null;
            }

            // DD/MM/YYYY or DD-MM-YYYY
            let match = trimmed.match(/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/);
            if (match) {
                let first = parseInt(match[1]),
                    second = parseInt(match[2]),
                    year = parseInt(match[3]);
                // Try DD/MM/YYYY
                if (first >= 1 && first <= 31 && second >= 1 && second <= 12) {
                    if (checkDate(year, second, first))
                        return `${year}-${String(second).padStart(2,'0')}-${String(first).padStart(2,'0')}`;
                }
                // Try MM/DD/YYYY (fallback)
                if (first >= 1 && first <= 12 && second >= 1 && second <= 31) {
                    if (checkDate(year, first, second))
                        return `${year}-${String(first).padStart(2,'0')}-${String(second).padStart(2,'0')}`;
                }
                return null;
            }

            // Native Date fallback
            const date = new Date(trimmed);
            if (!isNaN(date.getTime()) && date.getFullYear() > 1900 && date.getFullYear() < 2100) {
                return `${date.getFullYear()}-${String(date.getMonth()+1).padStart(2,'0')}-${String(date.getDate()).padStart(2,'0')}`;
            }
            return null;
        }

        function checkDate(year, month, day) {
            const date = new Date(year, month - 1, day);
            return date.getFullYear() === year && date.getMonth() === month - 1 && date.getDate() === day;
        }

        // ----- API CALL -----
        async function callWorkerAPI(action, studentId, birthDate = null, guardianPhone = null) {
            const params = new URLSearchParams();
            params.append('action', action);
            params.append('student_id', studentId);
            if (birthDate) params.append('birth_date', birthDate);
            if (guardianPhone) params.append('guardian_phone', guardianPhone);
            const url = `${WORKER_URL}?${params.toString()}`;
            try {
                const response = await fetch(url, { method: 'GET', headers: { 'Accept': 'application/json' } });
                if (!response.ok) return { success: false, error: 'http_error', message: `Worker returned ${response.status}` };
                const data = await response.json();
                return data;
            } catch (error) {
                return { success: false, error: 'network_error', message: 'Connection error: ' + error.message };
            }
        }

        // ==================== IDENTITY (unchanged) ====================
        function showIdentity(data, userDob = null) {
            const el = document.getElementById('identityResult');
            if (!data || data.success === false) {
                el.innerHTML =
                    `<div class="rounded-xl bg-red-50 p-4 text-center border border-red-200 animate-fade-in"><i class="fas fa-exclamation-triangle text-red-400 text-3xl mb-2"></i><p class="text-red-700 font-semibold text-sm">${escapeHtml(data?.message || 'Verification failed')}</p></div>`;
                return;
            }
            if (data.features && data.endpoints) {
                el.innerHTML =
                    `<div class="rounded-xl bg-amber-50 p-4 text-center border border-amber-200 animate-fade-in"><i class="fas fa-info-circle text-amber-600 text-3xl mb-2"></i><p class="text-amber-700 font-semibold text-sm">API Documentation Response</p><p class="text-xs text-amber-600 mt-2">The worker returned documentation instead of student data. Please check the action parameter.</p></div>`;
                return;
            }
            const isStudent = data.is_lu_student === true;
            const studentName = data.student_name || '';
            const studentDetails = data.student_details || null;
            const status = data.status || '';
            let statusBadge = '';
            if (isStudent) {
                if (status === 'registered_student') statusBadge =
                    '<span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Fully Registered</span>';
                else if (status === 'exists') statusBadge =
                    '<span class="text-[10px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-semibold">In Records</span>';
                else if (status === 'valid_id') statusBadge =
                    '<span class="text-[10px] bg-cyan-100 text-cyan-700 px-2 py-0.5 rounded-full font-semibold">Valid ID</span>';
            }
            let methodDesc = '';
            let matchedDateLine = '';
            if (userDob && isStudent) {
                methodDesc = '<i class="fas fa-user-check text-green-500 mr-1"></i> Verified with provided date';
                if (data.used_birth_date) matchedDateLine =
                    `<p class="text-[10px] text-gray-400 mt-1">Matched date: ${escapeHtml(data.used_birth_date)}</p>`;
            }
            let icon, title, desc, color, bgGradient;
            if (isStudent) {
                icon = 'fa-check-circle text-green-500';
                title = '✅ VERIFIED LU STUDENT';
                desc = 'This Student ID belongs to a Leading University student.';
                color = 'green';
                bgGradient = 'from-green-50 to-emerald-50';
            } else {
                icon = 'fa-times-circle text-red-500';
                title = '❌ NOT FOUND';
                desc = 'This Student ID was not found in university records.';
                color = 'red';
                bgGradient = 'from-red-50 to-rose-50';
            }
            let nameSection = '';
            if (isStudent && studentName) {
                nameSection =
                    `<div class="mt-3 p-4 bg-white rounded-xl border border-green-200 name-reveal"><div class="flex items-center gap-3"><div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0"><i class="fas fa-user text-green-600"></i></div><div class="text-left"><p class="text-xs text-gray-500 uppercase font-semibold">Student Name</p><p class="text-base md:text-lg font-bold text-gray-800">${escapeHtml(studentName)}</p></div></div>${studentDetails ? `<div class="mt-3 grid grid-cols-2 gap-2 text-xs">${studentDetails.department ? `<div class="bg-gray-50 rounded-lg p-2"><span class="text-gray-500">Dept:</span> <span class="font-semibold">${escapeHtml(studentDetails.department)}</span></div>` : ''}${studentDetails.cgpa ? `<div class="bg-gray-50 rounded-lg p-2"><span class="text-gray-500">CGPA:</span> <span class="font-semibold text-cyan-600">${escapeHtml(studentDetails.cgpa)}</span></div>` : ''}${studentDetails.semester ? `<div class="bg-gray-50 rounded-lg p-2"><span class="text-gray-500">Semester:</span> <span class="font-semibold">${escapeHtml(studentDetails.semester)}-${escapeHtml(studentDetails.year || '')}</span></div>` : ''}</div>` : ''}</div>`;
            }
            el.innerHTML =
                `<div class="rounded-xl bg-gradient-to-r ${bgGradient} p-5 shadow-lg border border-${color}-200 text-center animate-fade-in"><i class="fas ${icon} text-4xl md:text-5xl mb-3"></i><h3 class="text-lg md:text-xl font-bold text-gray-800">${title}</h3>${statusBadge ? `<div class="mt-2">${statusBadge}</div>` : ''}<p class="text-sm text-gray-600 mt-2">${desc}</p>${methodDesc ? `<div class="mt-3 p-3 bg-white/80 rounded-lg inline-block mx-auto"><p class="text-xs text-gray-600">${methodDesc}</p>${matchedDateLine}</div>` : ''}${nameSection}<div class="mt-3 pt-3 border-t border-${color}-200/50"><p class="text-xs text-gray-500 font-mono">Student ID: ${escapeHtml(data.checked_id || '')}</p><p class="text-[10px] text-gray-400 mt-1"><i class="far fa-clock mr-1"></i> ${new Date().toLocaleString()}</p></div></div>`;
            if (window.innerWidth < 768) el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        document.getElementById('identityForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const studentId = document.getElementById('identity_student_id').value.trim();
            const birthDateRaw = document.getElementById('identity_birth_date').value.trim();
            const btn = document.getElementById('identityBtn');
            const loadingEl = document.getElementById('identityLoading');
            const resultEl = document.getElementById('identityResult');
            if (!studentId) {
                resultEl.innerHTML =
                    '<div class="rounded-xl bg-red-50 p-4 text-center"><p class="text-red-600 text-sm">❌ Please enter a Student ID.</p></div>';
                return;
            }
            if (!validateStudentId(studentId)) {
                resultEl.innerHTML =
                    '<div class="rounded-xl bg-red-50 p-4 text-center"><p class="text-red-600 text-sm">❌ Student ID must be 10 to 16 digits (only numbers).</p></div>';
                return;
            }
            let isoDOB = null;
            if (birthDateRaw) {
                isoDOB = parseDateToISO(birthDateRaw);
                if (isoDOB) document.getElementById('identity_birth_date').value = isoDOB;
            }
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Searching...</span>';
            loadingEl.classList.remove('hidden');
            resultEl.innerHTML = '';
            try {
                const data = await callWorkerAPI('identity', studentId, isoDOB);
                showIdentity(data, isoDOB);
            } catch (e) {
                resultEl.innerHTML =
                    '<div class="rounded-xl bg-red-50 p-4 text-center"><p class="text-red-600 text-sm">Error occurred.</p></div>';
            }
            loadingEl.classList.add('hidden');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-fingerprint"></i> <span>CHECK STUDENT IDENTITY</span>';
        });

        // ==================== EXAM ROUTINE — FIXED DATE SORTING ====================
        let examDataCache = null;
        let isExamLoading = false;

        async function fetchExamSheet() {
            const url =
                `https://sheets.googleapis.com/v4/spreadsheets/${EXAM_SPREADSHEET_ID}/values/${EXAM_SHEET_NAME}?key=${API_KEY}`;
            try {
                const response = await fetch(url);
                const jsonData = await response.json();
                if (jsonData.values) return { rows: jsonData.values };
                else return { rows: [] };
            } catch (error) {
                return { rows: [] };
            }
        }

        async function loadExamData() {
            isExamLoading = true;
            try {
                const data = await fetchExamSheet();
                examDataCache = data;
            } catch (e) {
                console.warn('Could not fetch exam data:', e);
                examDataCache = { rows: [] };
            }
            isExamLoading = false;
        }

        function renderExamRoutine() {
            const batchFilter = document.getElementById('examBatchFilter').value.trim();
            const sectionFilter = document.getElementById('examSectionFilter').value.trim();
            const container = document.getElementById('examDisplayArea');
            const printContainer = document.getElementById('examPrintContainer');
            const filterStatus = document.getElementById('examFilterStatus');
            const statusText = document.getElementById('examStatusText');
            const headerOverlay = document.getElementById('examHeaderTitle');
            const actionButtons = document.getElementById('examActionButtons');
            const debugEl = document.getElementById('examDebug');

            if (batchFilter && sectionFilter) {
                headerOverlay.innerText = `CSE Final Examination— BATCH ${batchFilter} (SEC ${sectionFilter.toUpperCase()})`;
            } else if (sectionFilter) {
                headerOverlay.innerText = `CSE Final Examination— SEC ${sectionFilter.toUpperCase()}`;
            } else if (batchFilter) {
                headerOverlay.innerText = `CSE Final Examination— BATCH ${batchFilter}`;
            } else {
                headerOverlay.innerText = `CSE Final Examination ROUTINE – FALL 2026`;
            }

            printContainer.classList.remove('hidden');

            if (isExamLoading || !examDataCache) {
                container.innerHTML =
                    `<div class="text-center p-8 bg-gray-50 rounded-b-xl border border-gray-200 border-t-0"><i class="fas fa-spinner fa-pulse text-pink-500 text-3xl mb-3"></i><p class="text-gray-600 font-semibold text-sm">Loading exam schedule...</p></div>`;
                actionButtons.classList.add('hidden');
                return;
            }

            if (!batchFilter && !sectionFilter) {
                container.innerHTML =
                    `<div class="text-center p-8 bg-gray-50 rounded-b-xl border border-gray-200 border-t-0"><i class="fas fa-search text-pink-500 text-3xl mb-3 block animate-pulse"></i><p class="text-gray-700 font-bold text-sm">Please enter Batch and Section to view your exam routine.</p></div>`;
                actionButtons.classList.add('hidden');
                filterStatus.classList.add('hidden');
                return;
            }

            const rows = examDataCache.rows || [];
            if (rows.length === 0) {
                container.innerHTML =
                    `<div class="text-center p-8 bg-gray-50 rounded-b-xl border border-gray-200 border-t-0"><i class="fas fa-exclamation-triangle text-amber-500 text-3xl mb-3"></i><p class="text-gray-700 font-bold text-sm">No data found in the spreadsheet.</p></div>`;
                actionButtons.classList.add('hidden');
                return;
            }

            // ---- find header rows ----
            const headerIndices = [];
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                if (!row || row.length < 2) continue;
                const first = String(row[0] || '').toLowerCase().trim();
                const second = String(row[1] || '').toLowerCase().trim();
                if ((first === 'batch' || first.includes('batch')) &&
                    (second === 'section' || second.includes('section'))) {
                    headerIndices.push(i);
                }
            }
            if (headerIndices.length === 0) {
                for (let i = 0; i < Math.min(rows.length, 20); i++) {
                    const row = rows[i];
                    if (!row) continue;
                    if (row.some(c => String(c || '').toLowerCase().includes('batch')) &&
                        row.some(c => String(c || '').toLowerCase().includes('section'))) {
                        headerIndices.push(i);
                    }
                }
            }
            if (headerIndices.length === 0 && rows.length > 4) headerIndices.push(4);

            // ---- extract exams ----
            let allExams = [];

            function getBlockMetadata(headerIdx) {
                const dateRowIdx = headerIdx - 2;
                const timeRowIdx = headerIdx - 1;
                const dateRow = (dateRowIdx >= 0 && dateRowIdx < rows.length) ? rows[dateRowIdx] : [];
                const timeRow = (timeRowIdx >= 0 && timeRowIdx < rows.length) ? rows[timeRowIdx] : [];
                const headerRow = rows[headerIdx] || [];
                const colInfo = {};
                const maxCol = Math.max(headerRow.length, dateRow.length, timeRow.length);
                for (let col = 2; col < maxCol; col++) {
                    const dayName = headerRow[col] ? String(headerRow[col]).trim() : `Day ${col-1}`;
                    const dateVal = dateRow[col] ? String(dateRow[col]).trim() : '';
                    const timeVal = timeRow[col] ? String(timeRow[col]).trim() : '';
                    colInfo[col] = { day: dayName, date: dateVal, time: timeVal };
                }
                return colInfo;
            }

            for (let b = 0; b < headerIndices.length; b++) {
                const start = headerIndices[b];
                const end = (b + 1 < headerIndices.length) ? headerIndices[b + 1] : rows.length;
                const colInfo = getBlockMetadata(start);

                let currentBatch = '';
                let currentSection = '';

                for (let i = start + 1; i < end; i++) {
                    const row = rows[i];
                    if (!row || row.every(c => !c || String(c).trim() === '')) continue;

                    const firstCell = row[0] ? String(row[0]).trim() : '';
                    const secondCell = row[1] ? String(row[1]).trim() : '';

                    if (/^\d+$/.test(firstCell)) {
                        currentBatch = firstCell;
                        currentSection = secondCell;
                    } else if (firstCell === '' && secondCell !== '') {
                        currentSection = secondCell;
                    }
                    if (!currentBatch && !currentSection) continue;

                    for (let col = 2; col < row.length; col++) {
                        const cell = row[col] ? String(row[col]).trim() : '';
                        if (!cell) continue;
                        const info = colInfo[col];
                        if (!info) continue;

                        allExams.push({
                            batch: currentBatch,
                            section: currentSection,
                            day: info.day,
                            date: info.date,
                            time: info.time,
                            course: cell
                        });
                    }
                }
            }

            // ---- filter ----
            let filtered = allExams.filter(e => {
                let matchBatch = true,
                    matchSection = true;
                if (batchFilter) matchBatch = e.batch === batchFilter;
                if (sectionFilter) matchSection = e.section.toLowerCase() === sectionFilter.toLowerCase();
                return matchBatch && matchSection;
            });

            // ---- ★ FIXED: sort by date using parseDateToISO ★ ----
            filtered.sort((a, b) => {
                // Normalize both dates to ISO format
                const isoA = a.date ? parseDateToISO(a.date) : null;
                const isoB = b.date ? parseDateToISO(b.date) : null;

                // If both have valid ISO dates, compare them
                if (isoA && isoB) {
                    const diff = isoA.localeCompare(isoB);
                    if (diff !== 0) return diff;
                } else if (isoA && !isoB) {
                    return -1; // A has a date, B doesn't → A first
                } else if (!isoA && isoB) {
                    return 1; // B has a date, A doesn't → B first
                }

                // Fallback: use day order
                const dayOrder = { 'Sunday': 0, 'Monday': 1, 'Tuesday': 2, 'Wednesday': 3, 'Thursday': 4, 'Friday': 5,
                    'Saturday': 6 };
                const orderA = dayOrder[a.day] !== undefined ? dayOrder[a.day] : 7;
                const orderB = dayOrder[b.day] !== undefined ? dayOrder[b.day] : 7;
                return orderA - orderB;
            });

            const totalFound = filtered.length;

            if (totalFound === 0) {
                debugEl.style.display = 'block';
                debugEl.textContent = `Debug Info:\n` +
                    `Batch filter: ${batchFilter}, Section filter: ${sectionFilter}\n` +
                    `Total rows in sheet: ${rows.length}\n` +
                    `Header indices: ${JSON.stringify(headerIndices)}\n` +
                    `Total exams extracted (before filter): ${allExams.length}\n` +
                    `Sample (first 3): ${JSON.stringify(allExams.slice(0,3))}`;

                container.innerHTML =
                    `<div class="text-center p-8 bg-gray-50 rounded-b-xl border border-gray-200 border-t-0 animate-fade-in"><i class="fas fa-search-minus fa-3x mb-3 text-pink-400"></i><h3 class="text-gray-800 font-bold text-lg mb-1">No exams found</h3><p class="text-sm text-gray-500">No entries match Batch "${batchFilter || '?'}" and Section "${sectionFilter || '?'}". Check debug info below.</p></div>`;
                actionButtons.classList.add('hidden');
                return;
            } else {
                debugEl.style.display = 'none';
            }

            // ---- build summary bar ----
            const summaryHtml = `
                        <div class="exam-summary-bar">
                            <div class="info-text">
                                <i class="fas fa-calendar-alt text-pink-600 mr-2"></i>
                                Batch <strong>${escapeHtml(batchFilter)}</strong> · Section <strong>${escapeHtml(sectionFilter.toUpperCase())}</strong>
                                <span class="ml-3 text-sm text-gray-500">${totalFound} exam${totalFound > 1 ? 's' : ''}</span>
                            </div>
                            <span class="badge">${totalFound}</span>
                        </div>
                    `;

            // ---- group by date (using normalized ISO) ----
            const grouped = {};
            for (const exam of filtered) {
                // Use normalized ISO for grouping
                const iso = exam.date ? parseDateToISO(exam.date) : null;
                // If we have a valid ISO, use it as key; otherwise fallback to day
                const key = iso || exam.day || 'Unknown';
                if (!grouped[key]) grouped[key] = [];
                grouped[key].push(exam);
            }

            // ---- sort keys by ISO (or day order) ----
            const sortedKeys = Object.keys(grouped).sort((a, b) => {
                // If both are ISO dates (YYYY-MM-DD), compare lexicographically
                if (/^\d{4}-\d{2}-\d{2}$/.test(a) && /^\d{4}-\d{2}-\d{2}$/.test(b)) {
                    return a.localeCompare(b);
                }
                // If one is ISO and the other isn't, ISO first
                if (/^\d{4}-\d{2}-\d{2}$/.test(a)) return -1;
                if (/^\d{4}-\d{2}-\d{2}$/.test(b)) return 1;
                // Fallback: day order
                const dayOrder = { 'Sunday': 0, 'Monday': 1, 'Tuesday': 2, 'Wednesday': 3, 'Thursday': 4, 'Friday': 5,
                    'Saturday': 6 };
                const orderA = dayOrder[a] !== undefined ? dayOrder[a] : 7;
                const orderB = dayOrder[b] !== undefined ? dayOrder[b] : 7;
                return orderA - orderB;
            });

            let blocksHtml = '';

            for (const key of sortedKeys) {
                const exams = grouped[key];
                const dayName = exams[0].day || 'Sunday';
                const displayDate = exams[0].date || key;

                const themeClass = `block-${dayName.toLowerCase().slice(0, 3)}`;

                let blockHtml = `<div class="day-block ${themeClass} mx-0 md:mx-4 mt-4 animate-fade-in">`;
                blockHtml +=
                    `<div class="day-title"><i class="fa-regular fa-calendar-days"></i> ${escapeHtml(dayName.toUpperCase())} ${displayDate ? '— ' + escapeHtml(displayDate) : ''}</div>`;
                blockHtml += `<div class="overflow-x-auto">`;
                blockHtml +=
                    `<table class="routine-table"><thead><tr><th class="exam-w-date">DATE</th><th class="exam-w-day">DAY</th><th class="exam-w-time">TIME</th><th class="exam-w-course">COURSE</th></tr></thead><tbody>`;

                for (const exam of exams) {
                    const courseDisplay = exam.course;
                    blockHtml += `<tr>
                                <td class="exam-w-date font-mono text-sm">${escapeHtml(exam.date || '—')}</td>
                                <td class="exam-w-day">${escapeHtml(exam.day)}</td>
                                <td class="exam-w-time font-mono text-sm">${escapeHtml(exam.time || '—')}</td>
                                <td class="exam-w-course"><strong>${escapeHtml(courseDisplay)}</strong></td>
                            </tr>`;
                }

                blockHtml += `</tbody></table></div></div>`;
                blocksHtml += blockHtml;
            }

            container.innerHTML = summaryHtml + blocksHtml;

            filterStatus.classList.remove('hidden');
            statusText.innerHTML =
                `<i class="fas fa-filter"></i> Batch ${escapeHtml(batchFilter)} · Section ${escapeHtml(sectionFilter.toUpperCase())} — ${totalFound} exam${totalFound > 1 ? 's' : ''}`;

            actionButtons.classList.remove('hidden');
        }

        // ---- Print/Download functions (unchanged) ----
        window.printExamRoutine = function() {
            const container = document.getElementById('examPrintContainer');
            if (!container) return;
            const printWindow = window.open('', '_blank', 'width=1000,height=800,scrollbars=yes');
            const printContent = container.cloneNode(true);
            printContent.classList.remove('hidden');
            const printHTML = `<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Leading University - Exam Routine</title>
                    <script src="https://cdn.tailwindcss.com"><\/script>
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
                    <style>
                        body { font-family: 'Inter', sans-serif; padding: 20px; background: #fff; }
                        .header-container { position: relative; width: 100%; border-bottom: 6px solid #0e3166; margin-bottom: 20px; overflow: hidden; border-radius: 12px 12px 0 0; }
                        .header-image { width: 100%; display: block; }
                        .header-overlay { position: absolute; bottom: 4%; left: 22.5%; width: 49%; height: 18%; background-color: #0b2a5c; color: #ffffff; display: flex; align-items: center; justify-content: center; text-align: center; font-weight: 700; font-size: clamp(12px, 3vw, 24px); letter-spacing: 0.5px; border-radius: 40px; white-space: normal; line-height: 1.1; padding: 0 5px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                        .exam-summary-bar { background: #fdf2f8; border: 1px solid #f9a8d4; border-radius: 8px; padding: 10px 16px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center; }
                        .exam-summary-bar .badge { background: #ec4899; color: white; padding: 2px 14px; border-radius: 20px; font-weight: 700; font-size: 12px; }
                        .day-block { margin-bottom: 20px; border-radius: 12px; overflow: hidden; border: 2px solid; background-color: #fff; page-break-inside: avoid; }
                        .day-title { color: #ffffff; text-align: center; padding: 12px 0; font-size: 16px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; display: flex; align-items: center; justify-content: center; gap: 10px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                        .routine-table { width: 100%; border-collapse: collapse; white-space: nowrap; }
                        .routine-table th, .routine-table td { padding: 8px; text-align: center; border: 1px solid #dcdde1; font-size: 12px; }
                        .routine-table th { font-weight: 700; text-transform: uppercase; }
                        .routine-table td { font-weight: 600; color: #2c3e50; }
                        .block-sun { border-color: #e67e22; } .block-sun .day-title { background-color: #e67e22; } .block-sun th { color: #d35400; background-color: #fdf2e9; }
                        .block-mon { border-color: #8e44ad; } .block-mon .day-title { background-color: #8e44ad; } .block-mon th { color: #8e44ad; background-color: #f5eef8; }
                        .block-tue { border-color: #439b56; } .block-tue .day-title { background-color: #439b56; } .block-tue th { color: #439b56; background-color: #e8f5e9; }
                        .block-wed { border-color: #f0ac3a; } .block-wed .day-title { background-color: #f0ac3a; } .block-wed th { color: #c48310; background-color: #fff8e1; }
                        .block-thu { border-color: #347acc; } .block-thu .day-title { background-color: #347acc; } .block-thu th { color: #347acc; background-color: #e3f2fd; }
                        .block-fri { border-color: #e74c3c; } .block-fri .day-title { background-color: #e74c3c; } .block-fri th { color: #c0392b; background-color: #fadbd8; }
                        .block-sat { border-color: #2c3e50; } .block-sat .day-title { background-color: #2c3e50; } .block-sat th { color: #2c3e50; background-color: #eaecee; }
                        .exam-w-date { width: 18%; } .exam-w-day { width: 15%; } .exam-w-time { width: 22%; color: #34495e; font-weight: 700; } .exam-w-course { width: 45%; text-align: left; padding-left: 15px !important; }
                        th, td, .day-title, .exam-summary-bar { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                        @page { margin: 1cm; size: A4 portrait; }
                    </style></head><body>
                    <div style="text-align:center;margin-bottom:10px;"><h1 style="font-size:20px;font-weight:bold;color:#1e3a8a;">Leading University Exam Routine</h1></div>
                    ${printContent.innerHTML}
                    <div style="text-align:center;margin-top:20px;font-size:10px;color:#94a3b8;"><p>Generated on: ${new Date().toLocaleString()}</p></div>
                    </body></html>`;
            printWindow.document.write(printHTML);
            printWindow.document.close();
            setTimeout(() => {
                printWindow.print();
                printWindow.addEventListener('afterprint', () => { printWindow.close(); });
            }, 800);
        };

        window.saveExamAsPDF = function(event) {
            const container = document.getElementById('examPrintContainer');
            if (!container) return;
            const btn = event.currentTarget || document.querySelector('button[onclick*="saveExamAsPDF"]');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            btn.disabled = true;
            const opt = {
                margin: 0.5,
                filename: 'LU_Exam_Routine_' + new Date().getTime() + '.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    windowWidth: 1024,
                    backgroundColor: '#ffffff',
                    onclone: function(clonedDoc) {
                        const clonedContainer = clonedDoc.getElementById('examPrintContainer');
                        clonedContainer.classList.remove('hidden');
                        clonedContainer.style.width = '1000px';
                        clonedContainer.style.minWidth = '1000px';
                        clonedContainer.style.maxWidth = '1000px';
                        clonedContainer.style.margin = '0';
                        clonedContainer.style.padding = '20px';
                        clonedContainer.style.boxSizing = 'border-box';
                        clonedContainer.style.opacity = '1';
                        clonedContainer.style.animation = 'none';
                        clonedContainer.style.transform = 'none';
                        clonedContainer.style.boxShadow = 'none';
                        const animated = clonedContainer.querySelectorAll('.animate-fade-in, .animate-slide-up');
                        animated.forEach(el => {
                            el.style.animation = 'none';
                            el.style.opacity = '1';
                            el.style.transform = 'none';
                        });
                        const scrollables = clonedContainer.querySelectorAll('.overflow-x-auto');
                        scrollables.forEach(el => {
                            el.style.overflow = 'visible';
                            el.style.overflowX = 'visible';
                        });
                    }
                },
                jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(container).save().then(() => {
                btn.innerHTML = originalHTML;
                btn.disabled = false;
            }).catch(err => {
                console.error("PDF Error:", err);
                btn.innerHTML = originalHTML;
                btn.disabled = false;
                alert('Could not generate PDF.');
            });
        };

        window.downloadExamImage = function(event) {
            const container = document.getElementById('examPrintContainer');
            if (!container) return;
            const btn = event.currentTarget;
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            btn.disabled = true;
            html2canvas(container, {
                scale: window.devicePixelRatio > 2 ? window.devicePixelRatio : 3,
                useCORS: true,
                backgroundColor: '#ffffff',
                windowWidth: 1024,
                width: 1000,
                onclone: function(clonedDoc) {
                    const clonedContainer = clonedDoc.getElementById('examPrintContainer');
                    clonedContainer.classList.remove('hidden');
                    clonedContainer.style.width = '1000px';
                    clonedContainer.style.minWidth = '1000px';
                    clonedContainer.style.maxWidth = '1000px';
                    clonedContainer.style.margin = '0';
                    clonedContainer.style.padding = '20px';
                    clonedContainer.style.boxSizing = 'border-box';
                    clonedContainer.style.opacity = '1';
                    clonedContainer.style.animation = 'none';
                    clonedContainer.style.transform = 'none';
                    clonedContainer.style.boxShadow = 'none';
                    const animated = clonedContainer.querySelectorAll('.animate-fade-in');
                    animated.forEach(el => {
                        el.style.animation = 'none';
                        el.style.opacity = '1';
                        el.style.transform = 'none';
                    });
                    const scrollables = clonedContainer.querySelectorAll('.overflow-x-auto');
                    scrollables.forEach(el => {
                        el.style.overflow = 'visible';
                        el.style.overflowX = 'visible';
                    });
                    const overlay = clonedContainer.querySelector('.header-overlay');
                    if (overlay) {
                        overlay.style.fontSize = '22px';
                        overlay.style.letterSpacing = '1px';
                    }
                }
            }).then(canvas => {
                canvas.toBlob(async function(blob) {
                    const fileName = 'LU_Exam_Routine_' + new Date().getTime() + '.png';
                    const file = new File([blob], fileName, { type: 'image/png' });
                    if (navigator.canShare && navigator.canShare({ files: [file] }) && /Mobi|Android/i.test(
                            navigator.userAgent)) {
                        try {
                            await navigator.share({
                                files: [file],
                                title: 'Exam Routine',
                                text: 'My Leading University Exam Routine'
                            });
                            btn.innerHTML = originalHTML;
                            btn.disabled = false;
                            return;
                        } catch (e) { console.log('Share failed', e); }
                    }
                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.download = fileName;
                    link.href = url;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    setTimeout(() => URL.revokeObjectURL(url), 100);
                    btn.innerHTML = originalHTML;
                    btn.disabled = false;
                }, 'image/png', 1.0);
            }).catch(err => {
                console.error("Image Error:", err);
                btn.innerHTML = originalHTML;
                btn.disabled = false;
                alert('Could not generate image.');
            });
        };

        // ---- Exam event listeners ----
        document.getElementById('examApplyBtn').addEventListener('click', renderExamRoutine);
        document.getElementById('examClearBtn').addEventListener('click', () => {
            document.getElementById('examBatchFilter').value = '';
            document.getElementById('examSectionFilter').value = '';
            document.getElementById('examPrintContainer').classList.add('hidden');
            document.getElementById('examActionButtons').classList.add('hidden');
            document.getElementById('examFilterStatus').classList.add('hidden');
            document.getElementById('examDebug').style.display = 'none';
        });
        document.getElementById('examBatchFilter').addEventListener('keypress', (e) => { if (e.key === 'Enter')
            renderExamRoutine(); });
        document.getElementById('examSectionFilter').addEventListener('keypress', (e) => { if (e.key === 'Enter')
            renderExamRoutine(); });

        // ==================== CLASS ROUTINE (unchanged) ====================
        const daysConfig = {
            'Sunday': { sheetName: 'SUNDAY', theme: 'block-sun' },
            'Monday': { sheetName: 'MONDAY', theme: 'block-mon' },
            'Tuesday': { sheetName: 'TUESDAY', theme: 'block-tue' },
            'Wednesday': { sheetName: 'WEDNESDAY', theme: 'block-wed' },
            'Thursday': { sheetName: 'THURSDAY', theme: 'block-thu' },
            'Friday': { sheetName: 'FRIDAY', theme: 'block-fri' },
            'Saturday': { sheetName: 'SATURDAY', theme: 'block-sat' }
        };
        let routineAllData = {};
        let isRoutineLoading = false;

        function getCourseIcon(courseName) {
            if (!courseName) return '';
            const name = String(courseName).toUpperCase();
            if (name.includes('CSE')) return '<i class="fa-solid fa-laptop ic-course c-laptop"></i>';
            if (name.includes('MAT') || name.includes('MATH')) return '<i class="fa-solid fa-book ic-course c-green-book"></i>';
            if (name.includes('GED')) return '<i class="fa-solid fa-book ic-course c-blue-book"></i>';
            if (name.includes('CHE') || name.includes('PHY') || name.includes('EEE')) return '<i class="fa-solid fa-flask ic-course c-blue-book"></i>';
            return '<i class="fa-solid fa-graduation-cap ic-course c-blue-book"></i>';
        }

        function extractTimeHeaders(rawRows) {
            for (let i = 0; i < Math.min(rawRows.length, 5); i++) {
                const row = rawRows[i].map(c => c ? String(c).trim() : '');
                if ((row.some(c => c.toLowerCase().includes('batch')) ||
                        row.some(c => c.toLowerCase().includes('section'))) &&
                    row.some(c => c.includes('AM') || c.includes('PM') || c.includes(':'))) {
                    return { headers: row, rowIndex: i };
                }
            }
            return { headers: [], rowIndex: -1 };
        }

        function getBreakColumns(rawRows) {
            let breakCols = new Set();
            rawRows.forEach(row => {
                row.forEach((cell, index) => {
                    const text = String(cell || '').toUpperCase();
                    if (text === 'BREAK' || text === 'LUNCH') {
                        breakCols.add(index);
                    }
                });
            });
            return breakCols;
        }

        function parseRowWithTime(rowArray, timeHeaders, breakColumns) {
            let batch = '';
            let section = '';
            let classes = [];
            const cellData = rowArray.map(cell => (cell ? String(cell).trim() : ''));
            let rawText = cellData.join(' ').toLowerCase();
            let startIndex = -1;

            for (let i = 0; i < cellData.length; i++) {
                const cell = cellData[i];
                if (/^(69|68|67|66|65|64|63|62|61|60|59|58|57)$/.test(cell)) {
                    batch = cell;
                    if (i + 1 < cellData.length && /^[A-Z\+]+$/i.test(cellData[i + 1])) {
                        section = cellData[i + 1].toUpperCase();
                        startIndex = i + 2;
                        break;
                    }
                }
            }

            if (startIndex !== -1) {
                let maxLen = Math.max(cellData.length, timeHeaders.length);
                for (let i = startIndex; i < maxLen; i++) {
                    let time = timeHeaders[i] || 'TBA';
                    let cellValue = cellData[i] || '';
                    let isBreakCol = breakColumns.has(i);
                    let isExplicitBreak = cellValue.toUpperCase() === 'BREAK' || cellValue.toUpperCase() === 'LUNCH';
                    let isLunchTime = time.includes('12:15') && (time.includes('1:20') || time.includes('13:20'));
                    let isEmptyLunchBreak = (cellValue === '' && isLunchTime);

                    if (isExplicitBreak || (cellValue === '' && isBreakCol) || isEmptyLunchBreak) {
                        classes.push({ batch: batch, section: section, time: time, course: 'BREAK', instructor: '',
                            room: '', rawText: rawText });
                    } else if (cellValue !== '') {
                        let course = cellValue;
                        let instructor = '';
                        let room = '';
                        const parts = course.split(/\s+/);
                        if (parts.length >= 3 && /^[A-Z]+-\d+/.test(parts[0])) {
                            course = parts[0];
                            instructor = parts[1];
                            room = parts.slice(2).join(' ');
                        }
                        classes.push({ batch: batch, section: section, time: time, course: course, instructor: instructor,
                            room: room, rawText: rawText });
                    }
                }
            }
            return classes;
        }

        function processBreaks(classes) {
            if (classes.length === 0) return [];
            const merged = [];
            for (let i = 0; i < classes.length; i++) {
                const current = classes[i];
                const isBreak = current.course === 'BREAK';
                if (isBreak && merged.length > 0 && merged[merged.length - 1].course === 'BREAK') {
                    const prev = merged[merged.length - 1];
                    const startTime = prev.time.split(' - ')[0];
                    let endTime = current.time.split(' - ')[1] || current.time;
                    if (endTime.includes(' - ')) { endTime = endTime.split(' - ')[1]; }
                    prev.time = `${startTime} - ${endTime}`;
                } else {
                    merged.push({ ...current });
                }
            }
            if (merged.length > 0 && merged[0].course === 'BREAK') merged.shift();
            if (merged.length > 0 && merged[merged.length - 1].course === 'BREAK') merged.pop();
            return merged;
        }

        async function fetchSheetData(dayName, sheetId = SPREADSHEET_ID) {
            const url =
                `https://sheets.googleapis.com/v4/spreadsheets/${sheetId}/values/${dayName}?key=${API_KEY}`;
            try {
                const response = await fetch(url);
                const jsonData = await response.json();
                if (jsonData.values) return { rows: jsonData.values };
                else return { rows: [] };
            } catch (error) {
                return { rows: [] };
            }
        }

        async function loadAllRoutineData() {
            isRoutineLoading = true;
            const days = Object.keys(daysConfig);
            const fetchPromises = days.map(async (day) => {
                const sheetName = daysConfig[day].sheetName;
                routineAllData[day] = await fetchSheetData(sheetName);
            });
            await Promise.all(fetchPromises);
            isRoutineLoading = false;
        }

        function renderWeeklyRoutine() {
            const batchFilter = document.getElementById('routineBatchFilter').value.trim();
            const sectionFilter = document.getElementById('routineSectionFilter').value.trim();
            const container = document.getElementById('routineDisplayArea');
            const printContainer = document.getElementById('routinePrintContainer');
            const filterStatus = document.getElementById('routineFilterStatus');
            const statusText = document.getElementById('routineStatusText');
            const headerOverlay = document.getElementById('dynamicHeaderTitle');
            const actionButtons = document.getElementById('routineActionButtons');

            if (batchFilter && sectionFilter) {
                headerOverlay.innerText = `SECTION ${sectionFilter.toUpperCase()} (BATCH ${batchFilter}) WEEKLY`;
            } else if (sectionFilter) {
                headerOverlay.innerText = `SECTION ${sectionFilter.toUpperCase()} WEEKLY`;
            } else if (batchFilter) {
                headerOverlay.innerText = `BATCH ${batchFilter} WEEKLY`;
            } else {
                headerOverlay.innerText = `CLASS ROUTINE - FALL 2026`;
            }

            printContainer.classList.remove('hidden');

            if (isRoutineLoading) {
                container.innerHTML =
                    `<div class="text-center p-8 bg-gray-50 rounded-b-xl border border-gray-200 border-t-0"><i class="fas fa-spinner fa-pulse text-emerald-500 text-3xl mb-3"></i><p class="text-gray-600 font-semibold text-sm">Loading weekly schedule from sheets...</p></div>`;
                actionButtons.classList.add('hidden');
                return;
            }

            if (!batchFilter && !sectionFilter) {
                container.innerHTML =
                    `<div class="text-center p-8 bg-gray-50 rounded-b-xl border border-gray-200 border-t-0"><i class="fas fa-search text-emerald-500 text-3xl mb-3 block animate-pulse"></i><p class="text-gray-700 font-bold text-sm">Please input Batch or Section fields to safely process your routine.</p></div>`;
                actionButtons.classList.add('hidden');
                filterStatus.classList.add('hidden');
                return;
            }

            let combinedHtml = '';
            let totalClassesFound = 0;

            const days = Object.keys(daysConfig);
            for (const day of days) {
                const dayData = routineAllData[day];
                if (!dayData || !dayData.rows || !dayData.rows.length) continue;

                const { headers: timeHeaders, rowIndex: headerIndex } = extractTimeHeaders(dayData.rows);
                const breakColumns = getBreakColumns(dayData.rows);

                let parsedRows = [];
                const rowsToParse = headerIndex !== -1 ? dayData.rows.slice(headerIndex + 1) : dayData.rows;

                for (let row of rowsToParse) {
                    parsedRows.push(...parseRowWithTime(row, timeHeaders, breakColumns));
                }

                let filteredRows = parsedRows.filter(r => {
                    let matchBatch = true;
                    let matchSection = true;
                    if (batchFilter) matchBatch = r.batch === batchFilter;
                    if (sectionFilter) matchSection = r.section.toLowerCase() === sectionFilter.toLowerCase();
                    return matchBatch && matchSection;
                });

                filteredRows = processBreaks(filteredRows);

                if (filteredRows.length > 0) {
                    totalClassesFound += filteredRows.length;
                    const themeClass = daysConfig[day].theme;

                    let dayHtml = `<div class="day-block ${themeClass} mx-0 md:mx-4 mt-4 animate-fade-in">`;
                    dayHtml += `<div class="day-title"><i class="fa-regular fa-calendar-days"></i> ${day.toUpperCase()}</div>`;
                    dayHtml += `<div class="overflow-x-auto">`;
                    dayHtml +=
                        `<table class="routine-table"><thead><tr><th class="w-batch">BAT</th><th class="w-section">SEC</th><th class="w-time">TIME</th><th class="w-course">COURSE</th><th class="w-inst">INST.</th><th class="w-room">ROOM</th></tr></thead><tbody>`;

                    for (const cls of filteredRows) {
                        const isBreak = cls.course === 'BREAK';
                        if (isBreak) {
                            dayHtml +=
                                `<tr class="break-cell"><td class="w-batch">${escapeHtml(cls.batch)}</td><td class="w-section">${escapeHtml(cls.section)}</td><td class="w-time">${escapeHtml(cls.time)}</td><td colspan="3"><i class="fa-solid fa-mug-hot"></i> BREAK</td></tr>`;
                        } else {
                            dayHtml +=
                                `<tr><td class="w-batch">${escapeHtml(cls.batch)}</td><td class="w-section">${escapeHtml(cls.section)}</td><td class="w-time">${escapeHtml(cls.time)}</td><td class="w-course">${getCourseIcon(cls.course)} ${escapeHtml(cls.course)}</td><td class="w-inst">${escapeHtml(cls.instructor)}</td><td class="w-room">${cls.room ? `<i class="fa-solid fa-location-dot ic-room"></i> ${escapeHtml(cls.room)}` : ''}</td></tr>`;
                        }
                    }
                    dayHtml += `</tbody></table></div></div>`;
                    combinedHtml += dayHtml;
                }
            }

            if (totalClassesFound === 0) {
                container.innerHTML =
                    `<div class="text-center p-8 bg-gray-50 rounded-b-xl border border-gray-200 border-t-0 animate-fade-in"><i class="fas fa-search-minus fa-3x mb-3 text-emerald-400"></i><h3 class="text-gray-800 font-bold text-lg mb-1">No classes found</h3><p class="text-sm text-gray-500">No routine available for Batch "${batchFilter || '?'}" and Section "${sectionFilter || '?'}"</p></div>`;
                actionButtons.classList.add('hidden');
            } else {
                container.innerHTML = combinedHtml;
                actionButtons.classList.remove('hidden');
            }

            let activeFilters = [];
            if (batchFilter) activeFilters.push(`Batch: ${batchFilter}`);
            if (sectionFilter) activeFilters.push(`Section: ${sectionFilter.toUpperCase()}`);
            if (activeFilters.length) {
                filterStatus.classList.remove('hidden');
                statusText.innerHTML =
                    `<i class="fas fa-filter"></i> ${activeFilters.join(' • ')} | Found: ${totalClassesFound} classes this week`;
            } else {
                filterStatus.classList.add('hidden');
            }
        }

        window.printRoutine = function() {
            const container = document.getElementById('routinePrintContainer');
            if (!container) return;
            const printWindow = window.open('', '_blank', 'width=1000,height=800,scrollbars=yes');
            const printContent = container.cloneNode(true);
            printContent.classList.remove('hidden');
            const printHTML = `<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Leading University - Class Routine</title>
                    <script src="https://cdn.tailwindcss.com"><\/script>
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
                    <style>
                        body { font-family: 'Inter', sans-serif; padding: 20px; background: #fff; }
                        .header-container { position: relative; width: 100%; border-bottom: 6px solid #0e3166; margin-bottom: 20px; overflow: hidden; border-radius: 12px 12px 0 0; }
                        .header-image { width: 100%; display: block; }
                        .header-overlay { position: absolute; bottom: 4%; left: 22.5%; width: 49%; height: 18%; background-color: #0b2a5c; color: #ffffff; display: flex; align-items: center; justify-content: center; text-align: center; font-weight: 700; font-size: clamp(12px, 3vw, 24px); letter-spacing: 0.5px; border-radius: 40px; white-space: normal; line-height: 1.1; padding: 0 5px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                        .day-block { margin-bottom: 20px; border-radius: 12px; overflow: hidden; border: 2px solid; background-color: #fff; page-break-inside: avoid; }
                        .day-title { color: #ffffff; text-align: center; padding: 12px 0; font-size: 16px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; display: flex; align-items: center; justify-content: center; gap: 10px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                        .routine-table { width: 100%; border-collapse: collapse; white-space: nowrap; }
                        .routine-table th, .routine-table td { padding: 8px; text-align: center; border: 1px solid #dcdde1; font-size: 12px; }
                        .routine-table th { font-weight: 700; text-transform: uppercase; }
                        .routine-table td { font-weight: 600; color: #2c3e50; }
                        .break-cell td { background-color: #fff8e1; font-size: 14px; font-weight: 700; letter-spacing: 1px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                        .w-batch { width: 5%; background: #fef3c7; } .w-section { width: 5%; background: #fef3c7; } .w-time { width: 20%; color: #34495e; font-weight: 700; } .w-course { width: 30%; text-align: left; padding-left: 15px !important; } .w-inst { width: 15%; } .w-room { width: 25%; text-align: left; padding-left: 15px !important; }
                        .block-sun { border-color: #e67e22; } .block-sun .day-title { background-color: #e67e22; } .block-sun th { color: #d35400; background-color: #fdf2e9; }
                        .block-mon { border-color: #8e44ad; } .block-mon .day-title { background-color: #8e44ad; } .block-mon th { color: #8e44ad; background-color: #f5eef8; }
                        .block-tue { border-color: #439b56; } .block-tue .day-title { background-color: #439b56; } .block-tue th { color: #439b56; background-color: #e8f5e9; }
                        .block-wed { border-color: #f0ac3a; } .block-wed .day-title { background-color: #f0ac3a; } .block-wed th { color: #c48310; background-color: #fff8e1; }
                        .block-thu { border-color: #347acc; } .block-thu .day-title { background-color: #347acc; } .block-thu th { color: #347acc; background-color: #e3f2fd; }
                        .block-fri { border-color: #e74c3c; } .block-fri .day-title { background-color: #e74c3c; } .block-fri th { color: #c0392b; background-color: #fadbd8; }
                        .block-sat { border-color: #2c3e50; } .block-sat .day-title { background-color: #2c3e50; } .block-sat th { color: #2c3e50; background-color: #eaecee; }
                        th, td, .day-title, .break-cell td, .header-overlay { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                        @page { margin: 1cm; size: A4 portrait; }
                    </style></head><body>
                    <div style="text-align:center;margin-bottom:10px;"><h1 style="font-size:20px;font-weight:bold;color:#1e3a8a;">Leading University Routine</h1></div>
                    ${printContent.innerHTML}
                    <div style="text-align:center;margin-top:20px;font-size:10px;color:#94a3b8;"><p>Generated on: ${new Date().toLocaleString()}</p></div>
                    </body></html>`;
            printWindow.document.write(printHTML);
            printWindow.document.close();
            setTimeout(() => {
                printWindow.print();
                printWindow.addEventListener('afterprint', () => { printWindow.close(); });
            }, 800);
        };

        window.saveRoutineAsPDF = function(event) {
            const container = document.getElementById('routinePrintContainer');
            if (!container) return;
            const btn = event.currentTarget || document.querySelector('button[onclick*="saveRoutineAsPDF"]');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            btn.disabled = true;
            const opt = {
                margin: 0.5,
                filename: 'LU_Routine_' + new Date().getTime() + '.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    windowWidth: 1024,
                    backgroundColor: '#ffffff',
                    onclone: function(clonedDoc) {
                        const clonedContainer = clonedDoc.getElementById('routinePrintContainer');
                        clonedContainer.classList.remove('hidden');
                        clonedContainer.style.width = '1000px';
                        clonedContainer.style.minWidth = '1000px';
                        clonedContainer.style.maxWidth = '1000px';
                        clonedContainer.style.margin = '0';
                        clonedContainer.style.padding = '20px';
                        clonedContainer.style.boxSizing = 'border-box';
                        clonedContainer.style.opacity = '1';
                        clonedContainer.style.animation = 'none';
                        clonedContainer.style.transform = 'none';
                        clonedContainer.style.boxShadow = 'none';
                        const animated = clonedContainer.querySelectorAll('.animate-fade-in, .animate-slide-up, .day-block');
                        animated.forEach(el => {
                            el.style.animation = 'none';
                            el.style.opacity = '1';
                            el.style.transform = 'none';
                        });
                        const scrollables = clonedContainer.querySelectorAll('.overflow-x-auto');
                        scrollables.forEach(el => {
                            el.style.overflow = 'visible';
                            el.style.overflowX = 'visible';
                        });
                    }
                },
                jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(container).save().then(() => {
                btn.innerHTML = originalHTML;
                btn.disabled = false;
            }).catch(err => {
                console.error("PDF Error:", err);
                btn.innerHTML = originalHTML;
                btn.disabled = false;
                alert('Could not generate PDF.');
            });
        };

        window.downloadRoutineImage = function(event) {
            const container = document.getElementById('routinePrintContainer');
            if (!container) return;
            const btn = event.currentTarget;
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            btn.disabled = true;
            html2canvas(container, {
                scale: window.devicePixelRatio > 2 ? window.devicePixelRatio : 3,
                useCORS: true,
                backgroundColor: '#ffffff',
                windowWidth: 1024,
                width: 1000,
                onclone: function(clonedDoc) {
                    const clonedContainer = clonedDoc.getElementById('routinePrintContainer');
                    clonedContainer.classList.remove('hidden');
                    clonedContainer.style.width = '1000px';
                    clonedContainer.style.minWidth = '1000px';
                    clonedContainer.style.maxWidth = '1000px';
                    clonedContainer.style.margin = '0';
                    clonedContainer.style.padding = '20px';
                    clonedContainer.style.boxSizing = 'border-box';
                    clonedContainer.style.opacity = '1';
                    clonedContainer.style.animation = 'none';
                    clonedContainer.style.transform = 'none';
                    clonedContainer.style.boxShadow = 'none';
                    const animated = clonedContainer.querySelectorAll('.animate-fade-in, .day-block');
                    animated.forEach(el => {
                        el.style.animation = 'none';
                        el.style.opacity = '1';
                        el.style.transform = 'none';
                    });
                    const scrollables = clonedContainer.querySelectorAll('.overflow-x-auto');
                    scrollables.forEach(el => {
                        el.style.overflow = 'visible';
                        el.style.overflowX = 'visible';
                    });
                    const overlay = clonedContainer.querySelector('.header-overlay');
                    if (overlay) {
                        overlay.style.fontSize = '22px';
                        overlay.style.letterSpacing = '1px';
                    }
                }
            }).then(canvas => {
                canvas.toBlob(async function(blob) {
                    const fileName = 'LU_Routine_' + new Date().getTime() + '.png';
                    const file = new File([blob], fileName, { type: 'image/png' });
                    if (navigator.canShare && navigator.canShare({ files: [file] }) && /Mobi|Android/i.test(
                            navigator.userAgent)) {
                        try {
                            await navigator.share({
                                files: [file],
                                title: 'Class Routine',
                                text: 'My Leading University Class Routine'
                            });
                            btn.innerHTML = originalHTML;
                            btn.disabled = false;
                            return;
                        } catch (e) { console.log('Share failed', e); }
                    }
                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.download = fileName;
                    link.href = url;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    setTimeout(() => URL.revokeObjectURL(url), 100);
                    btn.innerHTML = originalHTML;
                    btn.disabled = false;
                }, 'image/png', 1.0);
            }).catch(err => {
                console.error("Image Error:", err);
                btn.innerHTML = originalHTML;
                btn.disabled = false;
                alert('Could not generate image.');
            });
        };

        document.getElementById('routineApplyBtn').addEventListener('click', renderWeeklyRoutine);
        document.getElementById('routineClearBtn').addEventListener('click', () => {
            document.getElementById('routineBatchFilter').value = '';
            document.getElementById('routineSectionFilter').value = '';
            document.getElementById('routinePrintContainer').classList.add('hidden');
            document.getElementById('routineActionButtons').classList.add('hidden');
            document.getElementById('routineFilterStatus').classList.add('hidden');
        });
        document.getElementById('routineBatchFilter').addEventListener('keypress', (e) => { if (e.key === 'Enter')
            renderWeeklyRoutine(); });
        document.getElementById('routineSectionFilter').addEventListener('keypress', (e) => { if (e.key === 'Enter')
            renderWeeklyRoutine(); });

        // ==================== TEACHER (unchanged) ====================
        let teacherDataCache = [];

        async function loadTeacherData() {
            const url1 =
                `https://sheets.googleapis.com/v4/spreadsheets/${TEACHER_SHEET_ID}/values/Teacher%20Information?key=${API_KEY}`;
            const url2 =
                `https://sheets.googleapis.com/v4/spreadsheets/${TEACHER_SHEET_ID}/values/GED%20Teacher%20Info?key=${API_KEY}`;

            try {
                const [res1, res2] = await Promise.all([fetch(url1), fetch(url2)]);
                const data1 = await res1.json();
                const data2 = await res2.json();

                let rawTeachers = [];

                if (data1.values && data1.values.length > 3) {
                    const rows = data1.values.slice(3);
                    rows.forEach(r => {
                        if (r[2] || r[3]) {
                            rawTeachers.push({
                                acronym: (r[2] || '').trim(),
                                name: (r[3] || '').trim(),
                                dept: (r[4] || '').trim(),
                                designation: (r[5] || '').trim(),
                                phone: (r[6] || '').trim(),
                                email: (r[7] || '').trim()
                            });
                        }
                    });
                }

                if (data2.values && data2.values.length > 7) {
                    const rows = data2.values.slice(7);
                    rows.forEach(r => {
                        if (r[3] || r[4]) {
                            rawTeachers.push({
                                dept: (r[2] || '').trim(),
                                acronym: (r[3] || '').trim(),
                                name: (r[4] || '').trim(),
                                designation: (r[5] || '').trim(),
                                phone: (r[6] || '').trim(),
                                email: (r[7] || '').trim()
                            });
                        }
                    });
                }

                teacherDataCache = rawTeachers.filter(t => t.name && t.name.toLowerCase() !== 'full name' && t.name
                    .toLowerCase() !== 'teachers name');
                renderTeachers(teacherDataCache);

            } catch (e) {
                document.getElementById('teacherGrid').innerHTML =
                    '<div class="col-span-full text-center p-6 text-red-500 bg-red-50 rounded-xl border border-red-200">Failed to load teacher directory.</div>';
                document.getElementById('teacherGrid').classList.remove('hidden');
                document.getElementById('teacherLoading').classList.add('hidden');
            }
        }

        function renderTeachers(teachers) {
            const grid = document.getElementById('teacherGrid');
            document.getElementById('teacherLoading').classList.add('hidden');
            grid.classList.remove('hidden');

            if (teachers.length === 0) {
                grid.innerHTML =
                    '<div class="col-span-full text-center p-6 text-gray-500 bg-gray-50 rounded-xl border border-gray-200"><i class="fas fa-search-minus text-3xl mb-2 text-gray-400"></i><p>No teachers found matching your search.</p></div>';
                return;
            }

            grid.innerHTML = teachers.map(t => {
                const hasPhone = t.phone && t.phone.length >= 6;
                const hasEmail = t.email && t.email.includes('@');
                return `
                            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm hover:border-orange-300 hover:shadow-md transition-all">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="pr-2">
                                        <h3 class="font-bold text-gray-800 text-sm md:text-base leading-tight">${escapeHtml(t.name)}</h3>
                                        <p class="text-[11px] md:text-xs text-orange-600 font-semibold mt-1">${escapeHtml(t.designation)}</p>
                                    </div>
                                    ${t.acronym ? `<span class="bg-gray-100 text-gray-700 font-mono text-[10px] md:text-xs px-2 py-1 rounded font-bold shrink-0">${escapeHtml(t.acronym)}</span>` : ''}
                                </div>
                                <div class="mt-3 pt-2 border-t border-gray-100 space-y-1.5 text-xs text-gray-600">
                                    ${t.dept ? `<p class="flex items-start"><i class="fas fa-building w-4 text-center text-gray-400 mt-0.5"></i> <span class="font-medium ml-1.5">${escapeHtml(t.dept)}</span></p>` : ''}
                                    ${hasPhone ? `<p class="flex items-start"><i class="fas fa-phone-alt w-4 text-center text-gray-400 mt-0.5"></i> <a href="tel:${escapeHtml(t.phone)}" class="text-blue-600 hover:underline ml-1.5">${escapeHtml(t.phone)}</a></p>` : ''}
                                    ${hasEmail ? `<p class="flex items-start"><i class="fas fa-envelope w-4 text-center text-gray-400 mt-0.5"></i> <a href="mailto:${escapeHtml(t.email)}" class="text-blue-600 hover:underline truncate ml-1.5 inline-block align-bottom max-w-[200px] sm:max-w-[150px] md:max-w-[200px]">${escapeHtml(t.email)}</a></p>` : ''}
                                </div>
                            </div>
                            `;
            }).join('');
        }

        document.getElementById('teacherSearchInput').addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase().trim();
            if (!term) { renderTeachers(teacherDataCache); return; }
            const filtered = teacherDataCache.filter(t =>
                t.name.toLowerCase().includes(term) ||
                t.acronym.toLowerCase().includes(term) ||
                t.dept.toLowerCase().includes(term) ||
                t.phone.toLowerCase().includes(term)
            );
            renderTeachers(filtered);
        });

        // ==================== INPUT MASKS ====================
        document.querySelectorAll('input[id$="student_id"]').forEach(input => {
            input.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);
            });
        });
        document.querySelectorAll('input[id$="birth_date"]').forEach(input => {
            input.addEventListener('blur', function() {
                const r = this.value.trim();
                if (!r) return;
                const p = parseDateToISO(r);
                if (p) this.value = p;
            });
            let t;
            input.addEventListener('input', function() {
                clearTimeout(t);
                t = setTimeout(() => {
                    const r = this.value.trim();
                    if (!r) return;
                    const p = parseDateToISO(r);
                    if (p) this.value = p;
                }, 1500);
            });
        });

        // ==================== BOOT ====================
        loadAllRoutineData();
        loadExamData();
        loadTeacherData();

        console.log('🔐 LU Portal v32.0 | Exam Routine date sorting fixed');
        console.log('👨‍💻 Designed by Saruwar Jahan Riyadh');
    })();
</script>
</body>
</html>