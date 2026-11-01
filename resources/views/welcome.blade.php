<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="عُهدة منصة لمشاركة الأدوات واستعارتها مجاناً. استكشف، اطلب، واستلم الأداة ثم أعدها بموعدها.">
<title>عُهدة — المشاركة تبدأ بأداة</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
.ohda-welcome{--green:#164e40;--ink:#19372f;--muted:#61736b;--line:#bdc9c1;font-family:Tahoma,Arial,sans-serif;background:#f1f3ef;color:var(--ink);margin:0}.ohda-welcome *{box-sizing:border-box}.ohda-welcome [x-cloak]{display:none!important}.ohda-welcome :focus-visible{outline:3px solid #34876d;outline-offset:4px}.ow-wrap{width:min(1200px,calc(100% - 40px));margin:auto}.ow-nav{background:#fff;border-bottom:1px solid var(--line)}.ow-nav-inner{min-height:88px;display:flex;direction:ltr;align-items:center;justify-content:space-between;gap:24px}.ow-brand{display:flex;align-items:center;gap:10px;font-size:29px;font-weight:bold;direction:rtl}.ow-mark{display:grid;place-items:center;background:var(--green);color:#e5efc6;width:43px;height:43px;border-radius:14px 14px 4px 14px}.ow-links{display:flex;align-items:center;gap:26px;direction:rtl;font-size:14px;font-weight:bold}.ow-links a:hover,.ow-footer a:hover{color:#43846c}.ow-button{display:inline-flex;justify-content:center;align-items:center;gap:12px;background:var(--green);color:#fff!important;padding:14px 22px;border-radius:9px;font-weight:bold;font-size:14px;border:1px solid transparent;transition:background .2s,transform .2s}.ow-button:hover{background:#24624f;transform:translateY(-2px)}.ow-button.light{background:#e7efca;color:#163f32!important}.ow-menu{display:none;border:1px solid var(--line);padding:10px 15px;border-radius:8px}.ow-mobile{padding:10px 0 22px;display:grid;gap:15px}.ow-hero{position:relative;isolation:isolate;min-height:610px;background:#dce4d7;overflow:hidden}.ow-art{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:-2}.ow-hero:after{content:'';position:absolute;inset:0;background:linear-gradient(90deg,rgba(14,42,33,.97) 0%,rgba(14,42,33,.9) 35%,rgba(14,42,33,.1) 76%);z-index:-1}.ow-hero-inner{min-height:610px;display:flex;align-items:center;justify-content:flex-end}.ow-hero-copy{width:49%;text-align:right;color:#fff;padding:64px 0}.ow-kicker{display:block;font-size:12px;letter-spacing:1px;font-weight:bold;color:#5f7c69;margin-bottom:16px}.ow-hero .ow-kicker{color:#dbe9b6}.ow-hero h1{font-size:clamp(35px,4.1vw,59px);font-weight:bold;line-height:1.45;margin:0 0 20px}.ow-hero h1 span{color:#dce9b7}.ow-hero-copy p{font-size:16px;line-height:2.1;color:#e0e9e1;max-width:470px;margin-bottom:28px}.ow-hero-note{display:block;font-size:12px;color:#ccdacd;margin-top:18px}.ow-section{padding:90px 0;scroll-margin-top:24px}.ow-heading{font-size:clamp(26px,3vw,38px);font-weight:bold;line-height:1.6;margin-bottom:12px}.ow-subtitle{font-size:15px;color:var(--muted);line-height:1.9}.ow-center{text-align:center}.ow-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:42px}.ow-card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:30px;transition:transform .25s,box-shadow .25s}.ow-card:hover{transform:translateY(-5px);box-shadow:0 15px 40px #163f3210}.ow-card-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:30px}.ow-card-top svg{width:42px;height:42px;stroke:#25624f}.ow-number{font-size:30px;color:#84978b;font-weight:bold}.ow-card h3{font-size:21px;font-weight:bold;margin-bottom:12px}.ow-card p{font-size:14px;color:var(--muted);line-height:2}.ow-faq-area{background:#e5ebe3;border-block:1px solid var(--line)}.ow-faq-grid{display:grid;grid-template-columns:1fr 1.5fr;gap:70px;align-items:start}.ow-faq-list{border-top:1px solid #aabaac}.ow-faq{border-bottom:1px solid #aabaac}.ow-faq button{display:flex;align-items:center;justify-content:space-between;gap:20px;width:100%;text-align:right;padding:23px 0;font-size:16px;font-weight:bold}.ow-plus{font-size:26px;line-height:1;transition:transform .3s}.ow-plus.open{transform:rotate(45deg)}.ow-answer{display:grid;grid-template-rows:0fr;transition:grid-template-rows .35s ease,opacity .35s;opacity:0}.ow-answer.open{grid-template-rows:1fr;opacity:1}.ow-answer>div{min-height:0;overflow:hidden}.ow-answer p{padding:0 0 23px;font-size:14px;line-height:2;color:#52675b}.ow-contact-grid{display:grid;grid-template-columns:1.15fr 1fr;gap:60px;align-items:start;margin-top:35px}.ow-form{background:#fff;border:1px solid var(--line);border-radius:18px;padding:30px}.ow-field{margin-bottom:20px}.ow-field label{display:block;font-size:13px;font-weight:bold;margin-bottom:9px}.ow-field input,.ow-field textarea{display:block;width:100%;border:1px solid #aebaaf;border-radius:8px;background:#fafbf9;padding:12px;color:#19372f;font:inherit;font-size:14px}.ow-field input:focus,.ow-field textarea:focus{border-color:#28745a;--tw-ring-color:#28745a}.ow-field textarea{resize:vertical}.ow-error{color:#b42318;font-size:12px;line-height:1.8;margin-top:6px}.ow-info{padding:22px 0}.ow-info h3{font-size:25px;font-weight:bold;line-height:1.6;margin-bottom:18px}.ow-info p{color:var(--muted);font-size:14px;line-height:2}.ow-info-row{border-top:1px solid var(--line);padding:23px 0;margin-top:20px}.ow-info-row strong{display:block;font-size:13px;margin-bottom:10px}.ow-email{overflow-wrap:anywhere;color:var(--green);font-weight:bold}.ow-alert{padding:16px;border:1px solid #87b29a;background:#e8f3e9;border-radius:10px;line-height:1.9;margin-bottom:20px}.ow-footer{background:#123b30;color:#e1e9df;padding:40px 0 22px}.ow-footer-main{display:flex;align-items:center;justify-content:space-between;gap:30px;flex-wrap:wrap;padding-bottom:30px}.ow-footer-links{display:flex;flex-wrap:wrap;gap:24px;font-size:13px}.ow-footer-bottom{border-top:1px solid #45695b;padding-top:20px;font-size:12px;color:#bbcdbf}.ow-top{position:fixed;bottom:24px;left:24px;z-index:20;background:#fff;border:1px solid #92aa98;color:#164e40;width:46px;height:46px;border-radius:50%;box-shadow:0 4px 20px #123b3020;font-size:24px}.ow-reveal{transition:opacity .7s ease,transform .7s ease}.ow-reveal.ow-pending{opacity:0;transform:translateY(24px)}
@media(max-width:800px){.ow-links{display:none}.ow-menu{display:block}.ow-nav-inner{min-height:76px}.ow-hero,.ow-hero-inner{min-height:570px}.ow-hero-copy{width:75%}.ow-hero:after{background:linear-gradient(90deg,rgba(14,42,33,.96),rgba(14,42,33,.8) 65%,rgba(14,42,33,.3))}.ow-cards{grid-template-columns:1fr}.ow-faq-grid,.ow-contact-grid{grid-template-columns:1fr;gap:30px}.ow-section{padding:60px 0}.ow-card-top{margin-bottom:18px}}
@media(max-width:480px){.ow-hero-copy{width:100%}.ow-wrap{width:calc(100% - 32px)}.ow-hero-copy p{font-size:14px}.ow-form{padding:22px}.ow-top{left:14px;bottom:14px}}
@media(prefers-reduced-motion:reduce){.ohda-welcome *{transition:none!important;animation:none!important}.ow-reveal.ow-pending{opacity:1;transform:none}}
.ow-account-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    color: var(--green);
    transition: background-color .2s ease, transform .2s ease;
}

