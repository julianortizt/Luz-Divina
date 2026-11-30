<?php
declare(strict_types=1);

/**
 * Contenido editable del sitio.
 *
 * Los valores por defecto viven aquí y el admin puede sobrescribirlos.
 * Las personalizaciones se guardan en data/content.json.
 */

function content_schema(): array {
    static $schema = null;
    if ($schema !== null) return $schema;

    $schema = [
        'Inicio · Banner principal' => [
            ['key' => 'home_hero_badge', 'label' => 'Texto superior del banner', 'type' => 'text', 'default' => 'Lectura espiritual de baraja española'],
            ['key' => 'home_hero_title', 'label' => 'Título principal', 'type' => 'text', 'default' => 'Luz, claridad y guía divina para tu camino'],
            ['key' => 'home_hero_subtitle', 'label' => 'Subtítulo', 'type' => 'textarea', 'default' => 'Un espacio sagrado para escuchar el mensaje que Dios tiene para ti a través de la baraja española, con amor, prosperidad y propósito.'],
            ['key' => 'home_hero_cta1', 'label' => 'Botón principal', 'type' => 'text', 'default' => 'Reservar lectura'],
            ['key' => 'home_hero_cta2', 'label' => 'Botón secundario', 'type' => 'text', 'default' => 'Explorar tienda'],
            ['key' => 'home_hero_image', 'label' => 'Imagen del banner', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1502134249126-9f3755a50d78?auto=format&fit=crop&w=1400&q=80'],
            ['key' => 'home_hero_mini_1', 'label' => 'Etiqueta pequeña 1', 'type' => 'text', 'default' => '✦ Baraja Española'],
            ['key' => 'home_hero_mini_2', 'label' => 'Etiqueta pequeña 2', 'type' => 'text', 'default' => '☾ Guía Espiritual'],
            ['key' => 'home_hero_mini_3', 'label' => 'Etiqueta pequeña 3', 'type' => 'text', 'default' => '♡ Amor y Prosperidad'],
            ['key' => 'home_hero_oracle_label', 'label' => 'Título sobre la imagen', 'type' => 'text', 'default' => 'Mensaje de luz'],
            ['key' => 'home_hero_signature', 'label' => 'Firma del lema', 'type' => 'text', 'default' => '— Luz Divina Consultas Espirituales'],
            ['key' => 'home_hero_oracle', 'label' => 'Mensaje sobre la imagen', 'type' => 'textarea', 'default' => 'La gracia divina ya está obrando en tu vida. Respira, confía y abre tu corazón a la claridad que mereces.'],
            ['key' => 'home_slogan', 'label' => 'Lema del sitio', 'type' => 'textarea', 'default' => 'Abro mi corazón a todas las formas de luz, amor, prosperidad y alegría que Dios quiera manifestar en mí y a través de mí. Yo Soy un canal de la gracia divina viviendo en perfecta sincronía con la voluntad de Dios. Manifiesto solo lo bueno, lo bendito y lo abundante aquí y ahora. Gracias, gracias, gracias, porque sé que está hecho a la velocidad de mi pensamiento.'],
        ],
        'Inicio · Servicios' => [
            ['key' => 'home_services_title', 'label' => 'Título de la sección', 'type' => 'text', 'default' => 'Lecturas que iluminan el alma'],
            ['key' => 'home_services_lead', 'label' => 'Texto introductorio', 'type' => 'textarea', 'default' => 'Lecturas y acompañamiento espiritual con sensibilidad, respeto y conexión divina.'],
            ['key' => 'home_services_image_1', 'label' => 'Imagen de servicio 1', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80'],
            ['key' => 'home_services_image_2', 'label' => 'Imagen de servicio 2', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?auto=format&fit=crop&w=1200&q=80'],
            ['key' => 'home_services_image_3', 'label' => 'Imagen de servicio 3', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80'],
        ],
        'Inicio · Nosotros' => [
            ['key' => 'home_about_badge', 'label' => 'Texto superior', 'type' => 'text', 'default' => 'Un santuario de luz'],
            ['key' => 'home_about_title', 'label' => 'Título', 'type' => 'text', 'default' => 'Una experiencia espiritual elegante y cercana'],
            ['key' => 'home_about_lead', 'label' => 'Texto destacado', 'type' => 'textarea', 'default' => 'Luz Divina Consultas Espirituales nace para ofrecer orientación amorosa, claridad y conexión con la gracia divina.'],
            ['key' => 'home_about_body', 'label' => 'Párrafo principal', 'type' => 'textarea', 'default' => 'Cada lectura es un espacio de respeto, confidencialidad y presencia. Trabajamos desde la fe, la intuición y la sabiduría simbólica de la baraja española para ayudarte a ver con mayor claridad los caminos de amor, sanación, prosperidad y propósito.'],
            ['key' => 'home_about_image', 'label' => 'Imagen de la sección', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1200&q=80'],
            ['key' => 'home_about_item_1', 'label' => 'Beneficio 1', 'type' => 'text', 'default' => 'Lectura de baraja española con enfoque espiritual y amoroso.'],
            ['key' => 'home_about_item_2', 'label' => 'Beneficio 2', 'type' => 'text', 'default' => 'Confidencialidad, respeto y acompañamiento personalizado.'],
            ['key' => 'home_about_item_3', 'label' => 'Beneficio 3', 'type' => 'text', 'default' => 'Productos y servicios para nutrir tu energía y propósito.'],
        ],
        'Inicio · Tienda' => [
            ['key' => 'home_shop_title', 'label' => 'Título de la sección', 'type' => 'text', 'default' => 'Tienda espiritual'],
            ['key' => 'home_shop_lead', 'label' => 'Texto introductorio', 'type' => 'textarea', 'default' => 'Herramientas seleccionadas para acompañar tu práctica espiritual.'],
            ['key' => 'home_shop_fallback_image', 'label' => 'Imagen por defecto de producto', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1570303345338-e1f0eddf4946?auto=format&fit=crop&w=1200&q=80'],
        ],
        'Inicio · Testimonios y preguntas' => [
            ['key' => 'home_testimonials_title', 'label' => 'Título de testimonios', 'type' => 'text', 'default' => 'Voces que sintieron la luz'],
            ['key' => 'home_faq_title', 'label' => 'Título de preguntas frecuentes', 'type' => 'text', 'default' => 'Claridad para comenzar'],
            ['key' => 'home_faq_q1', 'label' => 'Pregunta 1', 'type' => 'text', 'default' => '¿Cómo funciona una lectura de baraja española?'],
            ['key' => 'home_faq_a1', 'label' => 'Respuesta 1', 'type' => 'textarea', 'default' => 'La lectura es un espacio de orientación espiritual donde se interpretan símbolos y mensajes para aportar claridad a tu situación actual.'],
            ['key' => 'home_faq_q2', 'label' => 'Pregunta 2', 'type' => 'text', 'default' => '¿Las consultas son confidenciales?'],
            ['key' => 'home_faq_a2', 'label' => 'Respuesta 2', 'type' => 'textarea', 'default' => 'Sí. Cada consulta se maneja con respeto absoluto, privacidad y sensibilidad.'],
            ['key' => 'home_faq_q3', 'label' => 'Pregunta 3', 'type' => 'text', 'default' => '¿Puedo comprar productos desde cualquier país?'],
            ['key' => 'home_faq_a3', 'label' => 'Respuesta 3', 'type' => 'textarea', 'default' => 'Sí, puedes realizar pedidos y te contactaremos para coordinar envío y pago según tu ubicación.'],
        ],
        'Inicio · Contacto' => [
            ['key' => 'home_contact_title', 'label' => 'Título', 'type' => 'text', 'default' => '¿Necesitas orientación?'],
            ['key' => 'home_contact_text', 'label' => 'Texto', 'type' => 'textarea', 'default' => 'Escríbenos y te responderemos con cercanía y discreción. También puedes usar el botón de WhatsApp para una atención rápida.'],
            ['key' => 'home_contact_button', 'label' => 'Botón', 'type' => 'text', 'default' => 'Enviar mensaje'],
        ],
        'Página Nosotros' => [
            ['key' => 'about_page_badge', 'label' => 'Texto superior', 'type' => 'text', 'default' => 'Nosotros'],
            ['key' => 'about_page_title', 'label' => 'Título', 'type' => 'text', 'default' => 'Sobre Nosotros'],
            ['key' => 'about_page_lead', 'label' => 'Texto introductorio', 'type' => 'textarea', 'default' => 'Luz Divina Consultas Espirituales nace para ofrecer orientación amorosa, claridad y conexión con la gracia divina.'],
            ['key' => 'about_page_image', 'label' => 'Imagen principal', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=80'],
            ['key' => 'about_page_heading', 'label' => 'Subtítulo', 'type' => 'text', 'default' => 'Fe, intuición y propósito'],
            ['key' => 'about_page_body1', 'label' => 'Párrafo 1', 'type' => 'textarea', 'default' => 'Cada lectura es un espacio de respeto, confidencialidad y presencia. Trabajamos desde la fe, la intuición y la sabiduría simbólica de la baraja española para ayudarte a ver con mayor claridad los caminos de amor, sanación, prosperidad y propósito.'],
            ['key' => 'about_page_body2', 'label' => 'Párrafo 2', 'type' => 'textarea', 'default' => 'Nuestro enfoque une la tradición simbólica de la baraja española con una mirada espiritual contemporánea, elegante y cercana. Cada encuentro busca abrir espacio a la claridad, la sanación y la abundancia que ya están disponibles para ti.'],
            ['key' => 'about_feature_1_title', 'label' => 'Valor 1 · título', 'type' => 'text', 'default' => 'Amor'],
            ['key' => 'about_feature_1_text', 'label' => 'Valor 1 · texto', 'type' => 'textarea', 'default' => 'Acompañamiento desde la empatía, la calma y el respeto por tu proceso personal.'],
            ['key' => 'about_feature_2_title', 'label' => 'Valor 2 · título', 'type' => 'text', 'default' => 'Luz'],
            ['key' => 'about_feature_2_text', 'label' => 'Valor 2 · texto', 'type' => 'textarea', 'default' => 'Lecturas orientadas a iluminar decisiones, desbloquear caminos y recuperar confianza.'],
            ['key' => 'about_feature_3_title', 'label' => 'Valor 3 · título', 'type' => 'text', 'default' => 'Abundancia'],
            ['key' => 'about_feature_3_text', 'label' => 'Valor 3 · texto', 'type' => 'textarea', 'default' => 'Una visión espiritual de prosperidad, propósito y manifestación consciente.'],
        ],
        'Página Servicios' => [
            ['key' => 'services_page_lead', 'label' => 'Texto introductorio', 'type' => 'textarea', 'default' => 'Lecturas y acompañamiento espiritual con sensibilidad, respeto y conexión divina.'],
            ['key' => 'services_page_image_1', 'label' => 'Imagen 1', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80'],
            ['key' => 'services_page_image_2', 'label' => 'Imagen 2', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?auto=format&fit=crop&w=1200&q=80'],
            ['key' => 'services_page_image_3', 'label' => 'Imagen 3', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80'],
            ['key' => 'services_page_intro', 'label' => 'Texto adicional del servicio', 'type' => 'textarea', 'default' => 'Esta lectura integra orientación en amor, prosperidad y propósito en una sola sesión espiritual personalizada.'],
        ],
        'Página Tienda' => [
            ['key' => 'shop_page_lead', 'label' => 'Texto introductorio', 'type' => 'textarea', 'default' => 'Herramientas seleccionadas para acompañar tu práctica espiritual.'],
            ['key' => 'shop_search_placeholder', 'label' => 'Texto del buscador', 'type' => 'text', 'default' => 'Buscar...'],
            ['key' => 'shop_all_categories', 'label' => 'Opción todas las categorías', 'type' => 'text', 'default' => 'Todas las categorías'],
            ['key' => 'shop_filter_button', 'label' => 'Botón filtrar', 'type' => 'text', 'default' => 'Filtrar'],
            ['key' => 'shop_empty', 'label' => 'Mensaje sin productos', 'type' => 'text', 'default' => 'No se encontraron productos.'],
            ['key' => 'shop_stock_label', 'label' => 'Etiqueta de stock', 'type' => 'text', 'default' => 'Stock:'],
        ],
        'Página Reservas' => [
            ['key' => 'booking_page_lead', 'label' => 'Texto introductorio', 'type' => 'textarea', 'default' => 'Lecturas y acompañamiento espiritual con sensibilidad, respeto y conexión divina.'],
            ['key' => 'booking_page_image', 'label' => 'Imagen lateral', 'type' => 'image', 'default' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=1200&q=80'],
            ['key' => 'booking_notice', 'label' => 'Aviso de reserva', 'type' => 'textarea', 'default' => 'Reserva rápida por WhatsApp. Te atenderemos personalmente para coordinar tu consulta.'],
            ['key' => 'booking_whatsapp_button', 'label' => 'Botón de WhatsApp', 'type' => 'text', 'default' => 'Reservar por WhatsApp'],
        ],
        'Página Contacto' => [
            ['key' => 'contact_page_lead', 'label' => 'Texto introductorio', 'type' => 'textarea', 'default' => 'Estamos aquí para escucharte y acompañarte con luz y claridad.'],
            ['key' => 'contact_subject_label', 'label' => 'Etiqueta del asunto', 'type' => 'text', 'default' => 'Asunto'],
            ['key' => 'contact_card1_title', 'label' => 'Tarjeta 1 · título', 'type' => 'text', 'default' => 'Atención espiritual personalizada'],
            ['key' => 'contact_card1_text', 'label' => 'Tarjeta 1 · texto', 'type' => 'textarea', 'default' => 'Cada mensaje es recibido con respeto, confidencialidad y presencia amorosa. Si prefieres, contáctanos directamente por WhatsApp.'],
            ['key' => 'contact_card2_title', 'label' => 'Tarjeta 2 · título', 'type' => 'text', 'default' => 'Idioma y alcance'],
            ['key' => 'contact_card2_text', 'label' => 'Tarjeta 2 · texto', 'type' => 'textarea', 'default' => 'Atendemos en varios idiomas y acompañamos consultas y pedidos para España y otros países, coordinando detalles por contacto directo.'],
        ],
        'Pie de página y cookies' => [
            ['key' => 'footer_tagline', 'label' => 'Frase del pie', 'type' => 'text', 'default' => 'Guía espiritual con amor, fe y luz.'],
            ['key' => 'footer_slogan', 'label' => 'Lema del pie', 'type' => 'textarea', 'default' => 'Abro mi corazón a todas las formas de luz, amor, prosperidad y alegría que Dios quiera manifestar en mí y a través de mí.'],
            ['key' => 'cookie_text', 'label' => 'Texto del aviso de cookies', 'type' => 'textarea', 'default' => 'Usamos cookies esenciales y, si lo aceptas, analíticas para mejorar tu experiencia. Consulta la política de cookies y privacidad.'],
        ],
        'Páginas legales' => [
            ['key' => 'legal_badge', 'label' => 'Texto superior', 'type' => 'text', 'default' => 'Legal'],
            ['key' => 'aviso_title', 'label' => 'Aviso legal · título', 'type' => 'text', 'default' => 'Aviso Legal'],
            ['key' => 'aviso_lead', 'label' => 'Aviso legal · introducción', 'type' => 'textarea', 'default' => 'Información legal y de transparencia para tu tranquilidad.'],
            ['key' => 'aviso_body', 'label' => 'Aviso legal · contenido', 'type' => 'textarea', 'default' => "Datos identificativos\nEn cumplimiento con la normativa vigente, se informa que este sitio web es operado por Luz Divina Consultas Espirituales. Para cualquier consulta, utiliza la página de contacto o WhatsApp.\n\nObjeto\nEste sitio ofrece servicios de orientación espiritual y lectura de baraja española, así como productos relacionados. La información ofrecida tiene carácter orientativo y espiritual.\n\nResponsabilidad\nNo se realizan promesas absolutas ni se sustituyen servicios médicos, legales, financieros o psicológicos profesionales. El usuario es responsable del uso que haga de la información.\n\nPropiedad intelectual\nLos contenidos, diseño, logos y textos son propiedad de sus titulares o se usan con licencia. Queda prohibida su reproducción sin autorización.\n\nLegislación aplicable\nEste aviso se rige por la legislación aplicable en España y la normativa europea correspondiente."],
            ['key' => 'privacidad_title', 'label' => 'Privacidad · título', 'type' => 'text', 'default' => 'Política de Privacidad'],
            ['key' => 'privacidad_lead', 'label' => 'Privacidad · introducción', 'type' => 'textarea', 'default' => 'Información legal y de transparencia para tu tranquilidad.'],
            ['key' => 'privacidad_body', 'label' => 'Privacidad · contenido', 'type' => 'textarea', 'default' => "Responsable\nLuz Divina Consultas Espirituales es responsable del tratamiento de los datos personales recabados a través de este sitio.\n\nDatos que recopilamos\nNombre, email, teléfono, país, mensajes y datos de reserva/pedido cuando los envías voluntariamente mediante formularios, WhatsApp o el chat.\n\nFinalidad\nResponder consultas, gestionar reservas/pedidos, prestar soporte y mejorar la experiencia del usuario. No vendemos tus datos a terceros.\n\nBase legal\nConsentimiento del usuario, ejecución de la relación contractual/precontractual y cumplimiento de obligaciones legales.\n\nConservación\nLos datos se conservan el tiempo necesario para la finalidad y obligaciones legales aplicables.\n\nDerechos\nPuedes solicitar acceso, rectificación, supresión, oposición, limitación o portabilidad escribiendo desde la página de contacto."],
            ['key' => 'cookies_title', 'label' => 'Cookies · título', 'type' => 'text', 'default' => 'Política de Cookies'],
            ['key' => 'cookies_lead', 'label' => 'Cookies · introducción', 'type' => 'textarea', 'default' => 'Información legal y de transparencia para tu tranquilidad.'],
            ['key' => 'cookies_body', 'label' => 'Cookies · contenido', 'type' => 'textarea', 'default' => "Qué son las cookies\nLas cookies son pequeños archivos que se almacenan en tu dispositivo para recordar preferencias y mejorar la experiencia.\n\nCookies usadas\nEsenciales: idioma, sesión, consentimiento de cookies y carrito.\nAnalíticas/marketing (opcionales): Google Analytics o Meta Pixel, solo si se configuran y aceptas el aviso.\n\nGestión\nPuedes aceptar o rechazar cookies no esenciales desde el banner. También puedes eliminarlas desde la configuración de tu navegador.\n\nContacto\nPara dudas sobre cookies, usa la página de contacto."],
        ],
        'Página 404' => [
            ['key' => 'not_found_title', 'label' => 'Título', 'type' => 'text', 'default' => 'Página no encontrada'],
            ['key' => 'not_found_text', 'label' => 'Texto', 'type' => 'textarea', 'default' => 'La luz te guía de regreso. La página que buscas no existe o fue movida.'],
        ],
    ];

    return $schema;
}

function content_defaults(): array {
    static $defaults = null;
    if ($defaults !== null) return $defaults;
    $defaults = [];
    foreach (content_schema() as $fields) {
        foreach ($fields as $field) {
            $defaults[$field['key']] = (string)$field['default'];
        }
    }
    return $defaults;
}

function content_file(): string {
    return dirname(__DIR__) . '/data/content.json';
}

function content_all(): array {
    static $content = null;
    if ($content !== null) return $content;
    $content = content_defaults();
    $file = content_file();
    if (is_file($file)) {
        $json = json_decode((string)@file_get_contents($file), true);
        if (is_array($json)) {
            foreach ($json as $key => $value) {
                if (array_key_exists($key, $content) && is_scalar($value)) {
                    $content[$key] = (string)$value;
                }
            }
        }
    }
    return $content;
}

function c(string $key, string $fallback = ''): string {
    $content = content_all();
    return array_key_exists($key, $content) ? $content[$key] : $fallback;
}

function content_value(string $key): string {
    return c($key, content_defaults()[$key] ?? '');
}

/**
 * Divide un texto largo en bloques "título + párrafo" separados por líneas vacías.
 *
 * @return array<int, array{title:string, text:string}>
 */
function content_blocks(string $key): array {
    $raw = str_replace(["\r\n", "\r"], "\n", content_value($key));
    $blocks = [];
    foreach (preg_split('/\n\s*\n/', trim($raw)) as $chunk) {
        $chunk = trim($chunk);
        if ($chunk === '') continue;
        $lines = preg_split('/\n/', $chunk);
        $title = trim((string)array_shift($lines));
        $text = trim(implode("\n", $lines));
        $blocks[] = ['title' => $title, 'text' => $text];
    }
    return $blocks;
}

/**
 * Renderiza los bloques legales como HTML seguro.
 */
function content_blocks_html(string $key): string {
    $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
    $html = '';
    foreach (content_blocks($key) as $block) {
        $html .= '<h2>' . $esc($block['title']) . '</h2>';
        if ($block['text'] !== '') {
            $html .= '<p>' . nl2br($esc($block['text'])) . '</p>';
        }
    }
    return $html;
}

function content_save(array $values): bool {
    $allowed = content_defaults();
    $clean = [];
    foreach ($allowed as $key => $default) {
        if (array_key_exists($key, $values) && (string)$values[$key] !== '') {
            $clean[$key] = (string)$values[$key];
        }
    }
    $file = content_file();
    $dir = dirname($file);
    if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
        return false;
    }
    $json = json_encode($clean, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    if ($json === false) return false;
    return @file_put_contents($file, $json . PHP_EOL, LOCK_EX) !== false;
}
