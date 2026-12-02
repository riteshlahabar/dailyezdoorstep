<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\LanguagesKeywords;

class TranslationsKeywordInArabicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $dp_translations = array(
            'navigation_home'  =>  'بيت',
            
            'admin_timezone_configuration'  =>  'تكوين المنطقة الزمنية',
            
            'admin_app_version'  =>  'إصدار التطبيق',
            
            'admin_google_map_configuration'  =>  'تكوين خرائط جوجل',
            
            'admin_app_logo'  =>  'شعار التطبيق',
            
            'admin_app_rateus'  =>  'تقييم التطبيق',
            
            'admin_one_signal_notification'  =>  'إشعار One Signal',
            
            'admin_firebase_notification'  =>  'إشعار Firebase',
            
            'admin_top_four_information_boxes_image'  =>  'صورة صناديق المعلومات الأربعة العلوية',
            
            'admin_mail_configuration'  =>  'إعداد البريد الإلكتروني',
            
            'admin_twilio_configuration'  =>  'إعداد Twilio',
            
            'admin_razorpay_payment_gateway'  =>  'بوابة دفع Razorpay',
            
            'admin_other_payment_option'  =>  'خيارات دفع أخرى',
            
            'admin_stripe_payment_gateway'  =>  'بوابة دفع Stripe',
            
            'admin_paypal_payment_gateway'  =>  'بوابة دفع PayPal',
            
            'admin_paytm_payment_gateway'  =>  'بوابة دفع Paytm',
            
            'admin_phone_payment_gateway'  =>  'بوابة دفع PhonePe',
            
            'admin_instamojo_payment_gateway'  =>  'بوابة دفع Instamojo',
            
            'admin_flutter_rave_payment_gateway'  =>  'بوابة دفع Flutterwave Rave',
            
            'admin_paystack_payment_gateway'  =>  'بوابة دفع Paystack',
            
            'pay_now_button'  =>  'ادفع الآن',
            
            'pay_using_stripe'  =>  'سترايب',
            
            'pay_using_flutterwave'  =>  'فلوتر ويف',
            
            'pay_using_paypal'  =>  'باي بال',
            
            'pay_using_paytm'  =>  'باي تي إم',
            
            'pay_using_instamojo'  =>  'إنستاموجو',
            
            'pay_using_paystack'  =>  'باي ستاك',
            
            'pay_using_phonepay'  =>  'فون بي',
            
            'admin_stripe_key'  =>  'مفتاح سترايب',
            
            'admin_stripe_key_placeholder'  =>  'أدخل مفتاح سترايب',
            
            'admin_stripe_secret_key'  =>  'المفتاح السري لسترايب',
            
            'admin_stripe_secret_key_placeholder'  =>  'أدخل المفتاح السري لسترايب',
            
            'admin_payment_gateway_stripe'  =>  'سترايب',
            
            'admin_payment_gateway_paypal'  =>  'باي بال',
            
            'admin_paypal_client_id'  =>  'معرّف عميل باي بال',
            
            'admin_paypal_client_id_placeholder'  =>  'أدخل معرّف عميل باي بال',
            
            'admin_paypal_secret_key'  =>  'المفتاح السري لباي بال',
            
            'admin_paypal_secret_key_placeholder'  =>  'أدخل المفتاح السري لباي بال',
            
            'admin_payment_gateway_paytm'  =>  'باي تي إم',
            
            'admin_paytm_merchant_id'  =>  'معرّف التاجر',
            
            'admin_paytm_merchant_id_placeholder'  =>  'أدخل معرّف التاجر',
            
            'admin_paytm_merchant_key'  =>  'مفتاح التاجر',
            
            'admin_paytm_merchant_key_placeholder'  =>  'أدخل مفتاح التاجر',
            
            'admin_paytm_merchant_website'  =>  'موقع التاجر',
            
            'admin_paytm_merchant_website_placeholder'  =>  'أدخل موقع التاجر',
            
            'admin_paytm_channel'  =>  'القناة',
            
            'admin_paytm_channel_placeholder'  =>  'أدخل القناة',
            
            'admin_paytm_industry_type'  =>  'نوع الصناعة',
            
            'admin_paytm_industry_type_placeholder'  =>  'أدخل نوع الصناعة',
            
            'paytm_industry_type'  =>  'نوع الصناعة',
            
            'paytm_industry_type_placeholder'  =>  'أدخل نوع الصناعة',
            
            'admin_payment_gateway_phonepe'  =>  'فون بي',
            
            'admin_phonepe_merchant_id'  =>  'معرّف التاجر',
            
            'admin_phonepe_merchant_id_placeholder'  =>  'أدخل معرّف التاجر',
            
            'admin_phonepe_merchant_user_id'  =>  'معرّف مستخدم التاجر',
            
            'admin_phonepe_merchant_user_id_placeholder'  =>  'أدخل معرّف مستخدم التاجر',
            
            'admin_phonepe_merchant_transactionId'  =>  'معرّف معاملة التاجر',
            
            'admin_phonepe_merchant_transactionId_placeholder'  =>  'أدخل معرّف معاملة التاجر',
            
            'admin_phonepe_salt_key'  =>  'مفتاح الملح',
            
            'admin_phonepe_salt_key_placeholder'  =>  'أدخل مفتاح الملح',
            
            'admin_phonepe_salt_index'  =>  'فهرس الملح',
            
            'admin_phonepe_salt_index_placeholder'  =>  'أدخل فهرس الملح',
            
            
            'admin_phonepe_callback_url'  =>  'رابط رد الاتصال',
            
            'admin_phonepe_callback_url_placeholder'  =>  'أدخل رابط رد الاتصال',
            
            'admin_phonepe_redirect_url'  =>  'رابط إعادة التوجيه',
            
            'admin_phonepe_redirect_url_placeholder'  =>  'أدخل رابط إعادة التوجيه',
            
            'admin_phone_redirect_mode'  =>  'وضع إعادة التوجيه',
            
            'admin_phone_redirect_mode_placeholder'  =>  'أدخل وضع إعادة التوجيه',
            
            'admin_payment_gateway_instamojo'  =>  'إنستاموجو',
            
            'admin_instamojo_api_key'  =>  'مفتاح API',
            
            'admin_instamojo_api_key_placeholder'  =>  'أدخل مفتاح API',
            
            'admin_instamojo_auth_token'  =>  'رمز المصادقة',
            
            'admin_instamojo_auth_token_placeholder'  =>  'أدخل رمز المصادقة',
            
            'admin_instamojo_api_endpoint'  =>  'رابط نقطة نهاية API',
            
            'admin_instamojo_api_endpoint_placeholder'  =>  'أدخل رابط نقطة نهاية API',
            
            
            'admin_payment_gateway_flutterwave'  =>  'فلوتر ويف',
            
            'admin_rave_public_key'  =>  'المفتاح العام',
            
            'admin_rave_public_key_placeholder'  =>  'أدخل المفتاح العام',
            
            'admin_rave_secret_key'  =>  'المفتاح السري',
            
            'admin_rave_secret_key_placeholder'  =>  'أدخل المفتاح السري',
            
            'admin_rave_encryption_key'  =>  'مفتاح التشفير',
            
            'admin_rave_encryption_key_placeholder'  =>  'أدخل مفتاح التشفير',
            
            'admin_payment_gateway_paystack'  =>  'باي ستاك',
            
            'admin_paystack_public_key'  =>  'المفتاح العام',
            
            'admin_paystack_public_key_placeholder'  =>  'أدخل المفتاح العام',
            
            'admin_paystack_secret_key'  =>  'المفتاح السري',
            
            'admin_paystack_secret_key_placeholder'  =>  'أدخل المفتاح السري',
            
            'admin_leyword_add'  =>  'إضافة كلمة لغة',
            
            'admin_keyword_top_new'  =>  'إضافة كلمة لغة جديدة',
            
            'admin_group_name'  =>  'مجموعة',
            
            'admin_group'  =>  'مجموعة',
            
            'admin_keyword'  =>  'كلمة مفتاحية',
            
            'admin_keyword_placeholder'  =>  'أدخل الكلمة المفتاحية',
            
            'admin_value'  =>  'القيمة',
            
            'admin_value_placeholder'  =>  'أدخل القيمة',
            
            'admin_minimum_customer_android_version'  =>  'الحد الأدنى لإصدار تطبيق أندرويد',
            
            'admin_minimum_customer_ios_version'  =>  'الحد الأدنى لإصدار تطبيق IOS',
            
            'admin_management'  =>  'الإدارة',
            
            'admin_menu_deeplink_settings'  =>  'إعدادات Deeplink',
            
            'admin_android_schema_url'  =>  'مخطط أندرويد',
            
            'admin_android_schema_url_placeholder'  =>  'أدخل رابط مخطط أندرويد',
            
            'admin_ios_schema_url'  =>  'مخطط IOS',
            
            'admin_ios_schema_url_placeholder'  =>  'أدخل رابط مخطط IOS',
            
            'admin_appstore_url'  =>  'رابط متجر التطبيقات',
            
            'admin_appstore_url_placeholder'  =>  'أدخل رابط متجر التطبيقات',
            
            'admin_playstore_url'  =>  'رابط متجر Google Play',
            
            'admin_playstore_url_placeholder'  =>  'أدخل رابط متجر Google Play',
            
            'admin_ios_rateus'  =>  'تقييم IOS',
            
            'admin_ios_rateus_placeholder'  =>  'أدخل تقييم IOS',
            
            'admin_android_rateus'  =>  'تقييم أندرويد',
            
            'admin_android_rateus_placeholder'  =>  'أدخل تقييم أندرويد',
            
            'admin_bundle_id_android'  =>  'معرّف الحزمة لأندرويد',
            
            'admin_bundle_id_android_placeholder'  =>  'أدخل معرّف الحزمة لأندرويد',
            
            'admin_bundle_id_ios'  =>  'معرّف الحزمة لنظام IOS',
            
            'admin_bundle_id_ios_placeholder'  =>  'أدخل معرّف الحزمة لنظام IOS',
            
            'admin_deeplink_host'  =>  'مضيف Deeplink',
            
            'admin_menu_order_settings'  =>  'إعدادات الطلب',
            
            'admin_is_enable_one_signal'  =>  'ون سيجنال',
            
            'admin_one_signal_key'  =>  'مفتاح ون سيجنال',
            
            'admin_one_signal_app_id'  =>  'معرّف تطبيق ون سيجنال',
            
            'admin_one_signal_key_placeholder'  =>  'أدخل مفتاح ون سيجنال',
            
            'admin_one_signal_app_id_placeholder'  =>  'أدخل معرّف تطبيق ون سيجنال',
            
            'admin_is_enable_firebase'  =>  'فايربيز',
            
            'admin_is_enable_firebase_notification'  =>  'فايربيز',
            
            'admin_firebase_msg_key'  =>  'مفتاح فايربيز',
            
            'admin_firebase_msg_key_placeholder'  =>  'أدخل مفتاح فايربيز',
            
            'admin_firebase_api_key'  =>  'مفتاح API لفايربيز',
            
            'admin_firebase_api_key_placeholder'  =>  'أدخل مفتاح API لفايربيز',
            
            'admin_menu_home_settings'  =>  'إعدادات الصفحة الرئيسية',
            
            'admin_minimum_customer_app_version_for_android'  =>  'الحد الأدنى لإصدار تطبيق العميل',
            
            'admin_minimum_customer_app_version_for_ios'  =>  'الحد الأدنى لإصدار تطبيق العميل',
            
            'admin_for_android_version'  =>  'لأندرويد',
            
            'admin_for_ios_version'  =>  'لنظام IOS',
            
            'admin_is_default_language'  =>  'هي اللغة الافتراضية',
            
            'admin_is_default'  =>  'افتراضي',
            
            'admin_yes'  =>  'نعم',
            
            'admin_no'  =>  'لا',
            
            'admin_is_default_currencies'  =>  'هي العملة الافتراضية',
            
            'admin_menu_email_settings'  =>  'إعدادات البريد الإلكتروني',
            
            'admin_mail_driver'  =>  'المشغل',
            
            'admin_mail_host'  =>  'المضيف',
            
            'admin_mail_port'  =>  'المنفذ',
            
            'admin_mail_username'  =>  'اسم المستخدم',
            
            'admin_mail_password'  =>  'كلمة المرور',
            
            'admin_mail_encrytion'  =>  'التشفير',
            
            'admin_mail_from_address'  =>  'عنوان المرسل',
            
            'admin_mail_from_name'  =>  'اسم المرسل',
            
            'admin_is_enable_twilio'  =>  'تويليو',
            
            'admin_twilio_account_sid'  =>  'معرف حساب Twilio',
            
            'admin_twilio_auth_token'  =>  'رمز المصادقة Twilio',
            
            'admin_twilio_phone_number'  =>  'رقم هاتف Twilio',
            
            'admin_is_enable_msg91'  =>  'Msg91',
            
            'admin_msg91_auth_key'  =>  'مفتاح المصادقة Msg91',
            
            'admin_msg91_sender_id'  =>  'معرف المرسل Msg91',
            
            'admin_google_map_key'  =>  'مفتاح خرائط جوجل',
            
            'admin_google_translate_api_key'  =>  'مفتاح API لترجمة جوجل',
            
            'admin_google_translate'  =>  'ترجمة جوجل',
            
            'message_data_translated_successfully'  =>  'تمت ترجمة البيانات بنجاح',
            
            'admin_google_translate_api_key_error'  =>  'تم توفير مفتاح API غير صحيح. يمكنك العثور على مفتاح API الخاص بك على https://platform.openai.com/account/api-keys.',
            
            'admin_app_logo'  =>  'شعار التطبيق',
            
            'admin_website_favicon'  =>  'أيقونة الموقع',
            
            'admin_forgot_password'  =>  'نسيت كلمة المرور؟',
            
            'admin_forgot_password_text'  =>  'نسيت كلمة المرور',
            
            'admin_forgot_password_text2'  =>  'أدخل بريدك الإلكتروني وسنرسل لك تعليمات لإعادة تعيين كلمة المرور الخاصة بك',
            
            'admin_button_forgot'  =>  'نسيت',
            
            'admin_back_to_login'  =>  'العودة إلى تسجيل الدخول',
            
            'admin_reset_password_text'  =>  'إعادة تعيين كلمة المرور',
            
            'admin_reset_password_text2'  =>  'أعد تعيين كلمة المرور الخاصة بك عن طريق إدخال رمز OTP الذي تم إرساله إلى بريدك الإلكتروني المسجل.',
            
            'admin_confirm_password'  =>  'تأكيد كلمة المرور',
            
            'admin_enter_otp'  =>  'أدخل رمز OTP',
            
            'admin_otp'  =>  'OTP',
            
            'admin_button_reset'  =>  'إعادة تعيين',
            
            'admin_menu_msg_settings'  =>  'إعدادات الرسائل القصيرة',
            
            'admin_check_update_option'  =>  'تحديث الموقع',
            
            'admin_check_update'  =>  'التحقق من التحديث',
            
            'admin_check_update_list'  =>  'صفحة التحقق من التحديث',
            
            'admin_check_update_subtitle'  =>  'من هنا يمكنك تحديث إصدار موقعك.',
            
            'admin_check_update_description'  =>  'يمكنك التحقق من جميع سجلات التحديث، ثم إذا كنت ترغب في تحديث إصدار الكود الخاص بك، فقط اضغط على الزر أدناه وسيتم التحديث.',
            
            'admin_check_logs'  =>  'التحقق من السجلات',
            
            'admin_update_website'  =>  'تحديث الموقع',
            
            'admin_note'  =>  'ملاحظة',
            
            'admin_check_update_note'  =>  'إذا قمت بأي تخصيص في الكود، فلا تقم بتحديث هذا الكود لأنه قد يزيل جميع التعديلات الخاصة بك.',
            
            'admin_role_has_permission'  =>  'الأدوار والأذونات',
            
            'admin_roles'  =>  'الأدوار',
            
            'admin_roles_list'  =>  'قائمة الأدوار',
            
            'admin_create_role'  =>  'إنشاء دور',
            
            'admin_id'  =>  'المعرف',
            
            'admin_name'  =>  'الاسم',
            
            'admin_list'  =>  'القائمة',
            
            'admin_add_role'  =>  'إضافة دور',
            
            'admin_set_role_permission'  =>  'تعيين أذونات الدور',
            
            'admin_role_name'  =>  'اسم الدور',
            
            'admin_role_name_placeholder'  =>  'أدخل اسم الدور',
            
            'admin_role_permissions'  =>  'أذونات الأدوار',
            
            'admin_action'  =>  'إجراء',
            
            'admin_edit'  =>  'تحرير',
            
            'admin_subadmins'  =>  'المشرفون الفرعيون',
            
            'admin_delete'  =>  'حذف',
            
            'admin_edit_role'  =>  'تحرير الدور',
            
            'admin_password_placeholder'  =>  'أدخل كلمة المرور',
            
            'admin_upload'  =>  'رفع',
            
            'admin_subadmins_list'  =>  'قائمة المشرفين الفرعيين',
            
            'admin_subadmin_add'  =>  'إضافة مشرف فرعي جديد',
            
            'admin_role'  =>  'الأدوار',
            
            'admin_select_role'  =>  'اختر الدور',
            
            'admin_edit_subadmin'  =>  'تحرير المشرف الفرعي',
            
            'navigation_about'  =>  'من نحن',
            
            'navigation_contactus'  =>  'اتصل بنا',
            
            'footer_call'  =>  'اتصل بنا لطلب الآن',
            
            'footer_copyright'  =>  'Freshu © جميع الحقوق محفوظة - ',
            
            'footer_aboutus'  =>  'لوريم إيبسوم هو نص تجريبي لصناعة الطباعة والتنضيد. كان لوريم إيبسوم هو النص التجريبي القياسي للصناعة منذ القرن السادس عشر، عندما أخذت طابعة غير معروفة مجموعة من الحروف وأعاد ترتيبها لإنشاء كتاب عينة.',
            
            'navigation_your_account'  =>  'حسابك',
            
            'navigation_your_orders'  =>  'طلباتك',
            
            'navigation_payment'  =>  'الدفع',
            
            'navigation_save_address'  =>  'العناوين المحفوظة',
            
            'about_us_title'  =>  'من نحن',
            
            'terms_title'  =>  'الشروط والأحكام',
            
            'my_order_title'  =>  'طلباتك',
            
            'contact_title'  =>  'اتصل بنا',
            
            'contact_des_key'  =>  'تواصل معنا',
            
            'contact_description'  =>  'إذا كان لديك أي أسئلة أو استفسارات، فإن أحد أعضاء فريقنا سيكون سعيدًا دائمًا بالمساعدة. لا تتردد في الاتصال بنا عبر الهاتف أو البريد الإلكتروني وسنقوم بالرد عليك في أقرب وقت ممكن.',
            
            'placeholder_your_name'  =>  'اسمك',
            
            'placeholder_email_address'  =>  'عنوان البريد الإلكتروني',
            
            'placeholder_mobile_num'  =>  'رقم الهاتف المحمول',
            
            'placeholder_note'  =>  'ملاحظة',
            
            'send_button'  =>  'إرسال',
            
            'save_button'  =>  'حفظ',
            
            'cancel_button'  =>  'إلغاء',
            
            'next_button'  =>  'التالي',
            
            'verify_button'  =>  'تحقق',
            
            'back_button'  =>  'رجوع',
            
            'place_order_button'  =>  'إتمام الطلب',
            
            'email'  =>  'البريد الإلكتروني',
            
            'phone'  =>  'رقم الهاتف',
            
            'address'  =>  'العنوان',
            
            'address_name'  =>  'شارع الملك فهد',
            
            'Payment_method'  =>  'طريقة الدفع',
            
            'Payment_add_card'  =>  'إضافة بطاقة',
            
            'Payment_cardholder_name'  =>  'اسم حامل البطاقة',
            
            'Payment_card_number'  =>  'رقم البطاقة',
            
            'Payment_card_expiry_date'  =>  'تاريخ الانتهاء',
            
            'Payment_card_expiry_month'  =>  'شهر الانتهاء',
            
            'Payment_card_expiry_year'  =>  'سنة الانتهاء',
            
            'Payment_card_security_code'  =>  'رمز الأمان',
            
            'saved_addresses_title'  =>  'العناوين المحفوظة',
            
            'add_address'  =>  'إضافة عنوان',
            
            'checkout_title'  =>  'الدفع',
            
            'select_loaction'  =>  'اختر الموقع',
            
            'detect_loaction'  =>  'اكتشاف الموقع *',
            
            'address_title'  =>  'العنوان *',
            
            'your_account_information'  =>  'معلومات حسابك',
            
            'your_full_name'  =>  'الاسم الكامل',
            
            'password'  =>  'كلمة المرور',
            
            'sign_in_title'  =>  'تسجيل الدخول',
            
            'sign_in_description'  =>  'للمتابعة، يرجى إدخال رقم هاتفك. سنرسل لك رسالة SMS لمرة واحدة.',
            
            'create_your_account'  =>  'إنشاء حساب',
            
            'cart_title'  =>  'سلة التسوق',
            
            'cart_sub_total'  =>  'المجموع الفرعي',
            
            'cart_vat'  =>  'ضريبة القيمة المضافة',
            
            'cart_delivery'  =>  'التوصيل',
            
            'cart_coupon_discount'  =>  'خصم القسيمة',
            
            'cart_apply_coupon'  =>  'تطبيق القسيمة',
            
            'cart_total'  =>  'المجموع الكلي',
            
            'checout_time_of_delivery'  =>  'وقت التسليم',
            
            'logout'  =>  'تسجيل الخروج',
            
            
            'home_about_product_Calcium6'  =>  'هل زجاجات بيلسري سعة 1 لتر قابلة لإعادة التدوير؟',
            
            'home_about_product_Calcium2'  =>  'ماذا يحتوي 1 لتر من الماء؟',
            
            'home_about_product_Calcium3'  =>  'ما هو عدد السعرات الحرارية في 1 لتر من الماء؟',
            
            'home_about_product_Calcium4'  =>  'ما الفرق بين مياه RO ومياه بيلسري 1 لتر؟',
            
            'home_about_product_Calcium5'  =>  'المياه المغلية مقابل مياه بيلسري 1 لتر',
            
            'home_about_product_Calcium_mg_quntity2'  =>  '',
            
            'home_about_product_Calcium_mg_quntity3'  =>  '',
            
            'home_about_product_Calcium_mg_quntity4'  =>  '',
            
            'home_about_product_Calcium_mg_quntity5'  =>  '',
            
            'home_about_product_Calcium_mg_quntity6'  =>  '',
            
            'home_about_product_Calcium_description2'  =>  'تحتوي زجاجة سعة 1 لتر على مياه مؤوزنة ومعادن مثل المغنيسيوم والبوتاسيوم. هذه العناصر ضرورية لوظائف الجسم الطبيعية.',
            
            'home_about_product_Calcium_description3'  =>  'لا يحتوي 1 لتر من الماء على أي سعرات حرارية.',
            
            'home_about_product_Calcium_description4'  =>  'أثناء عملية التنقية، تفقد مياه RO المعادن، بينما تحتوي زجاجة بيلسري 1 لتر على معادن أساسية.',
            
            'home_about_product_Calcium_description5'  =>  'تمر عبر عملية تنقية مكونة من 10 مراحل لضمان مياه آمنة ونظيفة.',
            
            'home_about_product_Calcium_description6'  =>  'نعم، زجاجات بيلسري سعة 1 لتر قابلة لإعادة التدوير.',
            
            'home_product_soft_drink_description'  =>  'لأنها رائعة وعالية الجودة <br /> وتوفر متعة فريدة.',
            
            'home_product_cholorine_free_description'  =>  'لأنها رائعة وخالية من الكلور <br /> لصحة أفضل.',
            
            'home_product_max_purity_description'  =>  'لأنها نقية للغاية <br /> لضمان أفضل جودة.',
            
            'home_product_filtration_description'  =>  'لأنها مصفاة بعناية <br /> لضمان نقاء مثالي.',
            
            
            'home_about_watch_your_video'  =>  'شاهد الفيديو',
            
            'home_download_apple_app'  =>  'تحميل التطبيق',
            
            'home_download_android_app'  =>  'تحميل التطبيق',
            
            'dont_have_order'  =>  'ليس لديك أي طلب حتى الآن.',
            
            'order_no'  =>  'رقم الطلب #',
            
            'enter_verify_code'  =>  'رمز التحقق',
            
            'verification_otp_send_message'  =>  'لقد أرسلنا رمز تحقق مكون من 6 أرقام إلى رقمك',
            
            'resend_again'  =>  'إعادة الإرسال؟',
            
            'verify_now_button'  =>  'تحقق الآن',
            
            'address_detact_location'  =>  'اكتشاف الموقع*',
            
            'address_type'  =>  'النوع*',
            
            'address_home'  =>  'المنزل',
            
            'address_office'  =>  'المكتب',
            
            'address_mosque'  =>  'المسجد',
            
            'address_other'  =>  'أخرى',
            
            'address_delete_confirm'  =>  'هل أنت متأكد أنك تريد حذف هذا العنوان؟',
            
            'pay_using_cash_on_delivery'  =>  'الدفع عند الاستلام',
            
            'pay_using_dome_wallet'  =>  'محفظة دوم',
            
            'my_balance'  =>  'الرصيد',
            
            'pay_using_credit_card'  =>  'بطاقة الائتمان',
            
            'order_sub_total'  =>  'الإجمالي الفرعي',
            
            'order_vat'  =>  'ضريبة القيمة المضافة',
            
            'order_delivery'  =>  'التوصيل',
            
            'order_delivery_free'  =>  'عادي (مجاني)',
            
            'order_coupon_discount'  =>  'خصم القسيمة',
            
            'order_total'  =>  'الإجمالي',
            
            'delete_cart_item'  =>  'حذف عنصر السلة',
            
            'edit_cart'  =>  'تعديل السلة',
            
            'select_deliver_date'  =>  'حدد تاريخ التوصيل',
            
            'change_coupon_btn'  =>  'تغيير القسيمة',
            
            'apply_coupon_btn'  =>  'تطبيق القسيمة',
            
            'apply_btn'  =>  'تطبيق',
            
            'save'  =>  'حفظ',
            
            'expire_on'  =>  'تنتهي في',
            
            'next_btn'  =>  'التالي',
            
            're_calculate_btn'  =>  'إعادة الحساب',
            
            'not_any_item_in_cart'  =>  'لا يوجد أي عنصر في سلة التسوق الخاصة بك.',
            
            'items'  =>  'العناصر',
            
            'status'  =>  'الحالة',
            
            'date'  =>  'التاريخ:',
            
            'note'  =>  'ملاحظة',
            
            'cancel_request_already_submited'  =>  'تم إرسال طلب الإلغاء بنجاح.',
            
            'cancel_request_declined_by_admin'  =>  'تم رفض طلب الإلغاء من قبل المشرف.',
            
            'cancel_request_approved_and_refunded'  =>  'تمت الموافقة على طلب الإلغاء من قبل المشرف وتم إرجاع المبلغ إلى المحفظة.',
            
            'cancel_request_approved'  =>  'تمت الموافقة على طلب الإلغاء من قبل المشرف.',
            
            'cancel_request_not_allowed'  =>  'الإلغاء غير مسموح لهذا الطلب.',
            
            'are_you_sure_you_want_to_cancel_order'  =>  'هل أنت متأكد أنك تريد إرسال طلب إلغاء الطلب؟',
            
            'cancel_order'  =>  'إلغاء الطلب',
            
            'no_of_items'  =>  'عدد العناصر:',
            
            'order_qty'  =>  'الكمية:',
            
            'start_date'  =>  'تاريخ البداية:',
            
            'end_date'  =>  'تاريخ النهاية:',
            
            'select_location'  =>  'حدد الموقع',
            
            'navigation_wallet'  =>  'المحفظة',
            
            'alert_product_not_found'  =>  'المنتج غير موجود!',
            
            'alert_coupon_applied_successfully'  =>  'تم تطبيق القسيمة بنجاح!',
            
            'alert_cart_deleted_successfully'  =>  'تم حذف عنصر السلة بنجاح!',
            
            'alert_select_mandatory_fields'  =>  'يرجى ملء جميع الحقول الإلزامية',
            
            'alert_address_added_successfully'  =>  'تمت إضافة العنوان بنجاح',
            
            'alert_address_updated_successfully'  =>  'تم تحديث العنوان بنجاح',
            
            'alert_address_deleted_successfully'  =>  'تم حذف العنوان بنجاح',
            
            'alert_card_added_successfully'  =>  'تمت إضافة البطاقة بنجاح',
            
            'alert_profile_updated_successfully'  =>  'تم تحديث الملف الشخصي بنجاح',
            
            'alert_logout_successfully'  =>  'تم تسجيل الخروج بنجاح',
            
            'alert_contact_us_request_submited_successfully'  =>  'تم إرسال طلب الاتصال بنا بنجاح!',
            
            'alert_card_deleted_successfully'  =>  'تم حذف البطاقة بنجاح',
            
            'alert_cancel_order_request_submited'  =>  'تم إرسال طلب إلغاء الطلب بنجاح',
            
            'alert_dont_have_sufficent_balance'  =>  'ليس لديك رصيد كافٍ في المحفظة لإتمام الشراء!',
            
            'alert_cart_updated_successfully'  =>  'تم تحديث السلة بنجاح!',
            
            'wallet_title'  =>  'تفاصيل المحفظة',
            
            'wallet_proceed_btn'  =>  'متابعة',
            
            'wallet_enter_amount_placeholder'  =>  'أدخل المبلغ 100.00',
            
            'wallet_amount_transaction'  =>  'معاملة مبلغ المحفظة',
            
            'current_wallet_amount'  =>  'المبلغ الحالي في المحفظة:',
            
            'wallet_sno'  =>  'رقم',
            
            'wallet_amount'  =>  'المبلغ',
            
            'wallet_type'  =>  'النوع',
            
            'wallet_comments'  =>  'التعليقات',
            
            'wallet_date_time'  =>  'التاريخ / الوقت',
            
            'wallet_record_not_found'  =>  'لم يتم العثور على سجل.',
            
            'privacy_title'  =>  'سياسة الخصوصية',
            
            'admin_menu_dashboard'  =>  'لوحة التحكم',
            
            'admin_menu_products'  =>  'المنتجات',
            
            'admin_menu_users'  =>  'المستخدمون',
            
            'admin_menu_orders'  =>  'الطلبات',
            
            'admin_menu_payments'  =>  'المدفوعات',
            
            'admin_button_save_changes'  =>  'حفظ التغييرات',
            
            'admin_button_cancel'  =>  'إلغاء',
            
            'admin_button_submit'  =>  'إرسال',
            
            'admin_dashboard_statistics'  =>  'الإحصائيات',
            
            'admin_dashboard_total_users'  =>  'إجمالي المستخدمين',
            
            'admin_product_list'  =>  'قائمة المنتجات',
            
            'admin_product_add'  =>  'إضافة منتج جديد',
            
            'admin_user_list'  =>  'قائمة المستخدمين',
            
            'admin_user_add'  =>  'إضافة مستخدم جديد',
            
            'admin_profile'  =>  'الملف الشخصي',
            
            'admin_logout'  =>  'تسجيل الخروج',
            
            'admin_coupon_value'  =>  'القيمة',
            
            'admin_coupon_minvalue'  =>  'الحد الأدنى لقيمة الطلب',
            
            'admin_coupon_add'  =>  'إضافة قسيمة جديدة',
            
            'admin_coupon_new'  =>  'قسيمة جديدة',
            
            'admin_coupon_code'  =>  'القسيمة',
            
            'admin_coupon_translation'  =>  'ترجمة العروض / القسائم',
            
            'admin_order_id'  =>  'رقم الطلب',
            
            'admin_order_status'  =>  'حالة الطلب',
            
            'admin_payment_status'  =>  'حالة الدفع',
            
            'admin_payment_method'  =>  'طريقة الدفع',
            
            'admin_delivery_area_list'  =>  'قائمة مناطق التوصيل',
            
            'admin_delivery_area_info'  =>  'معلومات منطقة التوصيل',
            
            'admin_delivery_area_add'  =>  'إضافة منطقة توصيل جديدة',
            
            'admin_delivery_area_new'  =>  'منطقة توصيل جديدة',
            
            'admin_driver_list'  =>  'قائمة السائقين',
            
            'admin_driver_info'  =>  'معلومات السائق',
            
            'admin_driver_add'  =>  'إضافة سائق جديد',
            
            'admin_driver_new'  =>  'سائق جديد',
            
            'admin_keyword_text'  =>  'تحديث قيمة',
            
            'admin_keyword_list'  =>  'قائمة الكلمات المفتاحية',
            
            'admin_keyword_update'  =>  'تحديث الكلمة المفتاحية',
            
            'admin_keyword_language'  =>  'كلمات اللغات المفتاحية',
            
            
            'admin_keyword_group'  =>  'مجموعة',
            
            'admin_keyword_name'  =>  'اسم الكلمة المفتاحية',
            
            'admin_keyword_value'  =>  'قيمة الكلمة المفتاحية',
            
            'admin_keyword_lang_code'  =>  'رمز اللغة',
            
            'admin_language'  =>  'اللغات',
            
            'admin_language_add'  =>  'إضافة لغة جديدة',
            
            'admin_language_new'  =>  'لغة جديدة',
            
            'admin_language_name'  =>  'اسم اللغة',
            
            'admin_language_placeholder'  =>  'رمز ISO للغة (رقمين)',
            
            'admin_language_code'  =>  'رمز اللغة',
            
            'admin_language_update'  =>  'تحديث اللغة',
            
            'admin_footer_copyright'  =>  'حقوق النشر',
            
            'admin_footer_text'  =>  'جميع الحقوق محفوظة',
            
            'admin_holiday_list'  =>  'قائمة العطلات',
            
            'admin_holiday_add'  =>  'إضافة عطلة جديدة',
            
            'admin_holiday_new'  =>  'عطلة جديدة',
            
            'admin_holiday_date_range'  =>  'نطاق التاريخ',
            
            'admin_holiday_update'  =>  'تحديث العطلة',
            
            'admin_notification_add'  =>  'إضافة إشعار جديد',
            
            'admin_notification_new'  =>  'إشعار جديد',
            
            'admin_notification_msg'  =>  'رسالة الإشعار',
            
            'admin_push_noti_list'  =>  'قائمة الإشعارات الفورية',
            
            'admin_order_cancel_request'  =>  'طلب إلغاء الطلبات',
            
            'admin_request_list'  =>  'قائمة الطلبات',
            
            'admin_cancel_status'  =>  'حالة الإلغاء',
            
            'admin_request_status'  =>  'حالة الطلب',
            
            'admin_refund_amnt'  =>  'مبلغ الاسترداد',
            
            'admin_refund_status'  =>  'حالة الاسترداد',
            
            'admin_request_date'  =>  'تاريخ الطلب',
            
            'admin_refunded'  =>  'تم الاسترداد',
            
            'admin_not_yet'  =>  'لم يتم بعد',
            
            'admin_cash_on_delivery'  =>  'الدفع عند الاستلام',
            
            'admin_online'  =>  'عبر الإنترنت',
            
            'admin_active_subscription_list'  =>  'قائمة الاشتراكات النشطة',
            
            'admin_order_item_name'  =>  'اسم العنصر',
            
            'admin_order_delivery'  =>  'التوصيل',
            
            'admin_order_delivery_date'  =>  'تاريخ التوصيل',
            
            'admin_order_quantity'  =>  'الكمية',
            
            'admin_order_detail'  =>  'تفاصيل الطلب',
            
            'admin_order_info'  =>  'معلومات الطلب',
            
            'admin_day_delivery_list'  =>  'قائمة توصيل اليوم',
            
            'admin_total_amnt'  =>  'المبلغ الإجمالي',
            
            'admin_delivery_status'  =>  'حالة التوصيل',
            
            'admin_order_date'  =>  'تاريخ الطلب',
            
            'admin_delivery_list'  =>  'قائمة التوصيل',
            
            'admin_delivery_address'  =>  'عنوان التوصيل',
            
            'admin_address'  =>  'العنوان',
            
            'admin_city'  =>  'المدينة',
            
            'admin_order'  =>  'الطلب',
            
            'admin_timeslot'  =>  'فترة زمنية',
            
            'admin_sub_total'  =>  'المجموع الفرعي',
            
            'admin_discount'  =>  'الخصم',
            
            'admin_delivery_fee'  =>  'رسوم التوصيل',
            
            'admin_tax'  =>  'الضريبة',
            
            'admin_final_amnt'  =>  'المبلغ النهائي',
            
            'admin_client_info'  =>  'معلومات العميل',
            
            'admin_phone_no'  =>  'رقم الهاتف',
            
            'admin_order_delivery_list'  =>  'قائمة توصيل الطلبات',
            
            'admin_revenue_list'  =>  'قائمة الإيرادات',
            
            'admin_payment_list'  =>  'قائمة المدفوعات',
            
            'admin_discount_price'  =>  'سعر الخصم',
            
            'admin_min_purchase_qty'  =>  'الحد الأدنى لكمية الشراء',
            
            'admin_timezone'  =>  'المنطقة الزمنية',
            
            'admin_date_format'  =>  'تنسيق التاريخ',
            
            'admin_default_tax_in'  =>  'الضريبة الافتراضية بالنسبة المئوية',
            
            'admin_shipping_charge_in'  =>  'رسوم الشحن بـ',
            
            'admin_min_order_value_in'  =>  'الحد الأدنى لقيمة الطلب بـ',
            
            'admin_default_currency'  =>  'العملة الافتراضية',
            
            'admin_default_currency_code'  =>  'رمز العملة الافتراضية',
            
            'admin_monday'  =>  'الاثنين',
            
            'admin_tuesday'  =>  'الثلاثاء',
            
            'admin_wednesday'  =>  'الأربعاء',
            
            'admin_thursday'  =>  'الخميس',
            
            'admin_friday'  =>  'الجمعة',
            
            'admin_saturday'  =>  'السبت',
            
            'admin_sunday'  =>  'الأحد',
            
            'admin_fcm_key'  =>  'مفتاح FCM',
            
            'admin_enable_payment_gateway'  =>  'تفعيل/إيقاف بوابة الدفع',
            
            'admin_payment_gateway_paylab'  =>  'Paylab',
            
            'admin_payment_gateway_cod'  =>  'الدفع عند الاستلام',
            
            'admin_payment_gateway_wallet'  =>  'المحفظة',
            
            'admin_social_links'  =>  'روابط التواصل الاجتماعي',
            
            'admin_social_link_facebook'  =>  'فيسبوك',
            
            'admin_social_link_facebook_placeholder'  =>  'رابط فيسبوك',
            
            'admin_social_link_twitter'  =>  'تويتر',
            
            'admin_social_link_twitter_placeholder'  =>  'رابط تويتر',
            
            'admin_social_link_instagram'  =>  'إنستجرام',
            
            'admin_social_link_instagram_placeholder'  =>  'رابط إنستجرام',
            
            'admin_social_link_pinterest'  =>  'بينتريست',
            
            'admin_social_link_pinterest_placeholder'  =>  'رابط بينتريست',
            
            'admin_social_link_snapchat'  =>  'رابط سناب شات',
            
            'admin_youtube_embed_url'  =>  'رابط تضمين يوتيوب',
            
            'admin_apple_download_url'  =>  'رابط تحميل أبل',
            
            'admin_android_download_url'  =>  'رابط تحميل أندرويد',
            
            'admin_contact_phone'  =>  'هاتف الاتصال',
            
            'admin_contact_email'  =>  'البريد الإلكتروني للاتصال',
            
            'admin_contact_address'  =>  'عنوان الاتصال',
            
            'admin_contact_support_phone'  =>  'هاتف دعم الاتصال',
            
            'admin_seo_title'  =>  'عنوان SEO',
            
            'admin_seo_author'  =>  'مؤلف SEO',
            
            'admin_seo_description'  =>  'وصف SEO',
            
            'admin_seo_keyword'  =>  'كلمات SEO المفتاحية',
            
            'admin_google_analytics'  =>  'تحليلات جوجل',
            
            'admin_website_logo'  =>  'شعار الموقع',
            
            'admin_about_product'  =>  'حول المنتج',
            
            'admin_mobile_image'  =>  'صورة الجوال',
            
            'admin_website_icon1'  =>  'أيقونة الموقع 1',
            
            'admin_website_icon2'  =>  'أيقونة الموقع 2',
            
            'admin_website_icon3'  =>  'أيقونة الموقع 3',
            
            'admin_website_icon4'  =>  'أيقونة الموقع 4',
            
            'admin_cms_pages_list'  =>  'قائمة صفحات CMS',
            
            'admin_cms_pages_info'  =>  'معلومات صفحة CMS',
            
            'admin_cms_page_title'  =>  'عنوان الصفحة',
            
            'admin_cms_page_description'  =>  'وصف الصفحة',
            
            'admin_cms_page'  =>  'صفحات CMS',
            
            'admin_page_name'  =>  'اسم الصفحة',
            
            'admin_timeslot_list'  =>  'قائمة الفترات الزمنية',
            
            'admin_timeslot_info'  =>  'معلومات الفترة الزمنية',
            
            'admin_timeslot_title'  =>  'عنوان الفترة الزمنية',
            
            'admin_timeslot_start_time'  =>  'وقت البدء',
            
            'admin_timeslot_end_time'  =>  'وقت الانتهاء',
            
            'admin_timeslot_add'  =>  'إضافة فترة زمنية جديدة',
            
            'admin_timeslot_new'  =>  'فترة زمنية جديدة',
            
            'admin_timeslot_from_time'  =>  'من وقت',
            
            'admin_timeslot_to_time'  =>  'إلى وقت',
            
            'admin_timeslot_translation'  =>  'ترجمة الفترات الزمنية',
            
            'admin_wallet_list'  =>  'قائمة المحافظ',
            
            'admin_credit'  =>  'رصيد',
            
            'admin_debit'  =>  'خصم',
            
            'admin_wallet_text'  =>  'يرجى تحديد "رصيد" لإضافة المبلغ في المحفظة',
            
            'admin_wallet_amnt'  =>  'مبلغ المحفظة',
            
            'admin_wallet_description'  =>  'وصف المحفظة',
            
            'admin_menu_currency'  =>  'العملة',
            
            'admin_currencies_list'  =>  'قائمة العملات',
            
            'admin_currencies_info'  =>  'معلومات العملة',
            
            'admin_currencies_add'  =>  'إضافة عملة جديدة',
            
            'admin_currencies_new'  =>  'عملة جديدة',
            
            'admin_currencies_symbol'  =>  'الرمز',
            
            'admin_currencies_code'  =>  'الرمز',
            
            'admin_currencies_decimal_digits'  =>  'عدد الأرقام العشرية',
            
            'admin_payment_gateway_razorpay'  =>  'Razorpay',
            
            'pay_using_razorpay'  =>  'الدفع باستخدام Razorpay',
            
            'admin_date_time_format'  =>  'تنسيق الوقت والتاريخ',
            
            'admin_time_format'  =>  'تنسيق الوقت',
            
            'default_otp_message'  =>  'استخدم رمز OTP الافتراضي: 123456',
            
            'default_number_message'  =>  'استخدم الرقم الافتراضي: 9171243650',
            
            'are_you_sure'  =>  'هل أنت متأكد؟',
            
            'yes'  =>  'نعم',
            
            'no'  =>  'لا',
            
            'admin_menu_localization'  =>  'المحلية',
            
            "getting_search_result"  =>  "بحث عن منتج",
            
            "no_result_found"  =>  "لم يتم العثور على نتائج",
            
            "mobile_number_is_required"  =>  "رقم الجوال مطلوب",
            
            "valid_mobile_number_is_required"  =>  "رقم جوال صالح مطلوب",
            
            "redirecting_in"  =>  "إعادة التوجيه خلال",
            
            "admin_paypal_payment_gateway_not_support_currency"  =>  "بوابة دفع PayPal لا تدعم هذه العملة",
            
            "admin_stripe_payment_gateway_not_support_currency"  =>  "بوابة دفع Stripe لا تدعم هذه العملة",
            
            "sign_in"  =>  "تسجيل الدخول",
            
            'sign_in_description'  =>  'للمتابعة، يرجى إدخال رقم هاتفك\nسنرسل لك رسالة SMS لمرة واحدة',
            
            'verify'  =>  'تحقق',
            
            'verify_now'  =>  'تحقق الآن',
            
            'create_account'  =>  'إنشاء حساب',
            
            'verification_code'  =>  'رمز التحقق',
            
            'otp_sent_text'  =>  'لقد أرسلنا رمز تحقق مكونًا من 6 أرقام إلى رقمك',
            
            'otp_sent_text_6digit'  =>  'لقد أرسلنا رمز تحقق مكونًا من 6 أرقام إلى رقمك',
            
            'resend_again'  =>  'إعادة الإرسال؟',
            
            'name'  =>  'الاسم',
            
            
            'enter_password'  =>  'كلمة المرور',
            
            'order'  =>  'الطلب',
            
            'order_nav'  =>  'الطلب',
            
            'home'  =>  'الرئيسية',
            
            'home_nav'  =>  'الرئيسية',
            
            'offer'  =>  'العروض',
            
            'profile'  =>  'الملف الشخصي',
            
            'your_account'  =>  'حسابك',
            
            'your_information'  =>  'معلوماتك',
            
            'full_name'  =>  'الاسم الكامل',
            
            'address'  =>  'العنوان',
            
            'your_preferences'  =>  'تفضيلاتك',
            
            'notifications'  =>  'الإشعارات',
            
            'password'  =>  'كلمة المرور',
            
            'card_holder_name'  =>  'اسم حامل البطاقة',
            
            'card_number'  =>  'رقم البطاقة',
            
            'expiry_date'  =>  'تاريخ الانتهاء',
            
            'security_code'  =>  'رمز الأمان',
            
            'save'  =>  'حفظ',
            
            'your_orders'  =>  'طلباتك',
            
            'payment'  =>  'الدفع',
            
            'total'  =>  'الإجمالي',
            
            'delivery_address'  =>  'عنوان التوصيل',
            
            'phone_number'  =>  'رقم الهاتف',
            
            'delivery_time'  =>  'وقت التوصيل',
            
            'payment_method'  =>  'طريقة الدفع',
            
            'order_time'  =>  'وقت الطلب',
            
            'no_of_items'  =>  'عدد العناصر: 1 عنصر',
            
            'quantity'  =>  'الكمية:',
            
            'offers'  =>  'العروض',
            
            'order_details'  =>  'سلة المشتريات',
            
            'sub_total'  =>  'الإجمالي الفرعي',
            
            'vat'  =>  'ضريبة القيمة المضافة',
            
            'delivery'  =>  'التوصيل',
            
            'coupon_discount'  =>  'خصم الكوبون',
            
            'apply_coupon'  =>  'تطبيق الكوبون',
            
            'next'  =>  'التالي',
            
            'checkout'  =>  'إتمام الطلب',
            
            'choose_location'  =>  'اختر الموقع',
            
            'add_address'  =>  'إضافة عنوان',
            
            'work'  =>  'العمل',
            
            'pick_address'  =>  'اختيار العنوان',
            
            'select'  =>  'اختر',
            
            'type'  =>  'النوع*',
            
            'address_title'  =>  'العنوان*',
            
            'note'  =>  'ملاحظة',
            
            'mosque'  =>  'المسجد',
            
            'office'  =>  'المكتب',
            
            'other'  =>  'أخرى',
            
            'time_of_delivery'  =>  'وقت التوصيل',
            
            'morning'  =>  'الصباح',
            
            'afternoon'  =>  'الظهيرة',
            
            'evening'  =>  'المساء',
            
            'cash_on_delivery'  =>  'الدفع عند الاستلام',
            
            'place_order'  =>  'إتمام الطلب',
            
            'setting'  =>  'الإعدادات',
            
            'your_order'  =>  'طلبك',
            
            'dark_mode'  =>  'الوضع الداكن',
            
            'about_us'  =>  'معلومات عنا',
            
            'contact_us'  =>  'اتصل بنا',
            
            'term_and_condition'  =>  'الشروط والأحكام',
            
            'language'  =>  'اللغة',
            
            'sign_out'  =>  'تسجيل الخروج',
            
            'your_name'  =>  'اسمك',
            
            'email_address'  =>  'البريد الإلكتروني',
            
            'send'  =>  'إرسال',
            
            'once'  =>  'مرة واحدة',
            
            'daily'  =>  'يوميًا',
            
            'weekly'  =>  'أسبوعيًا',
            
            'monthly'  =>  'شهريًا',
            
            'alternative'  =>  'أيام بديلة',
            
            'select_date'  =>  'اختر التاريخ',
            
            'received'  =>  'تم الاستلام',
            
            'on_the_way'  =>  'في الطريق',
            
            'delivered'  =>  'تم التوصيل',
            
            'payment_methods'  =>  'طرق الدفع',
            
            'create_account_title'  =>  'إنشاء حساب',
            
            'enter_coupon_code'  =>  'أدخل رمز الكوبون',
            
            'standard_free'  =>  'قياسي (مجاني)',
            
            'apply_coupon_title'  =>  'تطبيق',
            
            'apply_coupon_description'  =>  'أضف الكوبون للحصول على خصومات حصرية',
            
            'expire_on'  =>  'ينتهي في',
            
            'balance'  =>  'الرصيد',
            
            'select_language'  =>  'اختر اللغة',
            
            'all_right_reserve_text'  =>  'Freshu © جميع الحقوق محفوظة',
            
            'order_text'  =>  'الطلب',
            
            'cash_on_delivery_text'  =>  'الدفع عند الاستلام',
            
            'order_placed'  =>  'تم تقديم الطلب.',
            
            'your_order_number_is'  =>  'رقم طلبك هو',
            
            'your_will_be_directed_to_the_home_page_automatically'  =>  'سيتم توجيهك تلقائيًا إلى الصفحة الرئيسية',
            
            'total_order'  =>  'الإجمالي',
            
            'check'  =>  'تحقق',
            
            'select_botton'  =>  'اختر',
            
            'skip'  =>  'تخطي',
            
            'min'  =>  'دقيقة',
            
            'sec'  =>  'ثانية',
            
            'coupon_not_exist'  =>  'رمز الكوبون الذي أدخلته غير موجود.',
            
            'coupon_apply_successfully'  =>  'تم تطبيق رمز الكوبون بنجاح.',
            
            'start_from'  =>  'يبدأ من',
            
            'select_deliveries'  =>  'اختر التوصيلات',
            
            'select_date_for_monthly_delivery'  =>  'اختر التواريخ للتوصيل الشهري',
            
            'confirm'  =>  'تأكيد',
            
            'cancel'  =>  'إلغاء',
            
            'enter_address_title'  =>  'يرجى إدخال عنوان العنوان.',
            
            'select_pickup_address'  =>  'يرجى اختيار عنوان التوصيل.',
            
            'select_days_for_delivery'  =>  'اختر الأيام للتوصيل',
            
            'quick_selection'  =>  'اختيار سريع',
            
            'weekdays'  =>  'أيام الأسبوع',
            
            'weekend'  =>  'عطلة نهاية الأسبوع',
            
            'select_alternative_days_instruction'  =>  'نحن نقبل فقط الأيام البديلة من نطاق التواريخ الذي قمت بتحديده.',
            
            'available_balance'  =>  'الرصيد المتاح',
            
            'wallet_usage_instruction'  =>  'يمكنك استخدام رصيدك لإجراء عمليات شراء من Dome Water.',
            
            'history'  =>  'التاريخ',
            
            'add_amount'  =>  'إضافة مبلغ',
            
            'add_balance'  =>  'إضافة رصيد',
            
            'top_up_amount'  =>  'إعادة شحن حسابك',
            
            'enter_amount'  =>  'يرجى إدخال مبلغ الشحن',
            
            'add_some_products'  =>  'يرجى إضافة بعض المنتجات',
            
            'add_amount_in_wallet_instruction'  =>  'ليس لديك رصيد كافٍ في المحفظة، يرجى الإضافة أولاً.',
            
            'item'  =>  'عنصر',
            
            'types_of_order'  =>  'أنواع الطلب',
            
            'from_to'  =>  'من - إلى',
            
            'qty'  =>  'الكمية',
            
            'delivery_schedule'  =>  'جدول التوصيل',
            
            'items'  =>  'العناصر',
            
            'status'  =>  'الحالة',
            
            'delivery_date'  =>  'تاريخ التوصيل',
            
            'change_mobile'  =>  'تغيير رقم الهاتف',
            
            'change_name'  =>  'تغيير الاسم',
            
            'update'  =>  'تحديث',
            
            'enter_name'  =>  'يرجى إدخال الاسم.',
            
            'enter_mobile'  =>  'يرجى إدخال رقم الهاتف.',
            
            'select_date_properly'  =>  'يرجى تحديد التواريخ بشكل صحيح.',
            
            'Success'  =>  'نجاح',
            
            'error'  =>  'خطأ',
            
            'this_coupon_code_does_not_apply'  =>  'رمز الكوبون هذا غير صالح لهذا المبلغ الصغير',
            
            'this_coupon_code_does_not_valid_now'  =>  'رمز الكوبون هذا غير صالح حاليًا.',
            
            'successfully_add_to_cart'  =>  'تمت إضافة المنتج إلى السلة بنجاح.',
            
            'something_went_wrong'  =>  'حدث خطأ ما.',
            
            
            'add_balance_successfully_in_wallet'  =>  'تمت إضافة الرصيد إلى المحفظة بنجاح.',
            
            'contact_add_successfully'  =>  'تمت إضافة جهة الاتصال بنجاح.',
            
            'order_place_successfully'  =>  'تم تقديم الطلب بنجاح.',
            
            'card_added_successfully'  =>  'تمت إضافة البطاقة بنجاح.',
            
            'card_delete_successfully'  =>  'تم حذف البطاقة بنجاح.',
            
            'logout_successfully'  =>  'تم تسجيل الخروج بنجاح.',
            
            'resend_top_successfully'  =>  'تمت إعادة إرسال رمز التحقق بنجاح.',
            
            'please_enter_otp_properly'  =>  'يرجى إدخال رمز التحقق بشكل صحيح.',
            
            'please_enter_mobile_number'  =>  'يرجى إدخال رقم الهاتف.',
            
            'address_delete_sucessfully'  =>  'تم حذف العنوان بنجاح.',
            
            'first_add_product_in_cart'  =>  'يرجى إضافة منتج إلى السلة أولاً.',
            
            'JANUARY'  =>  'يناير',
            
            'FEBRUARY'  =>  'فبراير',
            
            'MARCH'  =>  'مارس',
            
            'APRIL'  =>  'أبريل',
            
            'MAY'  =>  'مايو',
            
            'JUNE'  =>  'يونيو',
            
            'JULY'  =>  'يوليو',
            
            'AUGUST'  =>  'أغسطس',
            
            'SEPTEMBER'  =>  'سبتمبر',
            
            'OCTOBER'  =>  'أكتوبر',
            
            'NOVEMBER'  =>  'نوفمبر',
            
            'DECEMBER'  =>  'ديسمبر',
            
            'paypal'  =>  'باي بال',
            
            'stripe'  =>  'سترايب',
            
            'you_can_not_select_past_date'  =>  "لا يمكنك تحديد تاريخ سابق، يرجى التحديث بشكل صحيح.",
            
            'products_not_available_in_cart'  =>  'المنتج غير متوفر في السلة.',
            
            'cancel_request'  =>  'إلغاء الطلب',
            
            'cancel_request_already_submitted'  =>  'تم إرسال طلب الإلغاء مسبقًا.',
            
            'cancel_request_declined_by_admin'  =>  'تم رفض طلب الإلغاء من قبل المسؤول.',
            
            'cancel_request_approved_and_refunded'  =>  'تمت الموافقة على طلب الإلغاء وتم استرداد المبلغ.',
            
            'cancel_request_approved'  =>  'تمت الموافقة على طلب الإلغاء.',
            
            'notification'  =>  'الإشعارات',
            
            'clear'  =>  'مسح',
            
            'Morning'  =>  'صباحًا',
            
            'Afternoon'  =>  'ظهرًا',
            
            'Night'  =>  'مساءً',
            
            'number_you_entered_is_already_registered'  =>  'الرقم الذي أدخلته مسجل بالفعل.',
            
            'go_to_home'  =>  'الذهاب إلى الصفحة الرئيسية',
            
            'no_products_in_cart'  =>  'لا توجد منتجات في السلة!',
            
            'please_choose_some_products_to_buy'  =>  'يرجى اختيار بعض المنتجات للشراء.',
            
            'you_dont_have_any_orders_yet'  =>  "ليس لديك أي طلبات حتى الآن.",
            
            'go_shopping'  =>  'اذهب للتسوق',
            
            'no_notifications_right_now'  =>  'لا توجد إشعارات في الوقت الحالي!',
            
            'you_are_up_to_date_would_work_well'  =>  'أنت محدث بالكامل.\nسيعمل بشكل جيد',
            
            'connection_lost!'  =>  'تم فقدان الاتصال!',
            
            'no_internet_connection_check_the_connection_to_your_network'  =>  'لا يوجد اتصال بالإنترنت، يرجى التحقق من الاتصال بالشبكة.',
            
            'no_offers'  =>  'لا توجد عروض.',
            
            'getting_search_result'  =>  'البحث عن منتج',
            
            'no_result_found'  =>  'لم يتم العثور على نتائج بحث.',
            
            'valid_mobile_number_is_required'  =>  'رقم هاتف صالح مطلوب.',
            
            'redirecting_in'  =>  'إعادة التوجيه خلال',
            
            'are_you_sure_cancel'  =>  'هل أنت متأكد من إلغاء الطلب؟',
            
            'yes'  =>  'نعم',
            
            'no'  =>  'لا',
            
            'order_id'  =>  'معرّف الطلب',
            
            'customer'  =>  'العميل',
            
            'view_details'  =>  'عرض التفاصيل',
            
            'ordered_products'  =>  'المنتجات المطلوبة',
            
            'products'  =>  'المنتجات',
            
            'product_description'  =>  'وصف المنتج',
            
            'order_details'  =>  'السلة',
            
            'setting_search_result'  =>  'بحث',
            
            'add_balance_successfully_in_wallet'  =>  'تمت إضافة الرصيد إلى المحفظة بنجاح.',
            
            'are_you_sure_quit_app'  =>  'هل أنت متأكد أنك تريد الخروج من التطبيق؟',
            
            'are_you_sure_remove_from_cart'  =>  'هل تريد إزالة المنتج من السلة؟',
            
            'quit_app'  =>  'الخروج من التطبيق',
            
            'wallet'  =>  'المحفظة',
            
            'selected_delivery_area_not_correct'  =>  'منطقة التوصيل المحددة غير صحيحة.',
            
            'do_you_want_signout'  =>  'هل تريد تسجيل الخروج؟',
            
            'selected_delivery_area_correct'  =>  'منطقة التوصيل المحددة غير صحيحة.',
            
            'admin_enable_firebase'  =>  'تفعيل Firebase',
            
            'admin_phonepe_redirect_mode_placeholder'  =>  'أدخل وضع إعادة التوجيه',
            
            'admin_phonepe_redirect_mode'  =>  'وضع إعادة التوجيه',
            
            'admin_paypal_transaction_completed_successfully' => 'تمت عملية الدفع عبر PayPal بنجاح.',
            
            'admin_your_payment_is_successful' => 'تم الدفع بنجاح.',
            
            'something_went_wrong' => 'حدث خطأ ما.',
            
            'admin_transaction_complete' => 'تمت العملية بنجاح.',
            
            'admin_you_have_canceled_the_transaction' => 'لقد قمت بإلغاء العملية.',
            
            'admin_payment_done' => 'تم الدفع بنجاح وتم تقديم الطلب.',
            
            'admin_error_while_placing_order' => 'حدث خطأ أثناء تقديم الطلب.',
            
            'admin_order_placed_succesfully' => 'تم تقديم الطلب بنجاح.',
            
            'admin_payment_failed' => 'فشل الدفع. يرجى المحاولة مرة أخرى.',
            
            'admin_paystack_token_expired' => 'انتهت صلاحية رمز Paystack. يرجى تحديث الصفحة والمحاولة مرة أخرى.',
            
            'alert_for_error_try_again' => 'حدث خطأ، يرجى المحاولة مرة أخرى.',
            
            'admin_delivering_date_issues' => 'لا نقوم بالتوصيل في التاريخ المحدد.',
            
            'admin_otp_required' => 'رمز التحقق مطلوب.',
            
            'admin_failed_signin_try_again' => 'فشل تسجيل الدخول. يرجى المحاولة مرة أخرى.',
            
            'admin_otp_is_wrong_or_server_error' => 'رمز التحقق غير صحيح أو قد يكون هناك خطأ في الخادم. يرجى المحاولة مرة أخرى.',
            
            'admin_please_verified_recaptcha' => 'يرجى التحقق من reCAPTCHA.',
            
            'admin_otp_not_send_due_to_invalid_captcha' => 'تعذر إرسال رمز التحقق بسبب فشل التحقق من CAPTCHA أو تجاوز عدد المحاولات المسموح بها.',
            
            'admin_recaptcha_expired' => 'انتهت صلاحية reCAPTCHA، يرجى حله مرة أخرى.',
            
            'admin_phone_number_contain_digit' => 'يجب أن يحتوي رقم الهاتف على أرقام فقط.',
            
            'admin_phone_number_length' => 'يجب أن يكون رقم الهاتف بين 8 و15 رقمًا.',
            
            'admin_phone_number_is_required.' => 'رقم الهاتف مطلوب.',
            
            'website_number_too_long.' => 'الرقم طويل جدًا.',
            
            'website_number_too_short.' => 'الرقم قصير جدًا.',
            
            'website_Invalid_country_code.' => 'رمز الدولة غير صالح.',
            
            'website_invalid_number.' => 'رقم غير صالح.',
            
            'admin_one_time_password_is' => 'رمز التحقق لمرة واحدة الخاص بك هو',
            
            'enable_mail_order_btn' => 'إرسال الطلب عبر البريد الإلكتروني',
            
            'admin_google_address_map_api_key' => 'مفتاح API لخرائط Google',
            
            'admin_address_longitude' => 'خط الطول لعنوان جهة الاتصال',
            
            'admin_address_latitude' => 'خط العرض لعنوان جهة الاتصال',
            
            'web_go_back' => 'العودة إلى تسجيل الدخول',
            
            'user_login' => 'تسجيل الدخول',
            
            'admin_firebase_measurement_id' => 'معرّف قياس Firebase',
            
            'admin_firebase_app_id' => 'معرّف تطبيق Firebase',
            
            'admin_firebase_messaging_sender_id' => 'معرّف مرسل رسائل Firebase',
            
            'admin_firebase_storage_bucket' => 'مستودع تخزين Firebase',
            
            'admin_firebase_project_id' => 'معرّف مشروع Firebase',
            
            'admin_firebase_auth_domain' => 'نطاق مصادقة Firebase',
            
            'admin_paypal_app_id' => 'معرّف تطبيق PayPal',
            
            'admin_paystack_merchant_email' => 'البريد الإلكتروني لتاجر Paystack',
            
            'admin_firebase_messaging_vapid_publickey' => 'مفتاح VAPID العام لرسائل Firebase',
            
            'admin_firebase_credential_json' => 'ملف بيانات اعتماد Firebase بصيغة JSON',
            
            'admin_is_enable_test_mode' => 'وضع الاختبار',
            
            'Payment_Transection_ID' => 'معرّف معاملة الدفع',
            
            'Payment_Status' => 'حالة الدفع',
            
            'admin_paystack_merchant_email_placeholder' => 'أدخل البريد الإلكتروني لتاجر Paystack',
            
            'alert_cart_added_successfully' => 'تمت إضافة المنتج إلى السلة بنجاح.',
            
            'admin_payment_option' => 'إعدادات الدفع',
            
            'admin_razorpay_payment_gateway_not_support_currency' => 'بوابة الدفع Razorpay لا تدعم هذه العملة.',
            
            'admin_stripe_payment_gateway_not_support_currency' => 'بوابة الدفع Stripe لا تدعم هذه العملة.',
            
            'admin_paypal_payment_gateway_not_support_currency' => 'بوابة الدفع PayPal لا تدعم هذه العملة.',
            
            'admin_paytm_payment_gateway_not_support_currency' => 'بوابة الدفع Paytm لا تدعم هذه العملة.',
            
            'admin_phonepe_payment_gateway_not_support_currency' => 'بوابة الدفع PhonePe لا تدعم هذه العملة.',
            
            'admin_instamojo_payment_gateway_not_support_currency' => 'بوابة الدفع Instamojo لا تدعم هذه العملة.',
            
            'admin_flutterwave_payment_gateway_not_support_currency' => 'بوابة الدفع Flutterwave لا تدعم هذه العملة.',
            
            'admin_paystack_payment_gateway_not_support_currency' => 'بوابة الدفع Paystack لا تدعم هذه العملة.',
            
            'cancel_order_help_text'  => 'ملاحظة: سيتم تحويل مبلغ الطلب الملغى إلى المحفظة فقط.',
            
            'date_not_available'  => 'البيانات غير متوفرة.',
            
            'session_expired'  =>  'انتهت الجلسة!',
            
            'enter_your_name'  =>  'الاسم مطلوب.',
            
            'enter_your_email'  =>  'البريد الإلكتروني مطلوب.',
            
            'enter_your_phone'  =>  'رقم الهاتف مطلوب.',
            
            'valid_email_is_required'  =>  'البريد الإلكتروني الصحيح مطلوب.',
            
            'please_follow_our_offers_later'  =>  'يرجى متابعة عروضنا لاحقًا.',
            
            'payment_method'  =>  'طريقة الدفع',
            
            'data_not_available'  =>  'البيانات غير متوفرة.',
            
            'otp_expired'  =>  'انتهت صلاحية رمز التحقق.',
            
            'resend_otp_in'  =>  'إعادة إرسال رمز التحقق خلال',
            
            
            'admin_enable_firebase'  =>  'تفعيل Firebase',
            
            'admin_phonepe_redirect_mode_placeholder'  =>  'أدخل وضع إعادة التوجيه',
            
            'admin_phonepe_redirect_mode'  =>  'وضع إعادة التوجيه',
            
            'admin_paypal_transaction_completed_successfully'  =>  'تمت عملية الدفع عبر PayPal بنجاح.',
            
            'admin_your_payment_is_successful'  =>  'تم الدفع بنجاح.',
            
            'something_went_wrong'  =>  'حدث خطأ ما.',
            
            'admin_transaction_complete'  =>  'تمت العملية بنجاح.',
            
            'admin_you_have_canceled_the_transaction'  =>  'لقد قمت بإلغاء العملية.',
            
            'admin_payment_done'  =>  'تم الدفع بنجاح وتم تقديم الطلب.',
            
            'admin_error_while_placing_order'  =>  'حدث خطأ أثناء تقديم الطلب.',
            
            'admin_order_placed_succesfully'  =>  'تم تقديم الطلب بنجاح.',
            
            'admin_payment_failed'  =>  'فشل الدفع. يرجى المحاولة مرة أخرى.',
            
            'admin_paystack_token_expired'  =>  'انتهت صلاحية رمز Paystack. يرجى تحديث الصفحة والمحاولة مرة أخرى.',
            
            'alert_for_error_try_again'  =>  'حدث خطأ، يرجى المحاولة مرة أخرى.',
            
            'admin_delivering_date_issues'  =>  'لا نقوم بالتوصيل في التاريخ المحدد.',
            
            'admin_otp_required'  =>  'رمز التحقق مطلوب.',
            
            'admin_failed_signin_try_again'  =>  'فشل تسجيل الدخول. يرجى المحاولة مرة أخرى.',
            
            'admin_otp_is_wrong_or_server_error'  =>  'رمز التحقق غير صحيح أو قد يكون هناك خطأ في الخادم. يرجى المحاولة مرة أخرى.',
            
            'admin_please_verified_recaptcha'  =>  'يرجى التحقق من reCAPTCHA.',
            
            'admin_otp_not_send_due_to_invalid_captcha'  =>  'تعذر إرسال رمز التحقق بسبب فشل التحقق من CAPTCHA أو تجاوز عدد المحاولات المسموح بها.',
            
            'admin_recaptcha_expired'  =>  'انتهت صلاحية reCAPTCHA، يرجى حله مرة أخرى.',
            
            'admin_phone_number_contain_digit'  =>  'يجب أن يحتوي رقم الهاتف على أرقام فقط.',
            
            'admin_phone_number_length'  =>  'يجب أن يكون رقم الهاتف بين 8 و15 رقمًا.',
            
            'admin_phone_number_is_required'  =>  'رقم الهاتف مطلوب.',
            
            'website_number_too_long'  =>  'الرقم طويل جدًا.',
            
            'website_number_too_short'  =>  'الرقم قصير جدًا.',
            
            'website_Invalid_country_code'  =>  'رمز الدولة غير صالح.',
            
            'website_invalid_number'  =>  'رقم غير صالح.',
            
            'admin_one_time_password_is'  =>  'رمز التحقق لمرة واحدة الخاص بك هو',
            
            'enable_mail_order_btn'  =>  'إرسال الطلب عبر البريد الإلكتروني',
            
            'admin_google_address_map_api_key'  =>  'مفتاح API لخرائط Google',
            
            'admin_address_longitude'  =>  'خط الطول لعنوان جهة الاتصال',
            
            'admin_address_latitude'  =>  'خط العرض لعنوان جهة الاتصال',
            
            'web_go_back'  =>  'العودة إلى تسجيل الدخول',
            
            'user_login'  =>  'تسجيل الدخول',
            
            'admin_firebase_measurement_id'  =>  'معرّف قياس Firebase',
            
            'admin_firebase_app_id'  =>  'معرّف تطبيق Firebase',
            
            'admin_firebase_messaging_sender_id'  =>  'معرّف مرسل رسائل Firebase',
            
            'admin_firebase_storage_bucket'  =>  'مستودع تخزين Firebase',
            
            'admin_firebase_project_id'  =>  'معرّف مشروع Firebase',
            
            'admin_firebase_auth_domain'  =>  'نطاق مصادقة Firebase',
            
            'admin_paypal_app_id'  =>  'معرّف تطبيق PayPal',
            
            'admin_paystack_merchant_email'  =>  'البريد الإلكتروني لتاجر Paystack',
            
            'admin_firebase_messaging_vapid_publickey'  =>  'مفتاح VAPID العام لرسائل Firebase',
            
            'admin_firebase_credential_json'  =>  'ملف بيانات اعتماد Firebase بصيغة JSON',
            
            'admin_is_enable_test_mode'  =>  'وضع الاختبار',
            
            'admin_paystack_merchant_email_placeholder'  =>  'أدخل البريد الإلكتروني لتاجر Paystack',
            
            'alert_cart_added_successfully'  =>  'تمت إضافة المنتج إلى السلة بنجاح.',
            
            
            'admin_payment_option'  =>  'إعدادات الدفع',
            
            'admin_razorpay_payment_gateway_not_support_currency'  =>  'بوابة دفع Razorpay لا تدعم هذه العملة.',
            
            'admin_stripe_payment_gateway_not_support_currency'  =>  'بوابة دفع Stripe لا تدعم هذه العملة.',
            
            'admin_paypal_payment_gateway_not_support_currency'  =>  'بوابة دفع PayPal لا تدعم هذه العملة.',
            
            'admin_paytm_payment_gateway_not_support_currency'  =>  'بوابة دفع Paytm لا تدعم هذه العملة.',
            
            'admin_phonepe_payment_gateway_not_support_currency'  =>  'بوابة دفع PhonePe لا تدعم هذه العملة.',
            
            'admin_instamojo_payment_gateway_not_support_currency'  =>  'بوابة دفع Instamojo لا تدعم هذه العملة.',
            
            'admin_flutterwave_payment_gateway_not_support_currency'  =>  'بوابة دفع Flutterwave لا تدعم هذه العملة.',
            
            'admin_paystack_payment_gateway_not_support_currency'  =>  'بوابة دفع Paystack لا تدعم هذه العملة.',
            
            'cancel_order_help_text'  =>  'ملاحظة: سيتم تحويل مدفوعات الطلبات الملغاة إلى المحفظة فقط.',
            
            'date_not_available'  =>  'البيانات غير متاحة',
            
            'session_expired'  =>  'انتهت صلاحية الجلسة!',
            
            'enter_your_name'  =>  'الاسم مطلوب',
            
            'enter_your_email'  =>  'البريد الإلكتروني مطلوب',
            
            'enter_your_phone'  =>  'رقم الهاتف مطلوب',
            
            'valid_email_is_required'  =>  'البريد الإلكتروني الصحيح مطلوب',
            
            'please_follow_our_offers_later'  =>  'يرجى متابعة عروضنا لاحقًا.',
            
            'data_not_available'  =>  'البيانات غير متاحة',
            
            'otp_expired'  =>  'انتهت صلاحية رمز التحقق',
            
            'resend_otp_in'  =>  'إعادة إرسال رمز التحقق خلال',
            
            'payment_method'  =>  'طريقة الدفع',
            
            'payment_add_card'  =>  'إضافة بطاقة',
            
            'payment_cardholder_name'  =>  'اسم حامل البطاقة',
            
            'payment_card_number'  =>  'رقم البطاقة',
            
            'payment_card_expiry_date'  =>  'تاريخ انتهاء الصلاحية',
            
            'payment_card_expiry_month'  =>  'شهر الانتهاء',
            
            'payment_card_expiry_year'  =>  'سنة الانتهاء',
            
            'payment_card_security_code'  =>  'رمز الأمان',
            
            'payment_Transaction_id'  =>  'معرف المعاملة المالية',
            
            'payment_status'  =>  'حالة الدفع',
            
            'payment_method_not_selected'  =>  'لم يتم تحديد طريقة الدفع',
            
            'cancel_order_help_text'  =>  'ملاحظة: سيتم تحويل مدفوعات الطلبات الملغاة إلى المحفظة. (ينطبق فقط على المعاملات عبر الإنترنت والمحفظة.)',
            
            'payment_cancelled'  =>  'تم إلغاء الدفع',
            
            'payment_error'  =>  'خطأ في الدفع',
            
            'payment_success'  =>  'تم الدفع بنجاح',
            
            'getting_search_result'  =>  'بحث عن المنتج',
            
            'payment_failed'  =>  'فشل الدفع',
            
            'payment_transection_id'  =>  'معرف المعاملة المالية',
            
            'Payment_method'  =>  'طريقة الدفع',
            
            'add_to_cart'  =>  'إضافة إلى السلة',
            
            'admin_csv'  =>  'CSV',
            
            'admin_pdf'  =>  'PDF',
            
            'payment_method_cash'  =>  'نقدًا',
            
            'admin_setup_mail_setting_to_use_contactus_reply_feature'  =>  'قم بإعداد إعدادات البريد الإلكتروني لاستخدام ميزة الرد على اتصل بنا',
            
            'admin_not_replied'  =>  'لم يتم الرد',
            
            'admin_spalsh_screen'  =>  'شاشة البداية',
            
            'admin_state'  =>  'الولاية',
            
            'admin_zipcode'  =>  'الرمز البريدي',
            
            'admin_google_translate_configuration'  =>  'إعدادات ترجمة Google',
            
            'admin_is_enable_google_map_add_address'  =>  'تمكين إضافة العنوان عبر خرائط Google',
            
            'admin_is_enable_app_google_map_add_address'  =>  'تمكين إضافة العنوان عبر تطبيق خرائط Google',
            
            'admin_menu_state'  =>  'الولاية',
            
            'admin_menu_city'  =>  'المدينة',
            
            'admin_menu_zipcode'  =>  'الرمز البريدي',
            
            'admin_state_list'  =>  'قائمة الولايات',
            
            'admin_search_by_name'  =>  'البحث بالاسم',
            
            'admin_state_add'  =>  'إضافة ولاية',
            
            'admin_add_new_state'  =>  'إضافة ولاية جديدة',
            
            'admin_edit_state'  =>  'تعديل الولاية',
            
            'admin_state_name_placeholder'  =>  'اسم الولاية',
            
            'admin_city_list'  =>  'قائمة المدن',
            
            'admin_select_state'  =>  'اختر الولاية',
            
            'admin_add_new_city'  =>  'إضافة مدينة جديدة',
            
            'admin_city_name'  =>  'اسم المدينة',
            
            'admin_edit_city'  =>  'تعديل المدينة',
            
            'zipcode'  =>  'الرمز البريدي',
            
            'select_zipcode'  =>  'اختر الرمز البريدي',
            
            'alert_address_linked_to_order'  =>  'العنوان مرتبط بالطلب',
            
            'select_zipcode_type_length_msg'  =>  'رسالة طول نوع الرمز البريدي',
            
            'no_area_found_on_typed_zipcode'  =>  'لم يتم العثور على منطقة للرمز البريدي المدخل',
            
            'admin_enabled_fast_2_sms'  =>  'تم تمكين Fast 2 SMS',
            
            'admin_fast_2_sms_configuration'  =>  'إعدادات Fast 2 SMS',
            
            'admin_fast_2_sms_sender_id'  =>  'معرف المرسل في Fast 2 SMS',
            
            'admin_fast_2_sms_api_key'  =>  'مفتاح API لـ Fast 2 SMS',
            
            'admin_phone_number_is_required'  =>  'رقم الهاتف مطلوب',
            
            'admin_menu_global_settings'  =>  'الإعدادات العامة',
            
            'admin_app_force_update'  =>  'إجبار التطبيق على التحديث',
            
            'admin_is_android_app_force_update_placeholder'  =>  'هل تريد إجبار تحديث تطبيق Android؟',
            
            'admin_is_ios_app_force_update_placeholder'  =>  'هل تريد إجبار تحديث تطبيق iOS؟',
            
            'admin_enable_countries_for_signin'  =>  'تمكين تسجيل الدخول من دول معينة',
            
            'admin_order_delivery_days'  =>  'أيام التوصيل',
            
            'admin_no_of_delivery'  =>  'عدد عمليات التوصيل',
            
            'admin_per_delivery_amount'  =>  'قيمة كل عملية توصيل',
            
            'delivery_fee'  =>  'رسوم التوصيل',
            
            'admin_2_factor_configuration'  =>  'إعداد المصادقة الثنائية',
            
            'admin_enabled_2_factor'  =>  'تمكين المصادقة الثنائية',
            
            'admin_2_factor_api_key'  =>  'مفتاح API للمصادقة الثنائية',
            
            'admin_liqpay_payment_gateway'  =>  'بوابة دفع LiqPay',
            
            'admin_payment_gateway_liqpay'  =>  'بوابة دفع LiqPay',
            
            'admin_liqpay_public_key'  =>  'المفتاح العام لـ LiqPay',
            
            'admin_liqpay_public_key_placeholder'  =>  'أدخل المفتاح العام لـ LiqPay',
            
            'admin_liqpay_private_key'  =>  'المفتاح الخاص بـ LiqPay',
            
            'admin_liqpay_private_key_placeholder'  =>  'أدخل المفتاح الخاص بـ LiqPay',
            
            'pay_using_liqpay'  =>  'الدفع عبر LiqPay',
            
            'admin_state_name'  =>  'اسم الولاية',
            
            'admin_city_add'  =>  'إضافة مدينة',
            
            'admin_city_name_placeholder'  =>  'أدخل اسم المدينة',
            
            'admin_nearest_delivery_date_user_can_select'  =>  'أقرب تاريخ تسليم يمكن للمستخدم اختياره',
            
            'admin_otp_not_send_due_to_invalid_number'  =>  'لم يتم إرسال رمز التحقق بسبب رقم غير صالح',
            
            'admin_spalsh_screen_resolution'  =>  'الدقة 512×512',
            
            'admin_website_logo_resolution'  =>  'الدقة 140×52',
            
            'admin_website_favicon_resolution'  =>  'الدقة 32×32',
            
            'admin_about_product_resolution'  =>  'الدقة 344×493',
            
            'admin_mobile_image_resolution'  =>  'الدقة 300×557',
            
            'admin_website_icon1_resolution'  =>  'الدقة 141×200',
            
            'admin_website_icon2_resolution'  =>  'الدقة 141×200',
            
            'admin_website_icon3_resolution'  =>  'الدقة 141×200',
            
            'admin_website_icon4_resolution'  =>  'الدقة 141×200',
            
            'admin_rate_us'  =>  'قيمنا',
            
            'admin_rate_us_android'  =>  'تقييم أندرويد',
            
            'admin_rate_us_ios'  =>  'تقييم iOS',
            
            'admin_deactivated'  =>  'تم التعطيل',
            'admin_menu_drivers' => 'السائقون',
            'admin_menu_orders_list' => 'قائمة الطلبات',
            'admin_menu_cancel_request' => 'طلب الإلغاء',
            'admin_menu_day_delivery' => 'توصيل يومي',
            'admin_menu_revenue' => 'الإيرادات',
            'admin_menu_active_subscription' => 'الاشتراكات النشطة',
            'admin_menu_apps' => 'التطبيقات',
            'admin_menu_pages' => 'الصفحات',
            'admin_menu_banners' => 'اللافتات',
            'admin_menu_offers' => 'العروض',
            'admin_menu_cms' => 'إدارة المحتوى',
            'admin_menu_contact_us' => 'اتصل بنا',
            'admin_menu_partners' => 'الشركاء/الجوائز',
            'admin_menu_settings' => 'الإعدادات',
            'admin_menu_app_settings' => 'إعدادات التطبيق',
            'admin_menu_notification_settings' => 'إعدادات الإشعارات',
            'admin_menu_website_settings' => 'إعدادات الموقع',
            'admin_menu_holidays' => 'العطلات',
            'admin_menu_timeslots' => 'المواعيد الزمنية',
            'admin_menu_social' => 'التواصل الاجتماعي',
            'admin_menu_payment_gateway' => 'بوابات الدفع',
            'admin_menu_localisation' => 'التعريب',
            'admin_menu_language_list' => 'قائمة اللغات',
            'admin_menu_language_keyword' => 'كلمات اللغة',
            'admin_menu_push_notification' => 'إشعارات الدفع',
            'admin_menu_delivery_areas' => 'مناطق التوصيل',
            'admin_button_back' => 'رجوع',
            'admin_button_edit' => 'تعديل',
            'admin_button_detail' => 'تفاصيل',
            'admin_button_translation' => 'الترجمة',
            'admin_button_upload' => 'رفع',
            'admin_button_search' => 'بحث',
            'admin_button_update' => 'تحديث',
            'admin_button_delete' => 'حذف',
            'admin_button_sign_in' => 'تسجيل الدخول',
            'admin_dashboard_updated_at' => 'تم التحديث في',
            'admin_dashboard_total_order_amnt' => 'إجمالي مبلغ الطلب',
            'admin_dashboard_pending_orders_at' => 'طلبات معلقة في',
            'admin_dashboard_chart' => 'المخطط البياني',
            'admin_dashboard_user_and_orders' => 'المستخدم والطلبات',
            'admin_dashboard_recent_orders_list' => 'قائمة الطلبات الأخيرة',
            'admin_dashboard_view_all' => 'عرض الكل',
            'admin_product_new' => 'منتج جديد',
            'admin_product_info' => 'معلومات المنتج',
            'admin_product_translation' => 'ترجمة المنتجات',
            'admin_product_name' => 'اسم المنتج',
            'admin_user_name' => 'اسم المستخدم',
            'admin_user_info' => 'معلومات المستخدم',
            'admin_user_new' => 'مستخدم جديد',
            'admin_user_wallet' => 'محفظة المستخدم',
            'admin_user_wallet_add' => 'إضافة إلى المحفظة',
            'admin_user_wallet_balance' => 'رصيد محفظة المستخدم',
            'admin_user_phone' => 'رقم هاتف المستخدم',
            'admin_table_action' => 'الإجراء',
            'admin_table_sno' => 'رقم تسلسلي',
            'admin_price' => 'السعر',
            'admin_image' => 'الصورة',
            'admin_showing' => 'عرض',
            'admin_of' => 'من',
            'admin_email' => 'البريد الإلكتروني',
            'admin_record_update' => 'تحديث السجل',
            'admin_add_new_record' => 'إضافة سجل جديد',
            'admin_new_record' => 'سجل جديد',
            'admin_type' => 'النوع',
            'admin_select_language' => 'اختر اللغة',
            'admin_title' => 'العنوان',
            'admin_subtitle' => 'العنوان الفرعي',
            'admin_welcome_text' => 'مرحبًا بك في لوحة التحكم!',
            'admin_welcome_text2' => 'يرجى تسجيل الدخول إلى حسابك وبدء المغامرة',
            'admin_password' => 'كلمة المرور',
            'admin_active' => 'نشط',
            'admin_deactive' => 'غير نشط',
            'admin_status' => 'الحالة',
            'admin_mobile' => 'الهاتف المحمول',
            'admin_message' => 'الرسالة',
            'admin_date' => 'التاريخ',
            'admin_replied' => 'تم الرد',
            'admin_reply' => 'رد',
            'admin_details' => 'التفاصيل',
            'admin_created_at' => 'تاريخ الإنشاء',
            'admin_phone' => 'الهاتف',
            'admin_amount' => 'المبلغ',
            'admin_method' => 'طريقة الدفع',
            'admin_admin' => 'المسؤول',
            'admin_message_no_result_found' => 'لم يتم العثور على نتائج.',
            'admin_start_date' => 'تاريخ البدء',
            'admin_end_date' => 'تاريخ الانتهاء',
            'admin_email_placeholder' => 'يمكنك استخدام الأحرف، الأرقام والنقاط',
            'admin_contact_us_list' => 'قائمة اتصل بنا',
            'admin_description' => 'الوصف',
            'admin_pending' => 'قيد الانتظار',
            'admin_approved' => 'موافق عليه',
            'admin_declined' => 'مرفوض',
            'admin_select_user' => 'اختر المستخدم',
            'admin_location_name' => 'اسم الموقع',
            'admin_zip_code' => 'الرمز البريدي',
            'admin_about_us' => 'معلومات عنا',
            'admin_about_us_list' => 'قائمة معلومات عنا',
            'admin_about_us_award' => 'جائزة',
            'admin_about_us_partner' => 'شريك',
            'admin_about_us_translation' => 'ترجمة معلومات عنا',
            'admin_about_us_info' => 'معلومات عنّا',
            'admin_banner_list' => 'قائمة اللافتات',
            'admin_banner_info' => 'معلومات اللافتة',
            'admin_banner_website' => 'الموقع الإلكتروني',
            'admin_banner_app' => 'التطبيق',
            'admin_banner_add' => 'إضافة لافتة جديدة',
            'admin_banner_new' => 'لافتة جديدة',
            'admin_banner_translation' => 'ترجمة اللافتات',
            'admin_coupon' => 'العروض / القسائم',
            'admin_coupon_list' => 'قائمة القسائم',
            'admin_coupon_info' => 'معلومات القسيمة',
            'admin_coupon_name' => 'اسم القسيمة',
            'admin_coupon_type_fixed' => 'مبلغ ثابت',
            'admin_coupon_type_percent' => 'نسبة مئوية',
            'admin_payment_gateway_paylab' => 'باي لاب',
            'admin_google_analysis' => 'تحليل جوجل',
            'admin_static_pages_translation' => 'ترجمة الصفحات الثابتة',
            'admin_static_pages_list' => 'قائمة الصفحات الثابتة',
            'admin_static_pages_info' => 'معلومات الصفحات الثابتة',
            'admin_payment_gateway_razorpay' => 'رازور باي',
            'account_deletion_title' => 'حذف الحساب',
            'admin_language_direction' => 'اتجاه اللغة',
            'default_otp_message' => 'استخدم رمز OTP الافتراضي: 1234',
            'default_number_message' => 'استخدم الرقم الافتراضي: 9171243650',
            'admin_language_code_placeholder' => 'رمز اللغة',
            'admin_select_language_code' => 'اختر رمز اللغة',
            'admin_directon_placeholde' => 'اتجاه اللغة',
            'admin_select_language_direction' => 'اختر اتجاه اللغة',
            'admin_ltr' => 'من اليسار إلى اليمين',
            'admin_rtl' => 'من اليمين إلى اليسار',
            'admin_language_directon_placeholder' => 'اتجاه اللغة',
            'admin_name_placeholder' => 'أدخل الاسم',
            'admin_otp' => 'رمز التحقق OTP',
            'admin_firebase_configuration' => 'إعدادات Firebase',
            'paytm_industry_type' => 'نوع الصناعة',
            'paytm_industry_type_placeholder' => 'أدخل نوع الصناعة',
            'message_data_translated_successfully' => 'تمت ترجمة البيانات بنجاح',
            'admin_is_enable_msg91' => 'تفعيل Msg91',
            'no_result_found' => 'لم يتم العثور على نتائج بحث',
            'valid_mobile_number_is_required' => 'مطلوب رقم هاتف محمول صالح',
            'admin_user_account_deactive_msg' => 'حسابك غير نشط الآن. يرجى الاتصال بالمسؤول لمزيد من المعلومات',
            'user_deactivated' => 'غير نشط',
            'share_your_app' => 'شارك تطبيقك',
            'close' => 'إغلاق',
            'navigation_login_resgister' => 'تسجيل الدخول / التسجيل',
            'navigation_profile' => 'الملف الشخصي',
            'not_items_in_cart' => 'لا توجد عناصر في السلة',
            'add_items_cart_now' => 'أضف عناصر إلى السلة الآن',
            'pay_using_wallet' => 'المحفظة',
            'admin_banner_image_resolution' => 'الحجم الموصى به 1920x800 بكسل.',
            'enter_your_number_placeholder' => 'أدخل رقمك',
            'order_payment_status' => 'حالة الدفع',
            'payment_transaction_id' => 'معرّف المعاملة',
            'payment_success' => 'تم الدفع بنجاح',
            'payment_failed_or_cancelled' => 'فشل أو تم إلغاء الدفع',
            'page_company' => 'صفحة الشركة',
            'page_about' => 'صفحة من نحن',
            'page_privacy_policy' => 'سياسة الخصوصية',
            'page_term_and_condition' => 'الشروط والأحكام',
            'page_account_deletion' => 'حذف الحساب',
            'page_contact_us' => 'اتصل بنا',
            'stripe_please_correct_the_erros_and_try_again' => 'يرجى تصحيح الأخطاء والمحاولة مرة أخرى',
            'stripe_expiration_year' => 'سنة الانتهاء',
            'stripe_expiration_month' => 'شهر الانتهاء',
            'stripe_cvc' => 'رمز الأمان (CVC)',
            'stripe_card_number' => 'رقم البطاقة',
            'stripe_name_on_card' => 'الاسم على البطاقة',
            'request_faild' => 'فشل الطلب',
            'retry' => 'إعادة المحاولة',
            'ok' => 'موافق',
            'payment_failed' => 'فشل الدفع',
            'payment_error' => 'خطأ في الدفع',
            'payment_successful' => 'تم الدفع بنجاح',
            'your_payment_was_processed_successful' => 'تمت معالجة دفعتك بنجاح',
            'please_enter_valid_card_details' => 'يرجى إدخال تفاصيل بطاقة صحيحة',
            'invalid_card_details' => 'تفاصيل البطاقة غير صالحة',
            'card_details_are_valid' => 'تفاصيل البطاقة صالحة',
            'card_has_expired' => 'انتهت صلاحية البطاقة',
            'invalid_expiration_year' => 'سنة انتهاء غير صالحة',
            'invalid_expiration_month' => 'شهر انتهاء غير صالح',
            'invalid_cvc' => 'رمز أمان غير صالح',
            'invalid_card_number' => 'رقم بطاقة غير صالح',
            'entered_zipcode_is_not_within_our_delivery_range' => 'الرمز البريدي المدخل خارج نطاق التوصيل لدينا',
            'invalid_zipcode' => 'رمز بريدي غير صالح',
            'our_awards' => 'جوائزنا',
            'our_partners' => 'شركاؤنا',
            'your_order_delivery_address' => 'عنوان توصيل طلبك',
            'your_order_delivery_time' => 'وقت توصيل طلبك',
            'your_order_received' => 'تم استلام طلبك',
            'your_order_on_the_way' => 'طلبك في الطريق',
            'your_order_delivered' => 'تم توصيل طلبك',
            'home_about_product_popular_goods' => 'السلع الشائعة عن المنتج في الصفحة الرئيسية',
            'product_detail' => 'تفاصيل المنتج',
            'admin_phone_number_10_length' => 'يجب أن يكون رقم الهاتف مكونًا من 10 أرقام',
            'admin_serch_by_keyword' => 'البحث بالكلمة المفتاحية',
            'admin_platform' => 'المنصة',
            'admin_web' => 'الويب',
            'admin_admin' => 'المسؤول',
            'admin_an_error_occurred' => 'حدث خطأ',
            'admin_value_in' => 'القيمة في',
            'message_record_created_successfully' => 'تم إنشاء السجل بنجاح',
            'message_record_updated_successfully' => 'تم تحديث السجل بنجاح',
            'message_can_not_delete_default_record' => 'لا يمكن حذف السجل الافتراضي',
            'message_record_deleted_successfully' => 'تم حذف السجل بنجاح',
            'message_status_updated_successfully' => 'تم تحديث الحالة بنجاح',
            'message_language_keyword_already_exist' => 'الكلمة المفتاحية للغة موجودة بالفعل',
            'message_upload_firebase_credentails_json_file' => 'قم بتحميل ملف JSON لمعلومات اعتماد Firebase',
            'message_translation_updated_successfully' => 'تم تحديث الترجمة بنجاح',
            'admin_search_by_name_email_phone' => 'البحث بالاسم أو البريد الإلكتروني أو رقم الهاتف',
            'status_replied' => 'تم الرد',
            'status_notreplied' => 'لم يتم الرد',
            'message_reply_to_your_contact_form_inquiry' => 'الرد على استفسارك في نموذج الاتصال',
            'message_reply_send_successfully' => 'تم إرسال الرد بنجاح',
            'status_active' => 'نشط',
            'status_deactive' => 'غير نشط',
            'message_selected_dates_already_exists' => 'التواريخ المحددة موجودة بالفعل',
            'admin_sms_setting' => 'إعدادات الرسائل القصيرة',
            'admin_enable_single_sms_service_at_a_time' => 'تمكين خدمة رسائل قصيرة واحدة فقط في كل مرة',
            'admin_note_for_firebase_sms_service' => 'تم إعداد إعداد Firebase هذا خصيصًا لموقع الويب. لتمكين إعدادات Firebase لتطبيق الهاتف المحمول، يرجى الرجوع إلى وثائق التثبيت للحصول على التعليمات التفصيلية.',
            'admin_set_as_default' => 'تعيين كافتراضي',
            'message_info_updated_successfully' => 'تم تحديث المعلومات بنجاح',
            'message_firebase_json_file_uploaded_successfully' => 'تم تحميل ملف JSON الخاص بـ Firebase بنجاح',
            'admin_uris_setting' => 'إعدادات URIs',
            'admin_contact_setting' => 'إعدادات الاتصال',
            'admin_seo_setting' => 'إعدادات SEO',
            'admin_logo_setting' => 'إعدادات الشعار',
            'admin_required_for_notification' => 'مطلوب للإشعار',
            'admin_file_is_uploaded' => 'تم تحميل الملف',
            'admin_yes' => 'نعم',
            'admin_no' => 'لا',
            'admin_current_date' => 'التاريخ الحالي',
            'admin_google_map_setup_intruction_in_app' => 'لإعداد خريطة Google في التطبيق، يرجى اتباع خطوات الوثيقة',
            'admin_click_here' => 'اضغط هنا',
            'message_data_fetched_successfully' => 'تم جلب البيانات بنجاح',
            'admin_search_by_location_name_or_zipcode' => 'البحث باسم الموقع أو الرمز البريدي',
            'admin_all_list' => 'عرض الكل',
            'admin_all_add' => 'إضافة الكل',
            'admin_all_update' => 'تحديث الكل',
            'admin_all_status' => 'كل الحالات',
            'admin_all_delete' => 'حذف الكل',
            'admin_all_translation' => 'جميع الترجمات',
            'admin_password_must_be_atleast_8_characters' => 'يجب أن تكون كلمة المرور 8 أحرف على الأقل',
            'message_profile_updated_successfully' => 'تم تحديث الملف الشخصي بنجاح',
            'message_wallet_transaction_submited_successfully' => 'تم إرسال معاملة المحفظة بنجاح',
            'admin_seach_by_name' => 'البحث بالاسم',
            'admin_paid' => 'مدفوع',
            'admin_waiting_for_client' => 'في انتظار العميل',
            'admin_processing' => 'قيد المعالجة',
            'admin_failed' => 'فشل',
            'admin_select_product' => 'اختر المنتج',
            'admin_select_driver' => 'اختر السائق',
            'admin_order_delivery_date' => 'تاريخ تسليم الطلب',
            'admin_order_date' => 'تاريخ الطلب',
            'admin_driver_status' => 'حالة السائق',
            'message_order_not_found' => 'لم يتم العثور على الطلب',
            'message_something_went_wrong' => 'حدث خطأ ما',
            'message_driver_assign_successfully' => 'تم تعيين السائق بنجاح',
            'admin_instruction_for_upload_multiple_images' => 'اضغط مع الاستمرار على زر Ctrl لتحديد صور متعددة في وقت واحد. ملاحظة: إذا لم تضغط على Ctrl، فستفقد الصور المحددة مسبقًا',
            'admin_click_here_to_upload' => 'اضغط هنا للتحميل',
            'admin_product_images' => 'صور المنتج',
            'message_discount_price_should_be_less_then_or_equal_to_base_price' => 'يجب أن يكون سعر الخصم أقل من أو يساوي السعر الأساسي',
            'admin_orders' => 'الطلبات',
            'admin_users' => 'المستخدمون',
            'admin_app' => 'التطبيق',
            'admin_website' => 'الموقع الإلكتروني',
            'admin_swal_yes_delete_it' => 'نعم، احذفه!',
            'admin_swal_you_will_not_be_able_to_revert_this' => 'لن تتمكن من التراجع عن هذا!',
            'admin_swal_are_you_sure' => 'هل أنت متأكد؟',
            'admin_swal_cancel' => 'إلغاء',
            'home_product_filtration' => 'تنقية من 5 مراحل',
            'home_product_max_purity' => 'أقصى درجة نقاء',
            'home_product_cholorine_free' => 'خالٍ من الكلور',
            'home_product_soft_drink' => 'ماء شرب ناعم',
            'home_about_product' => 'حول المنتج',
            'home_about_product_chemical' => 'التركيب الكيميائي',
            'home_about_product_Calcium' => 'ما هو مستوى TDS في لتر واحد من الماء؟',
            'home_about_product_Calcium_description' => 'مستوى TDS هو مقدار المواد الصلبة الذائبة الكلية الموجودة في الماء. زجاجة بسعة 1 لتر تحافظ على مستوى TDS يصل إلى 120 جزء في المليون (PPM).',
            'home_about_water_quality' => 'نُقدّر الجودة<br />بعناية.',
            'home_about_water_quality_description' => 'بيللينتيسك ألتريكيس إت سيم نون بلاسيرات. فيستيبيولوم نون أورنا فيستيبيولوم، أورناري فيليس فيلا',
            'home_about_water_quality_strong_immunity' => 'مناعة قوية',
            'home_about_water_quality_good_degistion' => 'هضم جيد',
            'home_about_water_quality_feeling' => 'شعور رائع',
            'home_about_call_ordering' => 'اتصل بنا على مدار الساعة للطلب',
            'home_about_call_ordering_description' => 'هل تريد ماءً نقيًا ومفلترًا دون عناء؟',
            'admin_you_can_not_deactive_the_selected_language_change_to_another_to_do_this' => 'لا يمكنك تعطيل اللغة المحددة. يرجى التبديل إلى لغة أخرى لتغيير الحالة',
            'alert_product_not_found' => 'لم يتم العثور على المنتج!',
            'alert_coupon_applied_successfully' => 'تم تطبيق القسيمة بنجاح!',
            'alert_cart_deleted_successfully' => 'تم حذف عنصر السلة بنجاح!',
            'alert_select_mandatory_fields' => 'يرجى ملء جميع الحقول الإلزامية',
            'alert_address_added_successfully' => 'تمت إضافة العنوان بنجاح',
            'alert_address_updated_successfully' => 'تم تحديث العنوان بنجاح',
            'alert_address_deleted_successfully' => 'تم حذف العنوان بنجاح',
            'alert_card_added_successfully' => 'تمت إضافة البطاقة بنجاح',
            'alert_profile_updated_successfully' => 'تم تحديث الملف الشخصي بنجاح',
            'alert_logout_successfully' => 'تم تسجيل الخروج بنجاح',
            'alert_contact_us_request_submited_successfully' => 'تم إرسال طلب "اتصل بنا" بنجاح!',
            'alert_card_deleted_successfully' => 'تم حذف البطاقة بنجاح',
            'alert_cancel_order_request_submited' => 'تم إرسال طلب إلغاء الطلب بنجاح',
            'alert_dont_have_sufficent_balance' => 'ليس لديك رصيد كافٍ في المحفظة لإتمام الشراء!',
            'alert_cart_updated_successfully' => 'تم تحديث السلة بنجاح!',
            'alert_select_date_rang_for_alternative' => 'يرجى تحديد نطاق التاريخ في حالة البديل!',
            'alert_select_date_range_for_monthly' => 'يرجى تحديد التواريخ في حالة الاشتراك الشهري!',
            'alert_select_date_range_for_weekly' => 'يرجى تحديد تاريخ البدء والانتهاء في حالة الاشتراك الأسبوعي!',
            'alert_select_date_range_for_daily' => 'يرجى تحديد تاريخ البدء والانتهاء في حالة الاشتراك اليومي!',
            'your_order_time' => 'وقت طلبك',
            'standard_free_delivery' => 'توصيل مجاني قياسي',
            'message_please_select_atleat_one_image' => 'يرجى تحديد صورة واحدة على الأقل',
        );

        $ignoreForWeb = ['admin_'];
        $ignoreForAdmin = [
            'navigation_',
            'pay_',
            'message_',
            'footer_',
            'placeholder_',
            'your_',
            'home_',
            'address_',
            'order_',
            'cancel_',
            'alert_',
            'wallet_'
        ];
        $ignoreForMobile = [
            'navigation_',
            'pay_',
            'message_',
            'footer_',
            'placeholder_',
            
            'your_',
            'home_',
            'address_',
            'order_',
            'cancel_',
            'alert_',
            
            'wallet_',
            'admin_'
        ];

        foreach ($dp_translations as $key  =>  $value) {
            $groupWeb = !array_filter($ignoreForWeb,
            fn($prefix)  =>  strpos($key,
            $prefix) === 0);
            $groupMobile = !array_filter($ignoreForMobile,
            fn($prefix)  =>  strpos($key,
            $prefix) === 0);
            $groupAdmin = !array_filter($ignoreForAdmin,
            fn($prefix)  =>  strpos($key,
            $prefix) === 0);

            if ($groupWeb) {
                $groups = ['web'];
            } elseif ($groupMobile) {
                $groups = ['mobile'];
            } elseif ($groupAdmin) {
                $groups = ['admin'];
            } else {
                $groups = ['admin','web','api'];
            }

            foreach ($groups as $group) {
                // Check for uniqueness using binary comparison for keyword and group
                $existingKeyword = LanguagesKeywords::where(DB::raw('BINARY `keyword`'), $key)
                    ->where('group',$group)
                    ->where('lang_code','ar')
                    ->where('value',$value)
                    ->first();

                if (!$existingKeyword) {
                    // new code
                     $existingKeyword = LanguagesKeywords::where(DB::raw('BINARY `keyword`'), $key)
                    ->where('group',$group)
                    ->where('lang_code','ar')
                    ->delete();
                    
                    LanguagesKeywords::insert([
                        'lang_code'  =>  'ar',
                        'group'  =>  $group,
                        'keyword'  =>  $key,
                        'value'  =>  $value,
                        'created_at'  =>  now(),
                    ]);
                }
            }
        }
    }
}