.ow-account-icon:hover {
    background-color: #e5ebe3;
    transform: translateY(-2px);
}
</style>
</head>
<body class="ohda-welcome" id="page-top">
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:p-4">انتقل إلى المحتوى</a>
<header class="ow-nav" x-data="{ menu: false }">
 <div class="ow-wrap ow-nav-inner">
  <a class="ow-brand" href="{{ route('home') }}" aria-label="عُهدة — الرئيسية"><span class="ow-mark" aria-hidden="true">ع</span>عُهدة</a>
  <nav class="ow-links" aria-label="القائمة الرئيسية">
   @auth <a href="{{ route('profile.edit') }}" class="ow-button">ملفي الشخصي</a> @else
<a href="{{ route('register') }}"
   class="ow-account-icon"
   aria-label="إنشاء حساب"
   title="إنشاء حساب">
    <svg xmlns="http://www.w3.org/2000/svg"
         width="25" height="25"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.8"
         stroke-linecap="round"
         stroke-linejoin="round"
         aria-hidden="true">
        <circle cx="9" cy="7" r="4" />
        <path d="M2 21v-2a7 7 0 0 1 14 0v2" />
        <path d="M19 8v6M16 11h6" />
    </svg>
</a>
   @endauth
    <a href="{{ route('items.index') }}">الأدوات</a><a href="#contact">تواصل مع الإدارة</a><a href="#faq">الأسئلة الشائعة</a>
  </nav>
  <button class="ow-menu" type="button" @click="menu = !menu" :aria-expanded="menu" aria-controls="mobile-navigation">القائمة ☰</button>
 </div>
 <nav id="mobile-navigation" class="ow-wrap ow-mobile" x-cloak x-show="menu" @click="if ($event.target.closest('a')) menu = false" aria-label="قائمة الهاتف">
  @auth <a href="{{ route('profile.edit') }}">ملفي الشخصي</a> @else
