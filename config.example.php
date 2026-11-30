<?php
declare(strict_types=1);
/*
 * Plantilla de configuración.
 * Copia este archivo como config.php y rellena tus valores reales.
 * NUNCA subas config.php con credenciales a GitHub.
 */
return [
  'app_name' => 'Luz Divina Consultas Espirituales',
  'app_url' => 'https://tu-dominio.com',

  'db_host' => 'localhost',
  'db_port' => 3306,
  // Cloud SQL: deja db_host vacío y usa DB_SOCKET=/cloudsql/PROJECT:REGION:INSTANCE
  'db_socket' => '',
  'db_name' => 'luz_divina',
  'db_user' => 'tu_usuario_bd',
  'db_pass' => 'tu_password_bd',
  'db_charset' => 'utf8mb4',

  'whatsapp_number' => '34000000000',
  'whatsapp_message' => 'Hola, deseo reservar una consulta espiritual en Luz Divina.',

  // Solo usado por el instalador. Cámbialo antes de instalar.
  'admin_email' => 'admin@tu-dominio.com',
  'admin_password' => 'CAMBIAR_PASSWORD_AQUI',

  // Asistente IA (Groq). Deja vacío para usar respuesta fallback.
  'groq_api_key' => '',
  'groq_model' => 'llama-3.3-70b-versatile',

  'default_lang' => 'es',
  'supported_langs' => ['es', 'en', 'pt', 'fr', 'it'],
  'enabled_langs' => ['es'],

  'theme_mode' => 'celestial',
  'theme_bar' => '#2a1b45',
  'theme_grad_from' => '#8fd3ff',
  'theme_grad_to' => '#2b184a',
  'font_body' => 'Manrope',
  'font_heading' => 'Cinzel',
  'text_align' => 'left',
  'text_bold' => false,

  'messenger_enabled' => false,
  'messenger_page' => '',
  'social_facebook' => '',
  'social_instagram' => '',
  'social_youtube' => '',
  'social_tiktok' => '',
  'social_x' => '',

  'site_logo' => '',
  'currency_symbol' => '€',
  'hide_prices' => false,
  'price_hidden_text' => 'Consultar precio',

  'cookie_notice_enabled' => true,
  'ga4_id' => '',
  'meta_pixel_id' => '',

  'layout_builder' => false,
  'layout_buttons_align' => 'left',
  'layout_hero_image' => 'right',
  'layout_about_image' => 'left',
  'layout_service_images' => 'top',

  'float_side' => 'right',
  'float_position' => 'bottom-right',
  'float_whatsapp_position' => 'bottom-right',
  'float_messenger_position' => 'bottom-right',
  'float_chat_position' => 'bottom-right',
  'float_whatsapp_order' => 1,
  'float_messenger_order' => 2,
  'float_chat_order' => 3,

  'modules' => [
    'services' => true,
    'shop' => true,
    'booking_whatsapp' => true,
    'booking_form' => false,
    'about' => true,
    'contact' => true,
    'chat' => true,
    'home_services' => true,
    'home_shop' => true,
    'home_about' => true,
    'home_testimonials' => true,
    'home_faq' => true,
    'home_contact' => true,
  ],
];
