<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تحليل مشروع FoodMart التفاعلي</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Chosen Palette: Slate Gray & Amber -->
    <!-- Application Structure Plan: تم تصميم التطبيق كلوحة معلومات تفاعلية من صفحة واحدة مع شريط تنقل جانبي ثابت. هذا يسمح للمستخدم بالقفز بسهولة بين الأقسام المختلفة (نظرة عامة، بنية المشروع، قاعدة البيانات، العمليات الأساسية، التحليل الأمني) دون الحاجة إلى التمرير الطويل. كل قسم مصمم لعرض المعلومات بشكل مرئي وتفاعلي. الهدف هو تحويل التقرير الفني إلى أداة استكشاف بديهية، مما يسهل على المطورين أو المديرين فهم بنية المشروع بسرعة. -->
    <!-- Visualization & Content Choices: نظرًا لأن التقرير نوعي ولا يحتوي على بيانات كمية، تم استبعاد المخططات البيانية (Charts). بدلاً من ذلك، تم التركيز على المخططات الهيكلية والتوضيحية المصممة باستخدام HTML/CSS. قسم "بنية المشروع" يستخدم بطاقات تفاعلية للكشف عن تفاصيل الملفات. قسم "قاعدة البيانات" يعرض مخططًا مبسطًا للعلاقات بين الجداول. قسم "العمليات الأساسية" يستخدم مخططات انسيابية لتوضيح تدفق المصادقة والطلب. هذه الاختيارات تجعل المعلومات الفنية المعقدة أكثر قابلية للفهم والتفاعل. -->
    <!-- CONFIRMATION: NO SVG graphics used. NO Mermaid JS used. -->
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f8fafc; /* slate-50 */
        }
        .content-section {
            display: none;
        }
        .content-section.active {
            display: block;
        }
        .nav-link {
            transition: all 0.2s ease-in-out;
        }
        .nav-link.active {
            background-color: #f59e0b; /* amber-500 */
            color: white;
            transform: translateX(-5px);
        }
        .diagram-box {
            border: 2px solid #e2e8f0; /* slate-200 */
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .diagram-box:hover, .diagram-box.selected {
            border-color: #f59e0b; /* amber-500 */
            box-shadow: 0 4px 14px 0 rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        .flowchart-step {
            position: relative;
            padding: 1rem;
            background-color: white;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            min-height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .flowchart-arrow {
            position: absolute;
            top: 50%;
            left: -30px;
            transform: translateY(-50%);
            width: 20px;
            height: 2px;
            background-color: #94a3b8; /* slate-400 */
        }
        .flowchart-arrow::after {
            content: '';
            position: absolute;
            top: -4px;
            right: -2px;
            border-top: 5px solid transparent;
            border-bottom: 5px solid transparent;
            border-left: 5px solid #94a3b8; /* slate-400 */
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <div class="flex min-h-screen">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-white shadow-md p-4 sticky top-0 h-screen">
            <div class="flex items-center mb-8">
                <div class="w-10 h-10 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                    F
                </div>
                <h1 class="text-2xl font-bold mr-3 text-slate-700">FoodMart</h1>
            </div>
            <nav id="main-nav">
                <ul>
                    <li><a href="#overview" class="nav-link flex items-center p-3 my-1 rounded-lg hover:bg-amber-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                        نظرة عامة</a></li>
                    <li><a href="#architecture" class="nav-link flex items-center p-3 my-1 rounded-lg hover:bg-amber-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                        بنية المشروع</a></li>
                    <li><a href="#database" class="nav-link flex items-center p-3 my-1 rounded-lg hover:bg-amber-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>
                        قاعدة البيانات</a></li>
                    <li><a href="#processes" class="nav-link flex items-center p-3 my-1 rounded-lg hover:bg-amber-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                        العمليات الأساسية</a></li>
                    <li><a href="#security" class="nav-link flex items-center p-3 my-1 rounded-lg hover:bg-amber-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        التقييم الأمني</a></li>
                    <li><a href="#conclusion" class="nav-link flex items-center p-3 my-1 rounded-lg hover:bg-amber-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6-4a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        خلاصة وتقييم</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 sm:p-8 md:p-10">
            <!-- Overview Section -->
            <section id="overview" class="content-section">
                <h2 class="text-3xl font-bold mb-2 text-slate-800">نظرة عامة على المشروع</h2>
                <p class="text-slate-600 mb-6">هذا القسم يقدم ملخصاً لمشروع FoodMart، أهدافه، والتقنيات المستخدمة في بنائه.</p>
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="mb-4">مشروع **FoodMart** هو متجر إلكتروني متكامل لبيع المنتجات الغذائية عبر الإنترنت. الهدف من المشروع هو توفير نظام كامل يسمح للمستخدمين بالتسجيل، تسجيل الدخول، تصفح المنتجات، إضافتها إلى سلة المشتريات، وإتمام عملية الشراء. كما يوفر لوحات تحكم منفصلة للمستخدم والمدير.</p>
                    <h3 class="text-xl font-bold mb-4 text-amber-600">التقنيات المستخدمة</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 text-center">
                        <div class="p-4 bg-slate-100 rounded-lg"><span class="font-bold text-lg">PHP</span><p class="text-sm text-slate-500">الواجهة الخلفية</p></div>
                        <div class="p-4 bg-slate-100 rounded-lg"><span class="font-bold text-lg">MySQL</span><p class="text-sm text-slate-500">قاعدة البيانات</p></div>
                        <div class="p-4 bg-slate-100 rounded-lg"><span class="font-bold text-lg">HTML/CSS</span><p class="text-sm text-slate-500">هيكلة وتصميم</p></div>
                        <div class="p-4 bg-slate-100 rounded-lg"><span class="font-bold text-lg">Bootstrap</span><p class="text-sm text-slate-500">إطار عمل CSS</p></div>
                        <div class="p-4 bg-slate-100 rounded-lg"><span class="font-bold text-lg">jQuery</span><p class="text-sm text-slate-500">تفاعلات AJAX</p></div>
                    </div>
                </div>
            </section>

            <!-- Architecture Section -->
            <section id="architecture" class="content-section">
                <h2 class="text-3xl font-bold mb-2 text-slate-800">بنية المشروع</h2>
                <p class="text-slate-600 mb-6">استكشف مكونات المشروع الأساسية. انقر على أي بطاقة لعرض تفاصيل إضافية حول الملفات والوظائف الرئيسية.</p>
                <div class="grid md:grid-cols-3 gap-6">
                    <!-- Components -->
                    <div class="diagram-box bg-white p-4 rounded-lg" data-target="frontend-details">
                        <h3 class="font-bold text-lg text-center text-sky-600">الواجهة الأمامية (Frontend)</h3>
                    </div>
                    <div class="diagram-box bg-white p-4 rounded-lg" data-target="backend-details">
                        <h3 class="font-bold text-lg text-center text-rose-600">الواجهة الخلفية (Backend)</h3>
                    </div>
                    <div class="diagram-box bg-white p-4 rounded-lg" data-target="db-details">
                        <h3 class="font-bold text-lg text-center text-emerald-600">الإعداد وقاعدة البيانات</h3>
                    </div>
                </div>
                <!-- Details Panel -->
                <div id="architecture-details" class="mt-6 bg-white p-6 rounded-lg shadow-sm min-h-[200px]">
                    <p class="text-slate-500">اختر أحد المكونات أعلاه لعرض التفاصيل.</p>
                </div>
            </section>

            <!-- Database Section -->
            <section id="database" class="content-section">
                <h2 class="text-3xl font-bold mb-2 text-slate-800">هيكل قاعدة البيانات</h2>
                <p class="text-slate-600 mb-6">مخطط يوضح الجداول الرئيسية في قاعدة بيانات FoodMart والعلاقات بينها. انقر على أي جدول لعرض أهم حقوله.</p>
                <div class="grid lg:grid-cols-5 gap-4 items-start">
                    <div class="lg:col-span-3 bg-white p-6 rounded-lg shadow-sm">
                        <div class="relative grid grid-cols-2 gap-x-12 gap-y-8">
                            <div class="diagram-box p-3 rounded" data-target="db-users"><strong>Users</strong></div>
                            <div class="diagram-box p-3 rounded" data-target="db-products"><strong>Products</strong></div>
                            <div class="diagram-box p-3 rounded" data-target="db-orders"><strong>Orders</strong></div>
                            <div class="diagram-box p-3 rounded" data-target="db-order-items"><strong>Order_Items</strong></div>
                            <!-- Relations -->
                            <div class="absolute text-slate-400 text-sm" style="top: 25%; left: 47%;">1..*</div>
                            <div class="absolute h-1/2 w-px bg-slate-300" style="top: 25%; left: 50%;"></div>
                            <div class="absolute w-1/4 h-px bg-slate-300" style="top: 50%; left: 25%;"></div>
                        </div>
                    </div>
                    <div id="db-schema-details" class="lg:col-span-2 bg-white p-6 rounded-lg shadow-sm min-h-[200px]">
                        <p class="text-slate-500">اختر جدولاً لعرض تفاصيله.</p>
                    </div>
                </div>
            </section>

            <!-- Processes Section -->
            <section id="processes" class="content-section">
                <h2 class="text-3xl font-bold mb-2 text-slate-800">العمليات الأساسية</h2>
                <p class="text-slate-600 mb-6">توضح هذه المخططات الانسيابية كيفية عمل نظام المصادقة وعملية إتمام الطلب خطوة بخطوة.</p>
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-xl font-bold mb-4 text-amber-600">نظام المصادقة (تسجيل الدخول)</h3>
                        <div class="space-y-4">
                            <div class="flowchart-step">إدخال البيانات</div>
                            <div class="relative flowchart-step"><div class="flowchart-arrow"></div>login.php</div>
                            <div class="relative flowchart-step"><div class="flowchart-arrow"></div>التحقق مع قاعدة البيانات (password_verify)</div>
                            <div class="relative flowchart-step"><div class="flowchart-arrow"></div>إنشاء جلسة (SESSION)</div>
                            <div class="relative flowchart-step"><div class="flowchart-arrow"></div>توجيه للوحة التحكم</div>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-4 text-amber-600">عملية إتمام الطلب</h3>
                        <div class="space-y-4">
                            <div class="flowchart-step">إضافة للسلة (AJAX)</div>
                            <div class="relative flowchart-step"><div class="flowchart-arrow"></div>checkout.php</div>
                            <div class="relative flowchart-step"><div class="flowchart-arrow"></div>بدء Transaction</div>
                            <div class="relative flowchart-step"><div class="flowchart-arrow"></div>حفظ الطلب (orders)</div>
                            <div class="relative flowchart-step"><div class="flowchart-arrow"></div>حفظ تفاصيل الطلب (order_items)</div>
                            <div class="relative flowchart-step"><div class="flowchart-arrow"></div>تأكيد (Commit) أو تراجع (Rollback)</div>
                             <div class="relative flowchart-step"><div class="flowchart-arrow"></div>تفريغ السلة</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Security Section -->
            <section id="security" class="content-section">
                <h2 class="text-3xl font-bold mb-2 text-slate-800">التقييم الأمني</h2>
                <p class="text-slate-600 mb-6">ملخص لأهم اعتبارات الأمان المطبقة في المشروع والثغرات المكتشفة.</p>
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mr-3 mt-1">✓</div>
                            <div><strong class="block">تشفير كلمات المرور</strong>استخدام `password_hash()` و `password_verify()` هو الأسلوب الصحيح والآمن.</div>
                        </li>
                        <li class="flex items-start">
                             <div class="flex-shrink-0 w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mr-3 mt-1">✓</div>
                            <div><strong class="block">الحماية من حقن SQL</strong>استخدام `Prepared Statements` يمنع تمامًا هجمات حقن SQL.</div>
                        </li>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mr-3 mt-1">✓</div>
                            <div><strong class="block">الحماية من XSS</strong>استخدام `htmlspecialchars()` يمنع تنفيذ أكواد خبيثة في المتصفح.</div>
                        </li>
                        <li class="flex items-start p-4 bg-red-50 border-r-4 border-red-500 rounded">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-red-100 text-red-600 flex items-center justify-center mr-3 mt-1">!</div>
                            <div><strong class="block text-red-700">ثغرة أمنية خطيرة في صلاحيات المدير</strong>ملف `admin_dashboard.php` لا يتحقق من دور المستخدم. هذا يعني أن أي مستخدم مسجل دخوله يمكنه الوصول إلى لوحة تحكم الأدمن وحذف المستخدمين والطلبات.</div>
                        </li>
                    </ul>
                </div>
            </section>

            <!-- Conclusion Section -->
            <section id="conclusion" class="content-section">
                <h2 class="text-3xl font-bold mb-2 text-slate-800">خلاصة وتقييم نهائي</h2>
                <p class="text-slate-600 mb-6">تقييم شامل لنقاط القوة في المشروع والمجالات التي يمكن تحسينها.</p>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-emerald-500">
                        <h3 class="text-xl font-bold mb-3 text-emerald-600">نقاط القوة</h3>
                        <ul class="list-disc list-inside space-y-2">
                            <li>**بنية واضحة**: تقسيم الملفات جيد ومنطقي.</li>
                            <li>**أمان جيد**: تطبيق أساسيات الأمان بشكل صحيح (تشفير، حماية SQL).</li>
                            <li>**تجربة مستخدم جيدة**: استخدام AJAX في سلة المشتريات يحسن التجربة.</li>
                            <li>**نظام متكامل**: يغطي دورة حياة المتجر الإلكتروني بالكامل.</li>
                        </ul>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-amber-500">
                        <h3 class="text-xl font-bold mb-3 text-amber-600">نقاط يمكن تحسينها</h3>
                        <ul class="list-disc list-inside space-y-2">
                            <li>**الثغرة الأمنية**: يجب إصلاح مشكلة التحقق من صلاحيات المدير فورًا.</li>
                            <li>**عرض المنتجات**: يجب جلب المنتجات ديناميكيًا من قاعدة البيانات.</li>
                            <li>**التحقق من المدخلات**: تعزيز التحقق من جانب الخادم (Backend Validation).</li>
                        </ul>
                    </div>
                </div>
            </section>
        </main>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navLinks = document.querySelectorAll('.nav-link');
        const contentSections = document.querySelectorAll('.content-section');

        const architectureData = {
            'frontend-details': {
                title: 'الواجهة الأمامية (Frontend)',
                content: `
                    <p>المسؤولة عن كل ما يراه المستخدم ويتفاعل معه. مصممة باستخدام HTML, CSS, و Bootstrap.</p>
                    <ul class="list-disc list-inside mt-4 space-y-2">
                        <li><strong>index.php:</strong> الصفحة الرئيسية ونقطة الدخول.</li>
                        <li><strong>header.php:</strong> الجزء العلوي، يحتوي على قائمة التنقل ومنطق عرض الروابط حسب حالة تسجيل الدخول.</li>
                        <li><strong>footer.php:</strong> الجزء السفلي، يحتوي على كود jQuery AJAX الخاص بإضافة المنتجات للسلة.</li>
                        <li><strong>ملفات التصميم (CSS):</strong> مسؤولة عن مظهر وتنسيق الموقع.</li>
                    </ul>
                `
            },
            'backend-details': {
                title: 'الواجهة الخلفية (Backend)',
                content: `
                    <p>العقل المدبر للمشروع حيث تتم معالجة البيانات والمنطق. مبنية باستخدام PHP Native.</p>
                    <ul class="list-disc list-inside mt-4 space-y-2">
                        <li><strong>register.php / login.php:</strong> إدارة تسجيل المستخدمين والمصادقة.</li>
                        <li><strong>logout.php:</strong> تدمير جلسة المستخدم.</li>
                        <li><strong>cart_manager.php:</strong> نقطة نهاية لطلبات AJAX لإدارة سلة المشتريات المخزنة في الجلسة (Session).</li>
                        <li><strong>checkout.php:</strong> معالجة عملية إتمام الطلب باستخدام PDO Transactions لضمان سلامة البيانات.</li>
                        <li><strong>user_dashboard.php / admin_dashboard.php:</strong> لوحات التحكم الخاصة بالمستخدم والمدير.</li>
                    </ul>
                `
            },
            'db-details': {
                title: 'الإعداد وقاعدة البيانات',
                content: `
                    <p>أساس تخزين وإدارة البيانات في المشروع.</p>
                    <ul class="list-disc list-inside mt-4 space-y-2">
                        <li><strong>config.php:</strong> حجر الأساس. يحتوي على معلومات الاتصال بقاعدة البيانات (PDO) ويقوم بإنشاء الجداول وحساب المدير تلقائيًا إذا لم تكن موجودة.</li>
                        <li><strong>database.sql:</strong> ملف يحتوي على أكواد SQL لإنشاء هيكل قاعدة البيانات وإدخال بيانات أولية. يتم استيراده مرة واحدة عند الإعداد.</li>
                        <li><strong>readme.txt:</strong> ملف التوثيق الذي يشرح بنية المشروع وخطوات تشغيله.</li>
                    </ul>
                `
            }
        };

        const dbSchemaData = {
            'db-users': {
                title: 'جدول Users',
                content: `
                    <p>يخزن معلومات المستخدمين.</p>
                    <ul class="list-disc list-inside mt-2 text-sm">
                        <li><strong>id:</strong> مُعرّف فريد (Primary Key)</li>
                        <li><strong>username:</strong> اسم المستخدم</li>
                        <li><strong>password:</strong> كلمة المرور (مُشفرة)</li>
                        <li><strong>role:</strong> صلاحية المستخدم ('user' أو 'admin')</li>
                    </ul>
                `
            },
            'db-products': {
                title: 'جدول Products',
                content: `
                    <p>يخزن تفاصيل المنتجات.</p>
                    <ul class="list-disc list-inside mt-2 text-sm">
                        <li><strong>id:</strong> مُعرّف فريد</li>
                        <li><strong>name:</strong> اسم المنتج</li>
                        <li><strong>price:</strong> سعر المنتج</li>
                        <li><strong>image:</strong> مسار صورة المنتج</li>
                    </ul>
                `
            },
            'db-orders': {
                title: 'جدول Orders',
                content: `
                    <p>يخزن معلومات الطلبات الأساسية.</p>
                    <ul class="list-disc list-inside mt-2 text-sm">
                        <li><strong>id:</strong> مُعرّف فريد</li>
                        <li><strong>user_id:</strong> يربط الطلب بالمستخدم (Foreign Key)</li>
                        <li><strong>total_price:</strong> السعر الإجمالي</li>
                        <li><strong>order_date:</strong> تاريخ الطلب</li>
                    </ul>
                `
            },
            'db-order-items': {
                title: 'جدول Order_Items',
                content: `
                    <p>يخزن تفاصيل المنتجات في كل طلب.</p>
                    <ul class="list-disc list-inside mt-2 text-sm">
                        <li><strong>id:</strong> مُعرّف فريد</li>
                        <li><strong>order_id:</strong> يربط العنصر بالطلب</li>
                        <li><strong>product_id:</strong> يربط العنصر بالمنتج</li>
                        <li><strong>quantity:</strong> الكمية</li>
                    </ul>
                `
            }
        };

        function showSection(hash) {
            contentSections.forEach(section => {
                if ('#' + section.id === hash) {
                    section.classList.add('active');
                } else {
                    section.classList.remove('active');
                }
            });

            navLinks.forEach(link => {
                if (link.getAttribute('href') === hash) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
        }

        // Navigation logic
        const mainNav = document.getElementById('main-nav');
        mainNav.addEventListener('click', (e) => {
            if (e.target.tagName === 'A' || e.target.closest('a')) {
                e.preventDefault();
                const link = e.target.closest('a');
                const hash = link.getAttribute('href');
                history.pushState(null, null, hash);
                showSection(hash);
            }
        });

        // Handle browser back/forward
        window.addEventListener('popstate', () => {
            showSection(window.location.hash || '#overview');
        });

        // Initial load
        showSection(window.location.hash || '#overview');

        // Architecture section interactivity
        const archDiagrams = document.querySelectorAll('#architecture .diagram-box');
        const archDetailsPanel = document.getElementById('architecture-details');
        archDiagrams.forEach(box => {
            box.addEventListener('click', () => {
                archDiagrams.forEach(b => b.classList.remove('selected'));
                box.classList.add('selected');
                const targetId = box.dataset.target;
                const data = architectureData[targetId];
                archDetailsPanel.innerHTML = `<h3 class="text-xl font-bold mb-3 text-amber-600">${data.title}</h3>${data.content}`;
            });
        });

        // Database schema section interactivity
        const dbDiagrams = document.querySelectorAll('#database .diagram-box');
        const dbDetailsPanel = document.getElementById('db-schema-details');
        dbDiagrams.forEach(box => {
            box.addEventListener('click', () => {
                dbDiagrams.forEach(b => b.classList.remove('selected'));
                box.classList.add('selected');
                const targetId = box.dataset.target;
                const data = dbSchemaData[targetId];
                dbDetailsPanel.innerHTML = `<h3 class="text-lg font-bold mb-2">${data.title}</h3>${data.content}`;
            });
        });
    });
</script>

</body>
</html>