<a href="{{ route('register') }}"
   class="ow-account-icon"
   aria-label="إنشاء حساب"
   title="إنشاء حساب">
    <svg xmlns="http://www.w3.org/2000/svg"
         width="25" height="25"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.8"
         stroke-linecap="round"
         stroke-linejoin="round"
         aria-hidden="true">
        <circle cx="9" cy="7" r="4" />
        <path d="M2 21v-2a7 7 0 0 1 14 0v2" />
        <path d="M19 8v6M16 11h6" />
    </svg>
</a>
  @endauth
    <a href="{{ route('items.index') }}">الأدوات</a><a href="#contact">تواصل مع الإدارة</a><a href="#faq">الأسئلة الشائعة</a>
</nav>
</header>
<main id="main">
<section class="ow-hero" aria-labelledby="hero-title">
<!-- رسم توضيحي أصلي لأدوات المشاركة، لا يحتاج تحميل صور خارجية. -->
<svg class="ow-art" viewBox="0 0 1440 650" preserveAspectRatio="xMidYMid slice" role="img" aria-label="أدوات منزلية وكاميرا ونبتة على رف، تعبيراً عن مشاركة الأدوات">
 <defs><linearGradient id="wall" x2="0" y2="1"><stop stop-color="#e1e8d7"/><stop offset="1" stop-color="#b8c8b1"/></linearGradient><linearGradient id="wood"><stop stop-color="#c4ab7e"/><stop offset="1" stop-color="#e6d1ac"/></linearGradient></defs>
 <path fill="url(#wall)" d="M0 0h1440v650H0z"/><circle cx="1100" cy="260" r="245" fill="#eaf0e2" opacity=".6"/>
 <path d="M710 490h730v32H710z" fill="url(#wood)"/><path d="M760 522h25v128h-25zm575 0h25v128h-25z" fill="#8d977e"/>
 <g transform="translate(825 235) rotate(-8 110 100)"><rect x="8" y="25" width="204" height="120" rx="24" fill="#346b57"/><path d="M80 145h70l-12 115H75z" fill="#254b3d"/><rect x="67" y="245" width="100" height="29" rx="9" fill="#163c30"/><rect x="-26" y="48" width="46" height="73" rx="10" fill="#34473d"/><path d="M-70 70h44v28h-44z" fill="#8b978d"/><path d="M38 53h100m-100 18h100" stroke="#87af91" stroke-width="7"/><path d="M163 47v65" stroke="#d5dfa8" stroke-width="14"/></g>
 <g transform="translate(1080 355)"><rect width="217" height="128" rx="17" fill="#384b43"/><path d="M24 0v-22h55V0" fill="#384b43"/><circle cx="119" cy="63" r="51" fill="#aeb9a7"/><circle cx="119" cy="63" r="39" fill="#1b342d"/><circle cx="119" cy="63" r="24" fill="#42685b"/><circle cx="109" cy="52" r="9" fill="#b1cdad"/><rect x="20" y="17" width="33" height="15" rx="4" fill="#c9d5b9"/></g>
 <g transform="translate(1320 300)"><path d="M0 120h100l-14 68H14z" fill="#c68861"/><path d="M48 130V-80" stroke="#416b45" stroke-width="7"/><path d="M49 40C-33 30-14-37 49 8M49 5c80-10 81-75 1-40M49 80C-26 77-30 20 49 49" fill="#568258"/></g>
 <g transform="translate(1070 128) rotate(18)"><path d="M0 0h140v24H0z" fill="#53695a"/><path d="M55 20h25v145H55z" fill="#bc8b59"/></g>
 <path d="M770 580h480" stroke="#aebca4" stroke-width="3"/>
