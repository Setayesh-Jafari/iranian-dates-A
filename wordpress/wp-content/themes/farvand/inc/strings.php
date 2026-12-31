<?php
/** Small bilingual UI dictionary; editorial content is translated as posts. */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function farvand_language() {
    if ( function_exists( 'pll_current_language' ) ) {
        $language = pll_current_language( 'slug' );
        if ( in_array( $language, array( 'en', 'fa' ), true ) ) {
            return $language;
        }
    }
    if ( function_exists( 'determine_locale' ) && str_starts_with( determine_locale(), 'fa' ) ) {
        return 'fa';
    }
    return 'en';
}

function farvand_is_farsi() {
    return 'fa' === farvand_language();
}

function farvand_text( $key ) {
    $strings = array(
        'skip' => array( 'en' => 'Skip to content', 'fa' => 'رفتن به محتوای اصلی' ),
        'nav_products' => array( 'en' => 'Varieties', 'fa' => 'انواع خرما' ),
        'nav_story' => array( 'en' => 'Our story', 'fa' => 'داستان ما' ),
        'nav_packaging' => array( 'en' => 'Packaging', 'fa' => 'بسته‌بندی' ),
        'nav_insights' => array( 'en' => 'Insights', 'fa' => 'دانشنامه' ),
        'nav_contact' => array( 'en' => 'Contact', 'fa' => 'تماس با ما' ),
        'nav_quote' => array( 'en' => 'Request a quote', 'fa' => 'درخواست قیمت' ),
        'menu_open' => array( 'en' => 'Open navigation menu', 'fa' => 'باز کردن منو' ),
        'menu_close' => array( 'en' => 'Close navigation menu', 'fa' => 'بستن منو' ),
        'hero_eyebrow' => array( 'en' => 'FARVAND · IRANIAN DATES', 'fa' => 'فروند · خرمای ایرانی' ),
        'hero_title' => array( 'en' => 'A harvest shaped by place.', 'fa' => 'خرمایی با ریشه در سرزمین آفتاب.' ),
        'hero_copy' => array( 'en' => 'Seven Iranian date varieties, presented for importers, wholesalers and distributors. Tell us the variety, pack format, volume and destination — we will prepare a quotation around your requirements.', 'fa' => 'هفت رقم خرمای ایرانی برای واردکنندگان، عمده‌فروشان و توزیع‌کنندگان. نوع خرما، بسته‌بندی، مقدار و مقصد را بگویید تا پیش‌فاکتور متناسب با نیازتان آماده شود.' ),
        'hero_primary' => array( 'en' => 'Explore the varieties', 'fa' => 'آشنایی با انواع خرما' ),
        'hero_secondary' => array( 'en' => 'Request a quotation', 'fa' => 'درخواست پیش‌فاکتور' ),
        'hero_note' => array( 'en' => 'For trade inquiries · No online checkout', 'fa' => 'ویژهٔ درخواست‌های تجاری · بدون پرداخت آنلاین' ),
        'range_eyebrow' => array( 'en' => 'THE FARVAND RANGE', 'fa' => 'سبد محصولات فروند' ),
        'range_title' => array( 'en' => 'Seven varieties. A clearer starting point.', 'fa' => 'هفت رقم خرما؛ نقطهٔ شروعی روشن‌تر.' ),
        'range_copy' => array( 'en' => 'Compare the varieties and tell us which specifications, formats and destination matter to your business.', 'fa' => 'ارقام خرما را مقایسه کنید و بگویید کدام مشخصات، بسته‌بندی و مقصد برای کسب‌وکار شما اهمیت دارد.' ),
        'view_range' => array( 'en' => 'View all varieties', 'fa' => 'مشاهدهٔ همهٔ ارقام' ),
        'origin_label' => array( 'en' => 'Listed origin', 'fa' => 'مبدأ درج‌شده در کاتالوگ' ),
        'story_eyebrow' => array( 'en' => 'A HUMAN BEGINNING', 'fa' => 'آغاز یک همراهی' ),
        'story_title' => array( 'en' => 'A partnership built on trust.', 'fa' => 'همکاری‌ای بر پایهٔ اعتماد.' ),
        'story_copy' => array( 'en' => 'Our story began when three people with different backgrounds met at the Isfahan Chamber of Commerce. A shared belief in trade, hospitality and lasting relationships became the foundation of Farvand.', 'fa' => 'داستان ما زمانی آغاز شد که سه نفر با پیشینه‌های متفاوت در اتاق بازرگانی اصفهان با یکدیگر آشنا شدند. باور مشترک به تجارت، مهمان‌نوازی و رابطه‌های ماندگار، پایهٔ شکل‌گیری فروند شد.' ),
        'story_link' => array( 'en' => 'Read about Farvand', 'fa' => 'بیشتر دربارهٔ فروند' ),
        'journal_eyebrow' => array( 'en' => 'FIELD NOTES', 'fa' => 'یادداشت‌های تخصصی' ),
        'journal_title' => array( 'en' => 'Useful knowledge for date buyers.', 'fa' => 'دانشی کاربردی برای خریداران خرما.' ),
        'journal_copy' => array( 'en' => 'Practical notes on Iranian varieties, specifications, packing and the export inquiry process.', 'fa' => 'نکته‌های کاربردی دربارهٔ ارقام خرمای ایران، مشخصات، بسته‌بندی و روند درخواست صادراتی.' ),
        'journal_link' => array( 'en' => 'Visit the insights library', 'fa' => 'ورود به دانشنامه' ),
        'process_eyebrow' => array( 'en' => 'A CLEAR NEXT STEP', 'fa' => 'گام بعدی، روشن و ساده' ),
        'process_title' => array( 'en' => 'From first inquiry to a clear quotation.', 'fa' => 'از نخستین استعلام تا پیش‌فاکتوری روشن.' ),
        'step_one' => array( 'en' => 'Inquiry', 'fa' => 'درخواست' ),
        'step_one_copy' => array( 'en' => 'Choose a variety, pack format, quantity and destination.', 'fa' => 'نوع خرما، بسته‌بندی، مقدار و مقصد را انتخاب کنید.' ),
        'step_two' => array( 'en' => 'Quotation', 'fa' => 'پیش‌فاکتور' ),
        'step_two_copy' => array( 'en' => 'Confirm the specification and offer together with our team.', 'fa' => 'مشخصات و پیشنهاد را با تیم ما نهایی کنید.' ),
        'step_three' => array( 'en' => 'Preparation', 'fa' => 'آماده‌سازی' ),
        'step_three_copy' => array( 'en' => 'Confirm product and packing details against the agreed specification before any commitment.', 'fa' => 'پیش از هر تعهد، جزئیات محصول و بسته‌بندی را با مشخصات توافق‌شده تطبیق دهید.' ),
        'step_four' => array( 'en' => 'Delivery planning', 'fa' => 'برنامه‌ریزی تحویل' ),
        'step_four_copy' => array( 'en' => 'Discuss delivery terms for the destination and order; confirm availability in writing.', 'fa' => 'شرایط تحویل را برای مقصد و سفارش بررسی کنید و امکان‌پذیری را کتبی تأیید کنید.' ),
        'trust_eyebrow' => array( 'en' => 'A GLIMPSE BEHIND THE CATALOGUE', 'fa' => 'نگاهی به پشت صحنهٔ کاتالوگ' ),
        'trust_title' => array( 'en' => 'A closer look at dates and handling.', 'fa' => 'نگاهی نزدیک به خرما و مراحل آماده‌سازی.' ),
        'trust_copy' => array( 'en' => 'Selected documentary photographs, shown for visual context only. They do not establish ownership of a facility, production capacity or a product specification.', 'fa' => 'گزیده‌ای از تصاویر مستند که صرفاً برای نمایش بصری آمده‌اند. این تصاویر مالکیت محل، ظرفیت تولید یا مشخصات محصول را اثبات نمی‌کنند.' ),
        'trust_image_one' => array( 'en' => 'Dates during handling and selection', 'fa' => 'خرما در مرحلهٔ آماده‌سازی و انتخاب' ),
        'trust_image_two' => array( 'en' => 'Date trays prepared for review', 'fa' => 'سینی‌های خرما برای بررسی و انتخاب' ),
        'trust_image_three' => array( 'en' => 'Processing equipment', 'fa' => 'تجهیزات آماده‌سازی و فرآوری' ),
        'cta_title' => array( 'en' => 'Let’s talk about your next order.', 'fa' => 'دربارهٔ سفارش بعدی‌تان گفت‌وگو کنیم.' ),
        'cta_copy' => array( 'en' => 'Share your destination, volume and preferred pack format. We will discuss the specifications and prepare a quotation.', 'fa' => 'مقصد، مقدار و بسته‌بندی موردنظرتان را بفرستید تا مشخصات را بررسی و پیش‌فاکتور آماده کنیم.' ),
        'quote' => array( 'en' => 'Start an inquiry', 'fa' => 'ثبت درخواست قیمت' ),
        'contact_email' => array( 'en' => 'Email', 'fa' => 'ایمیل' ),
        'contact_phone' => array( 'en' => 'Phone / WhatsApp', 'fa' => 'تلفن / واتس‌اپ' ),
        'contact_title' => array( 'en' => 'Talk to the Farvand team.', 'fa' => 'با تیم فروند گفت‌وگو کنید.' ),
        'contact_copy' => array( 'en' => 'For date-variety questions, packaging discussions or a business quotation, send us your requirements and preferred contact details.', 'fa' => 'برای پرسش دربارهٔ ارقام خرما، گفت‌وگو دربارهٔ بسته‌بندی یا دریافت پیش‌فاکتور، نیازها و راه ارتباطی دلخواهتان را برای ما بفرستید.' ),
        'packaging_eyebrow' => array( 'en' => 'PACKING FOR YOUR REQUIREMENTS', 'fa' => 'بسته‌بندی متناسب با نیاز شما' ),
        'packaging_title' => array( 'en' => 'Packaging & export information', 'fa' => 'اطلاعات بسته‌بندی و صادرات' ),
        'packaging_heading' => array( 'en' => 'Start with the destination and the brief.', 'fa' => 'از مقصد و نیازمندی‌ها شروع کنیم.' ),
        'packaging_copy' => array( 'en' => 'Packaging, labelling, documentation and delivery terms are discussed for each inquiry. Final options depend on the product, order and destination, and must be confirmed in the written quotation.', 'fa' => 'بسته‌بندی، برچسب‌گذاری، اسناد و شرایط تحویل برای هر درخواست بررسی می‌شوند. گزینه‌های نهایی به محصول، سفارش و مقصد بستگی دارند و باید در پیش‌فاکتور کتبی تأیید شوند.' ),
        'pack_options' => array( 'en' => 'Pack formats', 'fa' => 'قالب‌های بسته‌بندی' ),
        'pack_options_copy' => array( 'en' => 'The catalogue describes retail packs from 250 g to 5 kg, plus bulk formats. Availability and materials are confirmed per order.', 'fa' => 'کاتالوگ بسته‌های خرده‌فروشی از ۲۵۰ گرم تا ۵ کیلوگرم و قالب‌های فله را شرح می‌دهد. موجودی و جنس بسته‌بندی برای هر سفارش تأیید می‌شود.' ),
        'labelling' => array( 'en' => 'Labelling', 'fa' => 'برچسب‌گذاری' ),
        'labelling_copy' => array( 'en' => 'Share the target-market language, importer details and any buyer-required label text for review before production.', 'fa' => 'زبان بازار مقصد، اطلاعات واردکننده و متن برچسب موردنیاز خریدار را برای بررسی پیش از تولید ارسال کنید.' ),
        'documentation' => array( 'en' => 'Documents', 'fa' => 'اسناد' ),
        'documentation_copy' => array( 'en' => 'List the documents required by your buyer and destination. The available set must be verified for each transaction before it is promised.', 'fa' => 'اسناد موردنیاز خریدار و مقصد را مشخص کنید. امکان ارائهٔ هر سند باید پیش از تعهد، برای هر معامله بررسی شود.' ),
        'logistics' => array( 'en' => 'Delivery & logistics', 'fa' => 'تحویل و لجستیک' ),
        'logistics_copy' => array( 'en' => 'Tell us the destination port or place and preferred trade term. Route, timing and Incoterms are agreed in the quotation; no shipment capability is implied here.', 'fa' => 'بندر یا محل مقصد و شرط تجاری موردنظر را اعلام کنید. مسیر، زمان‌بندی و اینکوترمز در پیش‌فاکتور توافق می‌شوند؛ این صفحه تضمینی دربارهٔ توان ارسال ارائه نمی‌کند.' ),
        'packaging_note' => array( 'en' => 'Catalogue ranges are indicative only. Confirm materials, dimensions, language, food-contact compliance, weights, documents and shipping terms for the specific destination and order.', 'fa' => 'محدوده‌های کاتالوگ صرفاً راهنمای اولیه هستند. جنس، ابعاد، زبان، انطباق مواد در تماس با غذا، وزن، اسناد و شرایط حمل را برای مقصد و سفارش مشخص تأیید کنید.' ),
        'footer_line' => array( 'en' => 'Iranian dates, prepared for a thoughtful trade conversation.', 'fa' => 'خرمای ایرانی؛ آغاز گفت‌وگویی سنجیده برای همکاری.' ),
        'footer_location' => array( 'en' => 'Isfahan, Iran', 'fa' => 'اصفهان، ایران' ),
        'no_products' => array( 'en' => 'The product catalogue is being prepared. Please contact us for current availability.', 'fa' => 'کاتالوگ محصولات در حال آماده‌سازی است. برای آگاهی از موجودی با ما تماس بگیرید.' ),
        'product_details' => array( 'en' => 'Product details', 'fa' => 'مشخصات محصول' ),
        'specification_note' => array( 'en' => 'Typical details from the Farvand catalogue. Confirm final specifications in writing for each order and with any analysis documents supplied.', 'fa' => 'این اطلاعات متداول از کاتالوگ فروند گرفته شده است. مشخصات نهایی را برای هر سفارش کتبی و با اسناد آنالیزی که ارائه می‌شوند تأیید کنید.' ),
        'add_quote' => array( 'en' => 'Add to quote list', 'fa' => 'افزودن به فهرست استعلام' ),
        'added_quote' => array( 'en' => 'Added to your quote list', 'fa' => 'به فهرست استعلام افزوده شد' ),
        'request_title' => array( 'en' => 'Request a quotation', 'fa' => 'درخواست پیش‌فاکتور' ),
        'request_copy' => array( 'en' => 'Tell us what you are sourcing. There is no online payment or checkout on this site.', 'fa' => 'دربارهٔ محصول موردنیازتان بگویید. در این سایت پرداخت یا خرید آنلاین انجام نمی‌شود.' ),
        'field_name' => array( 'en' => 'Full name', 'fa' => 'نام و نام خانوادگی' ),
        'field_company' => array( 'en' => 'Company', 'fa' => 'نام شرکت' ),
        'field_email' => array( 'en' => 'Business email', 'fa' => 'ایمیل کاری' ),
        'field_phone' => array( 'en' => 'Phone / WhatsApp', 'fa' => 'تلفن / واتس‌اپ' ),
        'field_country' => array( 'en' => 'Country', 'fa' => 'کشور' ),
        'field_destination' => array( 'en' => 'Destination / port', 'fa' => 'مقصد / بندر' ),
        'field_message' => array( 'en' => 'Requirements or questions', 'fa' => 'نیازها یا پرسش‌ها' ),
        'field_quantity' => array( 'en' => 'Quantity', 'fa' => 'مقدار' ),
        'field_unit' => array( 'en' => 'Unit', 'fa' => 'واحد' ),
        'unit_kg' => array( 'en' => 'kg', 'fa' => 'کیلوگرم' ),
        'unit_cartons' => array( 'en' => 'Cartons', 'fa' => 'کارتن' ),
        'unit_metric_tons' => array( 'en' => 'Metric tons', 'fa' => 'تن متریک' ),
        'remove_label' => array( 'en' => 'Remove', 'fa' => 'حذف' ),
        'send_request' => array( 'en' => 'Send quotation request', 'fa' => 'ارسال درخواست قیمت' ),
        'privacy_note' => array( 'en' => 'We use these details only to respond to your business inquiry. Do not include payment or sensitive personal information.', 'fa' => 'این اطلاعات فقط برای پاسخ‌گویی به درخواست تجاری شما استفاده می‌شود. اطلاعات پرداخت یا داده‌های شخصی حساس وارد نکنید.' ),
        'privacy_policy' => array( 'en' => 'Read the privacy policy', 'fa' => 'مطالعهٔ سیاست حفظ حریم خصوصی' ),
        'inquiry_success' => array( 'en' => 'Thank you. Your inquiry has been sent; our team will follow up by email.', 'fa' => 'سپاس. درخواست شما ارسال شد و تیم ما از طریق ایمیل پیگیری می‌کند.' ),
        'inquiry_error' => array( 'en' => 'We could not send your inquiry just now. Please try again or email us directly.', 'fa' => 'در حال حاضر ارسال درخواست ممکن نشد. دوباره تلاش کنید یا مستقیماً برای ما ایمیل بفرستید.' ),
        'inquiry_empty' => array( 'en' => 'Your quote list is empty. You can still send a general inquiry below.', 'fa' => 'فهرست استعلام شما خالی است. با این حال می‌توانید درخواست عمومی خود را در فرم زیر بفرستید.' ),
        'insights_heading' => array( 'en' => 'Knowledge for better sourcing.', 'fa' => 'دانشی برای انتخاب و تأمین آگاهانه‌تر.' ),
        'read_article' => array( 'en' => 'Read the article', 'fa' => 'خواندن مقاله' ),
        'back_to_insights' => array( 'en' => 'Back to insights', 'fa' => 'بازگشت به دانشنامه' ),
        'not_found' => array( 'en' => 'This page could not be found.', 'fa' => 'این صفحه پیدا نشد.' ),
        'back_home' => array( 'en' => 'Return to home', 'fa' => 'بازگشت به خانه' ),
    );

    $language = farvand_language();
    if ( isset( $strings[ $key ][ $language ] ) ) {
        return $strings[ $key ][ $language ];
    }
    return isset( $strings[ $key ]['en'] ) ? $strings[ $key ]['en'] : '';
}