</svg>
<div class="ow-wrap ow-hero-inner"><div class="ow-hero-copy">
 <span class="ow-kicker">أداة منك، فائدة لغيرك</span><h1 id="hero-title">أشياء نحتاجها.<br><span>مو شرط نملكها.</span></h1>
 <p>عُهدة تجمعنا على المشاركة. استعر الأداة اللي تحتاجها مجاناً، أو شارك أدواتك حتى يستفيد منها غيرك، بمدة واضحة وطلب تتابعه من البداية للإرجاع.</p>
 <a href="{{ route('items.index') }}" class="ow-button light">استكشاف الأدوات <span aria-hidden="true">←</span></a>
 <span class="ow-hero-note">إعارة مجانية · موافقة صاحب الأداة · التزام بموعد الإرجاع</span>
</div></div>
</section>
<section class="ow-section ow-wrap ow-reveal" aria-labelledby="how-title">
 <div class="ow-center"><span class="ow-kicker">المشاركة أبسط مما تتصور</span><h2 id="how-title" class="ow-heading">ثلاث خطوات، وفائدة للجميع</h2><p class="ow-subtitle">من أداة تحتاجها اليوم، إلى تجربة مشاركة تستحق تتكرر.</p></div>
 <div class="ow-cards">
 @foreach ([['01','استكشف واختَر','تصفّح الأدوات، واقرأ حالتها وشروط استخدامها ومكان الاستلام.'],['02','اطلب وحدّد المدة','أرسل طلبك بالتواريخ المناسبة وانتظر موافقة صاحب الأداة.'],['03','استلم ورجّع بأمانة','حافظ على الأداة ووثّق التسليم والإرجاع، ثم قيّم تجربتك بعد اكتمال الاستعارة.']] as [$number,$title,$description])
 <article class="ow-card"><div class="ow-card-top"><svg viewBox="0 0 48 48" fill="none" stroke-width="2" aria-hidden="true">@if($number === '01')<circle cx="21" cy="21" r="13"/><path d="m31 31 11 11M14 21h14m-7-7v14"/>@elseif($number === '02')<rect x="8" y="10" width="32" height="31" rx="5"/><path d="M8 20h32M16 6v9m16-9v9m-17 15 6 6 12-12"/>@else<path d="m7 17 17-9 17 9-17 9zm0 0v19l17 8 17-8V17M24 26v18"/>@endif</svg><span class="ow-number">{{ $number }}</span></div><h3>{{ $title }}</h3><p>{{ $description }}</p></article>
 @endforeach
 </div>
</section>
<section id="faq" class="ow-section ow-faq-area"><div class="ow-wrap ow-faq-grid ow-reveal">
 <div><span class="ow-kicker">قبل أول استعارة</span><h2 class="ow-heading">تسأل؟<br>نوضّح لك.</h2><p class="ow-subtitle">إجابات مختصرة تساعدك تبدأ.<br>وعندك سؤال ثاني؟ <a href="#contact" class="underline text-emerald-800">تواصل ويانا.</a></p></div>
 <div class="ow-faq-list" x-data="{ active: null }">
 @foreach ([['هل الإعارة مجانية فعلاً؟','نعم، الإعارة على عُهدة مجانية. لا يوجد نظام دفع أو أسعار تأجير داخل الموقع.'],['هل إرسال الطلب يحجز الأداة؟','لا، الطلب يبقى بانتظار الموافقة. تُحجز الفترة بعد موافقة صاحب الأداة، ويمنع النظام قبول فترات متداخلة لنفس الأداة.'],['شلون يتم الاستلام والإرجاع؟','راجع منطقة الاستلام ونسّق التفاصيل مع صاحب الأداة. يتم توثيق التسليم والإرجاع وحالة الأداة؛ الموقع لا يوفّر خدمة توصيل.'],['أكدر أشارك أداة عندي؟','أكيد. بعد تسجيل الدخول، أضف الأداة وصورتها ووصفها وقواعد استخدامها والحد الأقصى لمدة استعارتها.'],['شنو يصير إذا احتجت ألغي الطلب؟','تقدر تلغي الطلب بالحالات المسموحة قبل التسليم. بعد بدء الاستعارة، لازم يتم الإرجاع لإكمالها.']] as [$question,$answer])
 <div class="ow-faq"><h3><button type="button" id="faq-button-{{ $loop->index }}" aria-controls="faq-answer-{{ $loop->index }}" :aria-expanded="active === {{ $loop->index }}" @click="active = active === {{ $loop->index }} ? null : {{ $loop->index }}">{{ $question }}<span aria-hidden="true" class="ow-plus" :class="{ 'open': active === {{ $loop->index }} }">+</span></button></h3><div id="faq-answer-{{ $loop->index }}" role="region" aria-labelledby="faq-button-{{ $loop->index }}" :aria-hidden="active !== {{ $loop->index }}" class="ow-answer" :class="{ 'open': active === {{ $loop->index }} }"><div><p>{{ $answer }}</p></div></div></div>
 @endforeach
 </div>
</div></section>
<section id="contact" class="ow-section ow-wrap ow-reveal" aria-labelledby="contact-title">
 <span class="ow-kicker">نسمع منك</span><h2 id="contact-title" class="ow-heading">خلّينا على تواصل</h2><p class="ow-subtitle">سؤال، اقتراح، أو مشكلة باستخدام الموقع؟ اكتب للإدارة.</p>
 <div class="ow-contact-grid">
  <form class="ow-form" method="POST" action="{{ route('contact.store') }}">
   @csrf
   @if(session('contact_success'))<p role="status" class="ow-alert">{{ session('contact_success') }}</p>@endif
   @error('contact')<p role="alert" class="ow-error">{{ $message }}</p>@enderror
   <div class="ow-field"><label for="contact-name">الاسم</label><input id="contact-name" name="name" required maxlength="100" autocomplete="name" value="{{ old('name', auth()->user()?->name) }}">@error('name')<p class="ow-error">{{ $message }}</p>@enderror</div>
   <div class="ow-field"><label for="contact-email">البريد الإلكتروني</label><input id="contact-email" type="email" dir="ltr" name="email" required maxlength="254" autocomplete="email" value="{{ old('email', auth()->user()?->email) }}">@error('email')<p class="ow-error">{{ $message }}</p>@enderror</div>
   <div class="ow-field"><label for="contact-message">رسالتك</label><textarea id="contact-message" name="message" required minlength="10" maxlength="3000" rows="5" placeholder="شلون نكدر نساعدك؟">{{ old('message') }}</textarea>@error('message')<p class="ow-error">{{ $message }}</p>@enderror</div>
   <div hidden aria-hidden="true"><label for="contact-website">اترك هذا الحقل فارغاً</label><input id="contact-website" name="website" tabindex="-1" autocomplete="off"></div>
   <button type="submit" class="ow-button w-full">إرسال الرسالة <span aria-hidden="true">←</span></button><p class="mt-3 text-xs leading-6 text-gray-600">تصل رسالتك وبريدك إلى الإدارة للرد عليك. لا تكتب كلمات مرور أو بيانات حساسة.</p>
  </form>
  <aside class="ow-info"><h3>مجتمع أحلى،<br>بمشاركتك وملاحظاتك.</h3><p>إذا واجهتك مشكلة بطلب استعارة، اذكر رقم الطلب ووصف المشكلة حتى تكون التفاصيل واضحة للإدارة.</p>
   <div class="ow-info-row"><strong>البريد الإلكتروني للإدارة</strong><a class="ow-email" href="mailto:{{ config('contact.email', config('mail.from.address')) }}"><bdi>{{ config('contact.email', config('mail.from.address')) }}</bdi></a></div>
   <div class="ow-info-row"><strong>بخصوص الاستلام والإرجاع</strong><p>تفاصيل الاستلام تُنسّق مع صاحب الأداة. فورمة التواصل مخصّصة للاستفسارات وملاحظات استخدام الموقع.</p></div>
   <div class="ow-info-row"><strong>مشاركة مجانية، ومسؤولية مشتركة</strong><p>نحافظ على الأدوات ونلتزم بالمواعيد حتى تبقى المشاركة مفيدة للجميع.</p></div>
  </aside>
 </div>
</section>
</main>
<footer class="ow-footer"><div class="ow-wrap"><div class="ow-footer-main"><a href="{{ route('home') }}" class="ow-brand"><span class="ow-mark" aria-hidden="true">ع</span>عُهدة</a><nav aria-label="روابط التذييل" class="ow-footer-links"><a href="{{ route('items.index') }}">الأدوات</a><a href="#faq">الأسئلة الشائعة</a><a href="#contact">تواصل مع الإدارة</a>@auth<a href="{{ route('profile.edit') }}">ملفي الشخصي</a>@else<a href="{{ route('register') }}">إنشاء حساب</a><a href="{{ route('login') }}">تسجيل الدخول</a>@endauth</nav></div><p class="ow-footer-bottom">عُهدة © {{ date('Y') }} — أدوات نتشاركها مجاناً، ومسؤولية نحافظ عليها.</p></div></footer>
<a href="#page-top" class="ow-top flex items-center justify-center" aria-label="العودة إلى أعلى الصفحة">↑</a>
<script>
(() => {
 const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
 if (!reduced && 'IntersectionObserver' in window) {
  const observer = new IntersectionObserver(entries => entries.forEach(entry => {
   if (entry.isIntersecting) { entry.target.classList.remove('ow-pending'); observer.unobserve(entry.target); }
  }), { threshold: 0.08 });
  document.querySelectorAll('.ow-reveal').forEach(el => {
   if (el.getBoundingClientRect().top > window.innerHeight) { el.classList.add('ow-pending'); observer.observe(el); }
  });
 }
 document.querySelectorAll('a[href^="#"]').forEach(link => link.addEventListener('click', event => {
  const target = document.getElementById(link.getAttribute('href').slice(1));
  if (!target) return;
  event.preventDefault(); target.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
  if (!target.hasAttribute('tabindex')) target.setAttribute('tabindex', '-1');
  target.focus({ preventScroll: true });
 }));
})();
</script>
</body>
</html>
